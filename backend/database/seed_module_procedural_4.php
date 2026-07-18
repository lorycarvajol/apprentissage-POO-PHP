<?php

/**
 * Crée le Module 4 ("Chaînes, dates et données"), quatrième module du tronc
 * commun PHP procédural (voir roadmap.txt, section "Extension en cours :
 * tronc commun PHP procédural"). Suppose que les Modules 1-3 ont déjà été
 * créés et occupent order_index 1 à 3.
 *
 * Note : les exercices de ce module utilisent des dates fixes (pas
 * date("now")) pour que solution_code et starter_code restent comparables
 * de façon stable, même si en pratique CodeExecutionService exécute les
 * deux à chaque soumission (donc une date dynamique serait techniquement
 * cohérente aussi, mais moins lisible pour l'énoncé de l'exercice).
 *
 * Usage : php database/seed_module_procedural_4.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$pdo = Database::getConnection();

echo "=== Création du Module 4 : Chaînes, dates et données ===\n\n";

// ================================================================
// Garde-fou : ne pas rejouer le script si le module existe déjà
// ================================================================
$check = $pdo->prepare("SELECT id FROM modules WHERE title = :title");
$check->execute(['title' => 'Chaînes, dates et données']);
if ($check->fetch()) {
    echo "Le module 'Chaînes, dates et données' existe déjà, arrêt du script.\n";
    exit(0);
}

// ================================================================
// Décalage des modules dont order_index >= 4 pour libérer order_index=4
// ================================================================
$shifted = $pdo->exec("UPDATE modules SET order_index = order_index + 1 WHERE order_index >= 4");
echo "✓ $shifted module(s) décalés d'un cran pour libérer order_index=4\n";

// ================================================================
// MODULE 4
// ================================================================
$insertModule = $pdo->prepare(
    "INSERT INTO modules (title, description, order_index, is_published)
    VALUES (:title, :description, 4, 1)"
);
$insertModule->execute([
    'title' => 'Chaînes, dates et données',
    'description' => "Quatrième module du tronc commun PHP procédural : manipuler des chaînes de caractères, valider des formats avec les expressions régulières, et travailler avec les dates.",
]);
$moduleId = (int) $pdo->lastInsertId();
echo "✓ Module créé (id=$moduleId, order_index=4)\n";

// ================================================================
// CHAPITRES
// ================================================================
$insertChapitre = $pdo->prepare(
    "INSERT INTO chapitres (module_id, title, description, order_index, is_published)
    VALUES (:module_id, :title, :description, :order_index, 1)"
);

$insertChapitre->execute([
    'module_id' => $moduleId,
    'title' => 'Fonctions de chaînes de caractères',
    'description' => 'Longueur, casse, recherche, découpage et formatage de chaînes.',
    'order_index' => 1,
]);
$chap10 = (int) $pdo->lastInsertId();

$insertChapitre->execute([
    'module_id' => $moduleId,
    'title' => 'Expressions régulières de base',
    'description' => 'Syntaxe de base des regex, preg_match et preg_replace.',
    'order_index' => 2,
]);
$chap11 = (int) $pdo->lastInsertId();

$insertChapitre->execute([
    'module_id' => $moduleId,
    'title' => 'Dates et formats',
    'description' => "date(), DateTime et le calcul de différences entre dates.",
    'order_index' => 3,
]);
$chap12 = (int) $pdo->lastInsertId();

echo "✓ 3 chapitres créés (ids: $chap10, $chap11, $chap12)\n";

// ================================================================
// Helper : bloc de code HTML échappé
// ================================================================
function codeBlock(string $code): string
{
    return "<pre><code class=\"language-php\">" . htmlspecialchars($code, ENT_QUOTES, 'UTF-8') . "</code></pre>";
}

$insertTheory = $pdo->prepare(
    "INSERT INTO theories (chapitre_id, title, content, order_index, estimated_time)
    VALUES (:chapitre_id, :title, :content, :order_index, :estimated_time)"
);

// ================================================================
// CHAPITRE 10 : Fonctions de chaînes de caractères
// ================================================================

$theory10_1 = <<<'HTML'
<h2>Longueur et casse</h2>
<ul>
  <li><code>strlen($chaine)</code> : nombre de caractères</li>
  <li><code>strtolower($chaine)</code> / <code>strtoupper($chaine)</code> : conversion en minuscules/majuscules</li>
  <li><code>ucfirst($chaine)</code> : met en majuscule la première lettre</li>
</ul>
HTML;
$theory10_1 .= "\n" . codeBlock(<<<'PHP'
<?php
$mot = "bonjour";

echo strlen($mot);      // 7
echo strtoupper($mot);  // BONJOUR
echo ucfirst($mot);     // Bonjour
PHP) . <<<'HTML'

<h2>Rechercher dans une chaîne</h2>
<p><code>strpos($chaine, $recherche)</code> retourne la position (index, à partir de 0) de la première occurrence trouvée, ou <code>false</code> si elle n'existe pas. Depuis PHP 8, <code>str_contains()</code> teste directement la présence sans se soucier de la position.</p>
HTML;
$theory10_1 .= "\n" . codeBlock(<<<'PHP'
<?php
$phrase = "Le PHP est un langage de script";

var_dump(strpos($phrase, "PHP"));         // int(3)
var_dump(str_contains($phrase, "script")); // bool(true)
var_dump(str_contains($phrase, "Java"));   // bool(false)
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap10,
    'title' => 'Longueur, casse et recherche',
    'content' => $theory10_1,
    'order_index' => 1,
    'estimated_time' => 10,
]);

$theory10_2 = <<<'HTML'
<h2>Extraire une partie d'une chaîne</h2>
<p><code>substr($chaine, $debut, $longueur)</code> extrait une sous-chaîne à partir de l'index <code>$debut</code> (0 = premier caractère), sur <code>$longueur</code> caractères (paramètre optionnel : sans lui, extrait jusqu'à la fin).</p>
HTML;
$theory10_2 .= "\n" . codeBlock(<<<'PHP'
<?php
$mot = "Programmation";

echo substr($mot, 0, 4);  // Prog
echo substr($mot, 7);     // mation
PHP) . <<<'HTML'

<h2>Découper et assembler</h2>
<p><code>explode($separateur, $chaine)</code> découpe une chaîne en tableau selon un séparateur ; <code>implode($separateur, $tableau)</code> fait l'inverse : assemble un tableau en une chaîne.</p>
HTML;
$theory10_2 .= "\n" . codeBlock(<<<'PHP'
<?php
$csv = "pomme,banane,kiwi";
$fruits = explode(",", $csv);
print_r($fruits); // Array ( [0] => pomme [1] => banane [2] => kiwi )

echo implode(" - ", $fruits); // pomme - banane - kiwi
PHP) . <<<'HTML'

<h2>Nettoyer et remplacer</h2>
<ul>
  <li><code>trim($chaine)</code> : supprime les espaces (et sauts de ligne) en début et fin de chaîne</li>
  <li><code>str_replace($cherche, $remplace, $chaine)</code> : remplace toutes les occurrences</li>
</ul>
HTML;
$theory10_2 .= "\n" . codeBlock(<<<'PHP'
<?php
$saisie = "  Bonjour  ";
echo trim($saisie); // "Bonjour" (sans espaces autour)

echo str_replace("chat", "chien", "J'aime mon chat"); // J'aime mon chien
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap10,
    'title' => 'Découper, assembler et nettoyer une chaîne',
    'content' => $theory10_2,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory10_3 = <<<'HTML'
<h2>sprintf : construire une chaîne formatée</h2>
<p><code>sprintf()</code> insère des valeurs dans un modèle de chaîne à l'aide de spécificateurs de format, sans avoir à concaténer manuellement.</p>
HTML;
$theory10_3 .= "\n" . codeBlock(<<<'PHP'
<?php
$nom = "Dupont";
$score = 8;

echo sprintf("%s a obtenu %d points", $nom, $score);
// Dupont a obtenu 8 points

// %05.2f : nombre flottant, 2 décimales, complété par des zéros sur 5 caractères
echo sprintf("%05.2f", 3.1); // 03.10
PHP) . <<<'HTML'

<h2>number_format : formater un nombre</h2>
<p><code>number_format()</code> est plus simple que <code>sprintf</code> pour un cas précis très courant : afficher un nombre avec un séparateur de milliers et un nombre de décimales fixé.</p>
HTML;
$theory10_3 .= "\n" . codeBlock(<<<'PHP'
<?php
echo number_format(1234567.891, 2); // 1,234,567.89
echo number_format(1234567.891, 2, ",", " "); // 1 234 567,89 (séparateurs personnalisés)
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap10,
    'title' => 'Formatage avec sprintf et number_format',
    'content' => $theory10_3,
    'order_index' => 3,
    'estimated_time' => 12,
]);

// ================================================================
// CHAPITRE 11 : Expressions régulières de base
// ================================================================

$theory11_1 = <<<'HTML'
<p>Une expression régulière (regex) décrit un <strong>motif</strong> (pattern) que l'on recherche dans une chaîne. En PHP, un motif est délimité par des <code>/</code> : <code>/motif/</code>.</p>

<h2>Quelques éléments de syntaxe de base</h2>
<ul>
  <li><code>^</code> : début de chaîne, <code>$</code> : fin de chaîne</li>
  <li><code>\d</code> : un chiffre, <code>\w</code> : une lettre/chiffre/underscore, <code>\s</code> : un espace</li>
  <li><code>+</code> : une ou plusieurs fois, <code>*</code> : zéro ou plusieurs fois, <code>{n}</code> : exactement n fois</li>
  <li><code>[abc]</code> : une classe de caractères (a, b ou c), <code>[a-z]</code> : un intervalle</li>
</ul>
HTML;
$theory11_1 .= "\n" . codeBlock(<<<'PHP'
<?php
// \d{5} : exactement 5 chiffres, du début (^) à la fin ($)
$motif = '/^\d{5}$/';

var_dump(preg_match($motif, "75001")); // int(1) : correspond
var_dump(preg_match($motif, "ABC12")); // int(0) : ne correspond pas
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap11,
    'title' => 'Syntaxe de base des expressions régulières',
    'content' => $theory11_1,
    'order_index' => 1,
    'estimated_time' => 15,
]);

$theory11_2 = <<<'HTML'
<h2>preg_match : tester ou extraire</h2>
<p><code>preg_match($motif, $chaine)</code> retourne <code>1</code> si le motif est trouvé, <code>0</code> sinon. En lui passant un troisième argument par référence, on récupère aussi la correspondance trouvée (et les groupes capturés entre parenthèses).</p>
HTML;
$theory11_2 .= "\n" . codeBlock(<<<'PHP'
<?php
$email = "contact@exemple.com";

if (preg_match('/^([\w.]+)@([\w.]+)$/', $email, $matches)) {
    echo "Utilisateur : " . $matches[1] . "\n"; // contact
    echo "Domaine : " . $matches[2] . "\n";     // exemple.com
}
PHP) . <<<'HTML'

<p>Ici, les parenthèses <code>(...)</code> créent des <strong>groupes de capture</strong> : <code>$matches[0]</code> contient toute la correspondance, <code>$matches[1]</code> le premier groupe, <code>$matches[2]</code> le second.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => $chap11,
    'title' => 'preg_match : tester et extraire',
    'content' => $theory11_2,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory11_3 = <<<'HTML'
<h2>preg_replace : remplacer selon un motif</h2>
<p><code>preg_replace($motif, $remplacement, $chaine)</code> remplace toutes les portions de la chaîne qui correspondent au motif — plus puissant que <code>str_replace()</code>, car le motif peut décrire une famille de textes plutôt qu'une chaîne fixe.</p>
HTML;
$theory11_3 .= "\n" . codeBlock(<<<'PHP'
<?php
$texte = "Bonjour     à     tous";

// \s+ : une ou plusieurs espaces consécutives, remplacées par une seule
echo preg_replace('/\s+/', ' ', $texte);
// Bonjour à tous
PHP) . <<<'HTML'

<h2>Réutiliser un groupe capturé dans le remplacement</h2>
<p>Dans le remplacement, <code>$1</code>, <code>$2</code>... font référence aux groupes capturés par le motif.</p>
HTML;
$theory11_3 .= "\n" . codeBlock(<<<'PHP'
<?php
$date = "18/07/2026";

// Transforme JJ/MM/AAAA en AAAA-MM-JJ
$resultat = preg_replace('/(\d{2})\/(\d{2})\/(\d{4})/', '$3-$2-$1', $date);
echo $resultat; // 2026-07-18
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap11,
    'title' => 'preg_replace : remplacer selon un motif',
    'content' => $theory11_3,
    'order_index' => 3,
    'estimated_time' => 12,
]);

// ================================================================
// CHAPITRE 12 : Dates et formats
// ================================================================

$theory12_1 = <<<'HTML'
<h2>date() : formater la date courante</h2>
<p><code>date($format)</code> retourne la date/heure actuelle du serveur, mise en forme selon les lettres du format fourni.</p>
<ul>
  <li><code>Y</code> : année sur 4 chiffres, <code>m</code> : mois sur 2 chiffres, <code>d</code> : jour sur 2 chiffres</li>
  <li><code>H</code> : heures (24h), <code>i</code> : minutes, <code>s</code> : secondes</li>
  <li><code>l</code> : nom complet du jour (en anglais par défaut)</li>
</ul>
HTML;
$theory12_1 .= "\n" . codeBlock(<<<'PHP'
<?php
// Avec un horodatage (timestamp) précis, pour un résultat reproductible :
$horodatage = mktime(14, 30, 0, 7, 18, 2026); // 18 juillet 2026, 14h30

echo date("Y-m-d", $horodatage);    // 2026-07-18
echo date("d/m/Y H:i", $horodatage); // 18/07/2026 14:30
PHP) . <<<'HTML'

<p>Sans deuxième argument, <code>date($format)</code> utilise l'horodatage courant (<code>time()</code>) — pratique en usage réel, mais son résultat change donc à chaque exécution.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => $chap12,
    'title' => 'date() et les formats courants',
    'content' => $theory12_1,
    'order_index' => 1,
    'estimated_time' => 10,
]);

$theory12_2 = <<<'HTML'
<h2>La classe DateTime</h2>
<p><code>DateTime</code> représente une date/heure sous forme d'objet, plus riche à manipuler qu'un simple horodatage. On peut la créer à partir d'une chaîne au format standard, ou d'un format précis avec <code>createFromFormat()</code>.</p>
HTML;
$theory12_2 .= "\n" . codeBlock(<<<'PHP'
<?php
$date = new DateTime("2026-07-18");
echo $date->format("d/m/Y"); // 18/07/2026

// Format personnalisé en entrée
$date2 = DateTime::createFromFormat("d/m/Y", "18/07/2026");
echo $date2->format("Y-m-d"); // 2026-07-18
PHP) . <<<'HTML'

<h2>Modifier une date</h2>
<p><code>modify()</code> permet d'ajouter ou retirer une durée en langage naturel (en anglais).</p>
HTML;
$theory12_2 .= "\n" . codeBlock(<<<'PHP'
<?php
$date = new DateTime("2026-07-18");
$date->modify("+10 days");
echo $date->format("Y-m-d"); // 2026-07-28
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap12,
    'title' => 'La classe DateTime',
    'content' => $theory12_2,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory12_3 = <<<'HTML'
<h2>Calculer une différence entre deux dates</h2>
<p><code>DateTime::diff()</code> compare deux objets <code>DateTime</code> et retourne un objet <code>DateInterval</code> décrivant l'écart (années, mois, jours...).</p>
HTML;
$theory12_3 .= "\n" . codeBlock(<<<'PHP'
<?php
$naissance = new DateTime("2000-03-15");
$aujourdhui = new DateTime("2026-07-18");

$ecart = $naissance->diff($aujourdhui);

echo $ecart->y . " ans\n";  // 26 ans
echo $ecart->days . " jours au total\n"; // nombre total de jours écoulés
PHP) . <<<'HTML'

<p><code>$ecart->y</code>/<code>->m</code>/<code>->d</code> donnent la différence décomposée (années, mois, jours restants), tandis que <code>$ecart->days</code> donne le nombre total de jours entre les deux dates, sans décomposition.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => $chap12,
    'title' => 'Différence entre deux dates',
    'content' => $theory12_3,
    'order_index' => 3,
    'estimated_time' => 12,
]);

echo "✓ 9 théories créées (3 par chapitre)\n";

// ================================================================
// EXERCICES
// ================================================================
$insertExercice = $pdo->prepare(
    "INSERT INTO exercices (chapitre_id, title, description, instructions, starter_code, solution_code, difficulty, points, order_index)
    VALUES (:chapitre_id, :title, :description, :instructions, :starter_code, :solution_code, :difficulty, :points, :order_index)"
);

// --- Chapitre 10 ---
$insertExercice->execute([
    'chapitre_id' => $chap10,
    'title' => "Nettoyer et présenter un nom",
    'description' => "Utilisez trim, strtolower et ucfirst pour normaliser une chaîne saisie par un utilisateur.",
    'instructions' => "À partir de \$saisie = \"  dUPONT  \", nettoyez les espaces avec trim(), passez le résultat en minuscules avec strtolower(), mettez la première lettre en majuscule avec ucfirst(), puis affichez le résultat final.",
    'starter_code' => <<<'PHP'
<?php

$saisie = "  dUPONT  ";

// TODO: nettoyer et normaliser $saisie, afficher le résultat
PHP,
    'solution_code' => <<<'PHP'
<?php

$saisie = "  dUPONT  ";

$nettoye = trim($saisie);
$minuscule = strtolower($nettoye);
$resultat = ucfirst($minuscule);

echo $resultat;
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => $chap10,
    'title' => "Formater un prix avec sprintf",
    'description' => "Utilisez sprintf pour afficher un prix avec exactement 2 décimales.",
    'instructions' => "Avec \$prix = 9.5, utilisez sprintf pour afficher \"Prix : 9.50€\" (2 décimales garanties, même quand le nombre en a moins).",
    'starter_code' => <<<'PHP'
<?php

$prix = 9.5;

// TODO: afficher "Prix : 9.50€" avec sprintf
PHP,
    'solution_code' => <<<'PHP'
<?php

$prix = 9.5;

echo sprintf("Prix : %.2f€", $prix);
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 2,
]);

// --- Chapitre 11 ---
$insertExercice->execute([
    'chapitre_id' => $chap11,
    'title' => "Valider un code postal avec preg_match",
    'description' => "Écrivez une regex qui valide qu'une chaîne contient exactement 5 chiffres.",
    'instructions' => "Utilisez preg_match avec le motif '/^\\d{5}\$/' pour tester \"75001\" puis \"1234\" (var_dump du résultat de chaque test, une ligne par test).",
    'starter_code' => <<<'PHP'
<?php

// TODO: var_dump(preg_match(...)) pour "75001"
// TODO: var_dump(preg_match(...)) pour "1234"
PHP,
    'solution_code' => <<<'PHP'
<?php

var_dump(preg_match('/^\d{5}$/', "75001"));
var_dump(preg_match('/^\d{5}$/', "1234"));
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => $chap11,
    'title' => "Normaliser les espaces avec preg_replace",
    'description' => "Utilisez preg_replace pour remplacer plusieurs espaces consécutifs par un seul.",
    'instructions' => "À partir de \$texte = \"Bonjour     à      tous\", utilisez preg_replace avec le motif '/\\s+/' pour remplacer toute suite d'espaces par un seul espace, puis affichez le résultat.",
    'starter_code' => <<<'PHP'
<?php

$texte = "Bonjour     à      tous";

// TODO: preg_replace pour normaliser les espaces, afficher le résultat
PHP,
    'solution_code' => <<<'PHP'
<?php

$texte = "Bonjour     à      tous";

echo preg_replace('/\s+/', ' ', $texte);
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 2,
]);

// --- Chapitre 12 ---
$insertExercice->execute([
    'chapitre_id' => $chap12,
    'title' => "Formater une date fixe",
    'description' => "Utilisez DateTime pour reformater une date.",
    'instructions' => "Créez un objet DateTime à partir de la chaîne \"2026-07-18\", puis affichez-le au format \"d/m/Y\" (soit 18/07/2026).",
    'starter_code' => <<<'PHP'
<?php

// TODO: créer un DateTime à partir de "2026-07-18"
// TODO: afficher au format d/m/Y
PHP,
    'solution_code' => <<<'PHP'
<?php

$date = new DateTime("2026-07-18");
echo $date->format("d/m/Y");
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => $chap12,
    'title' => "Calculer un écart entre deux dates",
    'description' => "Utilisez DateTime::diff pour calculer un nombre d'années entre deux dates fixes.",
    'instructions' => "Créez deux DateTime : \$naissance (\"2000-03-15\") et \$reference (\"2026-07-18\"). Calculez la différence avec diff() et affichez le nombre d'années complètes (propriété ->y).",
    'starter_code' => <<<'PHP'
<?php

$naissance = new DateTime("2000-03-15");
$reference = new DateTime("2026-07-18");

// TODO: calculer la différence avec diff() et afficher le nombre d'années
PHP,
    'solution_code' => <<<'PHP'
<?php

$naissance = new DateTime("2000-03-15");
$reference = new DateTime("2026-07-18");

$ecart = $naissance->diff($reference);
echo $ecart->y;
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 2,
]);

echo "✓ 6 exercices créés (2 par chapitre)\n";

echo "\n=== Module 4 créé avec succès (module_id=$moduleId) ===\n";
