# Plateforme d'Apprentissage PHP / MySQL

Plateforme d'apprentissage interactive pour enseigner PHP, du procédural jusqu'à la Programmation
Orientée Objet avec MySQL. Cours structurés, exercices corrigés automatiquement, suivi de
progression et gamification.

**Projet jumeau** : [`apprentissage-JS`](https://js.lorycarvajol.dev) — même architecture, même
système de trophées, contenu JavaScript.

---

## État du projet

| Domaine | État |
|---|---|
| Contenu pédagogique | Tronc commun procédural (6 modules) + 6 modules POO, chapitres, théories et exercices rédigés |
| Authentification | ✅ JWT court + refresh token httpOnly rotatif, vérification d'e-mail, limitation de débit, verrouillage de compte |
| Progression | ✅ théories lues, exercices soumis, avancement par chapitre et par module |
| Gamification | ✅ **implémentée** — 26 badges, points, séries quotidiennes, 5 grades (Manant → Roi), salle des trophées |
| Panneau d'administration | ✅ CRUD complet Modules / Chapitres / Théories (avec aperçu) / Exercices |
| Exécution du code soumis | ✅ bac à sable serveur — sous-processus durci en dev, conteneur isolé en production |
| Déploiement | ✅ fichiers Docker prêts (`DEPLOIEMENT.md`) — mise en ligne sur `php.lorycarvajol.dev` à faire |
| Tests automatisés | ❌ aucun — PHPUnit est installé mais sans suite ; pas de runner front (voir « Tests ») |

---

## 🛠 Stack technique

**Backend** — PHP 8.2+, MySQL 8, architecture MVC écrite à la main (pas de framework : routeur
maison dans `src/Helpers/Router.php`), `firebase/php-jwt`, `vlucas/phpdotenv`, PHPMailer.

**Frontend** — React 19, Vite, React Router 7, Axios, TanStack Query (état serveur) + React
Context (auth et thème), Monaco Editor, Chart.js, React Hook Form. Styles en CSS simple.

---

## 🚀 Démarrer en développement

```powershell
powershell -ExecutionPolicy Bypass -File scripts/start-dev.ps1
```

**Utiliser ce script plutôt que de lancer les services à la main.** Il existe à cause de deux
pièges propres à cette machine :

- le `php` du PATH système est un PHP 7.4, incompatible (le projet exige ≥ 8.2) — le script
  épingle explicitement `C:\wamp64\bin\php\php8.2.26\php.exe` ;
- le service Windows `wampmysqld64` n'est pas toujours démarré, et le lancer demande des droits
  administrateur que le script n'a pas — il bascule alors sur un `mysqld.exe` lancé à la main.

Il vérifie chaque port (3306 MySQL, 8000 backend, 5173-5190 Vite) avant de démarrer quoi que ce
soit : le relancer est sans risque.

> **Symptôme à connaître** : si `/api/auth/login` renvoie un 401 « Identifiants incorrects » avec
> des identifiants pourtant valides, vérifier d'abord que MySQL tourne (`netstat -ano | grep 3306`)
> avant de chercher un bug d'authentification. `User::findByEmail` attrape les `PDOException` en
> interne et renvoie `null`, ce que `AuthService::login` ne distingue pas de « compte inexistant ».

### Installation initiale

```bash
# Backend
cd backend
/c/wamp64/bin/php/php8.2.26/php.exe composer.phar install
cp .env.example .env          # puis renseigner DB_*, JWT_SECRET, MAIL_*
/c/wamp64/bin/php/php8.2.26/php.exe database/migrate.php

# Frontend
cd frontend
npm install
```

Le frontend est servi sur `http://localhost:5180` (port fixé dans `vite.config.js`), le backend
sur `http://localhost:8000`.

---

## 📁 Structure du projet

```
apprentissage-POO-PHP/
├── backend/
│   ├── src/
│   │   ├── Config/       # Database, Cors, JwtConfig
│   │   ├── Controllers/  # Auth, Module, Chapitre, Theorie, Exercice, Dashboard, Gamification
│   │   ├── Models/       # User, Module, Chapitre, Theorie, Exercice (style Active Record)
│   │   ├── Services/     # Auth, RefreshToken, RateLimit, EmailVerification, PasswordReset,
│   │   │                 # Mailer, CodeExecution, Progression, Gamification
│   │   ├── Middleware/   # AuthMiddleware
│   │   └── Helpers/      # Router, Response
│   ├── public/index.php  # Point d'entrée — toutes les routes y sont enregistrées
│   └── database/         # schema.sql, migrate.php, migrations et seeds de contenu
│
├── frontend/src/
│   ├── components/       # common, layout, auth, admin, content
│   ├── contexts/         # AuthContext, ThemeContext
│   ├── pages/            # Login, Dashboard, Modules, Chapitre, Admin, TrophyRoom, pages légales…
│   ├── services/         # api.js (axios), contentService, adminService, gamificationService
│   └── styles/           # CSS
│
├── docker/               # Images et configuration de production (backend, web, sandbox)
├── docker-compose.yml    # Stack de déploiement
└── DEPLOIEMENT.md        # Procédure de mise en ligne
```

---

## 🔐 Authentification

Ce n'est **pas** un simple JWT en `localStorage` :

- **Access token** : durée de vie courte (`JWT_EXPIRATION`, 900 s par défaut), renvoyé dans le
  corps JSON et gardé **en mémoire** côté frontend.
- **Refresh token** : aléatoire, dont seul le hachage SHA-256 est stocké côté serveur, déposé en
  **cookie httpOnly** et **tourné à chaque usage** (l'ancien est invalidé). Sa durée dépend du
  « se souvenir de moi » (1 jour ou 30 jours).
- **Connexion** : limitation de débit par IP, puis verrouillage de compte après échecs répétés,
  puis contrôle de `is_active` et `email_verified` avant d'émettre le moindre token.
- **Inscription** : le compte est créé non vérifié ; aucun token n'est émis tant que le lien de
  vérification n'a pas été utilisé.
- `AuthContext` appelle silencieusement `POST /api/auth/refresh` au montage pour restaurer la
  session depuis le cookie, sans reconnexion.

---

## 🎮 Gamification

26 badges répartis en cinq catégories — progression, séries, accomplissement, spécial, grades —
avec un système de rangs à cinq paliers fondé sur les points cumulés : **Manant → Écuyer →
Chevalier → Baron → Roi**. Les badges sont attribués par `GamificationService::checkAndAwardBadges()`
après chaque action, et présentés dans la **salle des trophées** (`/trophies`).

Deux règles à connaître avant de toucher au seed des badges (`backend/database/schema.sql`) :

- **`badges.name` est `UNIQUE` et le seed est en `INSERT IGNORE`.** C'est ce qui rend le seed
  rejouable — `migrate.php` est joué à chaque démarrage du conteneur backend en production. Sans
  cette contrainte, la collection entière est réinsérée à chaque redémarrage : constaté sur le
  projet jumeau, 95 badges en base après cinq déploiements. Ne pas remettre un `INSERT` nu.
- **Les conditions portant sur un module utilisent `module_order`, pas `module_id`.** Le seed est
  joué avant qu'aucun module n'existe : y écrire un identifiant auto-incrémenté revient à parier
  sur l'ordre de création du contenu. `module_order` désigne le rang affiché du module, stable.

Deux scripts corrigent une base déjà en service (voir `DEPLOIEMENT.md` § 3 bis) :
`database/migrate_dedupe_badges.php` et `database/migrate_badges_module_order.php`.

---

## 🧪 Exécution du code des apprenants

Le code soumis à un exercice s'exécute **côté serveur** — c'est la différence de risque majeure
avec le projet jumeau JavaScript, où il tourne dans le navigateur. Deux barrières :

1. **Durcissement PHP** (`CodeExecutionService`, appliqué en dev comme en prod) : sous-processus
   `proc_open` avec `disable_functions` (exec, système de fichiers, réseau, `eval`, `include`…),
   `open_basedir` restreint à un dossier temporaire jetable, `allow_url_fopen=0`,
   `memory_limit=32M`, et un timeout de 5 s appliqué par une boucle qui tue le processus.
2. **Isolement conteneur** (production uniquement) : un conteneur `sandbox` dédié, sur un réseau
   Docker `internal` — donc sans aucun accès sortant, ni Internet ni MySQL —, sans secret dans son
   environnement, en lecture seule, utilisateur non-root, avec quotas CPU / mémoire / PID.

La bascule se fait par la variable `SANDBOX_URL` : renseignée, le backend délègue ; absente, il
exécute localement (mode développement sous WAMP). Détails et procédure de vérification dans
`DEPLOIEMENT.md` § « Le sandbox ».

---

## 🚢 Déploiement

Tout est décrit dans **[`DEPLOIEMENT.md`](DEPLOIEMENT.md)** : trois conteneurs (`web` nginx,
`backend` php-fpm, `sandbox`), derrière le Traefik du VPS mutualisé, sur l'instance MySQL
partagée.

```bash
cp .env.docker.example .env.docker    # puis remplir
docker compose --env-file .env.docker up -d --build
```

---

## 🧪 Tests

**Il n'y a aujourd'hui aucun test automatisé.** PHPUnit est installé côté backend mais
`backend/tests/` ne contient que `api-tests.http`, une collection de requêtes à jouer à la main.
Côté frontend, aucun runner n'est configuré (`npm test` n'existe pas) ; `FRONTEND_TESTING_GUIDE.md`
décrit une approche envisagée, non mise en œuvre. Pas de CI non plus.

---

## 🎯 Chantiers restants

1. **Mettre le site en ligne** sur `php.lorycarvajol.dev` — les fichiers de déploiement sont
   prêts, la base et l'utilisateur MySQL existent déjà sur le VPS.
2. **Supprimer les deux dépendances CDN du frontend** (Monaco via `cdn.jsdelivr.net`, polices via
   Google Fonts) pour repasser la CSP en `'self'` strict, comme cela a été fait sur le projet
   jumeau. Voir `DEPLOIEMENT.md` § « La CSP ».
3. **Écrire les tests** — au minimum une suite PHPUnit sur les services d'authentification et de
   gamification, où la logique métier se concentre.
4. **Mettre en cache** la progression et le contenu statique (Redis), et découper le bundle
   frontend.

---

## 📝 Licence

Ce projet est développé dans un cadre éducatif.
