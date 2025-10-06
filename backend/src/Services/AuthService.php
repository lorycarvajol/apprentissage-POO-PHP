<?php

namespace App\Services;

use App\Config\JwtConfig;
use App\Models\User;
use Exception;

class AuthService
{
    /**
     * Inscrire un nouvel utilisateur
     */
    public static function register(array $data): array
    {
        // Validation des données
        $errors = self::validateRegistration($data);
        if (!empty($errors)) {
            return [
                'success' => false,
                'errors' => $errors
            ];
        }

        // Vérifier si l'email existe déjà
        if (User::findByEmail($data['email'])) {
            return [
                'success' => false,
                'errors' => ['email' => 'Cet email est déjà utilisé']
            ];
        }

        // Vérifier si le username existe déjà
        if (User::findByUsername($data['username'])) {
            return [
                'success' => false,
                'errors' => ['username' => 'Ce nom d\'utilisateur est déjà pris']
            ];
        }

        // Créer l'utilisateur
        $user = new User();
        $user->setUsername($data['username'])
            ->setEmail($data['email'])
            ->setPassword(password_hash($data['password'], PASSWORD_BCRYPT))
            ->setFirstName($data['first_name'] ?? null)
            ->setLastName($data['last_name'] ?? null);

        if (!$user->create()) {
            return [
                'success' => false,
                'errors' => ['general' => 'Erreur lors de la création du compte']
            ];
        }

        // Générer le token JWT
        $token = self::generateToken($user);

        return [
            'success' => true,
            'user' => $user->toArray(),
            'token' => $token
        ];
    }

    /**
     * Connecter un utilisateur
     */
    public static function login(string $identifier, string $password, bool $rememberMe = false): array
    {
        // Chercher l'utilisateur par email ou username
        $user = User::findByEmail($identifier);
        if (!$user) {
            $user = User::findByUsername($identifier);
        }

        // Vérifier si l'utilisateur existe
        if (!$user) {
            return [
                'success' => false,
                'error' => 'Identifiants incorrects'
            ];
        }

        // Vérifier si le compte est bloqué
        if (RateLimitService::isLocked($user->getId())) {
            RateLimitService::logLoginAttempt($user->getId(), 'failed', 'Account locked');
            return [
                'success' => false,
                'error' => 'Votre compte est temporairement bloqué suite à trop de tentatives. Veuillez réessayer dans 15 minutes.'
            ];
        }

        // Vérifier le mot de passe
        if (!password_verify($password, $user->getPassword())) {
            // Enregistrer la tentative échouée
            $limitResult = RateLimitService::recordFailedAttempt($user->getId());
            RateLimitService::logLoginAttempt($user->getId(), 'failed', 'Invalid password');

            if ($limitResult['locked']) {
                return [
                    'success' => false,
                    'error' => 'Trop de tentatives de connexion. Votre compte est bloqué pour ' . $limitResult['lockout_minutes'] . ' minutes.'
                ];
            }

            return [
                'success' => false,
                'error' => 'Identifiants incorrects',
                'remaining_attempts' => $limitResult['remaining'] ?? null
            ];
        }

        // Vérifier si le compte est actif
        if (!$user->isActive()) {
            RateLimitService::logLoginAttempt($user->getId(), 'failed', 'Account inactive');
            return [
                'success' => false,
                'error' => 'Votre compte est désactivé'
            ];
        }

        // Connexion réussie - réinitialiser les tentatives
        RateLimitService::resetAttempts($user->getId());
        RateLimitService::logLoginAttempt($user->getId(), 'success');

        // Mettre à jour la dernière connexion
        $user->updateLastLogin();

        // Générer le token JWT
        $token = self::generateToken($user);

        // Générer un token "remember me" si demandé
        $rememberToken = null;
        if ($rememberMe) {
            $rememberToken = RememberMeService::createToken($user->getId());
        }

        return [
            'success' => true,
            'user' => $user->toArray(),
            'token' => $token,
            'remember_token' => $rememberToken
        ];
    }

    /**
     * Générer un token JWT pour un utilisateur
     */
    private static function generateToken(User $user): string
    {
        $payload = [
            'user_id' => $user->getId(),
            'username' => $user->getUsername(),
            'email' => $user->getEmail(),
            'role' => $user->getRole()
        ];

        return JwtConfig::encode($payload);
    }

    /**
     * Vérifier un token JWT
     */
    public static function verifyToken(string $token): ?array
    {
        try {
            $decoded = JwtConfig::decode($token);
            return (array)$decoded->data;
        } catch (Exception $e) {
            error_log("Token verification failed: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Extraire le token du header Authorization
     */
    public static function extractTokenFromHeader(): ?string
    {
        $headers = getallheaders();

        if (!isset($headers['Authorization'])) {
            return null;
        }

        $authHeader = $headers['Authorization'];

        // Format: "Bearer <token>"
        if (preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Obtenir l'utilisateur courant depuis le token
     */
    public static function getCurrentUser(): ?User
    {
        $token = self::extractTokenFromHeader();

        if (!$token) {
            return null;
        }

        $payload = self::verifyToken($token);

        if (!$payload || !isset($payload['user_id'])) {
            return null;
        }

        return User::findById($payload['user_id']);
    }

    /**
     * Valider les données d'inscription
     */
    private static function validateRegistration(array $data): array
    {
        $errors = [];

        // Username
        if (empty($data['username'])) {
            $errors['username'] = 'Le nom d\'utilisateur est requis';
        } elseif (strlen($data['username']) < 3) {
            $errors['username'] = 'Le nom d\'utilisateur doit contenir au moins 3 caractères';
        } elseif (strlen($data['username']) > 50) {
            $errors['username'] = 'Le nom d\'utilisateur ne peut pas dépasser 50 caractères';
        }

        // Email
        if (empty($data['email'])) {
            $errors['email'] = 'L\'email est requis';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'L\'email n\'est pas valide';
        }

        // Password - Utiliser la validation forte
        if (empty($data['password'])) {
            $errors['password'] = 'Le mot de passe est requis';
        } else {
            $passwordValidation = PasswordResetService::validatePassword($data['password']);
            if (!$passwordValidation['valid']) {
                $errors['password'] = $passwordValidation['message'];
            }
        }

        // Password confirmation
        if (isset($data['password_confirmation']) && $data['password'] !== $data['password_confirmation']) {
            $errors['password_confirmation'] = 'Les mots de passe ne correspondent pas';
        }

        return $errors;
    }

    /**
     * Rafraîchir le token
     */
    public static function refreshToken(string $token): ?string
    {
        $payload = self::verifyToken($token);

        if (!$payload) {
            return null;
        }

        $user = User::findById($payload['user_id']);

        if (!$user || !$user->isActive()) {
            return null;
        }

        return self::generateToken($user);
    }
}
