<?php

/**
 * Routine partagée d'installation du contenu pédagogique.
 *
 * Utilisée par database/import_content.php (installation manuelle, avec ses
 * garde-fous) et par database/migrate.php (installation automatique sur une
 * base neuve, au déploiement). Une seule définition, pour que les deux chemins
 * ne puissent pas diverger.
 *
 * Ce fichier ne fait que déclarer des fonctions : l'inclure n'a aucun effet.
 */

/**
 * Lit database/content.json.
 *
 * @return array{modules: array, chapitres: array, theories: array, exercices: array, exporte_le?: string}|null
 *         null si le fichier est absent, illisible ou incomplet.
 */
function chargerContenu(string $fichier): ?array
{
    if (!file_exists($fichier)) {
        return null;
    }

    $contenu = json_decode((string) file_get_contents($fichier), true);

    if (!is_array($contenu)) {
        return null;
    }

    foreach (['modules', 'chapitres', 'theories', 'exercices'] as $table) {
        if (!isset($contenu[$table]) || !is_array($contenu[$table])) {
            return null;
        }
    }

    return $contenu;
}

/**
 * Remplace le contenu pédagogique par celui fourni.
 *
 * Tout se joue dans une transaction : si une insertion échoue, la base reste
 * exactement dans son état d'origine plutôt qu'à moitié peuplée.
 *
 * ATTENTION : les quatre tables sont vidées d'abord. `chapitres` étant
 * référencée par `progression`, `theorie_lue` et `exercice_soumis` en
 * ON DELETE CASCADE, la progression des apprenants disparaît avec elle. C'est
 * à l'appelant de vérifier ce point avant d'appeler cette fonction.
 *
 * @return array<string, int> nombre de lignes insérées par table
 */
function installerContenu(PDO $pdo, array $contenu): array
{
    $pdo->beginTransaction();

    try {
        // Enfants d'abord. Les CASCADE suffiraient depuis `modules`, mais
        // l'expliciter rend le comportement indépendant d'un futur changement
        // de contrainte.
        foreach (['exercices', 'theories', 'chapitres', 'modules'] as $table) {
            $pdo->exec("DELETE FROM `$table`");
        }

        $inseres = [];

        // Parents d'abord, sinon les clés étrangères refusent l'insertion.
        foreach (['modules', 'chapitres', 'theories', 'exercices'] as $table) {
            $lignes = $contenu[$table];
            $inseres[$table] = 0;

            if ($lignes === []) {
                continue;
            }

            // Colonnes déduites de la première ligne : le fichier et le schéma
            // restent synchronisés sans liste codée en dur ici.
            $colonnes = array_keys($lignes[0]);
            $stmt = $pdo->prepare(sprintf(
                'INSERT INTO `%s` (%s) VALUES (%s)',
                $table,
                implode(', ', array_map(fn(string $c): string => "`$c`", $colonnes)),
                implode(', ', array_map(fn(string $c): string => ":$c", $colonnes))
            ));

            foreach ($lignes as $ligne) {
                $stmt->execute($ligne);
            }

            $inseres[$table] = count($lignes);
        }

        $pdo->commit();

        return $inseres;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

/**
 * Compte les lignes de progression d'apprenants qui seraient effacées.
 */
function compterProgression(PDO $pdo): int
{
    return (int) $pdo->query('SELECT COUNT(*) FROM progression')->fetchColumn()
        + (int) $pdo->query('SELECT COUNT(*) FROM theorie_lue')->fetchColumn()
        + (int) $pdo->query('SELECT COUNT(*) FROM exercice_soumis')->fetchColumn();
}

/**
 * Réaligne les badges dont la condition dépend du RANG d'un module.
 *
 * À appeler après toute installation de contenu : le tronc commun procédural
 * occupe les rangs 1 à 6 et repousse les modules POO vers 7 à 12, ce qui déplace
 * le module MySQL. Un badge qui viserait encore le rang 6 pointerait sur « Pont
 * vers la POO » et ne serait jamais décerné, sans que rien ne le signale.
 *
 * Deux familles de badges, traitées différemment :
 *   - ceux dont le libellé désigne un rang (« Complétez le Module 1 ») gardent
 *     leur rang en dur : c'est ce que le libellé promet, quel que soit le module ;
 *   - ceux dont le libellé désigne un contenu précis (« Survivant de PDO », le
 *     module MySQL) voient leur rang relu depuis la base, par le titre du module.
 *
 * @return array<int, array{badge: string, avant: string, apres: string}> changements appliqués
 */
function alignerBadgesSurContenu(PDO $pdo): array
{
    // Badge => rang fixe, quand le libellé désigne une position.
    $rangsFixes = ['Débutant' => 1, 'Compagnon' => 2];

    // Badge => titre du module visé, quand le libellé désigne un contenu.
    $parTitre = ['Survivant de PDO' => 'POO et Base de données MySQL'];

    foreach ($parTitre as $badge => $titre) {
        $stmt = $pdo->prepare('SELECT order_index FROM modules WHERE title = :titre ORDER BY id ASC LIMIT 1');
        $stmt->execute(['titre' => $titre]);
        $rang = $stmt->fetchColumn();

        // Module absent (base sans contenu) : on laisse le badge tel quel plutôt
        // que de lui écrire un rang inventé.
        if ($rang !== false) {
            $rangsFixes[$badge] = (int) $rang;
        }
    }

    $lecture = $pdo->prepare('SELECT id, condition_value FROM badges WHERE name = :name');
    $ecriture = $pdo->prepare('UPDATE badges SET condition_value = :valeur WHERE id = :id');
    $changements = [];

    foreach ($rangsFixes as $nom => $rang) {
        $lecture->execute(['name' => $nom]);
        $badge = $lecture->fetch(PDO::FETCH_ASSOC);

        if (!$badge) {
            continue;
        }

        $nouvelle = json_encode(['module_order' => $rang]);
        $actuelle = json_decode((string) $badge['condition_value'], true);

        // Comparaison sur la valeur décodée, pas sur la chaîne : MySQL normalise
        // le JSON qu'il stocke (une espace après « : ») et json_encode n'en met
        // pas. Comparer les textes réécrirait la ligne à chaque passage.
        if (is_array($actuelle)
            && array_keys($actuelle) === ['module_order']
            && (int) $actuelle['module_order'] === $rang) {
            continue;
        }

        $ecriture->execute(['valeur' => $nouvelle, 'id' => $badge['id']]);
        $changements[] = [
            'badge' => $nom,
            'avant' => (string) $badge['condition_value'],
            'apres' => $nouvelle,
        ];
    }

    return $changements;
}
