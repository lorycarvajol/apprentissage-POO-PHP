-- ================================================================
-- Base de données : apprentissage_poo
-- Description : Schéma complet pour la plateforme d'apprentissage PHP
-- ================================================================

-- Création de la base de données
CREATE DATABASE IF NOT EXISTS apprentissage_poo
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE apprentissage_poo;

-- ================================================================
-- Table : users
-- Description : Gestion des utilisateurs
-- ================================================================
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    role ENUM('student', 'admin') DEFAULT 'student',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login_at TIMESTAMP NULL,
    INDEX idx_email (email),
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- Table : modules
-- Description : Modules de formation (6 modules)
-- ================================================================
CREATE TABLE modules (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    order_index INT NOT NULL,
    is_published BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    -- Même logique que pour badges.name : c'est le titre qui identifie un
    -- module, et c'est lui qui rend le seed plus bas rejouable. migrate.php est
    -- joué à chaque démarrage du conteneur backend ; sans cette contrainte,
    -- l'INSERT IGNORE n'a rien à ignorer et les six modules sont réinsérés à
    -- chaque fois. order_index ne peut pas jouer ce rôle : les seeds du tronc
    -- commun procédural le décalent (voir seed_module_procedural_A.php).
    UNIQUE KEY uq_modules_title (title),
    INDEX idx_order (order_index)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- Table : chapitres
-- Description : Chapitres de chaque module
-- ================================================================
CREATE TABLE chapitres (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    module_id INT UNSIGNED NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    order_index INT NOT NULL,
    is_published BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE CASCADE,
    INDEX idx_module (module_id),
    INDEX idx_order (order_index)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- Table : theories
-- Description : Contenu théorique de chaque chapitre
-- ================================================================
CREATE TABLE theories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    chapitre_id INT UNSIGNED NOT NULL,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    order_index INT NOT NULL,
    estimated_time INT DEFAULT 10 COMMENT 'Temps estimé en minutes',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (chapitre_id) REFERENCES chapitres(id) ON DELETE CASCADE,
    INDEX idx_chapitre (chapitre_id),
    INDEX idx_order (order_index)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- Table : exercices
-- Description : Exercices pratiques pour chaque chapitre
-- ================================================================
CREATE TABLE exercices (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    chapitre_id INT UNSIGNED NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    instructions TEXT,
    starter_code TEXT COMMENT 'Code de départ fourni',
    solution_code TEXT COMMENT 'Solution de référence',
    test_cases JSON COMMENT 'Tests unitaires pour validation',
    difficulty ENUM('easy', 'medium', 'hard') DEFAULT 'medium',
    points INT DEFAULT 10 COMMENT 'Points attribués à la réussite',
    order_index INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (chapitre_id) REFERENCES chapitres(id) ON DELETE CASCADE,
    INDEX idx_chapitre (chapitre_id),
    INDEX idx_difficulty (difficulty),
    INDEX idx_order (order_index)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- Table : progression
-- Description : Suivi de la progression globale par utilisateur et chapitre
-- ================================================================
CREATE TABLE progression (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    chapitre_id INT UNSIGNED NOT NULL,
    total_theories INT DEFAULT 0,
    theories_completed INT DEFAULT 0,
    total_exercices INT DEFAULT 0,
    exercices_completed INT DEFAULT 0,
    completion_percentage DECIMAL(5,2) DEFAULT 0.00,
    time_spent INT DEFAULT 0 COMMENT 'Temps passé en secondes',
    started_at TIMESTAMP NULL,
    completed_at TIMESTAMP NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (chapitre_id) REFERENCES chapitres(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_chapitre (user_id, chapitre_id),
    INDEX idx_user (user_id),
    INDEX idx_chapitre (chapitre_id),
    INDEX idx_completion (completion_percentage)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- Table : theorie_lue
-- Description : Suivi des théories lues par utilisateur
-- ================================================================
CREATE TABLE theorie_lue (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    theorie_id INT UNSIGNED NOT NULL,
    time_spent INT DEFAULT 0 COMMENT 'Temps passé en secondes',
    completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (theorie_id) REFERENCES theories(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_theorie (user_id, theorie_id),
    INDEX idx_user (user_id),
    INDEX idx_theorie (theorie_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- Table : exercice_soumis
-- Description : Historique des soumissions d'exercices
-- ================================================================
CREATE TABLE exercice_soumis (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    exercice_id INT UNSIGNED NOT NULL,
    submitted_code TEXT NOT NULL,
    is_correct BOOLEAN DEFAULT FALSE,
    execution_result JSON COMMENT 'Résultat de l\'exécution et tests',
    points_earned INT DEFAULT 0,
    attempt_number INT DEFAULT 1,
    time_spent INT DEFAULT 0 COMMENT 'Temps passé en secondes',
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (exercice_id) REFERENCES exercices(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_exercice (exercice_id),
    INDEX idx_correct (is_correct),
    INDEX idx_submitted (submitted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- Table : badges
-- Description : Badges disponibles dans le système
-- ================================================================
CREATE TABLE badges (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    icon VARCHAR(100) COMMENT 'URL ou nom du fichier icône',
    category ENUM('progression', 'streak', 'achievement', 'special', 'grade') DEFAULT 'achievement',
    condition_type VARCHAR(50) COMMENT 'Type de condition (ex: complete_module, streak_days)',
    condition_value JSON COMMENT 'Valeur de la condition',
    points_reward INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    -- Le nom identifie le badge : c'est lui qui rend le seed rejouable.
    -- Sans cette contrainte, l'INSERT plus bas ne lève jamais « Duplicate
    -- entry », migrate.php n'a donc rien à ignorer et réinsère la collection
    -- entière à chaque exécution — et docker/backend-entrypoint.sh le joue à
    -- chaque démarrage du conteneur backend. Constaté en production sur le
    -- projet jumeau apprentissage-JS le 17/08/2026 : 95 badges en base après
    -- cinq déploiements, titres obtenus en double, et une salle des trophées
    -- annonçant « 7 / 95 » au lieu de « 7 / 19 ».
    UNIQUE KEY uq_badges_name (name),
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- Table : user_badges
-- Description : Badges obtenus par les utilisateurs
-- ================================================================
CREATE TABLE user_badges (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    badge_id INT UNSIGNED NOT NULL,
    earned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (badge_id) REFERENCES badges(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_badge (user_id, badge_id),
    INDEX idx_user (user_id),
    INDEX idx_badge (badge_id),
    INDEX idx_earned (earned_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- Table : points
-- Description : Historique des points gagnés
-- ================================================================
CREATE TABLE points (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    points INT NOT NULL,
    reason VARCHAR(200) NOT NULL,
    reference_type VARCHAR(50) COMMENT 'Type de référence (exercice, badge, etc.)',
    reference_id INT UNSIGNED COMMENT 'ID de la référence',
    earned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_earned (earned_at),
    INDEX idx_reference (reference_type, reference_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- Table : streaks
-- Description : Suivi des séries quotidiennes d'activité
-- ================================================================
CREATE TABLE streaks (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    current_streak INT DEFAULT 0,
    longest_streak INT DEFAULT 0,
    last_activity_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_streak (user_id),
    INDEX idx_current_streak (current_streak),
    INDEX idx_longest_streak (longest_streak)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- Table : quiz (optionnel pour extension future)
-- Description : Quiz d'évaluation
-- ================================================================
CREATE TABLE quiz (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    chapitre_id INT UNSIGNED NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    time_limit INT COMMENT 'Temps limite en minutes',
    passing_score INT DEFAULT 70 COMMENT 'Score minimum pour réussir',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (chapitre_id) REFERENCES chapitres(id) ON DELETE CASCADE,
    INDEX idx_chapitre (chapitre_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- Table : questions (optionnel pour extension future)
-- Description : Questions des quiz
-- ================================================================
CREATE TABLE questions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    quiz_id INT UNSIGNED NOT NULL,
    question_text TEXT NOT NULL,
    question_type ENUM('mcq', 'multiple', 'code', 'true_false') DEFAULT 'mcq',
    options JSON COMMENT 'Options de réponse',
    correct_answer JSON COMMENT 'Réponse(s) correcte(s)',
    explanation TEXT COMMENT 'Explication de la réponse',
    points INT DEFAULT 1,
    order_index INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (quiz_id) REFERENCES quiz(id) ON DELETE CASCADE,
    INDEX idx_quiz (quiz_id),
    INDEX idx_order (order_index)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- Insertion des données initiales
-- ================================================================

-- Insertion des modules de formation
INSERT IGNORE INTO modules (title, description, order_index) VALUES
('Fondamentaux de la POO', 'Introduction aux concepts de base de la programmation orientée objet', 1),
('Encapsulation', 'Maîtriser l\'encapsulation et la visibilité en PHP', 2),
('Héritage', 'Comprendre et utiliser l\'héritage en POO', 3),
('Polymorphisme et Interfaces', 'Polymorphisme et interfaces en PHP', 4),
('Concepts avancés essentiels', 'Traits, namespaces et gestion des exceptions', 5),
('POO et Base de données MySQL', 'Intégration de la POO avec MySQL', 6);

-- Insertion de quelques badges par défaut
--
-- INSERT IGNORE, et non INSERT : migrate.php est rejoué à chaque démarrage du
-- conteneur backend (docker/backend-entrypoint.sh). Combiné à la contrainte
-- d'unicité sur `name` déclarée plus haut, c'est ce qui rend ce seed réellement
-- idempotent plutôt que seulement réputé tel. Ne pas remettre un INSERT nu ici.
--
-- Les conditions portant sur un module utilisent `module_order` — le rang
-- affiché du module (« Module 1 ») — et non son id technique : ce seed est joué
-- avant qu'aucun module n'existe, y écrire un auto-incrément revient à parier
-- sur l'ordre de création du contenu. Voir GamificationService::isConditionMet().
INSERT IGNORE INTO badges (name, description, icon, category, condition_type, condition_value, points_reward) VALUES
('Premier Pas', 'Complétez votre premier chapitre', 'first-step.png', 'progression', 'complete_chapter', '{"count": 1}', 50),
('Débutant', 'Complétez le Module 1', 'beginner.png', 'progression', 'complete_module', '{"module_order": 1}', 100),
('Marathonien', 'Série de 7 jours consécutifs', 'streak-7.png', 'streak', 'streak_days', '{"days": 7}', 150),
('Perfectionniste', 'Réussissez 10 exercices du premier coup', 'perfectionist.png', 'achievement', 'first_try_success', '{"count": 10}', 200),
('Expert POO', 'Complétez tous les modules', 'expert.png', 'progression', 'complete_all_modules', '{}', 500),
('Sur la lancée', 'Complétez 5 chapitres', 'streak-5-chapters.png', 'progression', 'complete_chapter', '{"count": 5}', 75),
('Encyclopédiste', 'Complétez 10 chapitres', 'encyclopedist.png', 'progression', 'complete_chapter', '{"count": 10}', 150),
('Assidu', 'Série de 3 jours consécutifs', 'streak-3.png', 'streak', 'streak_days', '{"days": 3}', 50),
('Increvable', 'Série de 30 jours consécutifs', 'streak-30.png', 'streak', 'streak_days', '{"days": 30}', 300),
('Tireur d''élite', 'Réussissez 25 exercices du premier coup', 'sharpshooter.png', 'achievement', 'first_try_success', '{"count": 25}', 300),
('Mille Points', 'Cumulez 1000 points', 'thousand-points.png', 'achievement', 'points_total', '{"count": 1000}', 100),
('Oiseau de nuit', 'Lisez une théorie ou réussissez un exercice entre minuit et 5h du matin', 'night-owl.png', 'special', 'time_of_day', '{"start_hour": 0, "end_hour": 5}', 50),
('Lève-tôt', 'Lisez une théorie ou réussissez un exercice entre 5h et 7h du matin', 'early-bird.png', 'special', 'time_of_day', '{"start_hour": 5, "end_hour": 7}', 50),
('Manant', 'Un manant est un paysan libre du royaume, taillable et corvéable à merci. Vous venez de faire vos premiers pas dans la hiérarchie (100 points cumulés).', 'grade-manant.png', 'grade', 'points_total', '{"count": 100}', 25),
('Écuyer', 'Vous servez désormais un chevalier et apprenez le métier des armes... ou du code (400 points cumulés).', 'grade-ecuyer.png', 'grade', 'points_total', '{"count": 400}', 50),
('Chevalier', 'Adoubé ! Vous portez fièrement les couleurs du royaume POO (1000 points cumulés).', 'grade-chevalier.png', 'grade', 'points_total', '{"count": 1000}', 100),
('Baron', 'Un fief vous est confié : la noblesse du code vous reconnaît comme l''un des siens (2000 points cumulés).', 'grade-baron.png', 'grade', 'points_total', '{"count": 2000}', 200),
('Roi', 'Vous régnez sans partage sur le royaume de la Programmation Orientée Objet. Longue vie au Roi ! (3200 points cumulés)', 'grade-roi.png', 'grade', 'points_total', '{"count": 3200}', 400),
-- Rang 6 = « POO et Base de données MySQL » DANS CE FICHIER, qui ne sème que
-- les six modules POO. Sur une base au contenu complet, ce n'est plus vrai :
-- database/seed_module_procedural_A.php décale les modules POO vers les rangs
-- 7-12 pour insérer le tronc commun procédural devant. Contrairement aux autres
-- badges, celui-ci ne désigne pas un rang mais un contenu précis — c'est
-- database/migrate_badges_module_order.php qui relit le bon rang depuis la base,
-- par le titre du module. À jouer après tout seed qui réorganise le curriculum.
('Survivant de PDO', 'Vous avez traversé les requêtes SQL, les jointures et les PDOException sans perdre la raison. Chapeau bas.', 'pdo-survivor.png', 'achievement', 'complete_module', '{"module_order": 6}', 150),
('Tenace', 'Cinq échecs, six tentatives, une victoire. La persévérance a fini par payer.', 'stubborn.png', 'special', 'late_success', '{"min_attempt": 6}', 75),

-- Les six titres qui suivent sont repris du projet jumeau apprentissage-JS, où
-- ils ont été ajoutés pour combler les trous de la progression : entre « Premier
-- Pas » (1 chapitre) et « Sur la lancée » (5), entre « Perfectionniste »
-- (10 sans-faute) et le premier palier atteignable, et entre « Marathonien »
-- (7 jours) et « Increvable » (30). Ils sont volontairement génériques : rien
-- dans leur libellé n'est propre à PHP ou à JavaScript.
--
-- Chaque condition ci-dessous est de l'un des types que
-- GamificationService::isConditionMet() sait évaluer. Un badge dont la condition
-- n'est pas gérée ne serait jamais décerné, sans que rien ne le signale.
('Le Novice', 'Complétez 3 chapitres', 'novice.png', 'progression', 'complete_chapter', '{"count": 3}', 50),
('Main sûre', 'Réussissez 3 exercices du premier coup', 'steady-hand.png', 'achievement', 'first_try_success', '{"count": 3}', 50),
('Compagnon', 'Complétez le Module 2', 'companion.png', 'progression', 'complete_module', '{"module_order": 2}', 50),
('Bourse garnie', 'Cumulez 500 points', 'purse.png', 'achievement', 'points_total', '{"count": 500}', 75),
('Copiste', 'Complétez 15 chapitres', 'copyist.png', 'progression', 'complete_chapter', '{"count": 15}', 100),
('Veilleur', 'Série de 14 jours consécutifs', 'watchman.png', 'streak', 'streak_days', '{"days": 14}', 200);
