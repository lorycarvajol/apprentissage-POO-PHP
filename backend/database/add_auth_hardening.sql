-- ================================================================
-- Durcissement de l'authentification
-- - Rate limiting par IP en plus du rate limiting par compte
-- - Remplace remember_tokens (tokens en clair, jamais branchés côté client)
--   par refresh_tokens (hashés, rotation, port du choix "remember me")
-- ================================================================

USE apprentissage_poo;

-- Autoriser l'enregistrement des tentatives de connexion sur un identifiant
-- inconnu, pour pouvoir limiter par IP même quand le compte n'existe pas.
ALTER TABLE login_history
MODIFY COLUMN user_id INT UNSIGNED NULL,
ADD INDEX idx_ip_status_date (ip_address, status, created_at);

DROP TABLE IF EXISTS remember_tokens;

CREATE TABLE refresh_tokens (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    token_hash CHAR(64) NOT NULL UNIQUE,
    remember TINYINT(1) NOT NULL DEFAULT 0,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_token_hash (token_hash),
    INDEX idx_expires (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
