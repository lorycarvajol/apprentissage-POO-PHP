<?php

namespace App\Controllers;

use App\Config\Database;
use App\Middleware\AuthMiddleware;
use App\Models\Exercice;
use App\Services\AuthService;
use App\Services\CodeExecutionService;
use App\Services\GamificationService;
use App\Services\ProgressionService;
use App\Helpers\Response;
use PDO;

class ExerciceController
{
    /**
     * Normaliser une sortie avant comparaison : tous les espaces/tabulations/
     * retours à la ligne sont supprimés (pas seulement réduits), insensible
     * à la casse. Le but est de ne pénaliser que les vraies différences de
     * logique, jamais des détails de présentation — y compris quand c'est
     * la solution de référence elle-même qui n'a pas de séparateur entre
     * deux echo, contrairement à un étudiant qui ajoute un \n (bonne pratique).
     */
    private static function normalizeOutput(string $output): string
    {
        $normalized = preg_replace('/\s+/', '', $output);
        return mb_strtolower($normalized ?? '', 'UTF-8');
    }

    /**
     * POST /api/exercices/{id}/submit
     * Exécute le code soumis par l'étudiant, le compare à la solution de
     * référence, enregistre la tentative et attribue les points si correct.
     */
    public static function submit(int $id): void
    {
        if (!AuthMiddleware::authenticate()) {
            return;
        }

        $exercice = Exercice::findById($id);

        if (!$exercice) {
            Response::error('Exercice non trouvé', 404);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data || !isset($data['code']) || trim($data['code']) === '') {
            Response::error('Code requis', 400);
            return;
        }

        $user = AuthService::getCurrentUser();
        $submittedCode = $data['code'];
        $timeSpent = isset($data['time_spent']) ? (int) $data['time_spent'] : 0;

        $submissionResult = CodeExecutionService::run($submittedCode);
        $referenceResult = CodeExecutionService::run($exercice->getSolutionCode() ?? '');

        $isCorrect = !$submissionResult['timed_out']
            && self::normalizeOutput($submissionResult['output']) === self::normalizeOutput($referenceResult['output']);

        $pdo = Database::getConnection();

        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM exercice_soumis WHERE user_id = :user_id AND exercice_id = :exercice_id"
        );
        $stmt->execute(['user_id' => $user->getId(), 'exercice_id' => $id]);
        $attemptNumber = (int) $stmt->fetchColumn() + 1;

        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM exercice_soumis
            WHERE user_id = :user_id AND exercice_id = :exercice_id AND is_correct = 1"
        );
        $stmt->execute(['user_id' => $user->getId(), 'exercice_id' => $id]);
        $alreadySolved = ((int) $stmt->fetchColumn()) > 0;

        $pointsEarned = ($isCorrect && !$alreadySolved) ? $exercice->getPoints() : 0;

        $stmt = $pdo->prepare(
            "INSERT INTO exercice_soumis
            (user_id, exercice_id, submitted_code, is_correct, execution_result, points_earned, attempt_number, time_spent)
            VALUES (:user_id, :exercice_id, :submitted_code, :is_correct, :execution_result, :points_earned, :attempt_number, :time_spent)"
        );
        $stmt->execute([
            'user_id' => $user->getId(),
            'exercice_id' => $id,
            'submitted_code' => $submittedCode,
            'is_correct' => $isCorrect ? 1 : 0,
            'execution_result' => json_encode([
                'output' => $submissionResult['output'],
                'error' => $submissionResult['error'],
                'timed_out' => $submissionResult['timed_out'],
            ]),
            'points_earned' => $pointsEarned,
            'attempt_number' => $attemptNumber,
            'time_spent' => $timeSpent,
        ]);

        if ($pointsEarned > 0) {
            $stmt = $pdo->prepare(
                "INSERT INTO points (user_id, points, reason, reference_type, reference_id)
                VALUES (:user_id, :points, :reason, 'exercice', :reference_id)"
            );
            $stmt->execute([
                'user_id' => $user->getId(),
                'points' => $pointsEarned,
                'reason' => 'Exercice réussi : ' . $exercice->getTitle(),
                'reference_id' => $id,
            ]);
        }

        if ($isCorrect) {
            ProgressionService::recalculateChapitreProgression($user->getId(), $exercice->getChapitreId());
            GamificationService::updateStreak($user->getId());
            GamificationService::checkAndAwardBadges($user->getId());
        }

        Response::success([
            'is_correct' => $isCorrect,
            'output' => $submissionResult['output'],
            'error' => $submissionResult['error'],
            'timed_out' => $submissionResult['timed_out'],
            'points_earned' => $pointsEarned,
            'attempt_number' => $attemptNumber,
            'expected_output' => $isCorrect ? null : trim($referenceResult['output']),
        ], 200);
    }
}
