<?php

/**
 * Crée le Module 3 ("Fonctions et organisation du code"), troisième module
 * du tronc commun PHP procédural (voir roadmap.txt, section "Extension en
 * cours : tronc commun PHP procédural"). Suppose que les Modules 1 et 2 ont
 * déjà été créés et occupent order_index 1 et 2.
 *
 * Note sur le chapitre 9 (inclusion de fichiers) : le moteur d'exercices
 * actuel n'exécute qu'un seul fichier PHP par soumission (voir
 * CodeExecutionService::run — open_basedir restreint au dossier scratch, qui
 * ne contient que submission.php), il n'y a pas d'éditeur multi-fichiers
 * côté frontend. Un exercice qui nécessiterait littéralement plusieurs
 * fichiers require()/include()s n'est donc pas testable automatiquement.
 * La théorie explique la syntaxe réelle (utile pour un vrai projet), mais
 * les exercices de ce chapitre portent sur l'équivalent pratique le plus
 * proche exécutable en un seul fichier (garde anti-redéclaration,
 * extraction de fonction).
 *
 * Usage : php database/seed_module_procedural_3.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$pdo = Database::getConnection();

echo "=== Création du Module 3 : Fonctions et organisation du code ===\n\n";

// ================================================================
// Garde-fou : ne pas rejouer le script si le module existe déjà
// ================================================================
$check = $pdo->prepare("SELECT id FROM modules WHERE title = :title");
$check->execute(['title' => 'Fonctions et organisation du code']);
if ($check->fetch()) {
    echo "Le module 'Fonctions et organisation du code' existe déjà, arrêt du script.\n";
    exit(0);
}

// ================================================================
// Décalage des modules dont order_index >= 3 pour libérer order_index=3
// ================================================================
$shifted = $pdo->exec("UPDATE modules SET order_index = order_index + 1 WHERE order_index >= 3");
echo "✓ $shifted module(s) décalés d'un cran pour libérer order_index=3\n";

// ================================================================
// MODULE 3
// ================================================================
$insertModule = $pdo->prepare(
    "INSERT INTO modules (title, description, order_index, is_published)
    VALUES (:title, :description, 3, 1)"
);
$insertModule->execute([
    'title' => 'Fonctions et organisation du code',
    'description' => "Troisième module du tronc commun PHP procédural : déclarer et utiliser des fonctions, comprendre la portée des variables, et organiser son code en plusieurs fichiers.",
]);
$moduleId = (int) $pdo->lastInsertId();
echo "✓ Module créé (id=$moduleId, order_index=3)\n";

// ================================================================
// CHAPITRES
// ================================================================
$insertChapitre = $pdo->prepare(
    "INSERT INTO chapitres (module_id, title, description, order_index, is_published)
    VALUES (:module_id, :title, :description, :order_index, 1)"
);

$insertChapitre->execute([
    'module_id' => $moduleId,
    'title' => 'Déclarer et utiliser des fonctions',
    'description' => 'Paramètres, valeurs par défaut, typage et valeur de retour.',
    'order_index' => 1,
]);
$chap7 = (int) $pdo->lastInsertId();

$insertChapitre->execute([
    'module_id' => $moduleId,
    'title' => 'Portée et fonctions avancées',
    'description' => 'Portée des variables, fonctions anonymes/arrow functions, arguments variadiques et récursivité.',
    'order_index' => 2,
]);
$chap8 = (int) $pdo->lastInsertId();

$insertChapitre->execute([
    'module_id' => $moduleId,
    'title' => 'Inclusion de fichiers',
    'description' => "include/require/_once et l'organisation d'un script en plusieurs fichiers.",
    'order_index' => 3,
]);
$chap9 = (int) $pdo->lastInsertId();

echo "✓ 3 chapitres créés (ids: $chap7, $chap8, $chap9)\n";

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
// CHAPITRE 7 : Déclarer et utiliser des fonctions
// ================================================================

$theory7_1 = <<<'HTML'
<p>Une fonction regroupe un bloc d'instructions réutilisable, qu'on peut appeler autant de fois que nécessaire au lieu de dupliquer le code.</p>

<h2>Déclarer une fonction</h2>
HTML;
$theory7_1 .= "\n" . codeBlock(<<<'PHP'
<?php
function direBonjour($prenom) {
    return "Bonjour, $prenom !";
}

echo direBonjour("Alice"); // Bonjour, Alice !
PHP) . <<<'HTML'

<h2>Paramètres et valeur de retour</h2>
<p>Une fonction peut recevoir plusieurs paramètres et ne retourner qu'une seule valeur avec <code>return</code>. Dès que <code>return</code> est exécuté, la fonction s'arrête immédiatement.</p>
HTML;
$theory7_1 .= "\n" . codeBlock(<<<'PHP'
<?php
function additionner($a, $b) {
    return $a + $b;
}

$resultat = additionner(3, 5);
echo $resultat; // 8
PHP) . <<<'HTML'

<p>Une fonction sans <code>return</code> explicite retourne <code>null</code> par défaut ; c'est le cas par exemple d'une fonction qui se contente d'un <code>echo</code>.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => $chap7,
    'title' => 'Déclarer une fonction, paramètres et retour',
    'content' => $theory7_1,
    'order_index' => 1,
    'estimated_time' => 10,
]);

$theory7_2 = <<<'HTML'
<h2>Valeurs par défaut</h2>
<p>Un paramètre peut avoir une valeur par défaut, utilisée si l'appelant ne fournit pas d'argument pour ce paramètre. Les paramètres avec valeur par défaut doivent être placés après les paramètres obligatoires.</p>
HTML;
$theory7_2 .= "\n" . codeBlock(<<<'PHP'
<?php
function saluer($nom, $politesse = "Bonjour") {
    return "$politesse, $nom !";
}

echo saluer("Bob");             // Bonjour, Bob !
echo saluer("Bob", "Salut");    // Salut, Bob !
PHP) . <<<'HTML'

<h2>Typage des paramètres et du retour</h2>
<p>Depuis PHP 7, on peut préciser le type attendu pour chaque paramètre et le type de la valeur retournée. PHP vérifie ces types à l'exécution et lève une erreur en cas d'incompatibilité (en mode strict).</p>
HTML;
$theory7_2 .= "\n" . codeBlock(<<<'PHP'
<?php
function multiplier(int $a, int $b): int {
    return $a * $b;
}

echo multiplier(4, 5); // 20

// Type nullable : accepte aussi null
function afficherAge(?int $age): string {
    return $age === null ? "Âge inconnu" : "Âge : $age";
}
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap7,
    'title' => 'Valeurs par défaut et typage',
    'content' => $theory7_2,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory7_3 = <<<'HTML'
<h2>Passage par valeur (comportement par défaut)</h2>
<p>Par défaut, un argument est passé <strong>par valeur</strong> : la fonction reçoit une copie, et les modifications faites à l'intérieur de la fonction n'affectent pas la variable d'origine.</p>
HTML;
$theory7_3 .= "\n" . codeBlock(<<<'PHP'
<?php
function incrementer($nombre) {
    $nombre++;
    return $nombre;
}

$valeur = 10;
incrementer($valeur);
echo $valeur; // 10 (inchangé, la fonction travaillait sur une copie)
PHP) . <<<'HTML'

<h2>Passage par référence</h2>
<p>En ajoutant <code>&amp;</code> devant le paramètre, la fonction reçoit une référence vers la variable d'origine : la modifier à l'intérieur de la fonction modifie aussi la variable appelante.</p>
HTML;
$theory7_3 .= "\n" . codeBlock(<<<'PHP'
<?php
function incrementerParReference(&$nombre) {
    $nombre++;
}

$valeur = 10;
incrementerParReference($valeur);
echo $valeur; // 11 (modifié, car passé par référence)
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap7,
    'title' => 'Passage par valeur vs par référence',
    'content' => $theory7_3,
    'order_index' => 3,
    'estimated_time' => 10,
]);

// ================================================================
// CHAPITRE 8 : Portée et fonctions avancées
// ================================================================

$theory8_1 = <<<'HTML'
<h2>Portée locale et globale</h2>
<p>Une variable déclarée à l'intérieur d'une fonction est <strong>locale</strong> : elle n'existe que pendant l'exécution de cette fonction et n'est pas visible à l'extérieur. Une variable déclarée en dehors de toute fonction est dans la <strong>portée globale</strong>, mais elle n'est pas automatiquement accessible à l'intérieur des fonctions.</p>
HTML;
$theory8_1 .= "\n" . codeBlock(<<<'PHP'
<?php
$compteur = 0; // portée globale

function afficherCompteur() {
    // $compteur n'est PAS visible ici sans le mot-clé global
    echo $compteur ?? "non défini";
}

afficherCompteur(); // non défini
PHP) . <<<'HTML'

<h2>Le mot-clé global</h2>
<p><code>global</code> permet à une fonction d'accéder à une variable de la portée globale et de la modifier — à utiliser avec parcimonie, car cela rend le code plus difficile à suivre.</p>
HTML;
$theory8_1 .= "\n" . codeBlock(<<<'PHP'
<?php
$compteur = 0;

function incrementerCompteur() {
    global $compteur;
    $compteur++;
}

incrementerCompteur();
incrementerCompteur();
echo $compteur; // 2
PHP) . <<<'HTML'

<h2>static : conserver une valeur entre les appels</h2>
<p>Une variable <code>static</code> déclarée dans une fonction garde sa valeur d'un appel à l'autre (contrairement à une variable locale classique, réinitialisée à chaque appel).</p>
HTML;
$theory8_1 .= "\n" . codeBlock(<<<'PHP'
<?php
function compterAppels() {
    static $appels = 0;
    $appels++;
    return $appels;
}

echo compterAppels(); // 1
echo compterAppels(); // 2
echo compterAppels(); // 3
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap8,
    'title' => 'Portée des variables : local, global, static',
    'content' => $theory8_1,
    'order_index' => 1,
    'estimated_time' => 12,
]);

$theory8_2 = <<<'HTML'
<h2>Fonctions anonymes</h2>
<p>Une fonction anonyme (ou closure) est une fonction sans nom, souvent stockée dans une variable ou passée directement en argument d'une autre fonction (comme <code>array_map</code>).</p>
HTML;
$theory8_2 .= "\n" . codeBlock(<<<'PHP'
<?php
$carre = function ($n) {
    return $n * $n;
};

echo $carre(5); // 25
PHP) . <<<'HTML'

<h2>Capturer une variable extérieure avec use()</h2>
<p>Une fonction anonyme n'a pas accès aux variables de la portée qui l'entoure, sauf si on les capture explicitement avec <code>use()</code>.</p>
HTML;
$theory8_2 .= "\n" . codeBlock(<<<'PHP'
<?php
$taxe = 0.20;

$calculerTTC = function ($prixHT) use ($taxe) {
    return $prixHT + ($prixHT * $taxe);
};

echo $calculerTTC(100); // 120
PHP) . <<<'HTML'

<h2>Arrow functions (PHP 7.4+)</h2>
<p>Les arrow functions (<code>fn</code>) sont une écriture courte pour une fonction anonyme à une seule expression. Elles capturent <strong>automatiquement</strong> les variables extérieures, sans <code>use()</code>.</p>
HTML;
$theory8_2 .= "\n" . codeBlock(<<<'PHP'
<?php
$taxe = 0.20;

$calculerTTC = fn($prixHT) => $prixHT + ($prixHT * $taxe);

echo $calculerTTC(100); // 120
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap8,
    'title' => 'Fonctions anonymes et arrow functions',
    'content' => $theory8_2,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory8_3 = <<<'HTML'
<h2>Arguments variadiques</h2>
<p>L'opérateur <code>...</code> devant un paramètre permet à une fonction d'accepter un nombre variable d'arguments, regroupés automatiquement dans un tableau.</p>
HTML;
$theory8_3 .= "\n" . codeBlock(<<<'PHP'
<?php
function sommeVariadique(...$nombres) {
    return array_sum($nombres);
}

echo sommeVariadique(1, 2, 3);       // 6
echo sommeVariadique(10, 20, 30, 40); // 100
PHP) . <<<'HTML'

<h2>Récursivité</h2>
<p>Une fonction récursive s'appelle elle-même, avec un <strong>cas de base</strong> qui arrête la récursion (sans lui, la fonction s'appellerait indéfiniment).</p>
HTML;
$theory8_3 .= "\n" . codeBlock(<<<'PHP'
<?php
function factorielle(int $n): int {
    if ($n <= 1) {
        return 1; // cas de base : arrête la récursion
    }
    return $n * factorielle($n - 1);
}

echo factorielle(5); // 120 (5 * 4 * 3 * 2 * 1)
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap8,
    'title' => 'Arguments variadiques et récursivité',
    'content' => $theory8_3,
    'order_index' => 3,
    'estimated_time' => 12,
]);

// ================================================================
// CHAPITRE 9 : Inclusion de fichiers
// ================================================================

$theory9_1 = <<<'HTML'
<h2>include et require</h2>
<p>Un vrai projet PHP est rarement écrit dans un seul fichier : on sépare généralement la configuration, les fonctions et le point d'entrée. <code>include</code> et <code>require</code> insèrent le contenu d'un autre fichier PHP à l'endroit où ils sont appelés.</p>
HTML;
$theory9_1 .= "\n" . codeBlock(<<<'PHP'
<?php
// fonctions.php
function direBonjour($nom) {
    return "Bonjour, $nom !";
}
PHP) . "\n" . codeBlock(<<<'PHP'
<?php
// index.php
require 'fonctions.php';

echo direBonjour("Alice");
PHP) . <<<'HTML'

<h2>Différence entre include et require</h2>
<p>Si le fichier n'existe pas : <code>include</code> déclenche un simple <strong>avertissement</strong> (le script continue) alors que <code>require</code> déclenche une <strong>erreur fatale</strong> (le script s'arrête). Pour un fichier indispensable au fonctionnement du script (une configuration, une connexion à la base de données), <code>require</code> est donc le bon choix.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => $chap9,
    'title' => 'include et require',
    'content' => $theory9_1,
    'order_index' => 1,
    'estimated_time' => 10,
]);

$theory9_2 = <<<'HTML'
<h2>Éviter les inclusions en double avec _once</h2>
<p>Si un même fichier est inclus deux fois (par exemple parce que deux fichiers différents l'incluent tous les deux), PHP redéclare ses fonctions/classes et lève une erreur fatale ("Cannot redeclare"). <code>include_once</code> et <code>require_once</code> évitent ce problème : PHP retient les fichiers déjà inclus et ignore les inclusions suivantes du même fichier.</p>
HTML;
$theory9_2 .= "\n" . codeBlock(<<<'PHP'
<?php
// index.php
require_once 'fonctions.php';
require_once 'fonctions.php'; // sans effet, déjà inclus : pas d'erreur

echo direBonjour("Bob");
PHP) . <<<'HTML'

<h2>Organiser un projet en plusieurs fichiers</h2>
<p>Une organisation courante pour un petit projet procédural :</p>
HTML;
$theory9_2 .= "\n" . codeBlock(<<<'TXT'
mon-projet/
├── config.php      (constantes, paramètres de connexion)
├── fonctions.php   (fonctions réutilisables)
└── index.php       (point d'entrée, utilise require_once)
TXT) . <<<'HTML'

<p><code>__DIR__</code> donne le chemin absolu du dossier du fichier courant ; le combiner avec le chemin relatif évite des erreurs d'inclusion selon l'endroit d'où le script est lancé.</p>
HTML;
$theory9_2 .= "\n" . codeBlock(<<<'PHP'
<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/fonctions.php';
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap9,
    'title' => 'include_once/require_once et organisation d\'un projet',
    'content' => $theory9_2,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory9_3 = <<<'HTML'
<h2>Se protéger d'une redéclaration</h2>
<p>Dans un seul fichier, on peut retrouver le même problème que l'inclusion en double : déclarer deux fois la même fonction lève une erreur fatale. <code>function_exists()</code> permet de vérifier qu'une fonction n'est pas déjà déclarée avant de la déclarer — un réflexe utile, y compris pour comprendre pourquoi <code>require_once</code> évite ce genre de problème entre fichiers.</p>
HTML;
$theory9_3 .= "\n" . codeBlock(<<<'PHP'
<?php
if (!function_exists('direBonjour')) {
    function direBonjour($nom) {
        return "Bonjour, $nom !";
    }
}

echo direBonjour("Camille");
PHP) . <<<'HTML'

<h2>Extraire une fonction pour éviter la duplication</h2>
<p>Avant même de séparer son code en plusieurs fichiers, le premier réflexe d'organisation est d'extraire en fonction tout bloc de code dupliqué. C'est ce même réflexe qui, à plus grande échelle, mène à séparer les fonctions dans leur propre fichier réutilisable.</p>
HTML;
$theory9_3 .= "\n" . codeBlock(<<<'PHP'
<?php
// Avant : logique dupliquée
$prixA = 50 + (50 * 0.20);
$prixB = 80 + (80 * 0.20);

// Après : extraction en fonction réutilisable
function calculerTTC($prixHT) {
    return $prixHT + ($prixHT * 0.20);
}

$prixA = calculerTTC(50);
$prixB = calculerTTC(80);
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap9,
    'title' => 'Éviter les redéclarations et la duplication',
    'content' => $theory9_3,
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

// --- Chapitre 7 ---
$insertExercice->execute([
    'chapitre_id' => $chap7,
    'title' => "Calculer une moyenne",
    'description' => "Écrivez une fonction qui calcule la moyenne d'un tableau de notes.",
    'instructions' => "Écrivez une fonction calculerMoyenne(\$notes) qui retourne la moyenne du tableau (utilisez array_sum et count), puis affichez calculerMoyenne([12, 8, 16, 14]).",
    'starter_code' => <<<'PHP'
<?php

// TODO: définir la fonction calculerMoyenne($notes)

echo calculerMoyenne([12, 8, 16, 14]);
PHP,
    'solution_code' => <<<'PHP'
<?php

function calculerMoyenne($notes) {
    return array_sum($notes) / count($notes);
}

echo calculerMoyenne([12, 8, 16, 14]);
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => $chap7,
    'title' => "Saluer avec une valeur par défaut",
    'description' => "Écrivez une fonction avec un paramètre optionnel.",
    'instructions' => "Écrivez une fonction saluer(\$nom, \$politesse = \"Bonjour\") qui retourne \"\$politesse, \$nom !\", puis affichez saluer(\"Léo\") puis saluer(\"Léo\", \"Salut\") (deux lignes, séparées par \\n).",
    'starter_code' => <<<'PHP'
<?php

// TODO: définir la fonction saluer($nom, $politesse = "Bonjour")

echo saluer("Léo") . "\n";
echo saluer("Léo", "Salut") . "\n";
PHP,
    'solution_code' => <<<'PHP'
<?php

function saluer($nom, $politesse = "Bonjour") {
    return "$politesse, $nom !";
}

echo saluer("Léo") . "\n";
echo saluer("Léo", "Salut") . "\n";
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 2,
]);

// --- Chapitre 8 ---
$insertExercice->execute([
    'chapitre_id' => $chap8,
    'title' => "Compteur d'appels avec static",
    'description' => "Utilisez une variable static pour conserver un état entre plusieurs appels de fonction.",
    'instructions' => "Écrivez une fonction compterAppels() qui utilise une variable static pour compter le nombre de fois où elle a été appelée, et retourne ce compte. Appelez-la 3 fois de suite et affichez chaque résultat (une ligne par appel).",
    'starter_code' => <<<'PHP'
<?php

// TODO: définir compterAppels() avec une variable static

echo compterAppels() . "\n";
echo compterAppels() . "\n";
echo compterAppels() . "\n";
PHP,
    'solution_code' => <<<'PHP'
<?php

function compterAppels() {
    static $appels = 0;
    $appels++;
    return $appels;
}

echo compterAppels() . "\n";
echo compterAppels() . "\n";
echo compterAppels() . "\n";
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => $chap8,
    'title' => "Somme variadique et factorielle récursive",
    'description' => "Écrivez une fonction variadique et une fonction récursive.",
    'instructions' => "Écrivez sommeVariadique(...\$nombres) qui retourne la somme de tous les arguments reçus (array_sum), et factorielle(\$n) qui calcule la factorielle de façon récursive. Affichez sommeVariadique(1, 2, 3, 4) puis factorielle(5) (deux lignes, séparées par \\n).",
    'starter_code' => <<<'PHP'
<?php

// TODO: définir sommeVariadique(...$nombres)
// TODO: définir factorielle($n) de façon récursive

echo sommeVariadique(1, 2, 3, 4) . "\n";
echo factorielle(5) . "\n";
PHP,
    'solution_code' => <<<'PHP'
<?php

function sommeVariadique(...$nombres) {
    return array_sum($nombres);
}

function factorielle($n) {
    if ($n <= 1) {
        return 1;
    }
    return $n * factorielle($n - 1);
}

echo sommeVariadique(1, 2, 3, 4) . "\n";
echo factorielle(5) . "\n";
PHP,
    'difficulty' => 'medium',
    'points' => 20,
    'order_index' => 2,
]);

// --- Chapitre 9 ---
// Note : le moteur d'exercices n'exécute qu'un seul fichier par soumission
// (voir commentaire en tête de script) — ces deux exercices portent donc sur
// les réflexes d'organisation applicables en un seul fichier (garde
// anti-redéclaration, extraction de fonction), pas sur de vrais require()
// entre fichiers séparés (couvert par la théorie, non testable ici).
$insertExercice->execute([
    'chapitre_id' => $chap9,
    'title' => "Se protéger d'une redéclaration",
    'description' => "Utilisez function_exists() pour éviter une erreur de redéclaration de fonction.",
    'instructions' => "Déclarez la fonction direBonjour(\$nom) (retourne \"Bonjour, \$nom !\") en la protégeant avec function_exists(), puis affichez direBonjour(\"Nadia\").",
    'starter_code' => <<<'PHP'
<?php

// TODO: déclarer direBonjour($nom) protégée par function_exists()

echo direBonjour("Nadia");
PHP,
    'solution_code' => <<<'PHP'
<?php

if (!function_exists('direBonjour')) {
    function direBonjour($nom) {
        return "Bonjour, $nom !";
    }
}

echo direBonjour("Nadia");
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => $chap9,
    'title' => "Extraire une fonction pour éviter la duplication",
    'description' => "Refactorisez du code dupliqué en une fonction réutilisable.",
    'instructions' => "Écrivez une fonction calculerTTC(\$prixHT) qui retourne \$prixHT + (\$prixHT * 0.20), utilisez-la pour calculer le TTC de 50 et de 80, puis affichez les deux résultats (séparés par \\n).",
    'starter_code' => <<<'PHP'
<?php

// TODO: définir calculerTTC($prixHT)

echo calculerTTC(50) . "\n";
echo calculerTTC(80) . "\n";
PHP,
    'solution_code' => <<<'PHP'
<?php

function calculerTTC($prixHT) {
    return $prixHT + ($prixHT * 0.20);
}

echo calculerTTC(50) . "\n";
echo calculerTTC(80) . "\n";
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 2,
]);

echo "✓ 6 exercices créés (2 par chapitre)\n";

echo "\n=== Module 3 créé avec succès (module_id=$moduleId) ===\n";
