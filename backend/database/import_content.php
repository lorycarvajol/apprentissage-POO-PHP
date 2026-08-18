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
 * À jouer ensuite : database/migrate_badges_module_order.php. Le tronc commun
 * procédural place le module MySQL au rang 12 et non 6, et le badge « Survivant
 * de PDO » deviendrait sinon inobtenable en silence.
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

echo "\n→ Jouer maintenant : php database/migrate_badges_module_order.php\n";
echo "  (le module MySQL passe au rang 12 ; sans ça « Survivant de PDO » vise le mauvais module)\n";
