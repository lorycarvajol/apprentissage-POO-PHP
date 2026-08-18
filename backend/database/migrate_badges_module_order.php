<?php

/**
 * Aligne les badges déjà en base sur schema.sql, pour ce que `INSERT IGNORE` ne
 * peut pas faire : mettre à jour une ligne existante.
 *
 * Cas traité : les badges dont la condition porte sur un module visaient un
 * `module_id`, c'est-à-dire un identifiant technique auto-incrémenté, écrit dans
 * le seed avant qu'aucun module n'existe. GamificationService interprétait cette
 * valeur telle quelle. Sur le projet jumeau apprentissage-JS, le pari a été
 * perdu : « Débutant » visait module_id 1, or les modules du curriculum avaient
 * reçu des id plus élevés, l'id 1 ayant été consommé puis libéré par un module
 * de test créé lors de la mise en ligne. Le badge était devenu inobtenable sans
 * que rien ne le signale : la condition retourne false quand le module n'a aucun
 * chapitre, ce qui est aussi le cas quand il n'existe plus.
 *
 * Les conditions ciblent désormais `module_order`, c'est-à-dire le rang affiché
 * du module (« Module 1 »), stable quel que soit l'ordre de création du contenu.
 * schema.sql est corrigé pour toute installation neuve ; ce script est là pour
 * les bases existantes.
 *
 * Les six badges ajoutés en même temps (Le Novice, Main sûre, Compagnon, Bourse
 * garnie, Copiste, Veilleur) n'ont besoin de rien : l'INSERT IGNORE de
 * schema.sql les insère au prochain passage de migrate.php, les badges déjà
 * présents étant ignorés sur leur nom.
 *
 * Idempotent : relancé, il ne trouve plus rien à corriger.
 *
 * À jouer APRÈS database/migrate_dedupe_badges.php : sur une base contenant des
 * doublons, seule une des copies de chaque badge serait corrigée ici.
 *
 * Usage : php database/migrate_badges_module_order.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

// safeLoad() : pas de fichier .env dans le conteneur, la configuration arrive
// par l'environnement.
$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

$pdo = Database::getConnection();

echo "=== Alignement des conditions de badges sur module_order ===\n\n";

$lecture = $pdo->prepare("SELECT id, condition_value FROM badges WHERE name = :name");
$ecriture = $pdo->prepare("UPDATE badges SET condition_value = :valeur WHERE id = :id");

/**
 * Écrit `{"module_order": N}` sur un badge, sauf s'il porte déjà cette valeur.
 */
$aligner = function (string $nom, int $rang) use ($lecture, $ecriture): void {
    $lecture->execute(['name' => $nom]);
    $badge = $lecture->fetch();

    if (!$badge) {
        echo "Badge « $nom » absent — rien à faire.\n";
        return;
    }

    $nouvelleValeur = json_encode(['module_order' => $rang]);

    // Comparaison sur la VALEUR décodée, pas sur la chaîne : MySQL normalise le
    // JSON qu'il stocke (`{"module_order": 1}`, avec une espace) et json_encode
    // n'en met pas. Une comparaison textuelle réécrirait donc la ligne à chaque
    // passage en annonçant une correction qui n'en est pas une.
    $actuelle = json_decode((string) $badge['condition_value'], true);

    if (is_array($actuelle)
        && array_keys($actuelle) === ['module_order']
        && (int) $actuelle['module_order'] === $rang) {
        echo "Badge « $nom » déjà aligné sur module_order $rang.\n";
        return;
    }

    $ecriture->execute(['valeur' => $nouvelleValeur, 'id' => $badge['id']]);
    echo "✓ « $nom » : {$badge['condition_value']} → $nouvelleValeur\n";
};

// --- Badges dont le libellé désigne un RANG -------------------------------
// « Complétez le Module 1 » veut dire le premier module du parcours, quel qu'il
// soit. Le rang est donc la bonne valeur, en dur, et il n'a pas à être
// recalculé : c'est précisément ce que module_order exprime.
$aligner('Débutant', 1);

// --- Badges dont le libellé désigne un MODULE PRÉCIS ----------------------
// « Survivant de PDO » ne parle pas d'un rang mais d'un contenu : le module
// MySQL. Sa position, elle, bouge — database/seed_module_procedural_A.php
// décale les six modules POO de order_index 1-6 vers 7-12 pour insérer le tronc
// commun procédural devant, et les seeds procéduraux 2 à 6 décalent encore
// derrière eux. Le module MySQL se retrouve au rang 12 sur une base au contenu
// complet, alors que schema.sql seul le laisse au rang 6.
//
// Écrire « 6 » en dur ici referait donc exactement le bug que ce script
// corrige, une génération plus tard : le badge viserait « Pont vers la POO » et
// ne serait plus jamais décerné pour la bonne raison. Le rang est donc relu
// depuis la base, par le titre du module.
$titreModuleMysql = 'POO et Base de données MySQL';

$stmt = $pdo->prepare("SELECT order_index FROM modules WHERE title = :titre ORDER BY id ASC LIMIT 1");
$stmt->execute(['titre' => $titreModuleMysql]);
$rangMysql = $stmt->fetchColumn();

if ($rangMysql === false) {
    echo "Module « $titreModuleMysql » introuvable — « Survivant de PDO » laissé tel quel.\n";
    echo "  (base sans contenu de cours ? relancer ce script après les seeds de modules)\n";
} else {
    $aligner('Survivant de PDO', (int) $rangMysql);
}

$total = (int) $pdo->query("SELECT COUNT(*) FROM badges")->fetchColumn();
echo "\n=== Terminé : $total badges en base ===\n";
