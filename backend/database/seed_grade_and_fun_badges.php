<?php

/**
 * Ajoute 7 nouveaux badges à une base de dev existante : 5 grades honorifiques
 * médiévaux-fantastiques (Manant -> Roi, basés sur les points cumulés) + 2
 * badges humoristiques. Idempotent : n'insère que les badges absents (par nom).
 *
 * Usage : php database/seed_grade_and_fun_badges.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$pdo = Database::getConnection();

$badges = [
    ['Manant', 'Un manant est un paysan libre du royaume, taillable et corvéable à merci. Vous venez de faire vos premiers pas dans la hiérarchie (100 points cumulés).', 'grade-manant.png', 'grade', 'points_total', '{"count": 100}', 25],
    ['Écuyer', 'Vous servez désormais un chevalier et apprenez le métier des armes... ou du code (400 points cumulés).', 'grade-ecuyer.png', 'grade', 'points_total', '{"count": 400}', 50],
    ['Chevalier', 'Adoubé ! Vous portez fièrement les couleurs du royaume POO (1000 points cumulés).', 'grade-chevalier.png', 'grade', 'points_total', '{"count": 1000}', 100],
    ['Baron', 'Un fief vous est confié : la noblesse du code vous reconnaît comme l\'un des siens (2000 points cumulés).', 'grade-baron.png', 'grade', 'points_total', '{"count": 2000}', 200],
    ['Roi', 'Vous régnez sans partage sur le royaume de la Programmation Orientée Objet. Longue vie au Roi ! (3200 points cumulés)', 'grade-roi.png', 'grade', 'points_total', '{"count": 3200}', 400],
    ['Survivant de PDO', 'Vous avez traversé les requêtes SQL, les jointures et les PDOException sans perdre la raison. Chapeau bas.', 'pdo-survivor.png', 'achievement', 'complete_module', '{"module_id": 6}', 150],
    ['Tenace', 'Cinq échecs, six tentatives, une victoire. La persévérance a fini par payer.', 'stubborn.png', 'special', 'late_success', '{"min_attempt": 6}', 75],
];

$checkStmt = $pdo->prepare('SELECT COUNT(*) FROM badges WHERE name = :name');
$insertStmt = $pdo->prepare(
    'INSERT INTO badges (name, description, icon, category, condition_type, condition_value, points_reward)
    VALUES (:name, :description, :icon, :category, :condition_type, :condition_value, :points_reward)'
);

$inserted = 0;
foreach ($badges as [$name, $description, $icon, $category, $conditionType, $conditionValue, $pointsReward]) {
    $checkStmt->execute(['name' => $name]);

    if ((int) $checkStmt->fetchColumn() > 0) {
        echo "- Ignoré (déjà présent) : {$name}\n";
        continue;
    }

    $insertStmt->execute([
        'name' => $name,
        'description' => $description,
        'icon' => $icon,
        'category' => $category,
        'condition_type' => $conditionType,
        'condition_value' => $conditionValue,
        'points_reward' => $pointsReward,
    ]);
    $inserted++;
    echo "+ Ajouté : {$name}\n";
}

echo "\nTerminé. {$inserted} nouveau(x) badge(s) inséré(s).\n";
