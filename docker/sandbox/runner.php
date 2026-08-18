<?php

/**
 * Runner du conteneur `sandbox` : reçoit du code PHP soumis par un apprenant,
 * l'exécute, renvoie le résultat en JSON.
 *
 * Ce service n'est joignable que depuis le conteneur `backend`, sur le réseau
 * Docker `sandbox` déclaré `internal: true` — il n'a donc aucun accès sortant,
 * pas plus vers Internet que vers MySQL. Il ne reçoit aucune variable
 * d'environnement de l'application (ni JWT_SECRET, ni DB_*) : voir
 * docker-compose.yml.
 *
 * Le durcissement de l'exécution elle-même n'est PAS refait ici : il vit dans
 * App\Services\CodeExecutionService, copiée telle quelle dans l'image, pour
 * qu'il n'existe qu'une seule définition de `disable_functions`, de
 * `open_basedir` et des limites mémoire/temps — celle qui sert aussi en
 * développement local. L'isolement conteneur est une couche EN PLUS de ce
 * durcissement, pas un remplacement.
 *
 * Servi par le serveur HTTP intégré de PHP en mode routeur : ce fichier est
 * appelé pour toute URL (voir docker/sandbox.Dockerfile).
 */

require_once __DIR__ . '/CodeExecutionService.php';

use App\Services\CodeExecutionService;

header('Content-Type: application/json; charset=utf-8');

// Sonde du HEALTHCHECK Docker.
if (($_SERVER['REQUEST_URI'] ?? '/') === '/health') {
    echo json_encode(['status' => 'ok']);
    return;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Méthode non autorisée']);
    return;
}

$raw = file_get_contents('php://input');
$payload = json_decode((string) $raw, true);

if (!is_array($payload) || !isset($payload['code']) || !is_string($payload['code'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Charge utile invalide : { "code": "<?php ..." } attendu']);
    return;
}

// runLocally() et non run() : run() consulte SANDBOX_URL et rappellerait un
// sandbox si la variable était présente ici — le conteneur s'appellerait
// lui-même en boucle.
$result = CodeExecutionService::runLocally($payload['code']);

echo json_encode($result, JSON_UNESCAPED_UNICODE);
