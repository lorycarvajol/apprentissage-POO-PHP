<?php

/**
 * Exporte le contenu pédagogique (modules, chapitres, théories, exercices) vers
 * database/content.json.
 *
 * Pourquoi ce fichier existe : le contenu du cours vivait uniquement dans une
 * trentaine de scripts `seed_module*.php` / `enrich_module*.php`, à jouer à la
 * main dans un ordre précis et non documenté — certains décalent les
 * `order_index` des autres (seed_module_procedural_A.php décale les modules POO
 * de 1-6 vers 7-12). Résultat : la mise en ligne du 18/08/2026 s'est faite sans
 * eux, et le site public n'affichait que les six coquilles POO de schema.sql,
 * sans le tronc commun procédural et sans un seul exercice.
 *
 * Le contenu de référence est celui de la base de développement, qui est le
 * seul endroit où l'ordre des seeds a réellement été joué en entier. On
 * l'exporte donc tel quel, et database/import_content.php le rejoue à
 * l'identique n'importe où.
 *
 * Pourquoi du JSON et pas du SQL : les théories et les exercices contiennent du
 * HTML et du code PHP, donc des points-virgules. Un fichier .sql devrait être
 * découpé pour être joué depuis PHP, et tout découpage naïf sur « ; » couperait
 * au milieu d'un `<?php $x = 1;` ou d'un `&nbsp;`. Le JSON supprime le problème :
 * l'import se fait par requêtes préparées, sans jamais analyser de SQL.
 *
 * Usage : php database/export_content.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

$pdo = Database::getConnection();

echo "=== Export du contenu pédagogique ===\n\n";

// Les identifiants sont conservés : ils portent les liens entre les tables, et
// l'import repart d'un contenu vide, donc aucun risque de collision.
$contenu = [
    'exporte_le' => date('c'),
    'modules' => $pdo->query(
        "SELECT id, title, description, order_index, is_published
         FROM modules ORDER BY order_index, id"
    )->fetchAll(PDO::FETCH_ASSOC),
    'chapitres' => $pdo->query(
        "SELECT id, module_id, title, description, order_index, is_published
         FROM chapitres ORDER BY module_id, order_index, id"
    )->fetchAll(PDO::FETCH_ASSOC),
    'theories' => $pdo->query(
        "SELECT id, chapitre_id, title, content, order_index, estimated_time
         FROM theories ORDER BY chapitre_id, order_index, id"
    )->fetchAll(PDO::FETCH_ASSOC),
    'exercices' => $pdo->query(
        "SELECT id, chapitre_id, title, description, instructions, starter_code,
                solution_code, test_cases, difficulty, points, order_index
         FROM exercices ORDER BY chapitre_id, order_index, id"
    )->fetchAll(PDO::FETCH_ASSOC),
];

foreach (['modules', 'chapitres', 'theories', 'exercices'] as $table) {
    printf("  %-10s : %d\n", $table, count($contenu[$table]));
}

$destination = __DIR__ . '/content.json';

// JSON_PRETTY_PRINT et UNESCAPED_UNICODE : le fichier est versionné, il doit
// rester lisible et diffable. UNESCAPED_SLASHES évite d'échapper toutes les
// balises fermantes HTML en « <\/p> ».
$json = json_encode(
    $contenu,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
);

file_put_contents($destination, $json . "\n");

printf("\n✓ Écrit dans %s (%.0f Ko)\n", basename($destination), strlen($json) / 1024);
