<?php

/**
 * Crée le Module 5 ("Entrées, erreurs et fichiers"), cinquième module du
 * tronc commun PHP procédural (voir roadmap.txt, section "Extension en
 * cours : tronc commun PHP procédural"). Suppose que les Modules 1-4 ont
 * déjà été créés et occupent order_index 1 à 4.
 *
 * Note sur le chapitre 14 ($_GET/$_POST/$_SESSION) : en exécution CLI (donc
 * dans le sandbox de CodeExecutionService), $_GET/$_POST sont de simples
 * tableaux vides par défaut, mais rien n'empêche de les peupler
 * manuellement dans le script (comme le ferait PHP-FPM à partir d'une vraie
 * requête HTTP) — les exercices utilisent cette astuce pour rester
 * réellement exécutables. $_SESSION nécessiterait session_start(), qui
 * écrit un fichier de session hors du dossier scratch autorisé par
 * open_basedir : la théorie l'explique, mais aucun exercice ne l'utilise.
 *
 * Note sur le chapitre 15 (fichiers) : fopen/fwrite/file_get_contents/
 * file_put_contents sont dans la liste disable_functions de
 * CodeExecutionService (accès fichier interdit dans le sandbox). La théorie
 * explique la vraie syntaxe de lecture/écriture de fichiers (utile pour un
 * vrai projet), mais les exercices ne portent que sur json_encode/
 * json_decode (seule partie du chapitre réellement exécutable ici).
 *
 * Usage : php database/seed_module_procedural_5.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$pdo = Database::getConnection();

echo "=== Création du Module 5 : Entrées, erreurs et fichiers ===\n\n";

// ================================================================
// Garde-fou : ne pas rejouer le script si le module existe déjà
// ================================================================
$check = $pdo->prepare("SELECT id FROM modules WHERE title = :title");
$check->execute(['title' => 'Entrées, erreurs et fichiers']);
if ($check->fetch()) {
    echo "Le module 'Entrées, erreurs et fichiers' existe déjà, arrêt du script.\n";
    exit(0);
}

// ================================================================
// Décalage des modules dont order_index >= 5 pour libérer order_index=5
// ================================================================
$shifted = $pdo->exec("UPDATE modules SET order_index = order_index + 1 WHERE order_index >= 5");
echo "✓ $shifted module(s) décalés d'un cran pour libérer order_index=5\n";

// ================================================================
// MODULE 5
// ================================================================
$insertModule = $pdo->prepare(
    "INSERT INTO modules (title, description, order_index, is_published)
    VALUES (:title, :description, 5, 1)"
);
$insertModule->execute([
    'title' => 'Entrées, erreurs et fichiers',
    'description' => "Cinquième module du tronc commun PHP procédural : gérer les erreurs avec try/catch, traiter les données envoyées par un formulaire, et manipuler des données au format JSON.",
]);
$moduleId = (int) $pdo->lastInsertId();
echo "✓ Module créé (id=$moduleId, order_index=5)\n";

// ================================================================
// CHAPITRES
// ================================================================
$insertChapitre = $pdo->prepare(
    "INSERT INTO chapitres (module_id, title, description, order_index, is_published)
    VALUES (:module_id, :title, :description, :order_index, 1)"
);

$insertChapitre->execute([
    'module_id' => $moduleId,
    'title' => 'Gestion des erreurs en procédural',
    'description' => 'try/catch/finally, lever ses propres exceptions, et valider des entrées.',
    'order_index' => 1,
]);
$chap13 = (int) $pdo->lastInsertId();

$insertChapitre->execute([
    'module_id' => $moduleId,
    'title' => 'Superglobales et formulaires',
    'description' => '$_GET, $_POST, $_SESSION et la validation basique des données reçues.',
    'order_index' => 2,
]);
$chap14 = (int) $pdo->lastInsertId();

$insertChapitre->execute([
    'module_id' => $moduleId,
    'title' => 'Fichiers et données',
    'description' => "Lecture/écriture de fichiers et échange de données au format JSON.",
    'order_index' => 3,
]);
$chap15 = (int) $pdo->lastInsertId();

echo "✓ 3 chapitres créés (ids: $chap13, $chap14, $chap15)\n";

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
// CHAPITRE 13 : Gestion des erreurs en procédural
// ================================================================

$theory13_1 = <<<'HTML'
<h2>try, catch et finally</h2>
<p>Certaines opérations peuvent échouer à l'exécution (division par zéro, fichier manquant, donnée invalide...). PHP signale cet échec en lançant une <strong>exception</strong>. Le bloc <code>try</code> contient le code à risque, <code>catch</code> intercepte l'exception si elle survient, et <code>finally</code> (optionnel) s'exécute dans tous les cas, qu'il y ait eu une exception ou non.</p>
HTML;
$theory13_1 .= "\n" . codeBlock(<<<'PHP'
<?php
try {
    $resultat = intdiv(10, 0); // lève une DivisionByZeroError
    echo "Résultat : $resultat";
} catch (DivisionByZeroError $e) {
    echo "Erreur : " . $e->getMessage();
} finally {
    echo "\nOpération terminée.";
}
// Erreur : Division by zero
// Opération terminée.
PHP) . <<<'HTML'

<p>Sans le <code>try/catch</code>, cette division par zéro aurait arrêté le script avec une erreur fatale non gérée.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => $chap13,
    'title' => 'try, catch et finally',
    'content' => $theory13_1,
    'order_index' => 1,
    'estimated_time' => 12,
]);

$theory13_2 = <<<'HTML'
<h2>Lancer sa propre exception</h2>
<p>On peut aussi provoquer volontairement une exception avec <code>throw</code>, typiquement pour signaler qu'une fonction a reçu une donnée invalide.</p>
HTML;
$theory13_2 .= "\n" . codeBlock(<<<'PHP'
<?php
function verifierAge(int $age): void {
    if ($age < 0) {
        throw new InvalidArgumentException("L'âge ne peut pas être négatif.");
    }
    echo "Âge valide : $age\n";
}

try {
    verifierAge(25);   // Âge valide : 25
    verifierAge(-5);   // lève l'exception
} catch (InvalidArgumentException $e) {
    echo "Erreur : " . $e->getMessage();
}
PHP) . <<<'HTML'

<p><code>InvalidArgumentException</code> est une des classes d'exception prédéfinies par PHP ; on peut aussi utiliser la classe générique <code>Exception</code>, ou créer sa propre classe qui en hérite.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => $chap13,
    'title' => 'Lancer ses propres exceptions',
    'content' => $theory13_2,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory13_3 = <<<'HTML'
<h2>Valider une entrée avant de l'utiliser</h2>
<p>Beaucoup d'erreurs s'évitent en amont, en validant une donnée avant de l'utiliser plutôt qu'en attendant qu'elle provoque une exception plus loin dans le code.</p>
<ul>
  <li><code>empty($valeur)</code> : vrai si la valeur est vide, nulle, "0" ou non définie</li>
  <li><code>is_numeric($valeur)</code> : vrai si la valeur est un nombre ou une chaîne numérique</li>
  <li><code>filter_var($valeur, FILTER_VALIDATE_EMAIL)</code> : valide un format (ici, une adresse email), retourne la valeur si valide ou <code>false</code> sinon</li>
</ul>
HTML;
$theory13_3 .= "\n" . codeBlock(<<<'PHP'
<?php
$age = "trente";

if (!is_numeric($age)) {
    echo "L'âge doit être un nombre.";
} else {
    echo "Âge : " . (int) $age;
}
// L'âge doit être un nombre.

var_dump(filter_var("contact@exemple.com", FILTER_VALIDATE_EMAIL)); // string("contact@exemple.com")
var_dump(filter_var("pas-un-email", FILTER_VALIDATE_EMAIL));        // bool(false)
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap13,
    'title' => 'Valider une entrée avant de l\'utiliser',
    'content' => $theory13_3,
    'order_index' => 3,
    'estimated_time' => 12,
]);

// ================================================================
// CHAPITRE 14 : Superglobales et formulaires
// ================================================================

$theory14_1 = <<<'HTML'
<h2>$_GET et $_POST</h2>
<p>Quand un formulaire HTML est soumis, ou qu'une page est appelée avec des paramètres dans l'URL, PHP remplit automatiquement les tableaux superglobaux <code>$_GET</code> (paramètres d'URL, méthode GET) et <code>$_POST</code> (données de formulaire, méthode POST).</p>
HTML;
$theory14_1 .= "\n" . codeBlock(<<<'PHP'
<?php
// Pour l'URL : page.php?pseudo=Camille
echo $_GET['pseudo']; // Camille

// Pour un <form method="POST"> avec un champ <input name="email">
echo $_POST['email'];
PHP) . <<<'HTML'

<p>Toujours vérifier qu'une clé existe avant de la lire (avec <code>isset()</code>), car un champ peut être absent si l'utilisateur ne l'a pas rempli, ou si la page est appelée sans ce paramètre.</p>
HTML;
$theory14_1 .= "\n" . codeBlock(<<<'PHP'
<?php
$pseudo = isset($_GET['pseudo']) ? $_GET['pseudo'] : "Invité";
echo $pseudo;
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap14,
    'title' => '$_GET et $_POST',
    'content' => $theory14_1,
    'order_index' => 1,
    'estimated_time' => 10,
]);

$theory14_2 = <<<'HTML'
<h2>$_SESSION : conserver une donnée entre plusieurs requêtes</h2>
<p>Contrairement à <code>$_GET</code>/<code>$_POST</code>, qui ne contiennent que les données d'une seule requête, <code>$_SESSION</code> permet de conserver une information tout au long de la visite d'un utilisateur (par exemple, son identifiant une fois connecté), grâce à un cookie de session envoyé par le serveur.</p>
HTML;
$theory14_2 .= "\n" . codeBlock(<<<'PHP'
<?php
session_start(); // à appeler avant tout affichage, sur chaque page qui utilise $_SESSION

$_SESSION['utilisateur'] = "Camille"; // stocke une valeur

// Sur une page suivante, après un nouveau session_start() :
echo $_SESSION['utilisateur']; // Camille
PHP) . <<<'HTML'

<p><code>session_start()</code> doit être appelée avant le moindre affichage (même un espace en dehors des balises PHP), car elle envoie un en-tête HTTP. C'est ce mécanisme qui permet, par exemple, de garder un utilisateur connecté d'une page à l'autre sans qu'il se reconnecte à chaque clic.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => $chap14,
    'title' => '$_SESSION et le maintien d\'état',
    'content' => $theory14_2,
    'order_index' => 2,
    'estimated_time' => 10,
]);

$theory14_3 = <<<'HTML'
<h2>Valider les données reçues</h2>
<p>Une donnée envoyée par un utilisateur (via <code>$_GET</code>/<code>$_POST</code>) ne doit jamais être utilisée telle quelle : il faut vérifier qu'elle existe, qu'elle n'est pas vide, et qu'elle a le bon format avant de s'en servir.</p>
HTML;
$theory14_3 .= "\n" . codeBlock(<<<'PHP'
<?php
$_POST['email'] = "camille@exemple.com"; // (normalement rempli par le formulaire soumis)

if (!isset($_POST['email']) || empty($_POST['email'])) {
    echo "L'email est obligatoire.";
} elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    echo "Format d'email invalide.";
} else {
    echo "Email valide : " . $_POST['email'];
}
// Email valide : camille@exemple.com
PHP) . <<<'HTML'

<p>Cette validation en trois étapes (présence, non-vide, format) est un réflexe à appliquer systématiquement à toute donnée qui vient de l'extérieur du script.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => $chap14,
    'title' => 'Valider les données reçues',
    'content' => $theory14_3,
    'order_index' => 3,
    'estimated_time' => 12,
]);

// ================================================================
// CHAPITRE 15 : Fichiers et données
// ================================================================

$theory15_1 = <<<'HTML'
<h2>Lire et écrire un fichier</h2>
<p><code>file_put_contents($chemin, $contenu)</code> écrit directement une chaîne dans un fichier (en le créant s'il n'existe pas), et <code>file_get_contents($chemin)</code> lit tout le contenu d'un fichier sous forme de chaîne. Ce sont les fonctions les plus simples pour manipuler un fichier texte en une seule opération.</p>
HTML;
$theory15_1 .= "\n" . codeBlock(<<<'PHP'
<?php
file_put_contents("notes.txt", "Première ligne\n");
echo file_get_contents("notes.txt"); // Première ligne
PHP) . <<<'HTML'

<h2>fopen, fwrite et fclose</h2>
<p>Pour un contrôle plus fin (écrire progressivement, ajouter à la fin d'un fichier plutôt que l'écraser...), on ouvre explicitement un <strong>pointeur de fichier</strong> avec <code>fopen()</code>, on écrit avec <code>fwrite()</code>, puis on referme avec <code>fclose()</code> pour libérer la ressource.</p>
HTML;
$theory15_1 .= "\n" . codeBlock(<<<'PHP'
<?php
$fichier = fopen("notes.txt", "a"); // "a" = append, ajoute à la fin sans écraser
fwrite($fichier, "Deuxième ligne\n");
fclose($fichier);
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap15,
    'title' => 'Lire et écrire un fichier',
    'content' => $theory15_1,
    'order_index' => 1,
    'estimated_time' => 10,
]);

$theory15_2 = <<<'HTML'
<h2>json_encode : d'un tableau PHP vers du JSON</h2>
<p>JSON (JavaScript Object Notation) est un format texte standard pour échanger des données structurées, notamment avec une API. <code>json_encode()</code> convertit un tableau (ou un objet) PHP en chaîne JSON.</p>
HTML;
$theory15_2 .= "\n" . codeBlock(<<<'PHP'
<?php
$utilisateur = [
    "nom" => "Dupont",
    "age" => 32,
    "actif" => true,
];

echo json_encode($utilisateur);
// {"nom":"Dupont","age":32,"actif":true}
PHP) . <<<'HTML'

<p>Avec l'option <code>JSON_PRETTY_PRINT</code>, le résultat est indenté et donc plus lisible pour un humain (utile en débogage, moins nécessaire pour un échange machine à machine).</p>
HTML;
$theory15_2 .= "\n" . codeBlock(<<<'PHP'
<?php
echo json_encode($utilisateur, JSON_PRETTY_PRINT);
PHP);

$insertTheory->execute([
    'chapitre_id' => $chap15,
    'title' => 'json_encode : tableau PHP vers JSON',
    'content' => $theory15_2,
    'order_index' => 2,
    'estimated_time' => 10,
]);

$theory15_3 = <<<'HTML'
<h2>json_decode : du JSON vers un tableau (ou un objet) PHP</h2>
<p><code>json_decode()</code> fait l'inverse de <code>json_encode()</code> : elle transforme une chaîne JSON en donnée PHP. Le deuxième argument, mis à <code>true</code>, force le résultat à être un tableau associatif plutôt qu'un objet <code>stdClass</code> — souvent plus pratique à manipuler.</p>
HTML;
$theory15_3 .= "\n" . codeBlock(<<<'PHP'
<?php
$json = '{"nom":"Dupont","age":32,"actif":true}';

$tableau = json_decode($json, true);
echo $tableau["nom"]; // Dupont
echo $tableau["age"]; // 32

$objet = json_decode($json); // sans "true" : objet stdClass
echo $objet->nom; // Dupont
PHP) . <<<'HTML'

<p>Ce mécanisme est la base des échanges de données avec une API REST : on envoie et on reçoit du JSON, que <code>json_encode</code>/<code>json_decode</code> traduisent vers et depuis les structures de données PHP habituelles.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => $chap15,
    'title' => 'json_decode : JSON vers tableau PHP',
    'content' => $theory15_3,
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

// --- Chapitre 13 ---
$insertExercice->execute([
    'chapitre_id' => $chap13,
    'title' => "Capturer une division par zéro",
    'description' => "Utilisez try/catch pour intercepter une erreur de division par zéro.",
    'instructions' => "Dans un bloc try, appelez intdiv(10, 0). Dans le catch (DivisionByZeroError \$e), affichez \"Erreur : \" suivi de \$e->getMessage().",
    'starter_code' => <<<'PHP'
<?php

// TODO: try { intdiv(10, 0); } catch (DivisionByZeroError $e) { ... }
PHP,
    'solution_code' => <<<'PHP'
<?php

try {
    intdiv(10, 0);
} catch (DivisionByZeroError $e) {
    echo "Erreur : " . $e->getMessage();
}
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => $chap13,
    'title' => "Lancer une exception personnalisée",
    'description' => "Écrivez une fonction qui lance une exception si un paramètre est invalide.",
    'instructions' => "Écrivez verifierAge(\$age) qui lève une InvalidArgumentException avec le message \"Âge invalide\" si \$age < 0. Appelez-la avec -5 dans un try/catch, et affichez \"Erreur : \" suivi du message capturé.",
    'starter_code' => <<<'PHP'
<?php

// TODO: définir verifierAge($age) qui lève une InvalidArgumentException si $age < 0

try {
    verifierAge(-5);
} catch (InvalidArgumentException $e) {
    echo "Erreur : " . $e->getMessage();
}
PHP,
    'solution_code' => <<<'PHP'
<?php

function verifierAge($age) {
    if ($age < 0) {
        throw new InvalidArgumentException("Âge invalide");
    }
}

try {
    verifierAge(-5);
} catch (InvalidArgumentException $e) {
    echo "Erreur : " . $e->getMessage();
}
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 2,
]);

// --- Chapitre 14 ---
$insertExercice->execute([
    'chapitre_id' => $chap14,
    'title' => "Lire et valider un paramètre GET",
    'description' => "Simulez et validez une donnée reçue via \$_GET.",
    'instructions' => "\$_GET['pseudo'] est déjà rempli avec \"Camille\" (comme le ferait une vraie requête ?pseudo=Camille). Vérifiez sa présence avec isset(), puis affichez \"Bienvenue, Camille\" si présent, sinon \"Pseudo manquant\".",
    'starter_code' => <<<'PHP'
<?php

$_GET['pseudo'] = "Camille"; // simule une requête ?pseudo=Camille

// TODO: vérifier isset($_GET['pseudo']) et afficher le bon message
PHP,
    'solution_code' => <<<'PHP'
<?php

$_GET['pseudo'] = "Camille";

if (isset($_GET['pseudo'])) {
    echo "Bienvenue, " . $_GET['pseudo'];
} else {
    echo "Pseudo manquant";
}
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => $chap14,
    'title' => "Valider un email envoyé en POST",
    'description' => "Utilisez filter_var pour valider le format d'un email reçu via \$_POST.",
    'instructions' => "\$_POST['email'] est déjà rempli avec \"pas-un-email\". Utilisez filter_var avec FILTER_VALIDATE_EMAIL : affichez \"Email valide\" si le format est correct, sinon \"Format d'email invalide\".",
    'starter_code' => <<<'PHP'
<?php

$_POST['email'] = "pas-un-email"; // simule des données de formulaire

// TODO: valider $_POST['email'] avec filter_var(..., FILTER_VALIDATE_EMAIL)
PHP,
    'solution_code' => <<<'PHP'
<?php

$_POST['email'] = "pas-un-email";

if (filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    echo "Email valide";
} else {
    echo "Format d'email invalide";
}
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 2,
]);

// --- Chapitre 15 ---
// Note : uniquement json_encode/json_decode sont testables dans le sandbox
// (fopen/file_get_contents/file_put_contents sont désactivés, voir
// commentaire en tête de script).
$insertExercice->execute([
    'chapitre_id' => $chap15,
    'title' => "Convertir un tableau en JSON",
    'description' => "Utilisez json_encode pour sérialiser un tableau associatif.",
    'instructions' => "À partir de \$produit = [\"nom\" => \"Clavier\", \"prix\" => 45, \"disponible\" => true], affichez sa version JSON avec json_encode().",
    'starter_code' => <<<'PHP'
<?php

$produit = ["nom" => "Clavier", "prix" => 45, "disponible" => true];

// TODO: afficher $produit converti en JSON
PHP,
    'solution_code' => <<<'PHP'
<?php

$produit = ["nom" => "Clavier", "prix" => 45, "disponible" => true];

echo json_encode($produit);
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => $chap15,
    'title' => "Extraire une valeur d'un JSON",
    'description' => "Utilisez json_decode pour lire une valeur dans une chaîne JSON.",
    'instructions' => "À partir de \$json = '{\"nom\":\"Clavier\",\"prix\":45}', décodez-le en tableau associatif avec json_decode(\$json, true), puis affichez la valeur de la clé \"nom\".",
    'starter_code' => <<<'PHP'
<?php

$json = '{"nom":"Clavier","prix":45}';

// TODO: décoder $json en tableau associatif et afficher la clé "nom"
PHP,
    'solution_code' => <<<'PHP'
<?php

$json = '{"nom":"Clavier","prix":45}';

$donnees = json_decode($json, true);
echo $donnees["nom"];
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 2,
]);

echo "✓ 6 exercices créés (2 par chapitre)\n";

echo "\n=== Module 5 créé avec succès (module_id=$moduleId) ===\n";
