<?php

/**
 * Création du contenu du Module 6 (POO et Base de données MySQL) : les 4
 * chapitres existaient en base (chapitres id 15, 16, 17, 18) mais étaient
 * entièrement vides. Contenu écrit directement en HTML avec emplacements
 * d'illustrations (voir docs/ILLUSTRATIONS-POO-CHAPITRE{15,16,17,18}.md).
 *
 * Usage : php database/seed_module6_content.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

function codeBlock(string $code): string
{
    return "<pre><code class=\"language-php\">" . htmlspecialchars($code, ENT_QUOTES, 'UTF-8') . "</code></pre>";
}

$pdo = Database::getConnection();

echo "=== Création du contenu Module 6 (POO et Base de données MySQL) ===\n\n";

$insertTheory = $pdo->prepare(
    "INSERT INTO theories (chapitre_id, title, content, order_index, estimated_time)
    VALUES (:chapitre_id, :title, :content, :order_index, :estimated_time)"
);

$insertExercice = $pdo->prepare(
    "INSERT INTO exercices (chapitre_id, title, description, instructions, starter_code, solution_code, difficulty, points, order_index)
    VALUES (:chapitre_id, :title, :description, :instructions, :starter_code, :solution_code, :difficulty, :points, :order_index)"
);

// ================================================================
// CHAPITRE 15 : Introduction à PDO orienté objet
// ================================================================

$theory = '<h2>Deux façons de parler à MySQL depuis PHP</h2>'
    . '<p><strong>PDO</strong> (PHP Data Objects) et <strong>mysqli</strong> permettent tous les deux de communiquer avec une base de données. En contexte orienté objet, PDO est généralement préféré.</p>'
    . '<table><thead><tr><th>PDO</th><th>mysqli</th></tr></thead><tbody>'
    . '<tr><td>Fonctionne avec plusieurs bases (MySQL, PostgreSQL, SQLite...)</td><td>Fonctionne uniquement avec MySQL</td></tr>'
    . '<tr><td>API 100% orientée objet</td><td>API à la fois procédurale et orientée objet</td></tr>'
    . '<tr><td>Prepared statements uniformes</td><td>Prepared statements plus verbeux</td></tr>'
    . '</tbody></table>'
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module6-chap15/pdo-vs-mysqli.png" alt="Tableau comparatif entre PDO (multi-bases de données, API orientée objet) et mysqli (spécifique à MySQL, API mixte)" />
  <figcaption>Figure 1 : PDO et mysqli, deux façons de communiquer avec une base de données</figcaption>
</figure>

<h2>Pourquoi PDO dans ce cours</h2>

<p>PDO offre une API cohérente et orientée objet, ce qui correspond parfaitement à une approche POO. C'est l'outil utilisé dans le reste de ce module.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => 15,
    'title' => 'PDO vs mysqli en contexte objet',
    'content' => $theory,
    'order_index' => 1,
    'estimated_time' => 10,
]);

$theory = '<h2>Établir une connexion</h2>'
    . '<p>Une connexion PDO se crée en instanciant la classe <code>PDO</code>, avec une chaîne de connexion (DSN), un identifiant et un mot de passe.</p>'
    . codeBlock(<<<'PHP'
<?php

$dsn = "mysql:host=localhost;dbname=ma_base;charset=utf8mb4";
$utilisateur = "root";
$motDePasse = "";

try {
    $pdo = new PDO($dsn, $utilisateur, $motDePasse);
    echo "Connexion réussie !";
} catch (PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
}
PHP)
    . <<<'HTML'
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
HTML;

$insertTheory->execute([
    'chapitre_id' => 15,
    'title' => 'Connexion à MySQL avec PDO',
    'content' => $theory,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory = '<h2>Ne jamais insérer une valeur directement dans une requête</h2>'
    . '<p>Concaténer une valeur utilisateur directement dans une requête SQL expose à l\'<strong>injection SQL</strong>, une faille de sécurité grave. Les <strong>prepared statements</strong> (requêtes préparées) résolvent ce problème.</p>'
    . '<h2>Dangereux : à ne jamais faire</h2>'
    . codeBlock(<<<'PHP'
<?php

// DANGEREUX : la valeur est injectée directement dans le SQL
$email = $_POST['email'];
$pdo->query("SELECT * FROM users WHERE email = '$email'");
PHP)
    . '<h2>Sécurisé : avec un prepared statement</h2>'
    . codeBlock(<<<'PHP'
<?php

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
$stmt->execute(['email' => $_POST['email']]);
$utilisateur = $stmt->fetch();
PHP)
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module6-chap15/prepared-statements.png" alt="Comparaison entre une requête vulnérable construite par concaténation de chaîne (email injecté directement) et une requête sécurisée utilisant prepare() et execute() avec un paramètre nommé :email" />
  <figcaption>Figure 1 : Les requêtes préparées séparent le SQL des données fournies par l'utilisateur</figcaption>
</figure>

<h2>Pourquoi c'est plus sûr</h2>

<p>Avec un prepared statement, la valeur est toujours traitée comme une <strong>donnée</strong>, jamais comme du code SQL exécutable — même si elle contient des caractères comme des guillemets ou des points-virgules.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => 15,
    'title' => 'Prepared statements et sécurité',
    'content' => $theory,
    'order_index' => 3,
    'estimated_time' => 12,
]);

$theory = '<h2>Faire lever des exceptions à PDO</h2>'
    . '<p>Par défaut, PDO ne signale pas toujours clairement ses erreurs. En activant le mode <code>ERRMODE_EXCEPTION</code>, chaque erreur SQL déclenche une <code>PDOException</code>, que l\'on peut intercepter avec try/catch.</p>'
    . codeBlock(<<<'PHP'
<?php

$pdo = new PDO($dsn, $utilisateur, $motDePasse, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

try {
    $pdo->query("SELECT * FROM table_qui_n_existe_pas");
} catch (PDOException $e) {
    echo "Erreur SQL : " . $e->getMessage();
}
PHP)
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module6-chap15/gestion-erreurs-pdo.png" alt="Schéma montrant PDO::ATTR_ERRMODE réglé sur ERRMODE_EXCEPTION, transformant une erreur SQL silencieuse en PDOException interceptable par un bloc catch" />
  <figcaption>Figure 1 : ERRMODE_EXCEPTION transforme les erreurs SQL en exceptions PHP classiques</figcaption>
</figure>

<h2>Bonne pratique</h2>

<p>Configurez toujours <code>PDO::ATTR_ERRMODE</code> dès la connexion : sans lui, une erreur SQL peut passer inaperçue au lieu d'être clairement signalée.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => 15,
    'title' => 'Gestion des erreurs PDO',
    'content' => $theory,
    'order_index' => 4,
    'estimated_time' => 10,
]);

echo "✓ Chapitre 15 : 4 théories créées\n";

$insertExercice->execute([
    'chapitre_id' => 15,
    'title' => 'Créer une classe de connexion à la base de données',
    'description' => "Mettez en pratique la création d'une connexion PDO encapsulée dans une classe.",
    'instructions' => 'Complétez la classe Database avec une méthode statique getConnection() qui crée (une seule fois) et retourne une instance PDO configurée en mode exception.',
    'starter_code' => <<<'PHP'
<?php

class Database {
    private static $connexion = null;

    public static function getConnection() {
        // TODO: Si $connexion est null, la créer avec PDO (dsn, user, pass)
        // TODO: Configurer PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        // TODO: Retourner $connexion
    }
}

// Test
$pdo = Database::getConnection();
PHP,
    'solution_code' => <<<'PHP'
<?php

class Database {
    private static $connexion = null;

    public static function getConnection() {
        if (self::$connexion === null) {
            $dsn = "mysql:host=localhost;dbname=ma_base;charset=utf8mb4";
            self::$connexion = new PDO($dsn, "root", "", [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
        }
        return self::$connexion;
    }
}

// Test
$pdo = Database::getConnection();
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => 15,
    'title' => 'Exécuter des requêtes simples en POO',
    'description' => "Mettez en pratique l'exécution d'une requête SELECT simple via une classe.",
    'instructions' => 'Complétez la classe UserRepository avec une méthode compterUtilisateurs() qui exécute une requête COUNT via PDO.',
    'starter_code' => <<<'PHP'
<?php

class UserRepository {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function compterUtilisateurs() {
        // TODO: Exécuter "SELECT COUNT(*) FROM users" et retourner le résultat
    }
}
PHP,
    'solution_code' => <<<'PHP'
<?php

class UserRepository {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function compterUtilisateurs() {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM users");
        return $stmt->fetchColumn();
    }
}
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 2,
]);

$insertExercice->execute([
    'chapitre_id' => 15,
    'title' => 'Implémenter les prepared statements',
    'description' => "Mettez en pratique une requête sécurisée avec des paramètres liés.",
    'instructions' => 'Complétez la méthode trouverParEmail() pour utiliser un prepared statement plutôt qu\'une concaténation directe.',
    'starter_code' => <<<'PHP'
<?php

class UserRepository {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function trouverParEmail($email) {
        // TODO: Utiliser prepare() + execute() avec un paramètre nommé :email
        // (ne jamais concaténer $email directement dans la requête)
    }
}
PHP,
    'solution_code' => <<<'PHP'
<?php

class UserRepository {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function trouverParEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }
}
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 3,
]);

echo "✓ Chapitre 15 : 3 exercices créés\n\n";

// ================================================================
// CHAPITRE 16 : Mapping Objet-Relationnel simple
// ================================================================

$theory = '<h2>Une table, une classe</h2>'
    . '<p>Le <strong>mapping objet-relationnel</strong> (ORM) consiste à faire correspondre une table de la base de données à une classe PHP : chaque ligne devient un objet, chaque colonne devient une propriété.</p>'
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module6-chap16/table-vers-classe.png" alt="La table SQL users avec ses colonnes id, username, email correspondant directement aux propriétés $id, $username, $email de la classe User, et chaque ligne de la table devenant un objet User" />
  <figcaption>Figure 1 : Une table devient une classe, une ligne devient un objet</figcaption>
</figure>
HTML
    . '<h2>Exemple</h2>'
    . codeBlock(<<<'PHP'
<?php

// Table SQL : users(id, username, email)

class User {
    public $id;
    public $username;
    public $email;
}
PHP);

$insertTheory->execute([
    'chapitre_id' => 16,
    'title' => 'Correspondance entre tables et classes',
    'content' => $theory,
    'order_index' => 1,
    'estimated_time' => 10,
]);

$theory = '<h2>Faire correspondre chaque colonne</h2>'
    . '<p>Chaque propriété de la classe correspond généralement à une colonne, avec le <strong>même nom</strong> (ou un nom très proche) et un type compatible.</p>'
    . codeBlock(<<<'PHP'
<?php

// Colonne SQL          Propriété PHP
// id INT                 public int $id;
// username VARCHAR(50)   public string $username;
// email VARCHAR(100)     public string $email;
// is_active BOOLEAN      public bool $isActive;
PHP)
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module6-chap16/proprietes-colonnes.png" alt="Tableau de correspondance ligne par ligne entre les colonnes SQL (id, username, email, is_active) et les propriétés PHP typées correspondantes ($id, $username, $email, $isActive)" />
  <figcaption>Figure 1 : Chaque colonne SQL correspond à une propriété PHP typée</figcaption>
</figure>

<h2>Une petite différence de convention</h2>

<p>Les colonnes SQL utilisent souvent le <code>snake_case</code> (<code>is_active</code>), tandis que les propriétés PHP utilisent plutôt le <code>camelCase</code> (<code>$isActive</code>). Le mapping doit alors faire cette conversion.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => 16,
    'title' => 'Propriétés et colonnes',
    'content' => $theory,
    'order_index' => 2,
    'estimated_time' => 10,
]);

$theory = '<h2>Les 4 opérations de base</h2>'
    . '<p><strong>CRUD</strong> est un acronyme pour les quatre opérations fondamentales sur des données persistées : Create, Read, Update, Delete.</p>'
    . codeBlock(<<<'PHP'
<?php

class User {
    public $id;
    public $username;

    public function create() {
        // INSERT INTO users ...
    }

    public function update() {
        // UPDATE users SET ... WHERE id = ...
    }

    public function delete() {
        // DELETE FROM users WHERE id = ...
    }

    public static function find($id) {
        // SELECT * FROM users WHERE id = ...
    }
}
PHP)
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module6-chap16/methodes-crud.png" alt="Cycle CRUD illustré avec les quatre méthodes create(), find() (Read), update() et delete() disposées en cercle autour de l'objet User qu'elles manipulent" />
  <figcaption>Figure 1 : Les 4 opérations CRUD gravitant autour de l'objet</figcaption>
</figure>
HTML;

$insertTheory->execute([
    'chapitre_id' => 16,
    'title' => 'Méthodes CRUD de base',
    'content' => $theory,
    'order_index' => 3,
    'estimated_time' => 12,
]);

$theory = '<h2>Transformer une ligne de résultat en objet</h2>'
    . '<p>L\'<strong>hydratation</strong> consiste à prendre les données brutes retournées par une requête (un tableau associatif) et à les utiliser pour remplir les propriétés d\'un objet.</p>'
    . codeBlock(<<<'PHP'
<?php

class User {
    public $id;
    public $username;
    public $email;

    public static function find($id, PDO $pdo) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $donnees = $stmt->fetch();

        if (!$donnees) {
            return null;
        }

        // Hydratation : on remplit un objet User avec les données brutes
        $user = new User();
        $user->id = $donnees['id'];
        $user->username = $donnees['username'];
        $user->email = $donnees['email'];

        return $user;
    }
}
PHP)
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module6-chap16/hydratation-objets.png" alt="Une ligne de résultat SQL sous forme de tableau associatif (id, username, email) transformée par hydratation en un objet User dont les propriétés sont remplies avec ces valeurs" />
  <figcaption>Figure 1 : L'hydratation transforme un tableau de données brutes en objet utilisable</figcaption>
</figure>
HTML;

$insertTheory->execute([
    'chapitre_id' => 16,
    'title' => "Hydratation d'objets depuis la BDD",
    'content' => $theory,
    'order_index' => 4,
    'estimated_time' => 12,
]);

echo "✓ Chapitre 16 : 4 théories créées\n";

$insertExercice->execute([
    'chapitre_id' => 16,
    'title' => 'Créer une classe User mappée sur une table users',
    'description' => "Mettez en pratique la correspondance entre une table et une classe.",
    'instructions' => 'Créez une classe User avec des propriétés correspondant à une table users(id, username, email), et une méthode statique hydrate($donnees) qui crée un objet User rempli.',
    'starter_code' => <<<'PHP'
<?php

class User {
    // TODO: Ajouter $id, $username, $email

    public static function hydrate($donnees) {
        // TODO: Créer un User et remplir ses propriétés depuis $donnees
    }
}

// Test
$user = User::hydrate(['id' => 1, 'username' => 'alice', 'email' => 'alice@example.com']);
echo $user->username;
PHP,
    'solution_code' => <<<'PHP'
<?php

class User {
    public $id;
    public $username;
    public $email;

    public static function hydrate($donnees) {
        $user = new User();
        $user->id = $donnees['id'];
        $user->username = $donnees['username'];
        $user->email = $donnees['email'];
        return $user;
    }
}

// Test
$user = User::hydrate(['id' => 1, 'username' => 'alice', 'email' => 'alice@example.com']);
echo $user->username;
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => 16,
    'title' => 'Implémenter les méthodes save(), delete(), find()',
    'description' => "Mettez en pratique les méthodes CRUD principales sur une classe mappée.",
    'instructions' => 'Complétez la classe User avec save() (INSERT), delete() (DELETE) et find($id) (SELECT), en utilisant des prepared statements.',
    'starter_code' => <<<'PHP'
<?php

class User {
    public $id;
    public $username;
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function save() {
        // TODO: INSERT INTO users (username) VALUES (:username) via prepared statement
    }

    public function delete() {
        // TODO: DELETE FROM users WHERE id = :id via prepared statement
    }

    public static function find($id, PDO $pdo) {
        // TODO: SELECT * FROM users WHERE id = :id, retourner le résultat brut
    }
}
PHP,
    'solution_code' => <<<'PHP'
<?php

class User {
    public $id;
    public $username;
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function save() {
        $stmt = $this->pdo->prepare("INSERT INTO users (username) VALUES (:username)");
        $stmt->execute(['username' => $this->username]);
        $this->id = $this->pdo->lastInsertId();
    }

    public function delete() {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = :id");
        $stmt->execute(['id' => $this->id]);
    }

    public static function find($id, PDO $pdo) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
}
PHP,
    'difficulty' => 'medium',
    'points' => 20,
    'order_index' => 2,
]);

$insertExercice->execute([
    'chapitre_id' => 16,
    'title' => 'Créer une classe Article avec CRUD complet',
    'description' => "Mettez en pratique un CRUD complet, y compris la mise à jour.",
    'instructions' => 'Créez une classe Article (id, titre, contenu) avec save(), update(), delete() et find($id), en utilisant des prepared statements.',
    'starter_code' => <<<'PHP'
<?php

class Article {
    public $id;
    public $titre;
    public $contenu;
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function save() {
        // TODO: INSERT INTO articles (titre, contenu) VALUES (...)
    }

    public function update() {
        // TODO: UPDATE articles SET titre = ..., contenu = ... WHERE id = ...
    }

    public function delete() {
        // TODO: DELETE FROM articles WHERE id = ...
    }

    public static function find($id, PDO $pdo) {
        // TODO: SELECT * FROM articles WHERE id = ...
    }
}
PHP,
    'solution_code' => <<<'PHP'
<?php

class Article {
    public $id;
    public $titre;
    public $contenu;
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function save() {
        $stmt = $this->pdo->prepare("INSERT INTO articles (titre, contenu) VALUES (:titre, :contenu)");
        $stmt->execute(['titre' => $this->titre, 'contenu' => $this->contenu]);
        $this->id = $this->pdo->lastInsertId();
    }

    public function update() {
        $stmt = $this->pdo->prepare("UPDATE articles SET titre = :titre, contenu = :contenu WHERE id = :id");
        $stmt->execute(['titre' => $this->titre, 'contenu' => $this->contenu, 'id' => $this->id]);
    }

    public function delete() {
        $stmt = $this->pdo->prepare("DELETE FROM articles WHERE id = :id");
        $stmt->execute(['id' => $this->id]);
    }

    public static function find($id, PDO $pdo) {
        $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
}
PHP,
    'difficulty' => 'hard',
    'points' => 20,
    'order_index' => 3,
]);

echo "✓ Chapitre 16 : 3 exercices créés\n\n";

echo "\n=== Chapitres 15 et 16 terminés (voir seed_module6_content_2.php pour 17-18) ===\n";
