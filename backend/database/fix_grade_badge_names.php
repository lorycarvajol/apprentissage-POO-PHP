<?php

/**
 * Corrige en base les 5 badges de grade insérés par erreur avec des noms
 * d'exemple (Péon/Manant/Lieutenant/Centurion/Général, mélange de grades
 * médiévaux et militaires modernes) pour les remplacer par une échelle
 * médiévale-fantastique cohérente (Manant -> Écuyer -> Chevalier -> Baron ->
 * Roi) avec des seuils de points réalistes. Update en place (conserve le
 * badge_id) pour ne pas perdre d'éventuels user_badges déjà attribués.
 *
 * Usage : php database/fix_grade_badge_names.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$pdo = Database::getConnection();

// La catégorie 'grade' n'existait pas encore dans l'ENUM d'origine
$pdo->exec("ALTER TABLE badges MODIFY category ENUM('progression', 'streak', 'achievement', 'special', 'grade') DEFAULT 'achievement'");

// old_name => [new_name, description, icon, condition_value, points_reward]
// Ordre important : 'Manant' est à la fois un ancien nom et un nouveau nom
// (Péon -> Manant). Il faut renommer l'ancien 'Manant' AVANT de créer le
// nouveau, sous peine de faire correspondre les deux updates à la même ligne.
$fixes = [
    'Manant' => ['Écuyer', 'Vous servez désormais un chevalier et apprenez le métier des armes... ou du code (400 points cumulés).', 'grade-ecuyer.png', '{"count": 400}', 50],
    'Lieutenant' => ['Chevalier', 'Adoubé ! Vous portez fièrement les couleurs du royaume POO (1000 points cumulés).', 'grade-chevalier.png', '{"count": 1000}', 100],
    'Centurion' => ['Baron', 'Un fief vous est confié : la noblesse du code vous reconnaît comme l\'un des siens (2000 points cumulés).', 'grade-baron.png', '{"count": 2000}', 200],
    'Général' => ['Roi', 'Vous régnez sans partage sur le royaume de la Programmation Orientée Objet. Longue vie au Roi ! (3200 points cumulés)', 'grade-roi.png', '{"count": 3200}', 400],
    'Péon' => ['Manant', 'Un manant est un paysan libre du royaume, taillable et corvéable à merci. Vous venez de faire vos premiers pas dans la hiérarchie (100 points cumulés).', 'grade-manant.png', '{"count": 100}', 25],
];

$updateStmt = $pdo->prepare(
    "UPDATE badges
    SET name = :name, description = :description, icon = :icon, category = 'grade',
        condition_value = :condition_value, points_reward = :points_reward
    WHERE name = :old_name"
);

$updated = 0;
foreach ($fixes as $oldName => [$newName, $description, $icon, $conditionValue, $pointsReward]) {
    $updateStmt->execute([
        'name' => $newName,
        'description' => $description,
        'icon' => $icon,
        'condition_value' => $conditionValue,
        'points_reward' => $pointsReward,
        'old_name' => $oldName,
    ]);

    if ($updateStmt->rowCount() > 0) {
        echo "+ {$oldName} -> {$newName}\n";
        $updated++;
    } else {
        echo "- Ignoré (introuvable, déjà corrigé ?) : {$oldName}\n";
    }
}

echo "\nTerminé. {$updated} badge(s) corrigé(s).\n";
