<?php

namespace App\Controllers;

use App\Services\AuthService;
use App\Services\PasswordResetService;
use App\Helpers\Response;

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
            Response::error('Données invalides', 400);
            return;
        }

        $result = AuthService::register($data);

        if (!$result['success']) {
            Response::json($result, 400);
            return;
        }

        Response::success([
            'message' => 'Inscription réussie',
            'user' => $result['user'],
            'token' => $result['token']
        ], 201);
    }

    /**
     * POST /api/auth/login
     * Connexion d'un utilisateur
     */
    public static function login(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data || empty($data['identifier']) || empty($data['password'])) {
            Response::error('Email/Username et mot de passe requis', 400);
            return;
        }

        $rememberMe = $data['remember_me'] ?? false;
        $result = AuthService::login($data['identifier'], $data['password'], $rememberMe);

        if (!$result['success']) {
            Response::json($result, 401);
            return;
        }

        Response::success([
            'message' => 'Connexion réussie',
            'user' => $result['user'],
            'token' => $result['token'],
            'remember_token' => $result['remember_token'] ?? null
        ], 200);
    }

    /**
     * POST /api/auth/refresh
     * Rafraîchir le token JWT
     */
    public static function refresh(): void
    {
        $token = AuthService::extractTokenFromHeader();

        if (!$token) {
            Response::error('Token manquant', 401);
            return;
        }

        $newToken = AuthService::refreshToken($token);

        if (!$newToken) {
            Response::error('Token invalide ou expiré', 401);
            return;
        }

        Response::success(['token' => $newToken], 200);
    }

    /**
     * GET /api/auth/me
     * Obtenir les informations de l'utilisateur courant
     */
    public static function me(): void
    {
        $user = AuthService::getCurrentUser();

        if (!$user) {
            Response::error('Non authentifié', 401);
            return;
        }

        Response::success(['user' => $user->toArray()], 200);
    }

    /**
     * POST /api/auth/logout
     * Déconnexion (côté client principalement)
     */
    public static function logout(): void
    {
        // La déconnexion est gérée côté client en supprimant le token
        // On peut ajouter une blacklist de tokens côté serveur si nécessaire
        Response::success(['message' => 'Déconnexion réussie'], 200);
    }

    /**
     * POST /api/auth/forgot-password
     * Demander un lien de réinitialisation de mot de passe
     */
    public static function forgotPassword(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data || empty($data['email'])) {
            Response::error('Email requis', 400);
            return;
        }

        $result = PasswordResetService::requestPasswordReset($data['email']);

        Response::json($result, 200);
    }

    /**
     * POST /api/auth/reset-password
     * Réinitialiser le mot de passe avec un token
     */
    public static function resetPassword(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data || empty($data['token']) || empty($data['password'])) {
            Response::error('Token et nouveau mot de passe requis', 400);
            return;
        }

        $result = PasswordResetService::resetPassword($data['token'], $data['password']);

        if (!$result['success']) {
            Response::json($result, 400);
            return;
        }

        Response::json($result, 200);
    }

    /**
     * POST /api/auth/check-password-strength
     * Vérifier la force d'un mot de passe
     */
    public static function checkPasswordStrength(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data || empty($data['password'])) {
            Response::error('Mot de passe requis', 400);
            return;
        }

        $strength = PasswordResetService::calculatePasswordStrength($data['password']);
        $validation = PasswordResetService::validatePassword($data['password']);

        Response::json([
            'strength' => $strength,
            'valid' => $validation['valid'],
            'message' => $validation['message']
        ], 200);
    }
}
