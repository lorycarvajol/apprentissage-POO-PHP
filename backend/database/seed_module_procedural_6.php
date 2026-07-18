<?php

/**
 * Crée le Module 6 ("Pont vers la POO"), sixième et dernier module du tronc
 * commun PHP procédural (voir roadmap.txt, section "Extension en cours :
 * tronc commun PHP procédural"). Suppose que les Modules 1-5 ont déjà été
 * créés et occupent order_index 1 à 5.
 *
 * Ce module ne enseigne pas la POO elle-même (c'est le rôle du Module
 * "Fondamentaux de la POO" qui suit) : il fait le pont en montrant les
 * limites concrètes du procédural sur un cas qui grossit, puis en
 * rapprochant progressivement le style procédural du style objet
 * (tableau associatif "pseudo-objet" + fonctions qui le manipulent), sans
 * jamais utiliser le mot-clé `class`.
 *
 * Usage : php database/seed_module_procedural_6.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$pdo = Database::getConnection();

echo "=== Création du Module 6 : Pont vers la POO ===\n\n";

// ================================================================
// Garde-fou : ne pas rejouer le script si le module existe déjà
// ================================================================
$check = $pdo->prepare("SELECT id FROM modules WHERE title = :title");
$check->execute(['title' => 'Pont vers la POO']);
if ($check->fetch()) {
    echo "Le module 'Pont vers la POO' existe déjà, arrêt du script.\n";
    exit(0);
}

// ================================================================
// Décalage des modules dont order_index >= 6 pour libérer order_index=6
// ================================================================
$shifted = $pdo->exec("UPDATE modules SET order_index = order_index + 1 WHERE order_index >= 6");
echo "✓ $shifted module(s) décalés d'un cran pour libérer order_index=6\n";

// ================================================================
// MODULE 6
// ================================================================
$insertModule = $pdo->prepare(
    "INSERT INTO modules (title, description, order_index, is_published)
    VALUES (:title, :description, 6, 1)"
);
$insertModule->execute([
    'title' => 'Pont vers la POO',
    'description' => "Sixième et dernier module du tronc commun PHP procédural : comprendre pourquoi la programmation orientée objet existe, en observant les limites concrètes du procédural sur un cas qui grossit, avant d'aborder le module suivant, Fondamentaux de la POO.",
]);
$moduleId = (int) $pdo->lastInsertId();
echo "✓ Module créé (id=$moduleId, order_index=6)\n";

// ================================================================
// CHAPITRES
// ================================================================
$insertChapitre = $pdo->prepare(
    "INSERT INTO chapitres (module_id, title, description, order_index, is_published)
    VALUES (:module_id, :title, :description, :order_index, 1)"
);

$insertChapitre->execute([
    'module_id' => $moduleId,
    'title' => 'Pourquoi la POO ?',
    'description' => 'Les limites concrètes du procédural sur un cas qui grossit : duplication et état dispersé.',
    'order_index' => 1,
]);
$chap16 = (int) $pdo->lastInsertId();

$insertChapitre->execute([
    'module_id' => $moduleId,
    'title' => 'Structurer les données avant la POO',
    'description' => 'Le tableau associatif comme "pseudo-objet", et ses limites.',
    'order_index' => 2,
]);
$chap17 = (int) $pdo->lastInsertId();

$insertChapitre->execute([
    'module_id' => $moduleId,
    'title' => 'Premiers pas de refactorisation vers des classes',
    'description' => "Rapprocher le style procédural du style objet, en préparation du module Fondamentaux de la POO.",
    'order_index' => 3,
]);
$chap18 = (int) $pdo->lastInsertId();

echo "✓ 3 chapitres créés (ids: $chap16, $chap17, $chap18)\n";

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
// CHAPITRE 16 : Pourquoi la POO ?
// ================================================================

$theory16_1 = <<<'HTML'
<p>Tout ce qui a été vu jusqu'ici (variables, boucles, tableaux, fonctions) suffit pour écrire de vrais programmes. Mais quand un projet grossit, le style purement procédural montre ses limites. Prenons un cas concret : gérer plusieurs comptes bancaires.</p>

<h2>Version naïve : des variables séparées</h2>
<p>Sans structure, chaque compte devient une série de variables isolées.</p>
HTML;
$theory16_1 .= "\n" . codeBlock(<<<'PHP'
<?php
$titulaireCompte1 = "Dupont";
$soldeCompte1 = 1200;

$titulaireCompte2 = "Martin";
$soldeCompte2 = 800;

// Déposer 100€ sur le compte 1 : il faut recopier cette logique pour CHAQUE compte
$soldeCompte1 = $soldeCompte1 + 100;
// ... et si on ajoute un compte 3, il faut ré-écrire encore une fois la même logique
PHP) . <<<'HTML'

<h2>Le problème : la duplication</h2>
<p>Ajouter un compte 3 signifie dupliquer chaque variable et chaque bout de logique associé. Le code grossit proportionnellement au nombre de comptes, alors que la logique (déposer, retirer, afficher) est toujours exactement la même.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => $chap16,
    'title' => 'Un cas qui grossit : la duplication',
    'content' => $theory16_1,
    'order_index' => 1,
    'estimated_time' => 12,
]);

$theory16_2 = <<<'HTML'
<h2>État dispersé</h2>
<p>Même en évitant la duplication de variables grâce à un tableau, le problème se déplace : les données (le tableau) et le comportement (les fonctions qui le manipulent) restent deux choses séparées, et rien ne les garde ensemble.</p>
HTML;
$theory16_2 .= "\n" . codeBlock(<<<'PHP'
<?php
$compte = ["titulaire" => "Dupont", "solde" => 1200];

function deposer($compte, $montant) {
    $compte["solde"] += $montant; // ne modifie qu'une COPIE (passage par valeur)
    return $compte;
}

$compte = deposer($compte, 100); // il faut penser à réaffecter le résultat...
PHP) . <<<'HTML'

<p>Rien n'empêche non plus un autre bout de code d'accéder directement à <code>$compte["solde"]</code> et de le modifier sans passer par <code>deposer()</code>, en oubliant au passage une règle métier (par exemple, interdire un solde négatif). Les données sont "ouvertes à tous vents", sans aucune protection.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => $chap16,
    'title' => 'État dispersé et données non protégées',
    'content' => $theory16_2,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory16_3 = <<<'HTML'
<h2>Ce que la POO propose</h2>
<p>La programmation orientée objet répond directement à ces deux problèmes : elle regroupe les données <strong>et</strong> le comportement qui les manipule dans une seule unité (une <strong>classe</strong>), et permet de protéger ces données pour qu'elles ne soient modifiées que par les règles prévues.</p>

<figure class="theory-image size-large">
  <img src="/images/module1-chap1/procedural-vs-oop.png" alt="Comparaison entre programmation procédurale (instructions et données séparées) et programmation orientée objet (données et méthodes regroupées dans des objets)" />
  <figcaption>Figure 1 : Programmation procédurale vs orientée objet</figcaption>
</figure>

<p>Ce schéma vous est familier : c'est exactement la comparaison qui ouvre le module suivant, "Fondamentaux de la POO". Les deux chapitres qui suivent préparent concrètement ce passage, sans encore utiliser le mot-clé <code>class</code>.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => $chap16,
    'title' => 'Ce que la POO propose',
    'content' => $theory16_3,
    'order_index' => 3,
    'estimated_time' => 10,
]);

// ================================================================
// CHAPITRE 17 : Structurer les données avant la POO
// ================================================================

$theory17_1 = <<<'HTML'
<h2>Le tableau associatif comme "pseudo-objet"</h2>
<p>Un tableau associatif peut déjà regrouper les données d'une même entité, un peu comme le ferait un objet — c'est un premier pas naturel, avant même de connaître le mot-clé <code>class</code>.</p>
HTML;
$theory17_1 .= "\n" . codeBlock(<<<'PHP'
<?php
$compte = [
    "titulaire" => "Dupont",
    "solde" => 1200,
];

echo $compte["titulaire"] . " : " . $compte["solde"] . "€";
// Dupont : 1200€
PHP) . <<<'HTML'

<p>On peut même regrouper plusieurs comptes dans un tableau de "pseudo-objets", exactement comme au Module 2 (tableaux multidimensionnels) :</p>
HTML;
$theory17_1 .= "\n" . codeBlock(<<<'PHP'
<?php
$comptes = [
    ["titulaire" => "Dupont", "solde" => 1200],
    ["titulaire" => "Martin", "solde" => 800],
];
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap17,
    'title' => 'Le tableau associatif comme "pseudo-objet"',
    'content' => $theory17_1,
    'order_index' => 1,
    'estimated_time' => 10,
]);

$theory17_2 = <<<'HTML'
<h2>Des fonctions qui opèrent sur le pseudo-objet</h2>
<p>Pour qu'une fonction modifie réellement le tableau plutôt qu'une copie, on utilise le passage par référence (<code>&amp;</code>, vu au Module 3) : c'est la façon la plus proche, en procédural, de ce qu'une méthode fera plus tard sur un objet.</p>
HTML;
$theory17_2 .= "\n" . codeBlock(<<<'PHP'
<?php
function deposer(&$compte, $montant) {
    $compte["solde"] += $montant;
}

$compte = ["titulaire" => "Dupont", "solde" => 1200];

deposer($compte, 100);
echo $compte["solde"]; // 1300 (le tableau d'origine a bien été modifié)
PHP) . <<<'HTML'

<p>C'est déjà un net progrès par rapport à la version du chapitre précédent (qui oubliait de réaffecter le résultat) : la fonction et la donnée qu'elle manipule commencent à fonctionner comme un vrai duo.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => $chap17,
    'title' => 'Manipuler un pseudo-objet par référence',
    'content' => $theory17_2,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory17_3 = <<<'HTML'
<h2>Les limites de cette approche</h2>
<p>Le tableau associatif ressemble à un objet, mais il lui manque des garanties essentielles :</p>
<ul>
  <li><strong>Aucune structure garantie</strong> : rien n'empêche d'oublier la clé <code>"solde"</code> dans un des comptes, ou de faire une faute de frappe (<code>"sold"</code>) — l'erreur ne sera détectée qu'à l'exécution, en cherchant une clé qui n'existe pas.</li>
  <li><strong>Aucune protection</strong> : n'importe quel bout de code peut écrire directement <code>$compte["solde"] = -500;</code>, en contournant complètement la fonction <code>deposer()</code> et ses règles.</li>
  <li><strong>Le lien entre données et comportement reste artificiel</strong> : rien ne rattache formellement <code>$compte</code> à la fonction <code>deposer()</code> ; il faut se souvenir soi-même de "quelles fonctions vont avec quel tableau".</li>
</ul>
<p>Une classe apporte précisément ces trois garanties : une structure fixe (les propriétés déclarées), une protection possible (visibilité <code>private</code>/<code>protected</code>), et un lien explicite entre les données et le comportement (les méthodes appartiennent à la classe). C'est l'objet du module suivant.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => $chap17,
    'title' => 'Les limites du pseudo-objet',
    'content' => $theory17_3,
    'order_index' => 3,
    'estimated_time' => 10,
]);

// ================================================================
// CHAPITRE 18 : Premiers pas de refactorisation vers des classes
// ================================================================

$theory18_1 = <<<'HTML'
<h2>Une fonction "constructeur"</h2>
<p>Une fonction qui construit et retourne un pseudo-objet joue déjà, en pratique, le rôle qu'un <strong>constructeur</strong> jouera dans une classe.</p>
HTML;
$theory18_1 .= "\n" . codeBlock(<<<'PHP'
<?php
function creerCompte($titulaire, $soldeInitial) {
    return [
        "titulaire" => $titulaire,
        "solde" => $soldeInitial,
    ];
}

$compte1 = creerCompte("Dupont", 1200);
$compte2 = creerCompte("Martin", 800);
PHP) . <<<'HTML'

<p>Comparez avec ce à quoi ressemblera ce même exemple en POO (aperçu du module suivant, ne l'écrivez pas encore vous-même) :</p>
HTML;
$theory18_1 .= "\n" . codeBlock(<<<'PHP'
<?php
class CompteBancaire {
    public function __construct(
        private string $titulaire,
        private float $solde
    ) {}
}

$compte1 = new CompteBancaire("Dupont", 1200);
$compte2 = new CompteBancaire("Martin", 800);
PHP) . <<<'HTML'

<p><code>creerCompte()</code> et <code>__construct()</code> jouent exactement le même rôle : recevoir des valeurs initiales et produire une entité prête à l'emploi.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => $chap18,
    'title' => 'De la fonction "constructeur" au vrai constructeur',
    'content' => $theory18_1,
    'order_index' => 1,
    'estimated_time' => 12,
]);

$theory18_2 = <<<'HTML'
<h2>Des fonctions qui devienDront des méthodes</h2>
<p>Une fonction qui prend systématiquement le pseudo-objet en premier paramètre (souvent par référence) joue déjà le rôle qu'une <strong>méthode</strong> jouera dans une classe.</p>
HTML;
$theory18_2 .= "\n" . codeBlock(<<<'PHP'
<?php
function deposer(&$compte, $montant) {
    $compte["solde"] += $montant;
}

function afficherSolde($compte) {
    return $compte["titulaire"] . " : " . $compte["solde"] . "€";
}

$compte1 = creerCompte("Dupont", 1200);
deposer($compte1, 100);
echo afficherSolde($compte1); // Dupont : 1300€
PHP) . <<<'HTML'

<p>En POO (aperçu, toujours à venir dans le module suivant), ces mêmes fonctions deviendront des méthodes qui n'ont plus besoin de recevoir le compte en paramètre : elles y accèdent directement via <code>$this</code>.</p>
HTML;
$theory18_2 .= "\n" . codeBlock(<<<'PHP'
<?php
$compte1->deposer(100);
echo $compte1->afficherSolde(); // Dupont : 1300€
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap18,
    'title' => 'Des fonctions qui deviendront des méthodes',
    'content' => $theory18_2,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory18_3 = <<<'HTML'
<h2>Ce qui vous attend dans le module suivant</h2>
<p>Vous avez maintenant tous les réflexes procéduraux nécessaires : variables, structures de contrôle, boucles, tableaux, fonctions, gestion des erreurs. Le module "Fondamentaux de la POO" reprend exactement les exemples de ce chapitre (comptes, dépôts) pour introduire :</p>
<ul>
  <li>Le mot-clé <code>class</code> et l'instanciation avec <code>new</code></li>
  <li>Les <strong>propriétés</strong> (remplacent les clés du tableau, mais avec une structure garantie)</li>
  <li>Les <strong>méthodes</strong> (remplacent les fonctions, mais rattachées formellement à la classe)</li>
  <li>Le <strong>constructeur</strong> <code>__construct()</code> (remplace la fonction "creerXxx")</li>
  <li>La <strong>visibilité</strong> (<code>private</code>/<code>protected</code>/<code>public</code>), qui apporte enfin la protection des données qui manquait au pseudo-objet</li>
</ul>
<p>Rien de tout cela n'est une nouvelle façon de penser : c'est une manière plus sûre et plus structurée d'exprimer ce que vous savez déjà faire.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => $chap18,
    'title' => 'Ce qui vous attend dans le module suivant',
    'content' => $theory18_3,
    'order_index' => 3,
    'estimated_time' => 8,
]);

echo "✓ 9 théories créées (3 par chapitre)\n";

// ================================================================
// EXERCICES
// ================================================================
$insertExercice = $pdo->prepare(
    "INSERT INTO exercices (chapitre_id, title, description, instructions, starter_code, solution_code, difficulty, points, order_index)
    VALUES (:chapitre_id, :title, :description, :instructions, :starter_code, :solution_code, :difficulty, :points, :order_index)"
);

// --- Chapitre 16 ---
$insertExercice->execute([
    'chapitre_id' => $chap16,
    'title' => "Remplacer des variables séparées par un tableau",
    'description' => "Refactorisez des variables séparées et dupliquées en un tableau unique.",
    'instructions' => "Remplacez \$soldeCompte1 = 500, \$soldeCompte2 = 300, \$soldeCompte3 = 800 par un tableau \$soldes = [500, 300, 800], puis affichez la somme totale des soldes avec array_sum().",
    'starter_code' => <<<'PHP'
<?php

// TODO: remplacer par un tableau $soldes = [500, 300, 800]
// TODO: afficher la somme totale avec array_sum()
PHP,
    'solution_code' => <<<'PHP'
<?php

$soldes = [500, 300, 800];

echo array_sum($soldes);
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => $chap16,
    'title' => "Regrouper les informations d'un compte",
    'description' => "Regroupez des variables séparées représentant un même compte en un tableau associatif.",
    'instructions' => "À partir de \$titulaire = \"Dupont\" et \$solde = 1200 (variables séparées), regroupez-les dans un tableau associatif \$compte avec les clés \"titulaire\" et \"solde\", puis affichez \"Dupont : 1200€\" en lisant les valeurs depuis \$compte.",
    'starter_code' => <<<'PHP'
<?php

$titulaire = "Dupont";
$solde = 1200;

// TODO: regrouper dans $compte = ["titulaire" => ..., "solde" => ...]
// TODO: afficher "Dupont : 1200€" en lisant $compte
PHP,
    'solution_code' => <<<'PHP'
<?php

$titulaire = "Dupont";
$solde = 1200;

$compte = ["titulaire" => $titulaire, "solde" => $solde];

echo $compte["titulaire"] . " : " . $compte["solde"] . "€";
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 2,
]);

// --- Chapitre 17 ---
$insertExercice->execute([
    'chapitre_id' => $chap17,
    'title' => "Modifier un pseudo-objet par référence",
    'description' => "Écrivez une fonction qui modifie réellement un tableau associatif passé en argument.",
    'instructions' => "Écrivez deposer(&\$compte, \$montant) qui ajoute \$montant à \$compte[\"solde\"]. Créez \$compte = [\"titulaire\" => \"Dupont\", \"solde\" => 1200], appelez deposer(\$compte, 100), puis affichez \$compte[\"solde\"].",
    'starter_code' => <<<'PHP'
<?php

// TODO: définir deposer(&$compte, $montant)

$compte = ["titulaire" => "Dupont", "solde" => 1200];
deposer($compte, 100);
echo $compte["solde"];
PHP,
    'solution_code' => <<<'PHP'
<?php

function deposer(&$compte, $montant) {
    $compte["solde"] += $montant;
}

$compte = ["titulaire" => "Dupont", "solde" => 1200];
deposer($compte, 100);
echo $compte["solde"];
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => $chap17,
    'title' => "Une liste de pseudo-objets",
    'description' => "Parcourez un tableau de pseudo-objets pour calculer un total.",
    'instructions' => "À partir de \$comptes = [[\"titulaire\" => \"Dupont\", \"solde\" => 1200], [\"titulaire\" => \"Martin\", \"solde\" => 800]], additionnez le solde de chaque compte dans \$total avec une boucle foreach, puis affichez \$total.",
    'starter_code' => <<<'PHP'
<?php

$comptes = [
    ["titulaire" => "Dupont", "solde" => 1200],
    ["titulaire" => "Martin", "solde" => 800],
];

// TODO: foreach qui cumule le solde de chaque compte dans $total
// TODO: afficher $total
PHP,
    'solution_code' => <<<'PHP'
<?php

$comptes = [
    ["titulaire" => "Dupont", "solde" => 1200],
    ["titulaire" => "Martin", "solde" => 800],
];

$total = 0;
foreach ($comptes as $compte) {
    $total += $compte["solde"];
}

echo $total;
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 2,
]);

// --- Chapitre 18 ---
$insertExercice->execute([
    'chapitre_id' => $chap18,
    'title' => "Une fonction \"constructeur\"",
    'description' => "Écrivez une fonction qui construit un pseudo-objet, comme le fera bientôt un vrai constructeur.",
    'instructions' => "Écrivez creerCompte(\$titulaire, \$soldeInitial) qui retourne un tableau [\"titulaire\" => ..., \"solde\" => ...]. Utilisez-la pour créer \$compte1 (\"Dupont\", 1200) et \$compte2 (\"Martin\", 800), puis affichez le titulaire et le solde des deux comptes (une ligne par compte, séparées par \\n).",
    'starter_code' => <<<'PHP'
<?php

// TODO: définir creerCompte($titulaire, $soldeInitial)

$compte1 = creerCompte("Dupont", 1200);
$compte2 = creerCompte("Martin", 800);

echo $compte1["titulaire"] . " : " . $compte1["solde"] . "€\n";
echo $compte2["titulaire"] . " : " . $compte2["solde"] . "€\n";
PHP,
    'solution_code' => <<<'PHP'
<?php

function creerCompte($titulaire, $soldeInitial) {
    return [
        "titulaire" => $titulaire,
        "solde" => $soldeInitial,
    ];
}

$compte1 = creerCompte("Dupont", 1200);
$compte2 = creerCompte("Martin", 800);

echo $compte1["titulaire"] . " : " . $compte1["solde"] . "€\n";
echo $compte2["titulaire"] . " : " . $compte2["solde"] . "€\n";
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => $chap18,
    'title' => "Regrouper création et comportement",
    'description' => "Combinez une fonction \"constructeur\" et une fonction \"méthode\" pour créer puis faire évoluer un compte.",
    'instructions' => "Réutilisez creerCompte(\$titulaire, \$soldeInitial) et deposer(&\$compte, \$montant). Créez \$compte = creerCompte(\"Nadia\", 500), déposez 250 avec deposer(), puis affichez \"Nadia : 750€\".",
    'starter_code' => <<<'PHP'
<?php

// TODO: définir creerCompte($titulaire, $soldeInitial)
// TODO: définir deposer(&$compte, $montant)

$compte = creerCompte("Nadia", 500);
deposer($compte, 250);
echo $compte["titulaire"] . " : " . $compte["solde"] . "€";
PHP,
    'solution_code' => <<<'PHP'
<?php

function creerCompte($titulaire, $soldeInitial) {
    return [
        "titulaire" => $titulaire,
        "solde" => $soldeInitial,
    ];
}

function deposer(&$compte, $montant) {
    $compte["solde"] += $montant;
}

$compte = creerCompte("Nadia", 500);
deposer($compte, 250);
echo $compte["titulaire"] . " : " . $compte["solde"] . "€";
PHP,
    'difficulty' => 'medium',
    'points' => 20,
    'order_index' => 2,
]);

echo "✓ 6 exercices créés (2 par chapitre)\n";

echo "\n=== Module 6 créé avec succès (module_id=$moduleId) ===\n";
