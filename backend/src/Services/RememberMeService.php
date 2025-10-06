<?php

namespace App\Services;

use App\Config\Database;
use App\Models\User;
use PDO;

class RememberMeService
{
    private const TOKEN_EXPIRY_DAYS = 30;

    /**
     * Créer un token "Remember Me"
     */
    public static function createToken(int $userId): string
    {
        $token = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', strtotime('+' . self::TOKEN_EXPIRY_DAYS . ' days'));

        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare(
                "INSERT INTO remember_tokens (user_id, token, expires_at)
                VALUES (:user_id, :token, :expires_at)"
            );

            $stmt->execute([
                'user_id' => $userId,
                'token' => $token,
                'expires_at' => $expiresAt
            ]);

            return $token;

        } catch (\PDOException $e) {
            error_log("Error creating remember token: " . $e->getMessage());
            return '';
        }
    }

    /**
     * Vérifier et récupérer l'utilisateur depuis un token
     */
    public static function getUserFromToken(string $token): ?User
    {
        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare(
                "SELECT user_id FROM remember_tokens
                WHERE token = :token
                AND expires_at > NOW()"
            );

            $stmt->execute(['token' => $token]);
            $result = $stmt->fetch();

            if (!$result) {
                return null;
            }

            return User::findById($result['user_id']);

        } catch (\PDOException $e) {
            error_log("Error getting user from remember token: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Supprimer un token
     */
    public static function deleteToken(string $token): void
    {
        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare("DELETE FROM remember_tokens WHERE token = :token");
            $stmt->execute(['token' => $token]);

        } catch (\PDOException $e) {
            error_log("Error deleting remember token: " . $e->getMessage());
        }
    }

    /**
     * Supprimer tous les tokens d'un utilisateur
     */
    public static function deleteAllUserTokens(int $userId): void
    {
        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare("DELETE FROM remember_tokens WHERE user_id = :user_id");
            $stmt->execute(['user_id' => $userId]);

        } catch (\PDOException $e) {
            error_log("Error deleting user tokens: " . $e->getMessage());
        }
    }

    /**
     * Nettoyer les tokens expirés
     */
    public static function cleanExpiredTokens(): void
    {
        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare("DELETE FROM remember_tokens WHERE expires_at < NOW()");
            $stmt->execute();

        } catch (\PDOException $e) {
            error_log("Error cleaning expired tokens: " . $e->getMessage());
        }
    }
}
