<?php

/**
 * Ajoute les 8 nouveaux badges (au-delà des 5 déjà seedés dans schema.sql) à une
 * base de dev existante. Idempotent : n'insère que les badges absents (par nom).
 *
 * Usage : php database/seed_additional_badges.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$pdo = Database::getConnection();

$badges = [
    ['Sur la lancée', 'Complétez 5 chapitres', 'streak-5-chapters.png', 'progression', 'complete_chapter', '{"count": 5}', 75],
    ['Encyclopédiste', 'Complétez 10 chapitres', 'encyclopedist.png', 'progression', 'complete_chapter', '{"count": 10}', 150],
    ['Assidu', 'Série de 3 jours consécutifs', 'streak-3.png', 'streak', 'streak_days', '{"days": 3}', 50],
    ['Increvable', 'Série de 30 jours consécutifs', 'streak-30.png', 'streak', 'streak_days', '{"days": 30}', 300],
    ['Tireur d\'élite', 'Réussissez 25 exercices du premier coup', 'sharpshooter.png', 'achievement', 'first_try_success', '{"count": 25}', 300],
    ['Mille Points', 'Cumulez 1000 points', 'thousand-points.png', 'achievement', 'points_total', '{"count": 1000}', 100],
    ['Oiseau de nuit', 'Lisez une théorie ou réussissez un exercice entre minuit et 5h du matin', 'night-owl.png', 'special', 'time_of_day', '{"start_hour": 0, "end_hour": 5}', 50],
    ['Lève-tôt', 'Lisez une théorie ou réussissez un exercice entre 5h et 7h du matin', 'early-bird.png', 'special', 'time_of_day', '{"start_hour": 5, "end_hour": 7}', 50],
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
