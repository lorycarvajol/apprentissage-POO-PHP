<?php

/**
 * Suite de enrich_module6_content.php : chapitre 16 (Object-Relational Mapping).
 *
 * Usage : php database/enrich_module6_content_2.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$pdo = Database::getConnection();
$update = $pdo->prepare("UPDATE theories SET content = :content WHERE id = :id");

echo "=== Enrichissement Module 6 - chapitre 16 ===\n\n";

// ================================================================
// Théorie 59 : Correspondance entre tables et classes
// ================================================================
$content = <<<'HTML'
<h2>Une table, une classe</h2>

<p>Le <strong>mapping objet-relationnel</strong> (ORM) consiste à faire correspondre une table de la base de données à une classe PHP : chaque ligne devient un objet, chaque colonne devient une propriété.</p>

<figure class="theory-image size-large">
  <img src="/images/module6-chap16/table-vers-classe.png" alt="La table SQL users avec ses colonnes id, username, email correspondant directement aux propriétés $id, $username, $email de la classe User, et chaque ligne de la table devenant un objet User" />
  <figcaption>Figure 1 : Une table devient une classe, une ligne devient un objet</figcaption>
</figure>

<h2>Exemple</h2>

<pre><code class="language-php">&lt;?php

// Table SQL : users(id, username, email)

class User {
    public $id;
    public $username;
    public $email;
}</code></pre>

<p>Ce principe répond à une friction bien réelle entre deux mondes qui ne pensent pas les données de la même façon. Une base de données relationnelle raisonne en tables et en lignes ; la POO raisonne en classes et en objets. L'ORM est le pont conceptuel qui permet de manipuler une ligne de la table <code>users</code> comme un objet <code>User</code> ordinaire — avec ses propriétés, ses méthodes, et toute la logique de validation ou d'encapsulation déjà vue dans ce cours — plutôt que comme un simple tableau de valeurs brutes.</p>
HTML;
$update->execute(['content' => $content, 'id' => 59]);
echo "✓ Théorie 59\n";

// ================================================================
// Théorie 60 : Propriétés et colonnes
// ================================================================
$content = <<<'HTML'
<h2>Faire correspondre chaque colonne</h2>

<p>Chaque propriété de la classe correspond généralement à une colonne, avec le <strong>même nom</strong> (ou un nom très proche) et un type compatible.</p>

<pre><code class="language-php">&lt;?php

// Colonne SQL          Propriété PHP
// id INT                 public int $id;
// username VARCHAR(50)   public string $username;
// email VARCHAR(100)     public string $email;
// is_active BOOLEAN      public bool $isActive;</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module6-chap16/proprietes-colonnes.png" alt="Tableau de correspondance ligne par ligne entre les colonnes SQL (id, username, email, is_active) et les propriétés PHP typées correspondantes ($id, $username, $email, $isActive)" />
  <figcaption>Figure 1 : Chaque colonne SQL correspond à une propriété PHP typée</figcaption>
</figure>

<h2>Une petite différence de convention</h2>

<p>Les colonnes SQL utilisent souvent le <code>snake_case</code> (<code>is_active</code>), tandis que les propriétés PHP utilisent plutôt le <code>camelCase</code> (<code>$isActive</code>). Le mapping doit alors faire cette conversion.</p>

<p>Cette différence de convention n'est pas un détail cosmétique à ignorer : c'est une source d'erreurs très fréquente pour qui débute avec les ORM. Oublier de convertir <code>is_active</code> en <code>isActive</code> (ou l'inverse) au mauvais endroit du code peut faire échouer silencieusement toute une hydratation, sans qu'aucune erreur PHP ne le signale — la propriété resterait simplement à sa valeur par défaut. Prenez l'habitude de documenter clairement, quelque part dans votre classe modèle, la correspondance exacte entre chaque colonne et sa propriété.</p>
HTML;
$update->execute(['content' => $content, 'id' => 60]);
echo "✓ Théorie 60\n";

// ================================================================
// Théorie 61 : Méthodes CRUD de base
// ================================================================
$content = <<<'HTML'
<h2>Les 4 opérations de base</h2>

<p><strong>CRUD</strong> est un acronyme pour les quatre opérations fondamentales sur des données persistées : Create, Read, Update, Delete.</p>

<pre><code class="language-php">&lt;?php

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
}</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module6-chap16/methodes-crud.png" alt="Cycle CRUD illustré avec les quatre méthodes create(), find() (Read), update() et delete() disposées en cercle autour de l'objet User qu'elles manipulent" />
  <figcaption>Figure 1 : Les 4 opérations CRUD gravitant autour de l'objet</figcaption>
</figure>

<p>Remarquez que ces quatre opérations couvrent en réalité <strong>tout</strong> ce qu'on peut faire avec une donnée persistée : la créer, la lire, la modifier, la supprimer. N'importe quelle fonctionnalité d'une application, aussi complexe soit-elle en apparence, se ramène presque toujours à une combinaison de ces quatre opérations de base appliquées à un ou plusieurs modèles. C'est en grande partie pour cette raison que les frameworks PHP modernes (et cette plateforme elle-même) structurent leurs modèles autour de ce même schéma CRUD.</p>
HTML;
$update->execute(['content' => $content, 'id' => 61]);
echo "✓ Théorie 61\n";

// ================================================================
// Théorie 62 : Hydratation d'objets depuis la BDD
// ================================================================
$content = <<<'HTML'
<h2>Transformer une ligne de résultat en objet</h2>

<p>L'<strong>hydratation</strong> consiste à prendre les données brutes retournées par une requête (un tableau associatif) et à les utiliser pour remplir les propriétés d'un objet.</p>

<pre><code class="language-php">&lt;?php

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
}</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module6-chap16/hydratation-objets.png" alt="Une ligne de résultat SQL sous forme de tableau associatif (id, username, email) transformée par hydratation en un objet User dont les propriétés sont remplies avec ces valeurs" />
  <figcaption>Figure 1 : L'hydratation transforme un tableau de données brutes en objet utilisable</figcaption>
</figure>

<p>Ce mot, "hydratation", décrit bien l'idée : un objet fraîchement créé avec <code>new User()</code> est "vide" (ses propriétés valent <code>null</code>), et l'hydratation vient le "remplir" avec des données concrètes venues de la base. Notez aussi le <code>if (!$donnees) { return null; }</code> : c'est une vérification essentielle, sans laquelle chercher un utilisateur inexistant provoquerait une erreur en essayant d'accéder à <code>$donnees['id']</code> sur une valeur qui n'existe pas.</p>
HTML;
$update->execute(['content' => $content, 'id' => 62]);
echo "✓ Théorie 62\n";

echo "\n=== Chapitre 16 du Module 6 enrichi (voir enrich_module6_content_3.php pour la suite) ===\n";
