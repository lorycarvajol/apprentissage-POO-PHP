<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Cors;
use App\Helpers\Router;
use App\Controllers\AuthController;
use App\Middleware\AuthMiddleware;
use Dotenv\Dotenv;

// Charger les variables d'environnement
$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Gérer CORS
Cors::handle();

// Définir le type de contenu JSON
header('Content-Type: application/json; charset=utf-8');

// Gestion des erreurs
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    if (!(error_reporting() & $errno)) {
        return false;
    }

    error_log("Error [$errno]: $errstr in $errfile on line $errline");

    if ($_ENV['APP_DEBUG'] === 'true') {
        http_response_code(500);
        echo json_encode([
            'error' => 'Internal Server Error',
            'message' => $errstr,
            'file' => $errfile,
            'line' => $errline
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
    }
    exit;
});

// Créer le routeur
$router = new Router();

// ================================================================
// Routes d'authentification (publiques)
// ================================================================
$router->group('api/auth', function($router) {
    $router->post('register', [AuthController::class, 'register']);
    $router->post('login', [AuthController::class, 'login']);
    $router->post('logout', [AuthController::class, 'logout']);
    $router->post('refresh', [AuthController::class, 'refresh']);
    $router->get('me', [AuthController::class, 'me']);
    $router->post('forgot-password', [AuthController::class, 'forgotPassword']);
    $router->post('reset-password', [AuthController::class, 'resetPassword']);
    $router->post('check-password-strength', [AuthController::class, 'checkPasswordStrength']);
});

// ================================================================
// Route racine - API Info
// ================================================================
$router->get('', function() {
    echo json_encode([
        'name' => 'API Plateforme d\'apprentissage POO PHP',
        'version' => '1.0.0',
        'status' => 'online',
        'endpoints' => [
            'health' => 'GET /api/health',
            'auth' => [
                'register' => 'POST /api/auth/register',
                'login' => 'POST /api/auth/login',
                'logout' => 'POST /api/auth/logout',
                'me' => 'GET /api/auth/me',
                'refresh' => 'POST /api/auth/refresh'
            ],
            'documentation' => 'Voir API_DOCUMENTATION.md'
        ]
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
});

// ================================================================
// Route de test
// ================================================================
$router->get('api/health', function() {
    echo json_encode([
        'status' => 'ok',
        'timestamp' => date('Y-m-d H:i:s'),
        'version' => '1.0.0'
    ]);
});

// ================================================================
// Routes protégées (exemples)
// ================================================================
$router->get('api/protected', function() {
    if (!AuthMiddleware::authenticate()) {
        return;
    }

    echo json_encode([
        'message' => 'Vous êtes authentifié !',
        'timestamp' => date('Y-m-d H:i:s')
    ]);
});

// ================================================================
// Dispatcher la requête
// ================================================================
try {
    $router->dispatch();
} catch (Exception $e) {
    error_log("Router exception: " . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        'error' => 'Internal Server Error',
        'message' => $_ENV['APP_DEBUG'] === 'true' ? $e->getMessage() : 'Une erreur est survenue'
    ]);
}
