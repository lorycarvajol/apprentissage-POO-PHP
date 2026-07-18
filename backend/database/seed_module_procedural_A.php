<?php

/**
 * Crée le Module A ("Bases du langage PHP"), premier module du nouveau tronc
 * commun PHP procédural qui doit précéder les modules POO existants (voir
 * roadmap.txt, section "Extension planifiée : tronc commun PHP procédural").
 *
 * Ce script :
 * - décale les 6 modules POO existants de order_index 1-6 vers 7-12
 * - insère le nouveau module avec order_index = 1
 * - insère ses 3 chapitres, leurs théories et leurs exercices
 *
 * Usage : php database/seed_module_procedural_A.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$pdo = Database::getConnection();

echo "=== Création du Module A : Bases du langage PHP ===\n\n";

// ================================================================
// Garde-fou : ne pas rejouer le script si le module existe déjà
// ================================================================
$check = $pdo->prepare("SELECT id FROM modules WHERE title = :title");
$check->execute(['title' => 'Bases du langage PHP']);
if ($check->fetch()) {
    echo "Le module 'Bases du langage PHP' existe déjà, arrêt du script.\n";
    exit(0);
}

// ================================================================
// Décalage des modules POO existants (order_index 1-6 -> 7-12)
// ================================================================
$shifted = $pdo->exec("UPDATE modules SET order_index = order_index + 6 WHERE order_index BETWEEN 1 AND 6");
echo "✓ $shifted module(s) POO existants décalés vers order_index 7-12\n";

// ================================================================
// MODULE A
// ================================================================
$insertModule = $pdo->prepare(
    "INSERT INTO modules (title, description, order_index, is_published)
    VALUES (:title, :description, 1, 1)"
);
$insertModule->execute([
    'title' => 'Bases du langage PHP',
    'description' => "Premier module du tronc commun PHP procédural : syntaxe, variables, types, opérateurs et structures conditionnelles, pour être à l'aise avec le langage avant d'aborder la POO.",
]);
$moduleId = (int) $pdo->lastInsertId();
echo "✓ Module créé (id=$moduleId, order_index=1)\n";

// ================================================================
// CHAPITRES
// ================================================================
$insertChapitre = $pdo->prepare(
    "INSERT INTO chapitres (module_id, title, description, order_index, is_published)
    VALUES (:module_id, :title, :description, :order_index, 1)"
);

$insertChapitre->execute([
    'module_id' => $moduleId,
    'title' => 'Environnement et syntaxe PHP',
    'description' => 'Les balises PHP, echo/print, les commentaires, les variables et les types scalaires.',
    'order_index' => 1,
]);
$chap1 = (int) $pdo->lastInsertId();

$insertChapitre->execute([
    'module_id' => $moduleId,
    'title' => 'Opérateurs et expressions',
    'description' => 'Opérateurs arithmétiques, de comparaison et logiques, et leur précédence.',
    'order_index' => 2,
]);
$chap2 = (int) $pdo->lastInsertId();

$insertChapitre->execute([
    'module_id' => $moduleId,
    'title' => 'Structures conditionnelles',
    'description' => "if/elseif/else, switch, match, l'opérateur ternaire et le null coalescing.",
    'order_index' => 3,
]);
$chap3 = (int) $pdo->lastInsertId();

echo "✓ 3 chapitres créés (ids: $chap1, $chap2, $chap3)\n";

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
// CHAPITRE 1 : Environnement et syntaxe PHP
// ================================================================

$theory1_1_intro = <<<'HTML'
<p>PHP est un langage de script exécuté <strong>côté serveur</strong> : le code PHP est interprété sur le serveur, et seul le résultat (généralement du HTML) est envoyé au navigateur.</p>

<h2>La balise d'ouverture</h2>
<p>Tout code PHP doit être placé entre une balise d'ouverture et une balise de fermeture :</p>
HTML;
$theory1_1_intro .= "\n" . codeBlock(<<<'PHP'
<?php
echo "Bonjour !";
?>
PHP) . <<<'HTML'

<p>Dans un fichier qui ne contient que du PHP (comme nos exercices), la balise de fermeture <code>?&gt;</code> est souvent omise pour éviter des espaces indésirables après elle.</p>

<h2>Afficher du contenu : echo et print</h2>
<p><code>echo</code> et <code>print</code> affichent une valeur. <code>echo</code> est le plus utilisé, il accepte plusieurs valeurs séparées par des virgules et n'a pas de valeur de retour.</p>
HTML;
$theory1_1_intro .= "\n" . codeBlock(<<<'PHP'
<?php
echo "Le langage ", "PHP", " est simple.\n";
print "print fonctionne aussi.";
PHP) . <<<'HTML'

<h2>Les commentaires</h2>
<p>Un commentaire n'est jamais exécuté ; il sert uniquement à documenter le code.</p>
HTML;
$theory1_1_intro .= "\n" . codeBlock(<<<'PHP'
<?php
// Commentaire sur une seule ligne
# Autre façon d'écrire un commentaire sur une ligne
/*
   Commentaire
   sur plusieurs lignes
*/
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap1,
    'title' => 'Balises PHP, echo/print et commentaires',
    'content' => $theory1_1_intro,
    'order_index' => 1,
    'estimated_time' => 10,
]);

$theory1_2 = <<<'HTML'
<h2>Déclarer une variable</h2>
<p>En PHP, une variable commence toujours par le symbole <code>$</code>, suivi d'un nom (lettres, chiffres, underscore, sans commencer par un chiffre). PHP est <strong>sensible à la casse</strong> : <code>$age</code> et <code>$Age</code> sont deux variables différentes.</p>
HTML;
$theory1_2 .= "\n" . codeBlock(<<<'PHP'
<?php
$prenom = "Alice";
$age = 28;
echo "$prenom a $age ans.";
PHP) . <<<'HTML'

<h2>Les types scalaires</h2>
<p>PHP est <strong>typé dynamiquement</strong> : le type d'une variable n'est pas déclaré, il est déduit de la valeur assignée. Les quatre types scalaires de base sont :</p>
<ul>
  <li><strong>int</strong> : un nombre entier (<code>42</code>, <code>-3</code>)</li>
  <li><strong>float</strong> : un nombre à virgule flottante (<code>3.14</code>)</li>
  <li><strong>string</strong> : une chaîne de caractères (<code>"bonjour"</code>)</li>
  <li><strong>bool</strong> : une valeur booléenne (<code>true</code> ou <code>false</code>)</li>
</ul>

<h2>Inspecter une variable</h2>
<p><code>var_dump()</code> affiche la valeur d'une variable ainsi que son type ; <code>gettype()</code> retourne uniquement son type sous forme de chaîne.</p>
HTML;
$theory1_2 .= "\n" . codeBlock(<<<'PHP'
<?php
$prix = 19.90;
var_dump($prix);        // float(19.9)
echo gettype($prix);    // "double" (nom interne du type float en PHP)
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap1,
    'title' => 'Variables et types scalaires',
    'content' => $theory1_2,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory1_3 = <<<'HTML'
<h2>Les constantes</h2>
<p>Une constante est une valeur qui ne peut plus changer une fois définie. Deux syntaxes existent :</p>
HTML;
$theory1_3 .= "\n" . codeBlock(<<<'PHP'
<?php
define('TVA', 0.20);
const DEVISE = 'EUR';

echo TVA;    // 0.2
echo DEVISE; // EUR
PHP) . <<<'HTML'

<h2>Conversion de types (casting)</h2>
<p>On peut forcer explicitement la conversion d'une valeur vers un autre type en plaçant le type cible entre parenthèses devant la valeur.</p>
HTML;
$theory1_3 .= "\n" . codeBlock(<<<'PHP'
<?php
$texte = "42";
$nombre = (int) $texte;   // 42 (int)
$decimal = (float) "3.5"; // 3.5 (float)
$chaine = (string) 100;   // "100" (string)
PHP) . <<<'HTML'

<h2>Jonglage de types (type juggling)</h2>
<p>PHP convertit aussi automatiquement les types dans certaines opérations, ce qui peut surprendre si on ne s'y attend pas :</p>
HTML;
$theory1_3 .= "\n" . codeBlock(<<<'PHP'
<?php
echo "5" + 3;      // 8 (la chaîne "5" est convertie en int)
echo "5" . 3;       // "53" (le int 3 est converti en string pour la concaténation)
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap1,
    'title' => 'Constantes et conversions de types',
    'content' => $theory1_3,
    'order_index' => 3,
    'estimated_time' => 12,
]);

// ================================================================
// CHAPITRE 2 : Opérateurs et expressions
// ================================================================

$theory2_1 = <<<'HTML'
<h2>Opérateurs arithmétiques</h2>
<ul>
  <li><code>+</code> addition, <code>-</code> soustraction, <code>*</code> multiplication</li>
  <li><code>/</code> division (retourne un float si le résultat n'est pas entier)</li>
  <li><code>%</code> modulo (reste de la division entière)</li>
  <li><code>**</code> exponentiation</li>
</ul>
HTML;
$theory2_1 .= "\n" . codeBlock(<<<'PHP'
<?php
echo 10 / 3;   // 3.3333333333333
echo 10 % 3;   // 1
echo 2 ** 8;   // 256
PHP) . <<<'HTML'

<h2>Opérateurs d'affectation combinés</h2>
<p>Ils combinent une opération et une affectation en une seule écriture.</p>
HTML;
$theory2_1 .= "\n" . codeBlock(<<<'PHP'
<?php
$total = 10;
$total += 5;  // équivalent à $total = $total + 5; -> 15
$total -= 2;  // 13
$total *= 2;  // 26
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap2,
    'title' => 'Opérateurs arithmétiques et d\'affectation',
    'content' => $theory2_1,
    'order_index' => 1,
    'estimated_time' => 10,
]);

$theory2_2 = <<<'HTML'
<h2>Comparaison faible vs stricte</h2>
<p>PHP propose deux familles d'opérateurs de comparaison : les opérateurs <strong>faibles</strong> (<code>==</code>, <code>!=</code>), qui convertissent les types avant de comparer, et les opérateurs <strong>stricts</strong> (<code>===</code>, <code>!==</code>), qui comparent aussi le type.</p>
HTML;
$theory2_2 .= "\n" . codeBlock(<<<'PHP'
<?php
var_dump(0 == "abc");   // false (PHP 8+ compare les chaînes non numériques de façon plus sûre)
var_dump("5" == 5);     // true  : "5" est converti en 5 avant comparaison
var_dump("5" === 5);    // false : types différents (string vs int)
PHP) . <<<'HTML'

<p>En pratique, il est recommandé d'utiliser <code>===</code> et <code>!==</code> par défaut, pour éviter les surprises de conversion implicite.</p>

<h2>Comparateurs d'ordre</h2>
<p><code>&lt;</code>, <code>&gt;</code>, <code>&lt;=</code>, <code>&gt;=</code> comparent deux valeurs, et l'opérateur <code>&lt;=&gt;</code> ("vaisseau spatial") retourne <code>-1</code>, <code>0</code> ou <code>1</code> selon que la première valeur est plus petite, égale ou plus grande que la seconde — pratique pour trier des données.</p>
HTML;
$theory2_2 .= "\n" . codeBlock(<<<'PHP'
<?php
echo 3 <=> 5; // -1
echo 5 <=> 5; // 0
echo 8 <=> 5; // 1
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap2,
    'title' => 'Opérateurs de comparaison (faible vs stricte)',
    'content' => $theory2_2,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory2_3 = <<<'HTML'
<h2>Opérateurs logiques</h2>
<ul>
  <li><code>&amp;&amp;</code> (ET) : vrai si les deux opérandes sont vrais</li>
  <li><code>||</code> (OU) : vrai si au moins un opérande est vrai</li>
  <li><code>!</code> (NON) : inverse une valeur booléenne</li>
</ul>
HTML;
$theory2_3 .= "\n" . codeBlock(<<<'PHP'
<?php
$age = 25;
$aPermis = true;

var_dump($age >= 18 && $aPermis); // true
var_dump($age < 18 || !$aPermis); // false
PHP) . <<<'HTML'

<h2>Précédence des opérateurs</h2>
<p>Comme en mathématiques, certains opérateurs sont évalués avant d'autres (la multiplication avant l'addition, par exemple). En cas de doute, des parenthèses explicites clarifient l'intention et évitent les erreurs.</p>
HTML;
$theory2_3 .= "\n" . codeBlock(<<<'PHP'
<?php
echo 2 + 3 * 4;     // 14 (la multiplication est évaluée en premier)
echo (2 + 3) * 4;   // 20 (les parenthèses forcent l'ordre)
PHP) . <<<'HTML'

<p>Il existe aussi les mots-clés <code>and</code>/<code>or</code>, qui font la même chose que <code>&amp;&amp;</code>/<code>||</code> mais avec une précédence plus faible — mieux vaut s'en tenir à <code>&amp;&amp;</code>/<code>||</code> pour éviter les ambiguïtés.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => $chap2,
    'title' => 'Opérateurs logiques et précédence',
    'content' => $theory2_3,
    'order_index' => 3,
    'estimated_time' => 10,
]);

// ================================================================
// CHAPITRE 3 : Structures conditionnelles
// ================================================================

$theory3_1 = <<<'HTML'
<h2>if, elseif, else</h2>
<p>La structure conditionnelle la plus courante permet d'exécuter un bloc de code seulement si une condition est vraie.</p>
HTML;
$theory3_1 .= "\n" . codeBlock(<<<'PHP'
<?php
$note = 14;

if ($note >= 16) {
    echo "Très bien";
} elseif ($note >= 10) {
    echo "Admis";
} else {
    echo "Insuffisant";
}
// Affiche : Admis
PHP) . <<<'HTML'

<p>PHP évalue les conditions dans l'ordre et s'arrête au premier bloc dont la condition est vraie ; les <code>elseif</code> et le <code>else</code> suivants sont alors ignorés.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => $chap3,
    'title' => 'if, elseif, else',
    'content' => $theory3_1,
    'order_index' => 1,
    'estimated_time' => 10,
]);

$theory3_2 = <<<'HTML'
<h2>switch</h2>
<p><code>switch</code> compare une même valeur à plusieurs cas possibles. Sans <code>break</code>, l'exécution "tombe" dans le cas suivant (fall-through).</p>
HTML;
$theory3_2 .= "\n" . codeBlock(<<<'PHP'
<?php
$jour = 3;

switch ($jour) {
    case 1:
        echo "Lundi";
        break;
    case 2:
        echo "Mardi";
        break;
    case 3:
        echo "Mercredi";
        break;
    default:
        echo "Jour inconnu";
}
// Affiche : Mercredi
PHP) . <<<'HTML'

<h2>match (PHP 8+)</h2>
<p><code>match</code> est une alternative plus récente à <code>switch</code> : elle utilise une comparaison <strong>stricte</strong> (comme <code>===</code>), n'a pas de fall-through, et retourne directement une valeur.</p>
HTML;
$theory3_2 .= "\n" . codeBlock(<<<'PHP'
<?php
$jour = 3;

$nomJour = match ($jour) {
    1 => "Lundi",
    2 => "Mardi",
    3 => "Mercredi",
    default => "Jour inconnu",
};

echo $nomJour; // Mercredi
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap3,
    'title' => 'switch et match',
    'content' => $theory3_2,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory3_3 = <<<'HTML'
<h2>L'opérateur ternaire</h2>
<p>Le ternaire condense un <code>if</code>/<code>else</code> qui ne fait qu'affecter une valeur en une seule ligne.</p>
HTML;
$theory3_3 .= "\n" . codeBlock(<<<'PHP'
<?php
$age = 16;
$statut = ($age >= 18) ? "majeur" : "mineur";
echo $statut; // mineur
PHP) . <<<'HTML'

<h2>Null coalescing : ?? et ??=</h2>
<p><code>??</code> retourne son opérande de gauche s'il existe et n'est pas <code>null</code>, sinon l'opérande de droite. C'est très utile pour fournir une valeur par défaut, notamment sur des données qui peuvent être absentes (comme <code>$_GET</code>).</p>
HTML;
$theory3_3 .= "\n" . codeBlock(<<<'PHP'
<?php
$pseudo = null;
$nomAffiche = $pseudo ?? "Invité";
echo $nomAffiche; // Invité

// ??= : n'affecte que si la variable est actuellement null
$pseudo ??= "Invité";
echo $pseudo; // Invité
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap3,
    'title' => 'Opérateur ternaire et null coalescing',
    'content' => $theory3_3,
    'order_index' => 3,
    'estimated_time' => 10,
]);

echo "✓ 9 théories créées (3 par chapitre)\n";

// ================================================================
// EXERCICES
// ================================================================
$insertExercice = $pdo->prepare(
    "INSERT INTO exercices (chapitre_id, title, description, instructions, starter_code, solution_code, difficulty, points, order_index)
    VALUES (:chapitre_id, :title, :description, :instructions, :starter_code, :solution_code, :difficulty, :points, :order_index)"
);

// --- Chapitre 1 ---
$insertExercice->execute([
    'chapitre_id' => $chap1,
    'title' => "Se présenter avec des variables",
    'description' => "Déclarez des variables et affichez-les avec echo pour construire une phrase.",
    'instructions' => "Déclarez les variables \$prenom (\"Camille\"), \$age (24) et \$ville (\"Lyon\"), puis affichez exactement : \"Camille a 24 ans et habite à Lyon.\"",
    'starter_code' => <<<'PHP'
<?php

// TODO: déclarer $prenom, $age et $ville
// TODO: afficher la phrase avec echo
PHP,
    'solution_code' => <<<'PHP'
<?php

$prenom = "Camille";
$age = 24;
$ville = "Lyon";

echo "$prenom a $age ans et habite à $ville.";
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => $chap1,
    'title' => "Types et conversions",
    'description' => "Manipulez des conversions de types explicites et affichez les résultats.",
    'instructions' => "À partir de \$texte = \"15\", créez \$nombre (conversion en int) et affichez le résultat de \$nombre + 5, puis affichez gettype(\$nombre).",
    'starter_code' => <<<'PHP'
<?php

$texte = "15";

// TODO: convertir $texte en int dans $nombre
// TODO: afficher $nombre + 5
// TODO: afficher gettype($nombre)
PHP,
    'solution_code' => <<<'PHP'
<?php

$texte = "15";

$nombre = (int) $texte;

echo $nombre + 5;
echo gettype($nombre);
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 2,
]);

// --- Chapitre 2 ---
$insertExercice->execute([
    'chapitre_id' => $chap2,
    'title' => "Calculer un prix TTC",
    'description' => "Utilisez les opérateurs arithmétiques pour calculer un prix toutes taxes comprises.",
    'instructions' => "Avec \$prixHT = 80 et un taux de TVA de 0.20, calculez \$prixTTC = \$prixHT + (\$prixHT * 0.20) et affichez-le.",
    'starter_code' => <<<'PHP'
<?php

$prixHT = 80;
$tauxTva = 0.20;

// TODO: calculer $prixTTC
// TODO: afficher $prixTTC
PHP,
    'solution_code' => <<<'PHP'
<?php

$prixHT = 80;
$tauxTva = 0.20;

$prixTTC = $prixHT + ($prixHT * $tauxTva);

echo $prixTTC;
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => $chap2,
    'title' => "Comparaison stricte vs faible",
    'description' => "Observez la différence entre == et === à l'aide de var_dump.",
    'instructions' => "Affichez, dans cet ordre et avec var_dump, le résultat de : \"3\" == 3, puis \"3\" === 3, puis 10 <=> 4.",
    'starter_code' => <<<'PHP'
<?php

// TODO: var_dump("3" == 3)
// TODO: var_dump("3" === 3)
// TODO: echo 10 <=> 4
PHP,
    'solution_code' => <<<'PHP'
<?php

var_dump("3" == 3);
var_dump("3" === 3);
echo 10 <=> 4;
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 2,
]);

// --- Chapitre 3 ---
$insertExercice->execute([
    'chapitre_id' => $chap3,
    'title' => "Classer une note avec if/elseif/else",
    'description' => "Mettez en pratique les conditions en cascade.",
    'instructions' => "Pour \$note = 12, affichez \"Très bien\" si la note est >= 16, \"Bien\" si elle est >= 12, sinon \"Insuffisant\".",
    'starter_code' => <<<'PHP'
<?php

$note = 12;

// TODO: if / elseif / else qui affiche la bonne mention
PHP,
    'solution_code' => <<<'PHP'
<?php

$note = 12;

if ($note >= 16) {
    echo "Très bien";
} elseif ($note >= 12) {
    echo "Bien";
} else {
    echo "Insuffisant";
}
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => $chap3,
    'title' => "Nom du jour avec match",
    'description' => "Utilisez match pour associer un numéro de jour à son nom.",
    'instructions' => "Pour \$jour = 5, utilisez match pour afficher le nom du jour correspondant (1 = Lundi ... 7 = Dimanche).",
    'starter_code' => <<<'PHP'
<?php

$jour = 5;

// TODO: utiliser match pour afficher le nom du jour
PHP,
    'solution_code' => <<<'PHP'
<?php

$jour = 5;

echo match ($jour) {
    1 => "Lundi",
    2 => "Mardi",
    3 => "Mercredi",
    4 => "Jeudi",
    5 => "Vendredi",
    6 => "Samedi",
    7 => "Dimanche",
    default => "Jour inconnu",
};
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 2,
]);

echo "✓ 6 exercices créés (2 par chapitre)\n";

echo "\n=== Module A créé avec succès (module_id=$moduleId) ===\n";
