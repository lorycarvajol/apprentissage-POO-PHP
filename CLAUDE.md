# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is a learning platform for teaching Object-Oriented Programming (OOP) in PHP with MySQL. The project consists of:
- A **backend API** built with PHP 8.2+ using a hand-rolled MVC architecture (no framework — custom `Router` in `backend/src/Helpers/Router.php`)
- A **frontend** built with React 19 + Vite
- A **MySQL database** for storing course content, user progress, and gamification data

The platform provides interactive learning with:
- Structured course modules covering OOP fundamentals through advanced database integration
- In-browser code submission with server-side sandboxed execution and feedback
- Progress tracking and gamification (badges, points, streaks, a 5-tier rank system)
- A full admin panel for managing all course content (no separate CMS)

Course content is largely complete: all 6 modules / 18 chapters exist with real theory and exercise content (70 theories, 51 exercises as of the last count) — this is not a scaffold/demo, it's a working platform with real learner-facing content.

## Starting the dev environment

Use `scripts/start-dev.ps1` (PowerShell) instead of starting services manually:

```powershell
powershell -ExecutionPolicy Bypass -File scripts/start-dev.ps1
```

It exists because of two recurring gotchas on this machine:
- The system `php` in PATH is 7.4 (incompatible — this project requires PHP ≥ 8.2). The script pins the binary to `C:\wamp64\bin\php\php8.2.26\php.exe` explicitly.
- The `wampmysqld64` Windows service is not always running, and starting it needs admin rights the script doesn't have — it falls back to launching `mysqld.exe` manually (`C:\wamp64\bin\mysql\mysql9.1.0\bin\mysqld.exe`) with output logged to `backend/mysql-manual.log`.

It checks each port (3306 MySQL, 8000 backend, 5173–5190 Vite) before starting anything, so it's safe to re-run.

**Symptom to know**: if `/api/auth/login` returns a generic 401 "Identifiants incorrects" even for correct credentials, check whether MySQL is actually running (`netstat -ano | grep 3306`) before assuming it's a credentials/logic bug — `User::findByEmail`/`findByUsername` catch `PDOException` internally and return `null` on a DB outage, which `AuthService::login` can't distinguish from "no such account."

## Project Structure

### Backend (`/backend`)
```
/src
  /Config        - Database.php, Cors.php, JwtConfig.php (no top-level /config dir — everything lives here)
  /Controllers   - Auth, Module, Chapitre, Theorie, Exercice, Dashboard, Gamification
  /Models        - User, Module, Chapitre, Theorie, Exercice (Active Record style)
  /Services      - Auth, RefreshToken, RateLimit, EmailVerification, PasswordReset,
                    Mailer, CodeExecution, Progression, Gamification
                    (progression/points/badges/streaks are handled as raw SQL inside
                    their services — there are no dedicated Progression/Badge/Point/
                    Streak model classes)
  /Middleware    - AuthMiddleware.php
  /Helpers       - Router.php (custom routing), Response.php
/public
  index.php      - Application entry point; all routes are registered here directly
  .htaccess      - Apache configuration
/database
  schema.sql             - full schema + seed data (modules/badges)
  add_auth_hardening.sql - adds refresh_tokens, login_history; drops the older remember_tokens
  add_password_reset.sql - adds reset/verification columns to users
  migrate.php             - custom migration runner (no framework, no numbered migration files)
  seed_module*.php, enrich_module*.php - per-module content seeding/enrichment scripts
/tests
  api-tests.http   - manual HTTP-client request collection (NOT automated tests — see Testing below)
```

### Frontend (`/frontend`)
```
/src
  /components
    /common      - PasswordInput, ProtectedRoute, ThemeToggle
    /layout      - Header, Footer, MainLayout
    /auth        - AdminRoute
    /admin       - ModuleManager, ChapitreManager, TheorieManager, ExerciceManager
                   (full CRUD UI for all course content, tabbed under AdminPage)
    /content     - SidebarNavigation, ModuleList, ChapitreCard, ExerciceSolver, PhpCheatSheet
  /contexts      - AuthContext, ThemeContext (React Context, not react-query, for this state)
  /pages         - Login/Register/ForgotPassword/ResetPassword/VerifyEmail, Dashboard,
                   Modules/ModuleDetail/Chapitre, Admin, Preview, Account, TrophyRoom,
                   legal pages (CGU, Mentions Légales, Politique de Confidentialité)
  /services      - api.js (axios instance), contentService.js, adminService.js, gamificationService.js
  /styles        - plain .css files (Content.css, Admin.css, Auth.css, Layout.css, Preview.css, ...)
                   `sass` is listed in package.json but unused — there are no .scss files
  /utils         - phpErrorTranslator.js
```
There is no `hooks/` directory currently.

## Course Content Structure

The curriculum is organized into 6 modules with 18 chapters covering:

1. **Module 1 (Ch. 1-3)**: OOP Fundamentals - Classes, objects, constructors, destructors
2. **Module 2 (Ch. 4-6)**: Encapsulation - Visibility, getters/setters, static members
3. **Module 3 (Ch. 7-9)**: Inheritance - Simple inheritance, method overriding, abstract classes
4. **Module 4 (Ch. 10-11)**: Polymorphism & Interfaces - Interfaces, polymorphism concepts
5. **Module 5 (Ch. 12-14)**: Advanced Concepts - Traits, namespaces, exceptions
6. **Module 6 (Ch. 15-18)**: OOP with MySQL - PDO, object-relational mapping, relationships

Each chapter contains theory sections (HTML content, edited via `/admin` → Théories, see `docs/IMAGES-GUIDE.md` for the image sizing/positioning classes) and practical exercises with automated validation.

## Database Schema

Core tables:
- `users` - accounts, auth hardening columns (`failed_login_attempts`, `locked_until`, `email_verified`, `email_verification_token`, `reset_token`, `reset_token_expires_at`)
- `modules`, `chapitres` (chapters) - Course structure
- `theories`, `exercices` - Learning content
- `progression`, `theorie_lue`, `exercice_soumis` - Progress tracking
- `badges`, `user_badges`, `points`, `streaks` - Gamification (includes a 5-tier grade/rank system: Manant → Écuyer → Chevalier → Baron → Roi, based on cumulative points)
- `refresh_tokens` - hashed refresh tokens (SHA-256), rotated on every use, `remember` flag controls TTL (1 day vs 30 days). Replaces an older `remember_tokens` table that was dropped.
- `login_history` - login attempt audit trail (ip, user_agent, status, failure_reason) backing `RateLimitService`
- `quiz`, `questions` - schema reserved for a future feature, not currently wired to any Controller/Service/frontend code

Relationships:
- One Module → Many Chapters
- One Chapter → Many Theories/Exercises
- One User → Many Progressions/Badges/Points/RefreshTokens

## Development Commands

### Backend Setup
```bash
composer install

# PHPUnit is a dependency but there is currently no test suite to run (see Testing below)
./vendor/bin/phpunit

# Start PHP development server (must be PHP >= 8.2 — see "Starting the dev environment" above)
php -S localhost:8000 -t public/
```

### Frontend Setup
```bash
npm install
npm run dev          # Vite dev server, port from vite.config.js (falls back if taken)
npm run build         # production build
```
There is currently no frontend test runner configured (`npm test` is not defined).

## Key Technical Patterns

### Backend Architecture
- **Hand-rolled MVC**: no framework. `Router.php` maps routes registered in `public/index.php` to Controllers; Controllers call Services; Services own the SQL (via `Database::getConnection()`, PDO with prepared statements).
- **Active Record–style Models**: only for `User`, `Module`, `Chapitre`, `Theorie`, `Exercice` — progression/gamification data is queried directly from Services, not through model classes.
- **Service Layer**: `AuthService`, `RefreshTokenService`, `RateLimitService`, `EmailVerificationService`, `PasswordResetService`, `MailerService`, `CodeExecutionService`, `ProgressionService`, `GamificationService`.

### Authentication
JWT access token + httpOnly-cookie refresh token, not a bare localStorage JWT:
- **Access token**: short-lived (`JWT_EXPIRATION`, default 900s), returned in the JSON body, held in memory on the frontend (not localStorage).
- **Refresh token**: random 32-byte token; only its SHA-256 hash is stored server-side (`refresh_tokens` table); set as an **httpOnly cookie**; rotated on every use (`RefreshTokenService::rotate()` issues a new one and invalidates the old); TTL depends on "remember me" (1 day vs 30 days).
- **Login gating**: IP-based rate limiting first (`RateLimitService::isIpLocked`), then per-account lockout after repeated failures, then requires `is_active` and `email_verified` before issuing tokens.
- **Registration**: account created unverified; no tokens issued until the email verification link is used (`EmailVerificationService` + `MailerService`, Mailtrap sandbox in dev).
- `AuthContext.jsx` silently calls `POST /api/auth/refresh` on mount to bootstrap a session from the httpOnly cookie without requiring re-login.

### Code Execution (exercise submission)
**Not Docker.** `CodeExecutionService.php` runs submitted code as a native PHP CLI subprocess via `proc_open()`:
- Executes `$_ENV['PHP_CLI_PATH']` against a temp script in a per-submission scratch dir (`sys_get_temp_dir()`), deleted after execution.
- Hardened via CLI-passed php.ini flags: `memory_limit=32M`, `max_execution_time=5`, `open_basedir` restricted to the scratch dir, `allow_url_fopen=0`, `expose_php=0`, and a long `disable_functions` list (`exec`, `shell_exec`, `system`, `proc_open`, file I/O, `curl`, sockets, `eval`, `include`/`require`, etc.).
- A manual polling loop enforces a 5-second wall-clock timeout, force-terminating the process if exceeded.

### API Endpoints Convention
```
POST   /api/auth/register           - Registration (unverified until email confirmed)
POST   /api/auth/login              - Login (access token + refresh cookie)
POST   /api/auth/refresh            - Rotate refresh token, issue new access token
POST   /api/auth/logout             - Revoke refresh token
GET    /api/modules                 - List all modules
GET    /api/modules/{id}/chapitres  - Get chapters for a module
GET    /api/chapitres/{id}/content  - Chapter + theories + exercises
POST   /api/exercices/{id}/submit   - Submit exercise solution (sandboxed execution)
GET    /api/dashboard/stats         - User dashboard statistics
GET    /api/gamification/summary    - Badges, points, streak
```
Admin-only CRUD (`POST`/`PUT`/`DELETE` on `/api/modules`, `/api/chapitres`, `/api/theories`, gated by `AuthMiddleware::requireAdmin()`) backs the `/admin` panel.

### Frontend Patterns
- **Component Structure**: Functional components with hooks
- **State Management**: `@tanstack/react-query` for server state; React Context (`AuthContext`, `ThemeContext`) for auth/theme — not react-query for those
- **Authentication**: access token in memory, refresh token in an httpOnly cookie (see above) — axios interceptor in `services/api.js` attaches the access token and retries once through `/auth/refresh` on 401
- **Code Editor**: Monaco Editor (`@monaco-editor/react`) — used both in the exercise solver and the admin theory HTML editor
- **Admin panel**: `/admin` (gated by `AdminRoute`, requires `role === 'admin'`) has full CRUD tabs for Modules, Chapitres, Théories (with a live preview window, see `frontend/src/pages/PreviewPage.jsx`), and Exercices

## Security Considerations

- All passwords hashed with `password_hash()` (bcrypt)
- SQL injection prevention via PDO prepared statements
- CORS configuration for API access control (`CORS_ORIGIN` env var)
- Short-lived JWT access tokens + rotated, hashed, httpOnly-cookie refresh tokens (see Authentication above)
- IP-based and per-account rate limiting on login, with account lockout after repeated failures
- Email verification required before first login
- Input validation on both client and server
- Exercise code execution sandboxed via `proc_open` with disabled functions, restricted `open_basedir`, memory/time limits — **not Docker**

## Dependencies

### Backend (composer.json)
- `firebase/php-jwt` ^6.10 - JWT authentication
- `vlucas/phpdotenv` ^5.6 - Environment variables
- `phpmailer/phpmailer` ^7.1 - Transactional email (verification, password reset)
- `phpunit/phpunit` ^10.5 (dev) - Testing framework (installed, not yet used — see Testing)

### Frontend (package.json)
- `react` / `react-dom` ^19.1 - UI
- `react-router-dom` ^7.9 - Routing
- `axios` ^1.12 - HTTP client
- `@tanstack/react-query` ^5.90 - Server state management
- `react-chartjs-2` + `chart.js` - Data visualization
- `react-hook-form` ^7.64 - Form handling
- `@monaco-editor/react` ^4.7 - Code editor
- `sass` ^1.93 - present but unused (no `.scss` files; styles are plain CSS)

## Testing

Testing is currently aspirational, not implemented:
- **Backend**: `phpunit/phpunit` is installed but `backend/tests/` only contains `api-tests.http` (a manual HTTP-client request collection) — there is no PHPUnit test suite or `phpunit.xml` yet.
- **Frontend**: no test runner is configured (no Jest/Vitest/RTL in `package.json`, no `.test.jsx` files, `npm test` is not defined). `FRONTEND_TESTING_GUIDE.md` at the repo root documents an intended approach, but it isn't wired up yet.
- No CI: no `.github/workflows/`.

## Performance Optimization

Not yet implemented — noted here as intended future direction, not current state:
- Redis/Memcached for caching progression data and static content
- Lazy loading for React components
- Code splitting for optimal bundle size
- SQL query optimization with proper indexing
- Rate limiting on API endpoints beyond the auth-specific limiting already in place (`RateLimitService` currently only guards login)
