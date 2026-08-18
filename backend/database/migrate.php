<?php

/**
 * Script de migration de base de données
 * Exécute les fichiers SQL pour créer le schéma et insérer les données initiales
 *
 * Ce script est joué à CHAQUE démarrage du conteneur backend en production
 * (docker/backend-entrypoint.sh) : tout ce qu'il fait doit rester rejouable
 * sans effet de bord. C'est la raison d'être des contraintes d'unicité posées
 * plus bas et des `INSERT IGNORE` de schema.sql.
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/content_installer.php';

use Dotenv\Dotenv;

// safeLoad() : ce script est aussi lancé au démarrage du conteneur backend,
// où il n'y a pas de fichier .env — la configuration arrive par l'environnement.
$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

// Couleurs pour le terminal
class Color {
    const GREEN = "\033[32m";
    const RED = "\033[31m";
    const YELLOW = "\033[33m";
    const BLUE = "\033[34m";
    const RESET = "\033[0m";
}

/**
 * Découpe un fichier SQL en instructions exécutables.
 *
 * Le piège, et il est silencieux : chaque CREATE TABLE de schema.sql est
 * précédé d'un bloc « -- Table : X » sans point-virgule entre les deux. Un
 * découpage naïf par ';' produit donc des morceaux qui COMMENCENT par « -- »,
 * et un filtre `^--` classait tout le morceau — commentaire ET instruction SQL
 * qui suit — comme un commentaire pur. Résultat mesuré sur ce fichier : 18
 * morceaux, 1 seul retenu (`USE apprentissage_poo`). Aucune table n'était
 * jamais créée, aucun badge jamais inséré, et pas la moindre erreur affichée.
 *
 * On retire donc les lignes de commentaire AVANT de découper, au lieu d'écarter
 * les morceaux qui en commencent une.
 *
 * Les instructions `USE` et `CREATE DATABASE` sont également écartées : les
 * fichiers SQL de ce dossier codent « apprentissage_poo » en dur pour rester
 * jouables tels quels avec le client mysql, mais les exécuter ici annulerait le
 * `USE $dbname` fait plus haut. Une migration lancée avec un DB_NAME différent
 * irait alors écrire dans « apprentissage_poo » sans rien signaler — c'est
 * migrate.php qui fait autorité sur le nom de la base, pas les fichiers SQL.
 *
 * @return string[]
 */
function decouperSql(string $sql): array
{
    $sansCommentaires = preg_replace('/^\s*--.*$/m', '', $sql);

    return array_values(array_filter(
        array_map('trim', explode(';', $sansCommentaires)),
        fn(string $stmt): bool => $stmt !== ''
            && preg_match('/^(USE|CREATE\s+DATABASE)\b/i', $stmt) !== 1
    ));
}

/**
 * Pose une contrainte d'unicité si elle manque, sans échouer si elle est déjà
 * là ni si la table n'existe pas encore (installation neuve : c'est le
 * CREATE TABLE de schema.sql qui la portera).
 *
 * Ces contraintes doivent exister AVANT que les `INSERT IGNORE` du seed ne
 * s'exécutent : sans elles, « IGNORE » n'a rien à ignorer et le seed réinsère
 * tout à chaque passage.
 *
 * @return bool true si la table peut recevoir son seed en toute sécurité.
 */
function assurerContrainteUnique(PDO $pdo, string $table, string $index, string $colonne): bool
{
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM information_schema.TABLES
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table"
    );
    $stmt->execute(['table' => $table]);

    if ((int) $stmt->fetchColumn() === 0) {
        // Table pas encore créée : le CREATE TABLE de schema.sql, joué juste
        // après, portera la contrainte lui-même.
        return true;
    }

    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM information_schema.STATISTICS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table AND INDEX_NAME = :index"
    );
    $stmt->execute(['table' => $table, 'index' => $index]);

    if ((int) $stmt->fetchColumn() > 0) {
        return true; // Déjà posée.
    }

    try {
        $pdo->exec("ALTER TABLE `$table` ADD UNIQUE KEY `$index` (`$colonne`)");
        echo Color::GREEN . "  ✓ Contrainte $index ajoutée sur $table\n" . Color::RESET;
        return true;
    } catch (PDOException $e) {
        // Cas typique : des doublons existent déjà sur cette colonne.
        $remede = $table === 'badges'
            ? 'php database/migrate_dedupe_badges.php'
            : "dédoublonner `$table` sur `$colonne` à la main, puis relancer cette migration";

        echo Color::RED . "  ✗ Impossible d'ajouter $index sur $table : " . $e->getMessage() . "\n" . Color::RESET;
        echo Color::YELLOW . "    → $remede\n" . Color::RESET;
        return false;
    }
}

/**
 * Vrai si l'erreur signale simplement que la modification est DÉJÀ appliquée.
 *
 * C'est ce qui rend le script rejouable à chaque démarrage du conteneur. Les
 * migrations `add_*.sql` ne sont pas écrites de façon idempotente — MySQL ne
 * connaît pas `ADD COLUMN IF NOT EXISTS` — donc rejouer un `ALTER TABLE users
 * ADD COLUMN reset_token ...` lève « Duplicate column name ». C'est attendu, et
 * ce n'est pas une erreur à afficher.
 *
 * Le test porte sur le CODE d'erreur du pilote, pas sur le texte du message :
 * les messages MySQL peuvent être traduits selon la configuration du serveur,
 * et un `strpos($message, 'already exists')` cesserait alors de reconnaître le
 * cas nominal — le script se mettrait à crier à chaque redémarrage.
 */
function estErreurDejaApplique(PDOException $e): bool
{
    // 1050 table déjà existante            1060 colonne déjà existante
    // 1061 index déjà existant             1062 doublon sur une clé unique
    // 1091 objet à supprimer déjà absent   1826 contrainte déjà existante
    $codesTolerés = [1050, 1060, 1061, 1062, 1091, 1826];

    $code = $e->errorInfo[1] ?? null;

    return $code !== null && in_array((int) $code, $codesTolerés, true);
}

/**
 * Vrai si l'instruction est un INSERT visant l'une des tables données.
 *
 * Sert à NE PAS jouer un seed dont la contrainte d'unicité n'a pas pu être
 * posée : sans contrainte, `INSERT IGNORE` n'ignore rien et aggraverait le
 * problème de doublons au lieu de le laisser en l'état.
 *
 * @param string[] $tables
 */
function estInsertVers(string $statement, array $tables): bool
{
    foreach ($tables as $table) {
        if (preg_match('/^INSERT\s+(IGNORE\s+)?INTO\s+`?' . preg_quote($table, '/') . '`?\b/i', $statement) === 1) {
            return true;
        }
    }

    return false;
}

echo Color::BLUE . "=================================================\n" . Color::RESET;
echo Color::BLUE . "   Migration de la base de données\n" . Color::RESET;
echo Color::BLUE . "=================================================\n\n" . Color::RESET;

// Configuration de la connexion (sans spécifier la base de données pour la créer)
$host = $_ENV['DB_HOST'] ?? 'localhost';
$port = $_ENV['DB_PORT'] ?? '3306';
$dbname = $_ENV['DB_NAME'] ?? 'apprentissage_poo';
$username = $_ENV['DB_USER'] ?? 'root';
$password = $_ENV['DB_PASS'] ?? '';

try {
    // Connexion sans base de données spécifique
    echo Color::YELLOW . "[1/4] Connexion au serveur MySQL...\n" . Color::RESET;
    $dsn = "mysql:host=$host;port=$port;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    echo Color::GREEN . "✓ Connexion établie\n\n" . Color::RESET;

    // Créée explicitement ici plutôt qu'en comptant sur le CREATE DATABASE de
    // schema.sql : le nom de la base vient de DB_NAME, alors que schema.sql
    // code « apprentissage_poo » en dur.
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$dbname`");

    echo Color::YELLOW . "[2/4] Vérification des contraintes d'unicité...\n" . Color::RESET;
    // Sur une installation neuve, les CREATE TABLE de schema.sql les portent
    // déjà. Sur une base antérieure à leur introduction, un CREATE TABLE déjà
    // joué ne les ajoutera jamais : c'est ici que le rattrapage se fait.
    $seedsBloques = [];
    if (!assurerContrainteUnique($pdo, 'badges', 'uq_badges_name', 'name')) {
        $seedsBloques[] = 'badges';
    }
    if (!assurerContrainteUnique($pdo, 'modules', 'uq_modules_title', 'title')) {
        $seedsBloques[] = 'modules';
    }
    echo "\n";

    // Exécution du schéma, PUIS des migrations qui le complètent.
    //
    // L'ordre n'est pas négociable et n'est pas alphabétique :
    //   1. schema.sql             — tables de base
    //   2. add_password_reset.sql — colonnes d'auth sur `users`, + login_history
    //   3. add_auth_hardening.sql — ALTER sur login_history, + refresh_tokens
    // add_auth_hardening.sql modifie une table que add_password_reset.sql crée.
    //
    // Ces deux migrations étaient absentes d'ici, et c'est ce qui rendait
    // l'authentification inopérante sur toute installation neuve : `users` n'y
    // avait ni `email_verified` ni `email_verification_token`, et les tables
    // `login_history` / `refresh_tokens` n'existaient pas. Symptôme observé en
    // production le 18/08/2026 : POST /api/auth/register répondait 500
    // (« Unknown column 'email_verification_token' », EmailVerificationService),
    // après avoir tout de même créé le compte — donc des comptes orphelins
    // inutilisables, et aucune connexion possible.
    echo Color::YELLOW . "[3/4] Création du schéma de base de données...\n" . Color::RESET;

    $fichiersSql = ['schema.sql', 'add_password_reset.sql', 'add_auth_hardening.sql'];

    foreach ($fichiersSql as $nomFichier) {
        $chemin = __DIR__ . '/' . $nomFichier;

        if (!file_exists($chemin)) {
            if ($nomFichier === 'schema.sql') {
                throw new Exception("Fichier schema.sql non trouvé");
            }
            echo Color::YELLOW . "  ⚠ $nomFichier absent — ignoré.\n" . Color::RESET;
            continue;
        }

        foreach (decouperSql(file_get_contents($chemin)) as $statement) {
            if ($seedsBloques !== [] && estInsertVers($statement, $seedsBloques)) {
                echo Color::YELLOW . "  ⚠ Seed ignoré : contrainte d'unicité absente (doublons à traiter d'abord).\n" . Color::RESET;
                continue;
            }

            try {
                $pdo->exec($statement);
            } catch (PDOException $e) {
                if (!estErreurDejaApplique($e)) {
                    echo Color::RED . "Erreur [$nomFichier] : " . $e->getMessage() . "\n" . Color::RESET;
                }
            }
        }

        echo "  ✓ $nomFichier\n";
    }

    echo Color::GREEN . "✓ Schéma appliqué\n" . Color::RESET;
    echo "  - Database: $dbname\n";
    echo "  - Tables: users, modules, chapitres, theories, exercices, progression,\n";
    echo "    theorie_lue, exercice_soumis, badges, user_badges, points, streaks,\n";
    echo "    quiz, questions\n\n";

    // Contenu de démonstration — installations NEUVES uniquement.
    // Contenu du cours — installations NEUVES uniquement.
    //
    // Ce que ce bloc installe a changé, et le motif compte : il jouait
    // seed_data_simple.sql, un échafaudage de démonstration (18 chapitres
    // presque vides, aucun exercice) visant des module_id codés en dur. C'est ce
    // qui s'est retrouvé en ligne le 18/08/2026 : un site public affichant six
    // modules POO sans tronc commun procédural, seize chapitres sur dix-huit
    // sans la moindre théorie, et pas un seul exercice.
    //
    // Le vrai cours vit désormais dans database/content.json — 12 modules
    // (6 procéduraux puis 6 POO), 36 chapitres, 124 théories, 87 exercices —
    // installé par la même routine que database/import_content.php.
    // seed_data_simple.sql ne sert plus que de repli s'il n'y a pas de
    // content.json.
    echo Color::YELLOW . "[4/4] Contenu du cours...\n" . Color::RESET;
    $chapitresExistants = (int) $pdo->query("SELECT COUNT(*) FROM chapitres")->fetchColumn();
    $contenu = chargerContenu(__DIR__ . '/content.json');

    if ($chapitresExistants > 0) {
        // Jamais d'écrasement automatique : le contenu peut avoir été enrichi
        // depuis /admin, et l'installer effacerait au passage la progression des
        // apprenants (ON DELETE CASCADE depuis `chapitres`). Le remplacement
        // reste une décision explicite, via import_content.php.
        echo "  $chapitresExistants chapitres déjà en base — contenu laissé intact.\n";
        echo "  (pour le remplacer par celui de content.json : php database/import_content.php)\n\n";
    } elseif ($contenu !== null) {
        try {
            $inseres = installerContenu($pdo, $contenu);
            printf(
                "  %d modules, %d chapitres, %d théories, %d exercices\n",
                $inseres['modules'],
                $inseres['chapitres'],
                $inseres['theories'],
                $inseres['exercices']
            );
            // Indispensable ici, pas optionnel : installer le tronc commun
            // procédural déplace le module MySQL du rang 6 au rang 12. Sans ce
            // réalignement, « Survivant de PDO » viserait « Pont vers la POO »
            // et ne serait jamais décerné — sans qu'aucune erreur ne le dise.
            foreach (alignerBadgesSurContenu($pdo) as $c) {
                printf("  badge « %s » : %s → %s\n", $c['badge'], $c['avant'], $c['apres']);
            }

            echo Color::GREEN . "✓ Contenu du cours installé depuis content.json\n\n" . Color::RESET;
        } catch (Throwable $e) {
            echo Color::RED . "Erreur à l'installation du contenu : " . $e->getMessage() . "\n\n" . Color::RESET;
        }
    } else {
        echo Color::YELLOW . "  content.json absent — aucun contenu installé.\n" . Color::RESET;
        echo "  (le générer depuis une base à jour : php database/export_content.php)\n\n";
    }

    // Afficher les statistiques
    $stats = [
        'modules' => $pdo->query("SELECT COUNT(*) FROM modules")->fetchColumn(),
        'chapitres' => $pdo->query("SELECT COUNT(*) FROM chapitres")->fetchColumn(),
        'theories' => $pdo->query("SELECT COUNT(*) FROM theories")->fetchColumn(),
        'exercices' => $pdo->query("SELECT COUNT(*) FROM exercices")->fetchColumn(),
        'badges' => $pdo->query("SELECT COUNT(*) FROM badges")->fetchColumn(),
    ];

    echo Color::BLUE . "=================================================\n" . Color::RESET;
    echo Color::GREEN . "✓ Migration terminée avec succès !\n\n" . Color::RESET;
    echo "Statistiques :\n";
    echo "  - Modules: {$stats['modules']}\n";
    echo "  - Chapitres: {$stats['chapitres']}\n";
    echo "  - Théories: {$stats['theories']}\n";
    echo "  - Exercices: {$stats['exercices']}\n";
    echo "  - Badges: {$stats['badges']}\n";
    echo Color::BLUE . "=================================================\n" . Color::RESET;

} catch (PDOException $e) {
    echo Color::RED . "\n✗ Erreur de connexion à la base de données:\n" . Color::RESET;
    echo Color::RED . $e->getMessage() . "\n\n" . Color::RESET;
    echo "Vérifiez vos paramètres dans le fichier .env :\n";
    echo "  - DB_HOST: $host\n";
    echo "  - DB_PORT: $port\n";
    echo "  - DB_USER: $username\n";
    echo "  - DB_NAME: $dbname\n";
    exit(1);
} catch (Exception $e) {
    echo Color::RED . "\n✗ Erreur: " . $e->getMessage() . "\n" . Color::RESET;
    exit(1);
}
