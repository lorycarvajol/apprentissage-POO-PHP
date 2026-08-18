-- Initialisation de ce projet sur l'instance MySQL mutualisée du VPS.
--
-- ⚠️ La base `apprentissage_poo` et son utilisateur dédié EXISTENT DÉJÀ sur le
-- VPS — contrairement à apprentissage-JS, il n'y a en principe rien à créer
-- ici. Ce fichier sert donc à deux choses :
--   1. vérifier l'existant avant le premier déploiement (voir DEPLOIEMENT.md
--      § 1) ;
--   2. rejouer la création à l'identique après une réinstallation du VPS.
--
-- Tout est en `IF NOT EXISTS` : le rejouer sur l'existant ne casse rien, et ne
-- change PAS le mot de passe de l'utilisateur déjà en place (CREATE USER IF NOT
-- EXISTS ne touche pas à un compte existant). Pour réinitialiser réellement le
-- mot de passe, utiliser ALTER USER explicitement.
--
--   docker exec -i <conteneur-mysql> mysql -uroot -p \
--       < docker/mysql/init-apprentissage-poo.sql
--
-- Il ne crée que la base et l'utilisateur : le schéma (tables + badges) est
-- appliqué ensuite automatiquement par database/migrate.php, lancé au
-- démarrage du conteneur backend.
--
-- Le principe est « instance partagée, permissions cloisonnées » :
-- apprentissage-POO-PHP et apprentissage-JS cohabitent sur le même serveur
-- MySQL, mais chacun avec son utilisateur, sans aucun droit sur la base de
-- l'autre.

CREATE DATABASE IF NOT EXISTS apprentissage_poo
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- REMPLACER le mot de passe ci-dessous avant exécution, et reporter la même
-- valeur dans DB_PASS du fichier .env.docker. Si l'utilisateur existe déjà sur
-- le VPS, c'est SON mot de passe qu'il faut reporter dans .env.docker — cette
-- ligne, elle, n'aura aucun effet.
CREATE USER IF NOT EXISTS 'apprentissage_poo'@'%'
    IDENTIFIED BY 'REMPLACER_PAR_UN_MOT_DE_PASSE_FORT';

-- Droits volontairement limités au strict nécessaire, sur cette base
-- uniquement. CREATE/ALTER/INDEX/REFERENCES sont indispensables parce que
-- migrate.php applique le schéma au démarrage, et que
-- database/migrate_dedupe_badges.php pose une contrainte d'unicité par
-- ALTER TABLE. DROP n'est PAS accordé : le schéma n'en a pas besoin, et son
-- absence empêche une injection SQL qui passerait les défenses applicatives de
-- supprimer quoi que ce soit.
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, INDEX, REFERENCES
    ON apprentissage_poo.*
    TO 'apprentissage_poo'@'%';

FLUSH PRIVILEGES;

-- Vérification rapide des droits accordés :
--   SHOW GRANTS FOR 'apprentissage_poo'@'%';
