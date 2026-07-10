<?php

/**
 * Suite de seed_module6_content.php : chapitres 17 (Classe Model de base) et
 * 18 (Relations entre objets et BDD).
 *
 * Usage : php database/seed_module6_content_2.php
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

echo "=== Création du contenu Module 6 - partie 2 (chapitres 17-18) ===\n\n";

$insertTheory = $pdo->prepare(
    "INSERT INTO theories (chapitre_id, title, content, order_index, estimated_time)
    VALUES (:chapitre_id, :title, :content, :order_index, :estimated_time)"
);

$insertExercice = $pdo->prepare(
    "INSERT INTO exercices (chapitre_id, title, description, instructions, starter_code, solution_code, difficulty, points, order_index)
    VALUES (:chapitre_id, :title, :description, :instructions, :starter_code, :solution_code, :difficulty, :points, :order_index)"
);

// ================================================================
// CHAPITRE 17 : Classe Model de base
// ================================================================

$theory = '<h2>Éviter de répéter le même code partout</h2>'
    . '<p>Si chaque classe (User, Article, Produit...) réécrit sa propre logique de connexion et de requêtes, le code se répète inutilement. Une classe <strong>Model</strong> parente centralise ce qui est commun à tous les modèles.</p>'
    . codeBlock(<<<'PHP'
<?php

abstract class Model {
    protected static $pdo;
    protected static $table;

    public static function setConnection(PDO $pdo) {
        self::$pdo = $pdo;
    }
}

class User extends Model {
    protected static $table = "users";
}

class Article extends Model {
    protected static $table = "articles";
}
PHP)
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module6-chap17/model-classe-parente.png" alt="Une classe abstraite Model en haut fournissant la connexion PDO partagée, avec User et Article héritant d'elle et définissant seulement leur propre nom de table" />
  <figcaption>Figure 1 : Model centralise ce qui est commun, chaque entité ne définit que sa spécificité</figcaption>
</figure>
HTML;

$insertTheory->execute([
    'chapitre_id' => 17,
    'title' => 'Créer une classe parent pour tous les modèles',
    'content' => $theory,
    'order_index' => 1,
    'estimated_time' => 12,
]);

$theory = '<h2>Écrire une seule fois, réutiliser partout</h2>'
    . '<p>Les méthodes comme <code>find()</code>, <code>findAll()</code> ou <code>save()</code> n\'ont besoin d\'être écrites <strong>qu\'une seule fois</strong> dans Model : toutes les classes filles en héritent automatiquement.</p>'
    . codeBlock(<<<'PHP'
<?php

abstract class Model {
    protected static $pdo;
    protected static $table;

    public static function find($id) {
        $stmt = static::$pdo->prepare("SELECT * FROM " . static::$table . " WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
}

// User::find(1) et Article::find(1) utilisent tous les deux cette même méthode
PHP)
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module6-chap17/methodes-communes.png" alt="La méthode find() écrite une seule fois dans Model, utilisée directement par User::find(1) et Article::find(1) sans aucune duplication de code" />
  <figcaption>Figure 1 : Une seule implémentation de find(), réutilisée par toutes les entités</figcaption>
</figure>
HTML;

$insertTheory->execute([
    'chapitre_id' => 17,
    'title' => 'Méthodes communes et réutilisables',
    'content' => $theory,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory = '<h2>static:: au lieu de self::</h2>'
    . '<p>Pour que la méthode générique de Model utilise le <strong>bon nom de table</strong> selon la classe fille qui l\'appelle, on utilise <code>static::</code> (liaison statique différée) plutôt que <code>self::</code>.</p>'
    . codeBlock(<<<'PHP'
<?php

abstract class Model {
    protected static $table;

    public static function findAll() {
        // static::$table donne "users" pour User, "articles" pour Article
        $stmt = static::$pdo->query("SELECT * FROM " . static::$table);
        return $stmt->fetchAll();
    }
}

User::findAll();    // Requête sur la table "users"
Article::findAll(); // Requête sur la table "articles", même méthode !
PHP)
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module6-chap17/requetes-automatiques.png" alt="La même méthode findAll() de Model utilisant static::$table pour générer automatiquement SELECT * FROM users quand appelée via User, et SELECT * FROM articles quand appelée via Article" />
  <figcaption>Figure 1 : static:: adapte automatiquement la requête à la classe appelante</figcaption>
</figure>

<h2>self:: aurait échoué ici</h2>

<p><code>self::$table</code> ferait toujours référence à la classe où le code est <strong>écrit</strong> (Model), pas à celle qui <strong>appelle</strong> réellement la méthode. <code>static::</code> résout ce problème.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => 17,
    'title' => 'Gestion automatique des requêtes',
    'content' => $theory,
    'order_index' => 3,
    'estimated_time' => 12,
]);

$theory = '<h2>L\'objet sait se sauvegarder lui-même</h2>'
    . '<p>Le pattern <strong>Active Record</strong> consiste à donner à un objet la responsabilité de gérer sa propre persistance : le même objet contient à la fois les données <strong>et</strong> les méthodes pour les enregistrer, les charger ou les supprimer.</p>'
    . codeBlock(<<<'PHP'
<?php

$user = new User();
$user->username = "Alice";
$user->save(); // L'objet User sait comment s'enregistrer lui-même
PHP)
    . <<<'HTML'
<figure class="theory-image size-medium">
  <img src="/images/module6-chap17/active-record-pattern.png" alt="Un objet User contenant à la fois ses données (username) et sa propre méthode save(), illustrant le principe Active Record où l'objet gère lui-même sa persistance" />
  <figcaption>Figure 1 : Dans Active Record, l'objet porte à la fois les données et la logique de sauvegarde</figcaption>
</figure>

<h2>Simplicité avant tout</h2>

<p>C'est le pattern le plus simple à comprendre et à utiliser pour de petits projets. Pour des applications plus grandes, on préfère parfois séparer ces responsabilités (pattern Repository), mais Active Record reste un excellent point de départ.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => 17,
    'title' => 'Pattern Active Record simplifié',
    'content' => $theory,
    'order_index' => 4,
    'estimated_time' => 10,
]);

echo "✓ Chapitre 17 : 4 théories créées\n";

$insertExercice->execute([
    'chapitre_id' => 17,
    'title' => 'Créer une classe Model réutilisable',
    'description' => "Mettez en pratique une classe Model de base avec connexion partagée.",
    'instructions' => 'Complétez la classe abstraite Model avec une propriété statique $pdo et une méthode setConnection() pour la définir une seule fois.',
    'starter_code' => <<<'PHP'
<?php

abstract class Model {
    // TODO: Ajouter une propriété statique protégée $pdo

    public static function setConnection(PDO $pdo) {
        // TODO: Assigner $pdo à la propriété statique
    }
}

// Test
Model::setConnection(new PDO("sqlite::memory:"));
PHP,
    'solution_code' => <<<'PHP'
<?php

abstract class Model {
    protected static $pdo;

    public static function setConnection(PDO $pdo) {
        self::$pdo = $pdo;
    }
}

// Test
Model::setConnection(new PDO("sqlite::memory:"));
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => 17,
    'title' => 'Hériter de Model pour créer plusieurs entités',
    'description' => "Mettez en pratique l'héritage d'une classe Model par plusieurs entités distinctes.",
    'instructions' => 'Créez User et Produit héritant de Model, chacune définissant sa propre propriété statique $table.',
    'starter_code' => <<<'PHP'
<?php

abstract class Model {
    protected static $pdo;
    protected static $table;

    public static function getTable() {
        return static::$table;
    }
}

class User extends Model {
    // TODO: Définir $table = "users"
}

class Produit extends Model {
    // TODO: Définir $table = "produits"
}

// Test
echo User::getTable();    // "users"
echo Produit::getTable(); // "produits"
PHP,
    'solution_code' => <<<'PHP'
<?php

abstract class Model {
    protected static $pdo;
    protected static $table;

    public static function getTable() {
        return static::$table;
    }
}

class User extends Model {
    protected static $table = "users";
}

class Produit extends Model {
    protected static $table = "produits";
}

// Test
echo User::getTable();    // "users"
echo Produit::getTable(); // "produits"
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 2,
]);

$insertExercice->execute([
    'chapitre_id' => 17,
    'title' => 'Implémenter findAll(), findBy(), count()',
    'description' => "Mettez en pratique des méthodes génériques réutilisables par toutes les classes filles de Model.",
    'instructions' => 'Complétez Model avec findAll(), findBy($colonne, $valeur) et count(), en utilisant static::$table pour cibler la bonne table.',
    'starter_code' => <<<'PHP'
<?php

abstract class Model {
    protected static $pdo;
    protected static $table;

    public static function findAll() {
        // TODO: SELECT * FROM [table], retourner fetchAll()
    }

    public static function findBy($colonne, $valeur) {
        // TODO: SELECT * FROM [table] WHERE [colonne] = :valeur (prepared statement)
    }

    public static function count() {
        // TODO: SELECT COUNT(*) FROM [table], retourner fetchColumn()
    }
}

class User extends Model {
    protected static $table = "users";
}
PHP,
    'solution_code' => <<<'PHP'
<?php

abstract class Model {
    protected static $pdo;
    protected static $table;

    public static function findAll() {
        $stmt = static::$pdo->query("SELECT * FROM " . static::$table);
        return $stmt->fetchAll();
    }

    public static function findBy($colonne, $valeur) {
        $stmt = static::$pdo->prepare("SELECT * FROM " . static::$table . " WHERE $colonne = :valeur");
        $stmt->execute(['valeur' => $valeur]);
        return $stmt->fetchAll();
    }

    public static function count() {
        $stmt = static::$pdo->query("SELECT COUNT(*) FROM " . static::$table);
        return $stmt->fetchColumn();
    }
}

class User extends Model {
    protected static $table = "users";
}
PHP,
    'difficulty' => 'hard',
    'points' => 20,
    'order_index' => 3,
]);

echo "✓ Chapitre 17 : 3 exercices créés\n\n";

// ================================================================
// CHAPITRE 18 : Relations entre objets et BDD
// ================================================================

$theory = '<h2>Un auteur, plusieurs livres</h2>'
    . '<p>Une relation <strong>One-to-Many</strong> (un-à-plusieurs) existe quand un enregistrement est lié à plusieurs autres. Par exemple, un Auteur peut avoir écrit plusieurs Livres.</p>'
    . codeBlock(<<<'PHP'
<?php

// Table livres(id, titre, auteur_id) — auteur_id est la clé étrangère

class Auteur {
    public $id;
    public $nom;
    private $pdo;

    public function getLivres() {
        $stmt = $this->pdo->prepare("SELECT * FROM livres WHERE auteur_id = :id");
        $stmt->execute(['id' => $this->id]);
        return $stmt->fetchAll();
    }
}
PHP)
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module6-chap18/relation-one-to-many.png" alt="Un objet Auteur relié par une flèche à plusieurs objets Livre, chaque Livre contenant une clé étrangère auteur_id pointant vers l'auteur unique qui l'a écrit" />
  <figcaption>Figure 1 : Un Auteur a plusieurs Livres, chaque Livre appartient à un seul Auteur</figcaption>
</figure>
HTML;

$insertTheory->execute([
    'chapitre_id' => 18,
    'title' => 'Relations One-to-Many en POO',
    'content' => $theory,
    'order_index' => 1,
    'estimated_time' => 12,
]);

$theory = '<h2>Quand chaque côté peut en avoir plusieurs</h2>'
    . '<p>Une relation <strong>Many-to-Many</strong> (plusieurs-à-plusieurs) existe quand un Étudiant peut suivre plusieurs Cours, et qu\'un Cours peut avoir plusieurs Étudiants. Ce type de relation nécessite une <strong>table pivot</strong> intermédiaire.</p>'
    . codeBlock(<<<'PHP'
<?php

// Table pivot : inscriptions(etudiant_id, cours_id)

class Etudiant {
    public $id;
    private $pdo;

    public function getCours() {
        $stmt = $this->pdo->prepare(
            "SELECT cours.* FROM cours
             JOIN inscriptions ON cours.id = inscriptions.cours_id
             WHERE inscriptions.etudiant_id = :id"
        );
        $stmt->execute(['id' => $this->id]);
        return $stmt->fetchAll();
    }
}
PHP)
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module6-chap18/relation-many-to-many.png" alt="Plusieurs objets Etudiant et plusieurs objets Cours reliés indirectement via une table pivot inscriptions contenant etudiant_id et cours_id, chaque étudiant pouvant suivre plusieurs cours et chaque cours accueillant plusieurs étudiants" />
  <figcaption>Figure 1 : La table pivot relie deux entités qui peuvent chacune en avoir plusieurs de l'autre côté</figcaption>
</figure>
HTML;

$insertTheory->execute([
    'chapitre_id' => 18,
    'title' => 'Relations Many-to-Many basics',
    'content' => $theory,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory = '<h2>Quand charger les données liées ?</h2>'
    . '<p>Il existe deux stratégies pour charger une relation : le <strong>lazy loading</strong> (chargement différé) et l\'<strong>eager loading</strong> (chargement anticipé).</p>'
    . '<h2>Lazy loading</h2>'
    . '<p>Les livres d\'un auteur ne sont chargés que si on appelle explicitement <code>getLivres()</code> — potentiellement jamais.</p>'
    . codeBlock(<<<'PHP'
<?php

$auteur = Auteur::find(1); // Une seule requête pour l'auteur
// ... $auteur->getLivres() n'est appelé que si besoin, plus tard
PHP)
    . '<h2>Eager loading</h2>'
    . '<p>Les livres sont chargés en même temps que l\'auteur, dès le départ, généralement en une requête combinée.</p>'
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module6-chap18/chargement-relations.png" alt="Comparaison entre lazy loading (les livres sont chargés seulement si getLivres() est appelé plus tard) et eager loading (les livres sont chargés immédiatement avec l'auteur, dès la première requête)" />
  <figcaption>Figure 1 : Lazy loading charge à la demande, eager loading charge par anticipation</figcaption>
</figure>

<h2>Comment choisir ?</h2>

<ul>
  <li><strong>Lazy loading</strong> : plus simple, évite de charger des données inutilisées</li>
  <li><strong>Eager loading</strong> : plus performant quand on sait qu'on aura besoin de la relation (évite de multiplier les requêtes)</li>
</ul>
HTML;

$insertTheory->execute([
    'chapitre_id' => 18,
    'title' => 'Chargement des relations',
    'content' => $theory,
    'order_index' => 3,
    'estimated_time' => 10,
]);

$theory = '<h2>Empêcher les données orphelines</h2>'
    . '<p>L\'<strong>intégrité référentielle</strong> garantit qu\'une clé étrangère pointe toujours vers un enregistrement qui existe réellement. MySQL peut appliquer cette règle automatiquement avec une contrainte <code>FOREIGN KEY</code>.</p>'
    . codeBlock(<<<'PHP'
CREATE TABLE livres (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(200),
    auteur_id INT,
    FOREIGN KEY (auteur_id) REFERENCES auteurs(id) ON DELETE CASCADE
);
PHP)
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module6-chap18/integrite-referentielle.png" alt="Un auteur supprimé de la base entraînant automatiquement, grâce à ON DELETE CASCADE, la suppression de tous ses livres associés plutôt que de laisser des livres orphelins avec un auteur_id invalide" />
  <figcaption>Figure 1 : ON DELETE CASCADE évite les enregistrements orphelins après une suppression</figcaption>
</figure>

<h2>Pourquoi c'est essentiel</h2>

<ul>
  <li>Empêche de créer un livre avec un <code>auteur_id</code> qui n'existe pas</li>
  <li><code>ON DELETE CASCADE</code> supprime automatiquement les données liées quand le parent est supprimé</li>
  <li>Évite les incohérences que le code PHP seul pourrait laisser passer par erreur</li>
</ul>
HTML;

$insertTheory->execute([
    'chapitre_id' => 18,
    'title' => 'Intégrité référentielle',
    'content' => $theory,
    'order_index' => 4,
    'estimated_time' => 10,
]);

echo "✓ Chapitre 18 : 4 théories créées\n";

$insertExercice->execute([
    'chapitre_id' => 18,
    'title' => 'Implémenter une relation Auteur -> Livres',
    'description' => "Mettez en pratique une relation One-to-Many avec une méthode de récupération dédiée.",
    'instructions' => 'Complétez la classe Auteur avec une méthode getLivres() qui récupère tous les livres liés via auteur_id.',
    'starter_code' => <<<'PHP'
<?php

class Auteur {
    public $id;
    public $nom;
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getLivres() {
        // TODO: SELECT * FROM livres WHERE auteur_id = :id (prepared statement)
    }
}
PHP,
    'solution_code' => <<<'PHP'
<?php

class Auteur {
    public $id;
    public $nom;
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getLivres() {
        $stmt = $this->pdo->prepare("SELECT * FROM livres WHERE auteur_id = :id");
        $stmt->execute(['id' => $this->id]);
        return $stmt->fetchAll();
    }
}
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => 18,
    'title' => 'Créer une relation Commande -> Produits',
    'description' => "Mettez en pratique une seconde relation One-to-Many dans un contexte différent.",
    'instructions' => 'Complétez la classe Commande avec une méthode getProduits() qui récupère tous les produits liés via commande_id.',
    'starter_code' => <<<'PHP'
<?php

class Commande {
    public $id;
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getProduits() {
        // TODO: SELECT * FROM produits WHERE commande_id = :id (prepared statement)
    }
}
PHP,
    'solution_code' => <<<'PHP'
<?php

class Commande {
    public $id;
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getProduits() {
        $stmt = $this->pdo->prepare("SELECT * FROM produits WHERE commande_id = :id");
        $stmt->execute(['id' => $this->id]);
        return $stmt->fetchAll();
    }
}
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 2,
]);

$insertExercice->execute([
    'chapitre_id' => 18,
    'title' => 'Gérer une relation Etudiant -> Cours (Many-to-Many)',
    'description' => "Mettez en pratique une relation Many-to-Many via une table pivot.",
    'instructions' => 'Complétez la classe Etudiant avec une méthode getCours() qui récupère les cours suivis via la table pivot inscriptions.',
    'starter_code' => <<<'PHP'
<?php

class Etudiant {
    public $id;
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getCours() {
        // TODO: JOIN cours et inscriptions pour récupérer les cours de cet étudiant
    }
}
PHP,
    'solution_code' => <<<'PHP'
<?php

class Etudiant {
    public $id;
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getCours() {
        $stmt = $this->pdo->prepare(
            "SELECT cours.* FROM cours
             JOIN inscriptions ON cours.id = inscriptions.cours_id
             WHERE inscriptions.etudiant_id = :id"
        );
        $stmt->execute(['id' => $this->id]);
        return $stmt->fetchAll();
    }
}
PHP,
    'difficulty' => 'hard',
    'points' => 20,
    'order_index' => 3,
]);

echo "✓ Chapitre 18 : 3 exercices créés\n";

echo "\n=== Création du Module 6 (chapitres 17-18) terminée ===\n";
