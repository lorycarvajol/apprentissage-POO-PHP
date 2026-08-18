<?php

/**
 * Aligne les badges déjà en base sur les rangs réels des modules, pour ce que
 * `INSERT IGNORE` ne peut pas faire : mettre à jour une ligne existante.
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
 * Les conditions ciblent désormais `module_order`, le rang affiché du module.
 * Mais un rang bouge aussi : installer le tronc commun procédural repousse les
 * modules POO des rangs 1-6 vers 7-12. La règle appliquée, définie une seule
 * fois dans database/content_installer.php, distingue donc deux familles :
 *   - « Débutant » / « Compagnon » disent « Complétez le Module 1 / 2 » : leur
 *     rang est fixe, c'est ce que le libellé promet ;
 *   - « Survivant de PDO » désigne le module MySQL, un contenu précis : son rang
 *     est relu depuis la base, par le titre du module.
 *
 * Idempotent : relancé, il ne trouve plus rien à corriger.
 *
 * À jouer APRÈS database/migrate_dedupe_badges.php — sur une base contenant des
 * doublons, seule une des copies de chaque badge serait corrigée — et après
 * toute installation de contenu qui réorganise le curriculum. migrate.php
 * l'applique déjà automatiquement quand il installe content.json lui-même.
 *
 * Usage : php database/migrate_badges_module_order.php
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/content_installer.php';

use App\Config\Database;
use Dotenv\Dotenv;

// safeLoad() : pas de fichier .env dans le conteneur, la configuration arrive
// par l'environnement.
$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

$pdo = Database::getConnection();

echo "=== Alignement des conditions de badges sur module_order ===\n\n";

$changements = alignerBadgesSurContenu($pdo);

if ($changements === []) {
    echo "Tous les badges concernés sont déjà alignés.\n";
} else {
    foreach ($changements as $c) {
        printf("✓ « %s » : %s → %s\n", $c['badge'], $c['avant'], $c['apres']);
    }
}

// Contrôle final : à quel module chaque badge renvoie-t-il réellement ?
echo "\n--- Vérification ---\n";
$q = $pdo->query(
    "SELECT name, condition_value FROM badges WHERE condition_type = 'complete_module' ORDER BY id"
);

foreach ($q as $badge) {
    $condition = json_decode((string) $badge['condition_value'], true);
    $rang = $condition['module_order'] ?? null;

    if ($rang === null) {
        printf("  %-20s condition sans module_order : %s\n", $badge['name'], $badge['condition_value']);
        continue;
    }

    $stmt = $pdo->prepare('SELECT title FROM modules WHERE order_index = :rang ORDER BY id ASC LIMIT 1');
    $stmt->execute(['rang' => $rang]);
    $titre = $stmt->fetchColumn();

    printf("  %-20s rang %-3s → %s\n", $badge['name'], $rang, $titre !== false ? $titre : 'AUCUN MODULE À CE RANG');
}

$total = (int) $pdo->query('SELECT COUNT(*) FROM badges')->fetchColumn();
echo "\n=== Terminé : $total badges en base ===\n";
