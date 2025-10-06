<?php

namespace App\Controllers;

use App\Services\AuthService;
use App\Services\PasswordResetService;

class AuthController
{
    /**
     * POST /api/auth/register
     * Inscription d'un nouvel utilisateur
     */
    public static function register(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data) {
            http_response_code(400);
            echo json_encode(['error' => 'Données invalides']);
            return;
        }

        $result = AuthService::register($data);

        if (!$result['success']) {
            http_response_code(400);
            echo json_encode($result);
            return;
        }

        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Inscription réussie',
            'user' => $result['user'],
            'token' => $result['token']
        ]);
    }

    /**
     * POST /api/auth/login
     * Connexion d'un utilisateur
     */
    public static function login(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data || empty($data['identifier']) || empty($data['password'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Email/Username et mot de passe requis']);
            return;
        }

        $rememberMe = $data['remember_me'] ?? false;
        $result = AuthService::login($data['identifier'], $data['password'], $rememberMe);

        if (!$result['success']) {
            http_response_code(401);
            echo json_encode($result);
            return;
        }

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Connexion réussie',
            'user' => $result['user'],
            'token' => $result['token'],
            'remember_token' => $result['remember_token'] ?? null
        ]);
    }

    /**
     * POST /api/auth/refresh
     * Rafraîchir le token JWT
     */
    public static function refresh(): void
    {
        $token = AuthService::extractTokenFromHeader();

        if (!$token) {
            http_response_code(401);
            echo json_encode(['error' => 'Token manquant']);
            return;
        }

        $newToken = AuthService::refreshToken($token);

        if (!$newToken) {
            http_response_code(401);
            echo json_encode(['error' => 'Token invalide ou expiré']);
            return;
        }

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'token' => $newToken
        ]);
    }

    /**
     * GET /api/auth/me
     * Obtenir les informations de l'utilisateur courant
     */
    public static function me(): void
    {
        $user = AuthService::getCurrentUser();

        if (!$user) {
            http_response_code(401);
            echo json_encode(['error' => 'Non authentifié']);
            return;
        }

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'user' => $user->toArray()
        ]);
    }

    /**
     * POST /api/auth/logout
     * Déconnexion (côté client principalement)
     */
    public static function logout(): void
    {
        // La déconnexion est gérée côté client en supprimant le token
        // On peut ajouter une blacklist de tokens côté serveur si nécessaire
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Déconnexion réussie'
        ]);
    }

    /**
     * POST /api/auth/forgot-password
     * Demander un lien de réinitialisation de mot de passe
     */
    public static function forgotPassword(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data || empty($data['email'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Email requis']);
            return;
        }

        $result = PasswordResetService::requestPasswordReset($data['email']);

        http_response_code(200);
        echo json_encode($result);
    }

    /**
     * POST /api/auth/reset-password
     * Réinitialiser le mot de passe avec un token
     */
    public static function resetPassword(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data || empty($data['token']) || empty($data['password'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Token et nouveau mot de passe requis']);
            return;
        }

        $result = PasswordResetService::resetPassword($data['token'], $data['password']);

        if (!$result['success']) {
            http_response_code(400);
            echo json_encode($result);
            return;
        }

        http_response_code(200);
        echo json_encode($result);
    }

    /**
     * POST /api/auth/check-password-strength
     * Vérifier la force d'un mot de passe
     */
    public static function checkPasswordStrength(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data || empty($data['password'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Mot de passe requis']);
            return;
        }

        $strength = PasswordResetService::calculatePasswordStrength($data['password']);
        $validation = PasswordResetService::validatePassword($data['password']);

        http_response_code(200);
        echo json_encode([
            'strength' => $strength,
            'valid' => $validation['valid'],
            'message' => $validation['message']
        ]);
    }
}
