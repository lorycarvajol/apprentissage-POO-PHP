<?php

/**
 * Crée le Module 2 ("Boucles et tableaux"), deuxième module du tronc commun
 * PHP procédural (voir roadmap.txt, section "Extension planifiée : tronc
 * commun PHP procédural"). Suppose que le Module 1 ("Bases du langage PHP",
 * seed_module_procedural_A.php) a déjà été créé et occupe order_index=1.
 *
 * Usage : php database/seed_module_procedural_2.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$pdo = Database::getConnection();

echo "=== Création du Module 2 : Boucles et tableaux ===\n\n";

// ================================================================
// Garde-fou : ne pas rejouer le script si le module existe déjà
// ================================================================
$check = $pdo->prepare("SELECT id FROM modules WHERE title = :title");
$check->execute(['title' => 'Boucles et tableaux']);
if ($check->fetch()) {
    echo "Le module 'Boucles et tableaux' existe déjà, arrêt du script.\n";
    exit(0);
}

// ================================================================
// Décalage des modules dont order_index >= 2 (POO existants, actuellement 7-12)
// pour libérer order_index=2 au nouveau module
// ================================================================
$shifted = $pdo->exec("UPDATE modules SET order_index = order_index + 1 WHERE order_index >= 2");
echo "✓ $shifted module(s) décalés d'un cran pour libérer order_index=2\n";

// ================================================================
// MODULE 2
// ================================================================
$insertModule = $pdo->prepare(
    "INSERT INTO modules (title, description, order_index, is_published)
    VALUES (:title, :description, 2, 1)"
);
$insertModule->execute([
    'title' => 'Boucles et tableaux',
    'description' => "Deuxième module du tronc commun PHP procédural : boucles (while, for, foreach) et tableaux (indexés, associatifs, multidimensionnels).",
]);
$moduleId = (int) $pdo->lastInsertId();
echo "✓ Module créé (id=$moduleId, order_index=2)\n";

// ================================================================
// CHAPITRES
// ================================================================
$insertChapitre = $pdo->prepare(
    "INSERT INTO chapitres (module_id, title, description, order_index, is_published)
    VALUES (:module_id, :title, :description, :order_index, 1)"
);

$insertChapitre->execute([
    'module_id' => $moduleId,
    'title' => 'Boucles',
    'description' => 'while, do-while, for, foreach, et le contrôle de flux avec break/continue.',
    'order_index' => 1,
]);
$chap4 = (int) $pdo->lastInsertId();

$insertChapitre->execute([
    'module_id' => $moduleId,
    'title' => 'Tableaux indexés et associatifs',
    'description' => 'Créer, parcourir et manipuler des tableaux avec les fonctions courantes.',
    'order_index' => 2,
]);
$chap5 = (int) $pdo->lastInsertId();

$insertChapitre->execute([
    'module_id' => $moduleId,
    'title' => 'Tableaux multidimensionnels et fonctions avancées',
    'description' => "Tableaux imbriqués, array_map/array_filter/array_reduce, et le tri.",
    'order_index' => 3,
]);
$chap6 = (int) $pdo->lastInsertId();

echo "✓ 3 chapitres créés (ids: $chap4, $chap5, $chap6)\n";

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
// CHAPITRE 4 : Boucles
// ================================================================

$theory4_1 = <<<'HTML'
<p>Une boucle permet de répéter un bloc d'instructions tant qu'une condition reste vraie, sans avoir à dupliquer le code.</p>

<h2>while</h2>
<p><code>while</code> évalue sa condition <strong>avant</strong> chaque tour de boucle : si elle est fausse dès le départ, le bloc ne s'exécute jamais.</p>
HTML;
$theory4_1 .= "\n" . codeBlock(<<<'PHP'
<?php
$i = 1;
while ($i <= 3) {
    echo "Tour $i\n";
    $i++;
}
// Tour 1
// Tour 2
// Tour 3
PHP) . <<<'HTML'

<h2>do-while</h2>
<p><code>do-while</code> évalue sa condition <strong>après</strong> le bloc : celui-ci s'exécute donc toujours au moins une fois, même si la condition est fausse dès le départ.</p>
HTML;
$theory4_1 .= "\n" . codeBlock(<<<'PHP'
<?php
$i = 10;
do {
    echo "Passage unique\n";
} while ($i < 5);
// Passage unique (exécuté malgré une condition fausse dès le début)
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap4,
    'title' => 'while et do-while',
    'content' => $theory4_1,
    'order_index' => 1,
    'estimated_time' => 10,
]);

$theory4_2 = <<<'HTML'
<h2>for</h2>
<p><code>for</code> regroupe en une ligne l'initialisation, la condition et l'incrémentation. C'est la boucle la plus adaptée quand on connaît à l'avance le nombre de répétitions.</p>
HTML;
$theory4_2 .= "\n" . codeBlock(<<<'PHP'
<?php
for ($i = 1; $i <= 5; $i++) {
    echo "$i ";
}
// 1 2 3 4 5
PHP) . <<<'HTML'

<h2>foreach</h2>
<p><code>foreach</code> parcourt directement les éléments d'un tableau, sans gérer d'index manuellement. C'est la boucle à privilégier pour parcourir un tableau.</p>
HTML;
$theory4_2 .= "\n" . codeBlock(<<<'PHP'
<?php
$fruits = ["pomme", "banane", "kiwi"];

foreach ($fruits as $fruit) {
    echo "$fruit ";
}
// pomme banane kiwi

// Avec la clé (utile sur un tableau associatif) :
$prix = ["pomme" => 2, "banane" => 1];
foreach ($prix as $nom => $valeur) {
    echo "$nom coûte $valeur€\n";
}
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap4,
    'title' => 'for et foreach',
    'content' => $theory4_2,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory4_3 = <<<'HTML'
<h2>break : sortir d'une boucle</h2>
<p><code>break</code> arrête immédiatement la boucle en cours, sans finir les tours restants.</p>
HTML;
$theory4_3 .= "\n" . codeBlock(<<<'PHP'
<?php
for ($i = 1; $i <= 10; $i++) {
    if ($i === 4) {
        break;
    }
    echo "$i ";
}
// 1 2 3
PHP) . <<<'HTML'

<h2>continue : passer au tour suivant</h2>
<p><code>continue</code> saute directement à l'itération suivante, sans exécuter le reste du bloc pour le tour courant.</p>
HTML;
$theory4_3 .= "\n" . codeBlock(<<<'PHP'
<?php
for ($i = 1; $i <= 5; $i++) {
    if ($i % 2 === 0) {
        continue; // saute les nombres pairs
    }
    echo "$i ";
}
// 1 3 5
PHP) . <<<'HTML'

<h2>Boucles imbriquées</h2>
<p>Une boucle peut en contenir une autre. <code>break</code>/<code>continue</code> n'agissent alors que sur la boucle la plus proche, sauf si on leur précise un niveau (<code>break 2</code>).</p>
HTML;
$theory4_3 .= "\n" . codeBlock(<<<'PHP'
<?php
for ($ligne = 1; $ligne <= 2; $ligne++) {
    for ($colonne = 1; $colonne <= 2; $colonne++) {
        echo "($ligne,$colonne) ";
    }
}
// (1,1) (1,2) (2,1) (2,2)
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap4,
    'title' => 'break, continue et boucles imbriquées',
    'content' => $theory4_3,
    'order_index' => 3,
    'estimated_time' => 12,
]);

// ================================================================
// CHAPITRE 5 : Tableaux indexés et associatifs
// ================================================================

$theory5_1 = <<<'HTML'
<h2>Créer un tableau indexé</h2>
<p>Un tableau indexé associe automatiquement chaque valeur à une clé numérique, en commençant à 0.</p>
HTML;
$theory5_1 .= "\n" . codeBlock(<<<'PHP'
<?php
$couleurs = ["rouge", "vert", "bleu"];

echo $couleurs[0]; // rouge
echo $couleurs[2]; // bleu

$couleurs[] = "jaune"; // ajoute un élément à la fin (index 3)
PHP) . <<<'HTML'

<h2>Fonctions courantes</h2>
<ul>
  <li><code>count($tableau)</code> : nombre d'éléments</li>
  <li><code>in_array($valeur, $tableau)</code> : teste la présence d'une valeur</li>
  <li><code>array_push($tableau, $valeur)</code> : ajoute un élément à la fin</li>
</ul>
HTML;
$theory5_1 .= "\n" . codeBlock(<<<'PHP'
<?php
$couleurs = ["rouge", "vert", "bleu"];

echo count($couleurs);                  // 3
var_dump(in_array("vert", $couleurs));   // bool(true)
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap5,
    'title' => 'Tableaux indexés',
    'content' => $theory5_1,
    'order_index' => 1,
    'estimated_time' => 10,
]);

$theory5_2 = <<<'HTML'
<h2>Créer un tableau associatif</h2>
<p>Un tableau associatif utilise des clés explicites (généralement des chaînes) au lieu d'index numériques automatiques.</p>
HTML;
$theory5_2 .= "\n" . codeBlock(<<<'PHP'
<?php
$utilisateur = [
    "nom" => "Dupont",
    "age" => 32,
    "ville" => "Paris",
];

echo $utilisateur["nom"]; // Dupont

$utilisateur["email"] = "dupont@example.com"; // ajoute une nouvelle clé
PHP) . <<<'HTML'

<h2>Vérifier l'existence d'une clé</h2>
<p><code>array_key_exists()</code> vérifie qu'une clé est bien définie dans le tableau, même si sa valeur est <code>null</code> — contrairement à <code>isset()</code>, qui renverrait <code>false</code> dans ce cas.</p>
HTML;
$theory5_2 .= "\n" . codeBlock(<<<'PHP'
<?php
$utilisateur = ["nom" => "Dupont", "age" => 32];

var_dump(array_key_exists("age", $utilisateur));   // bool(true)
var_dump(array_key_exists("email", $utilisateur)); // bool(false)
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap5,
    'title' => 'Tableaux associatifs',
    'content' => $theory5_2,
    'order_index' => 2,
    'estimated_time' => 10,
]);

$theory5_3 = <<<'HTML'
<h2>Modifier un tableau</h2>
<ul>
  <li><code>unset($tableau[$cle])</code> : supprime un élément</li>
  <li><code>array_merge($t1, $t2)</code> : fusionne deux tableaux</li>
  <li><code>array_keys($tableau)</code> / <code>array_values($tableau)</code> : récupère uniquement les clés ou les valeurs</li>
</ul>
HTML;
$theory5_3 .= "\n" . codeBlock(<<<'PHP'
<?php
$stock = ["pommes" => 10, "poires" => 5];

unset($stock["poires"]);
print_r($stock); // Array ( [pommes] => 10 )

$fusion = array_merge($stock, ["bananes" => 8]);
print_r($fusion); // Array ( [pommes] => 10 [bananes] => 8 )
PHP) . <<<'HTML'

<h2>print_r et var_export</h2>
<p>Contrairement à <code>echo</code>, qui ne sait pas afficher un tableau directement, <code>print_r()</code> affiche sa structure de façon lisible — très utile pour déboguer.</p>
HTML;
$theory5_3 .= "\n" . codeBlock(<<<'PHP'
<?php
$fruits = ["pomme", "banane"];
print_r($fruits);
// Array
// (
//     [0] => pomme
//     [1] => banane
// )
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap5,
    'title' => 'Modifier et afficher un tableau',
    'content' => $theory5_3,
    'order_index' => 3,
    'estimated_time' => 10,
]);

// ================================================================
// CHAPITRE 6 : Tableaux multidimensionnels et fonctions avancées
// ================================================================

$theory6_1 = <<<'HTML'
<h2>Un tableau de tableaux</h2>
<p>Un tableau multidimensionnel contient d'autres tableaux comme valeurs. C'est la structure naturelle pour représenter une liste d'enregistrements (par exemple, plusieurs personnes).</p>
HTML;
$theory6_1 .= "\n" . codeBlock(<<<'PHP'
<?php
$personnes = [
    ["nom" => "Alice", "age" => 28],
    ["nom" => "Bob", "age" => 34],
];

echo $personnes[0]["nom"]; // Alice
echo $personnes[1]["age"]; // 34

foreach ($personnes as $personne) {
    echo $personne["nom"] . " a " . $personne["age"] . " ans\n";
}
PHP) . <<<'HTML'

<h2>Une matrice (tableau à deux dimensions numériques)</h2>
HTML;
$theory6_1 .= "\n" . codeBlock(<<<'PHP'
<?php
$grille = [
    [1, 2, 3],
    [4, 5, 6],
];

echo $grille[1][2]; // 6 (ligne 1, colonne 2)
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap6,
    'title' => 'Tableaux multidimensionnels',
    'content' => $theory6_1,
    'order_index' => 1,
    'estimated_time' => 12,
]);

$theory6_2 = <<<'HTML'
<h2>array_map : transformer chaque élément</h2>
<p><code>array_map()</code> applique une fonction à chaque élément d'un tableau et retourne un nouveau tableau avec les résultats.</p>
HTML;
$theory6_2 .= "\n" . codeBlock(<<<'PHP'
<?php
$nombres = [1, 2, 3];
$doubles = array_map(fn($n) => $n * 2, $nombres);
print_r($doubles); // Array ( [0] => 2 [1] => 4 [2] => 6 )
PHP) . <<<'HTML'

<h2>array_filter : garder certains éléments</h2>
<p><code>array_filter()</code> ne conserve que les éléments pour lesquels la fonction retourne <code>true</code>.</p>
HTML;
$theory6_2 .= "\n" . codeBlock(<<<'PHP'
<?php
$nombres = [1, 2, 3, 4, 5, 6];
$pairs = array_filter($nombres, fn($n) => $n % 2 === 0);
print_r($pairs); // Array ( [1] => 2 [3] => 4 [5] => 6 )
PHP) . <<<'HTML'

<h2>array_reduce : réduire à une seule valeur</h2>
<p><code>array_reduce()</code> parcourt le tableau pour produire une seule valeur finale (un total, par exemple), en accumulant un résultat à chaque étape.</p>
HTML;
$theory6_2 .= "\n" . codeBlock(<<<'PHP'
<?php
$nombres = [1, 2, 3, 4];
$total = array_reduce($nombres, fn($acc, $n) => $acc + $n, 0);
echo $total; // 10
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap6,
    'title' => 'array_map, array_filter et array_reduce',
    'content' => $theory6_2,
    'order_index' => 2,
    'estimated_time' => 15,
]);

$theory6_3 = <<<'HTML'
<h2>Trier un tableau</h2>
<ul>
  <li><code>sort()</code> : trie les valeurs par ordre croissant (réindexe le tableau)</li>
  <li><code>rsort()</code> : trie par ordre décroissant (réindexe aussi)</li>
  <li><code>asort()</code> : trie un tableau associatif par valeur en conservant les clés</li>
</ul>
HTML;
$theory6_3 .= "\n" . codeBlock(<<<'PHP'
<?php
$notes = [12, 8, 17, 5];
sort($notes);
print_r($notes); // Array ( [0] => 5 [1] => 8 [2] => 12 [3] => 17 )
PHP) . <<<'HTML'

<h2>usort : trier avec sa propre règle</h2>
<p><code>usort()</code> accepte une fonction de comparaison personnalisée, indispensable pour trier des tableaux de tableaux (par exemple, des personnes par âge).</p>
HTML;
$theory6_3 .= "\n" . codeBlock(<<<'PHP'
<?php
$personnes = [
    ["nom" => "Alice", "age" => 28],
    ["nom" => "Bob", "age" => 19],
];

usort($personnes, fn($a, $b) => $a["age"] <=> $b["age"]);

foreach ($personnes as $p) {
    echo $p["nom"] . " ";
}
// Bob Alice (triés par âge croissant)
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap6,
    'title' => 'Trier un tableau (sort, rsort, usort)',
    'content' => $theory6_3,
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

// --- Chapitre 4 ---
$insertExercice->execute([
    'chapitre_id' => $chap4,
    'title' => "Table de multiplication avec for",
    'description' => "Utilisez une boucle for pour afficher une table de multiplication.",
    'instructions' => "Affichez la table de multiplication de 4, de 1 à 5, une ligne par résultat au format \"4 x 1 = 4\" (utilisez un saut de ligne \\n entre chaque ligne).",
    'starter_code' => <<<'PHP'
<?php

// TODO: boucle for de 1 à 5 qui affiche "4 x i = resultat"
PHP,
    'solution_code' => <<<'PHP'
<?php

for ($i = 1; $i <= 5; $i++) {
    echo "4 x $i = " . (4 * $i) . "\n";
}
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => $chap4,
    'title' => "Somme des nombres pairs avec continue",
    'description' => "Parcourez un tableau de nombres et cumulez uniquement les nombres pairs.",
    'instructions' => "À partir de \$nombres = [1, 2, 3, 4, 5, 6, 7, 8], utilisez une boucle foreach avec continue pour ignorer les nombres impairs, cumulez les pairs dans \$total, puis affichez \$total.",
    'starter_code' => <<<'PHP'
<?php

$nombres = [1, 2, 3, 4, 5, 6, 7, 8];
$total = 0;

// TODO: foreach + continue pour ne cumuler que les nombres pairs
// TODO: afficher $total
PHP,
    'solution_code' => <<<'PHP'
<?php

$nombres = [1, 2, 3, 4, 5, 6, 7, 8];
$total = 0;

foreach ($nombres as $nombre) {
    if ($nombre % 2 !== 0) {
        continue;
    }
    $total += $nombre;
}

echo $total;
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 2,
]);

// --- Chapitre 5 ---
$insertExercice->execute([
    'chapitre_id' => $chap5,
    'title' => "Manipuler un tableau indexé",
    'description' => "Ajoutez, comptez et vérifiez la présence d'éléments dans un tableau indexé.",
    'instructions' => "À partir de \$fruits = [\"pomme\", \"banane\"], ajoutez \"kiwi\" à la fin, affichez le nombre d'éléments avec count(), puis affichez (avec var_dump) si \"banane\" est présente avec in_array().",
    'starter_code' => <<<'PHP'
<?php

$fruits = ["pomme", "banane"];

// TODO: ajouter "kiwi" à la fin
// TODO: afficher count($fruits)
// TODO: var_dump(in_array("banane", $fruits))
PHP,
    'solution_code' => <<<'PHP'
<?php

$fruits = ["pomme", "banane"];

$fruits[] = "kiwi";

echo count($fruits);
var_dump(in_array("banane", $fruits));
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => $chap5,
    'title' => "Fiche utilisateur avec un tableau associatif",
    'description' => "Construisez et complétez un tableau associatif.",
    'instructions' => "Créez \$utilisateur avec les clés \"nom\" (\"Martin\") et \"age\" (40), ajoutez la clé \"ville\" (\"Nantes\"), puis affichez (avec var_dump) si la clé \"email\" existe avec array_key_exists().",
    'starter_code' => <<<'PHP'
<?php

// TODO: créer $utilisateur avec "nom" et "age"
// TODO: ajouter la clé "ville"
// TODO: var_dump(array_key_exists("email", $utilisateur))
PHP,
    'solution_code' => <<<'PHP'
<?php

$utilisateur = [
    "nom" => "Martin",
    "age" => 40,
];

$utilisateur["ville"] = "Nantes";

var_dump(array_key_exists("email", $utilisateur));
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 2,
]);

// --- Chapitre 6 ---
$insertExercice->execute([
    'chapitre_id' => $chap6,
    'title' => "Parcourir un tableau multidimensionnel",
    'description' => "Affichez les informations de plusieurs personnes stockées dans un tableau de tableaux.",
    'instructions' => "À partir de \$personnes = [[\"nom\" => \"Alice\", \"age\" => 28], [\"nom\" => \"Bob\", \"age\" => 34]], affichez pour chaque personne : \"Alice a 28 ans\" puis \"Bob a 34 ans\" (une ligne par personne, séparées par \\n).",
    'starter_code' => <<<'PHP'
<?php

$personnes = [
    ["nom" => "Alice", "age" => 28],
    ["nom" => "Bob", "age" => 34],
];

// TODO: foreach qui affiche "nom a age ans" pour chaque personne
PHP,
    'solution_code' => <<<'PHP'
<?php

$personnes = [
    ["nom" => "Alice", "age" => 28],
    ["nom" => "Bob", "age" => 34],
];

foreach ($personnes as $personne) {
    echo $personne["nom"] . " a " . $personne["age"] . " ans\n";
}
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => $chap6,
    'title' => "Filtrer et transformer avec array_filter/array_map",
    'description' => "Combinez array_filter et array_map pour transformer une liste de nombres.",
    'instructions' => "À partir de \$nombres = [1, 2, 3, 4, 5, 6], gardez uniquement les nombres pairs avec array_filter, doublez chaque valeur restante avec array_map, puis affichez le résultat avec print_r.",
    'starter_code' => <<<'PHP'
<?php

$nombres = [1, 2, 3, 4, 5, 6];

// TODO: filtrer les nombres pairs avec array_filter
// TODO: doubler chaque valeur restante avec array_map
// TODO: afficher le résultat avec print_r
PHP,
    'solution_code' => <<<'PHP'
<?php

$nombres = [1, 2, 3, 4, 5, 6];

$pairs = array_filter($nombres, fn($n) => $n % 2 === 0);
$doubles = array_map(fn($n) => $n * 2, $pairs);

print_r($doubles);
PHP,
    'difficulty' => 'medium',
    'points' => 20,
    'order_index' => 2,
]);

echo "✓ 6 exercices créés (2 par chapitre)\n";

echo "\n=== Module 2 créé avec succès (module_id=$moduleId) ===\n";
