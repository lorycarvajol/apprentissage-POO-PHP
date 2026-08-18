<?php

/**
 * Installe le contenu pédagogique de database/content.json (modules, chapitres,
 * théories, exercices).
 *
 * C'est le pendant de database/export_content.php, et le remplaçant de la
 * trentaine de scripts `seed_module*.php` / `enrich_module*.php` : ceux-là
 * devaient être joués à la main dans un ordre précis et non documenté, plusieurs
 * décalent les `order_index` des autres, et tous utilisent `$dotenv->load()`,
 * ce qui les fait échouer dans le conteneur backend où il n'existe pas de
 * fichier .env. Ils restent dans le dépôt comme historique de rédaction du
 * cours ; pour installer le contenu, c'est ce script qui fait foi.
 *
 * ATTENTION — ce script REMPLACE le contenu existant. Les quatre tables sont
 * vidées avant l'import, et `chapitres` est référencée par `progression`,
 * `theorie_lue` et `exercice_soumis` en ON DELETE CASCADE : la progression des
 * apprenants sur les chapitres actuels serait donc effacée avec eux. Le script
 * compte ces lignes et refuse d'agir s'il en trouve, à moins de --force.
 *
 * Usage :
 *   php database/import_content.php            installe (refuse si progression)
 *   php database/import_content.php --force    installe malgré la progression
 *
 * Le réalignement des badges sur les nouveaux rangs de modules est enchaîné
 * automatiquement en fin d'import : le tronc commun procédural place le module
 * MySQL au rang 12 et non 6, et « Survivant de PDO » deviendrait sinon
 * inobtenable en silence. Rien d'autre n'est à lancer après ce script.
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/content_installer.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

$force = in_array('--force', $argv ?? [], true);

$contenu = chargerContenu(__DIR__ . '/content.json');

if ($contenu === null) {
    fwrite(STDERR, "✗ database/content.json introuvable, illisible ou incomplet.\n");
    fwrite(STDERR, "  Le régénérer depuis une base à jour : php database/export_content.php\n");
    exit(1);
}

$pdo = Database::getConnection();

echo "=== Installation du contenu pédagogique ===\n\n";
printf("Fichier exporté le %s\n", $contenu['exporte_le'] ?? 'date inconnue');
foreach (['modules', 'chapitres', 'theories', 'exercices'] as $table) {
    printf("  %-10s : %d à installer\n", $table, count($contenu[$table]));
}
echo "\n";

// --- Garde-fou : progression existante -------------------------------------
$progression = compterProgression($pdo);

if ($progression > 0 && !$force) {
    fwrite(STDERR, "✗ $progression ligne(s) de progression d'apprenants référencent le contenu actuel.\n");
    fwrite(STDERR, "  Les remplacer effacerait cette progression (ON DELETE CASCADE).\n");
    fwrite(STDERR, "  Relancer avec --force si c'est bien l'intention.\n");
    exit(1);
}

if ($progression > 0) {
    printf("⚠ --force : %d ligne(s) de progression vont être effacées avec le contenu.\n\n", $progression);
}

try {
    $inseres = installerContenu($pdo, $contenu);
} catch (Throwable $e) {
    fwrite(STDERR, "\n✗ Import annulé, base inchangée : " . $e->getMessage() . "\n");
    exit(1);
}

foreach ($inseres as $table => $n) {
    printf("  %-10s : %d ligne(s) installée(s)\n", $table, $n);
}

// --- Contrôle --------------------------------------------------------------
echo "\n=== Contenu installé ===\n";
$q = $pdo->query("
    SELECT m.order_index, m.title,
      (SELECT COUNT(*) FROM chapitres c WHERE c.module_id = m.id) ch,
      (SELECT COUNT(*) FROM theories t JOIN chapitres c ON c.id = t.chapitre_id WHERE c.module_id = m.id) th,
      (SELECT COUNT(*) FROM exercices e JOIN chapitres c ON c.id = e.chapitre_id WHERE c.module_id = m.id) ex
    FROM modules m ORDER BY m.order_index
");

printf("  %-4s %-38s %5s %5s %5s\n", 'rang', 'module', 'chap', 'théo', 'exos');
foreach ($q as $r) {
    printf("  %-4s %-38s %5s %5s %5s\n", $r['order_index'], mb_substr($r['title'], 0, 38), $r['ch'], $r['th'], $r['ex']);
}

// Enchaîné ici, et pas laissé à une consigne affichée en fin de sortie :
// installer le contenu DÉPLACE les modules, donc casse mécaniquement les badges
// qui visent un rang. Le premier import en production l'a démontré — la consigne
// n'a pas été suivie, et « Survivant de PDO » a continué de viser le rang 6,
// c'est-à-dire « Pont vers la POO », sans que rien ne le signale.
// Réorganiser le contenu et réaligner les badges sont une seule opération.
echo "\n=== Alignement des badges ===\n";

$changements = alignerBadgesSurContenu($pdo);

if ($changements === []) {
    echo "  Tous les badges concernés étaient déjà alignés.\n";
} else {
    foreach ($changements as $c) {
        printf("  ✓ « %s » : %s → %s\n", $c['badge'], $c['avant'], $c['apres']);
    }
}

$q = $pdo->query(
    "SELECT name, condition_value FROM badges WHERE condition_type = 'complete_module' ORDER BY id"
);

foreach ($q as $badge) {
    $rang = json_decode((string) $badge['condition_value'], true)['module_order'] ?? null;

    if ($rang === null) {
        continue;
    }

    $stmt = $pdo->prepare('SELECT title FROM modules WHERE order_index = :rang ORDER BY id ASC LIMIT 1');
    $stmt->execute(['rang' => $rang]);
    $titre = $stmt->fetchColumn();

    printf("    %-20s rang %-3s → %s\n", $badge['name'], $rang, $titre !== false ? $titre : 'AUCUN MODULE À CE RANG');
}
