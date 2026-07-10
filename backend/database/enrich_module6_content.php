<?php

/**
 * Enrichissement du contenu du Module 6 - chapitre 15 (PDO et connexion MySQL).
 *
 * Usage : php database/enrich_module6_content.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$pdo = Database::getConnection();
$update = $pdo->prepare("UPDATE theories SET content = :content WHERE id = :id");

echo "=== Enrichissement Module 6 - chapitre 15 ===\n\n";

// ================================================================
// Théorie 55 : PDO vs mysqli en contexte objet
// ================================================================
$content = <<<'HTML'
<h2>Deux façons de parler à MySQL depuis PHP</h2>

<p><strong>PDO</strong> (PHP Data Objects) et <strong>mysqli</strong> permettent tous les deux de communiquer avec une base de données. En contexte orienté objet, PDO est généralement préféré.</p>

<table>
<thead><tr><th>PDO</th><th>mysqli</th></tr></thead>
<tbody>
<tr><td>Fonctionne avec plusieurs bases (MySQL, PostgreSQL, SQLite...)</td><td>Fonctionne uniquement avec MySQL</td></tr>
<tr><td>API 100% orientée objet</td><td>API à la fois procédurale et orientée objet</td></tr>
<tr><td>Prepared statements uniformes</td><td>Prepared statements plus verbeux</td></tr>
</tbody>
</table>

<figure class="theory-image size-large">
  <img src="/images/module6-chap15/pdo-vs-mysqli.png" alt="Tableau comparatif entre PDO (multi-bases de données, API orientée objet) et mysqli (spécifique à MySQL, API mixte)" />
  <figcaption>Figure 1 : PDO et mysqli, deux façons de communiquer avec une base de données</figcaption>
</figure>

<h2>Pourquoi PDO dans ce cours</h2>

<p>PDO offre une API cohérente et orientée objet, ce qui correspond parfaitement à une approche POO. C'est l'outil utilisé dans le reste de ce module.</p>

<p>Ce module marque une étape importante de votre parcours : jusqu'ici, la POO servait à organiser du code qui ne survivait pas au-delà de l'exécution du script. À partir de maintenant, vos objets vont interagir avec des données <strong>persistantes</strong>, stockées durablement dans une base de données. PDO est le pont entre ces deux mondes — et le choisir plutôt que mysqli, c'est garder cette cohérence orientée objet jusqu'au bout, sans redescendre vers une API procédurale au moment de toucher la base.</p>
HTML;
$update->execute(['content' => $content, 'id' => 55]);
echo "✓ Théorie 55\n";

// ================================================================
// Théorie 56 : Connexion à MySQL avec PDO
// ================================================================
$content = <<<'HTML'
<h2>Établir une connexion</h2>

<p>Une connexion PDO se crée en instanciant la classe <code>PDO</code>, avec une chaîne de connexion (DSN), un identifiant et un mot de passe.</p>

<pre><code class="language-php">&lt;?php

$dsn = "mysql:host=localhost;dbname=ma_base;charset=utf8mb4";
$utilisateur = "root";
$motDePasse = "";

try {
    $pdo = new PDO($dsn, $utilisateur, $motDePasse);
    echo "Connexion réussie !";
} catch (PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
}</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module6-chap15/pdo-connexion.png" alt="Le DSN mysql:host=localhost;dbname=ma_base;charset=utf8mb4 décomposé en ses trois parties (pilote, hôte, nom de la base) alimentant la création d'un objet PDO" />
  <figcaption>Figure 1 : Le DSN décrit à PDO comment et où se connecter</figcaption>
</figure>

<h2>Le DSN en détail</h2>

<ul>
  <li><code>mysql:</code> — le pilote de base de données utilisé</li>
  <li><code>host=localhost</code> — l'adresse du serveur MySQL</li>
  <li><code>dbname=ma_base</code> — le nom de la base à utiliser</li>
  <li><code>charset=utf8mb4</code> — l'encodage des caractères (important pour les accents et emojis)</li>
</ul>

<p>Remarquez que la création de la connexion est entourée d'un <code>try</code>/<code>catch</code> (Module 5) : si le serveur MySQL est éteint, si le mot de passe est incorrect, ou si la base <code>ma_base</code> n'existe pas, PDO lève une <code>PDOException</code> plutôt que de laisser le script planter avec une erreur confuse. C'est le tout premier endroit d'une application où les choses peuvent mal tourner pour des raisons entièrement extérieures au code PHP lui-même — un bon réflexe à prendre dès cette étape.</p>
HTML;
$update->execute(['content' => $content, 'id' => 56]);
echo "✓ Théorie 56\n";

// ================================================================
// Théorie 57 : Prepared statements et sécurité
// ================================================================
$content = <<<'HTML'
<h2>Ne jamais insérer une valeur directement dans une requête</h2>

<p>Concaténer une valeur utilisateur directement dans une requête SQL expose à l'<strong>injection SQL</strong>, une faille de sécurité grave. Les <strong>prepared statements</strong> (requêtes préparées) résolvent ce problème.</p>

<h2>Dangereux : à ne jamais faire</h2>

<pre><code class="language-php">&lt;?php

// DANGEREUX : la valeur est injectée directement dans le SQL
$email = $_POST['email'];
$pdo->query("SELECT * FROM users WHERE email = '$email'");</code></pre>

<h2>Sécurisé : avec un prepared statement</h2>

<pre><code class="language-php">&lt;?php

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
$stmt->execute(['email' => $_POST['email']]);
$utilisateur = $stmt->fetch();</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module6-chap15/prepared-statements.png" alt="Comparaison entre une requête vulnérable construite par concaténation de chaîne (email injecté directement) et une requête sécurisée utilisant prepare() et execute() avec un paramètre nommé :email" />
  <figcaption>Figure 1 : Les requêtes préparées séparent le SQL des données fournies par l'utilisateur</figcaption>
</figure>

<h2>Pourquoi c'est plus sûr</h2>

<p>Avec un prepared statement, la valeur est toujours traitée comme une <strong>donnée</strong>, jamais comme du code SQL exécutable — même si elle contient des caractères comme des guillemets ou des points-virgules.</p>

<p>Pour mesurer le danger réel de la version concaténée : si un utilisateur malveillant saisit <code>' OR '1'='1</code> comme email, la requête devient <code>SELECT * FROM users WHERE email = '' OR '1'='1'</code> — une condition toujours vraie, qui retournerait <strong>tous</strong> les utilisateurs de la table, potentiellement en contournant une vérification de connexion. Avec un prepared statement, cette même chaîne serait traitée comme un simple email invalide, sans aucun effet sur la structure de la requête. C'est précisément cette technique qui protège cette plateforme elle-même contre ce type d'attaque.</p>
HTML;
$update->execute(['content' => $content, 'id' => 57]);
echo "✓ Théorie 57\n";

// ================================================================
// Théorie 58 : Gestion des erreurs PDO
// ================================================================
$content = <<<'HTML'
<h2>Faire lever des exceptions à PDO</h2>

<p>Par défaut, PDO ne signale pas toujours clairement ses erreurs. En activant le mode <code>ERRMODE_EXCEPTION</code>, chaque erreur SQL déclenche une <code>PDOException</code>, que l'on peut intercepter avec try/catch.</p>

<pre><code class="language-php">&lt;?php

$pdo = new PDO($dsn, $utilisateur, $motDePasse, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

try {
    $pdo->query("SELECT * FROM table_qui_n_existe_pas");
} catch (PDOException $e) {
    echo "Erreur SQL : " . $e->getMessage();
}</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module6-chap15/gestion-erreurs-pdo.png" alt="Schéma montrant PDO::ATTR_ERRMODE réglé sur ERRMODE_EXCEPTION, transformant une erreur SQL silencieuse en PDOException interceptable par un bloc catch" />
  <figcaption>Figure 1 : ERRMODE_EXCEPTION transforme les erreurs SQL en exceptions PHP classiques</figcaption>
</figure>

<h2>Bonne pratique</h2>

<p>Configurez toujours <code>PDO::ATTR_ERRMODE</code> dès la connexion : sans lui, une erreur SQL peut passer inaperçue au lieu d'être clairement signalée.</p>

<p>Sans ce réglage, le comportement par défaut de PDO (<code>ERRMODE_SILENT</code>) se contente de retourner <code>false</code> en cas d'échec d'une requête — un comportement qui rappelle exactement le problème évoqué au Module 5 pour justifier les exceptions : un code de retour qu'il faut penser à vérifier partout, au risque de laisser passer une erreur silencieusement. En activant <code>ERRMODE_EXCEPTION</code>, vous appliquez à PDO le même principe que vous avez déjà adopté pour vos propres classes : préférer une erreur bruyante et immédiate à un échec discret.</p>
HTML;
$update->execute(['content' => $content, 'id' => 58]);
echo "✓ Théorie 58\n";

echo "\n=== Chapitre 15 du Module 6 enrichi (voir enrich_module6_content_2.php pour la suite) ===\n";
