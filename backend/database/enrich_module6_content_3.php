<?php

/**
 * Suite de enrich_module6_content_2.php : chapitre 17 (Pattern Active Record).
 *
 * Usage : php database/enrich_module6_content_3.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$pdo = Database::getConnection();
$update = $pdo->prepare("UPDATE theories SET content = :content WHERE id = :id");

echo "=== Enrichissement Module 6 - chapitre 17 ===\n\n";

// ================================================================
// Théorie 63 : Créer une classe parent pour tous les modèles
// ================================================================
$content = <<<'HTML'
<h2>Éviter de répéter le même code partout</h2>

<p>Si chaque classe (User, Article, Produit...) réécrit sa propre logique de connexion et de requêtes, le code se répète inutilement. Une classe <strong>Model</strong> parente centralise ce qui est commun à tous les modèles — une application directe de l'héritage (Module 3) au monde des bases de données.</p>

<pre><code class="language-php">&lt;?php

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
}</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module6-chap17/model-classe-parente.png" alt="Une classe abstraite Model en haut fournissant la connexion PDO partagée, avec User et Article héritant d'elle et définissant seulement leur propre nom de table" />
  <figcaption>Figure 1 : Model centralise ce qui est commun, chaque entité ne définit que sa spécificité</figcaption>
</figure>

<p>Remarquez que <code>Model</code> est déclarée <code>abstract</code> : exactement comme la classe <code>Forme</code> du Module 3, elle représente un concept générique ("un modèle") qui n'a de sens concret qu'à travers ses déclinaisons (<code>User</code>, <code>Article</code>...). Chaque classe fille n'a besoin de définir qu'une seule chose qui lui est propre — son nom de table — et hérite gratuitement de toute la mécanique de connexion.</p>
HTML;
$update->execute(['content' => $content, 'id' => 63]);
echo "✓ Théorie 63\n";

// ================================================================
// Théorie 64 : Méthodes communes et réutilisables
// ================================================================
$content = <<<'HTML'
<h2>Écrire une seule fois, réutiliser partout</h2>

<p>Les méthodes comme <code>find()</code>, <code>findAll()</code> ou <code>save()</code> n'ont besoin d'être écrites <strong>qu'une seule fois</strong> dans Model : toutes les classes filles en héritent automatiquement.</p>

<pre><code class="language-php">&lt;?php

abstract class Model {
    protected static $pdo;
    protected static $table;

    public static function find($id) {
        $stmt = static::$pdo->prepare("SELECT * FROM " . static::$table . " WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
}

// User::find(1) et Article::find(1) utilisent tous les deux cette même méthode</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module6-chap17/methodes-communes.png" alt="La méthode find() écrite une seule fois dans Model, utilisée directement par User::find(1) et Article::find(1) sans aucune duplication de code" />
  <figcaption>Figure 1 : Une seule implémentation de find(), réutilisée par toutes les entités</figcaption>
</figure>

<p>C'est exactement le bénéfice de l'héritage mis en avant dès le Module 3 : le jour où vous voudrez améliorer <code>find()</code> (par exemple, y ajouter un cache), une seule modification dans <code>Model</code> profitera instantanément à <code>User</code>, <code>Article</code>, et à tout futur modèle de l'application. Vous remarquerez aussi <code>static::$pdo</code> plutôt que <code>self::$pdo</code> — un détail volontaire que la théorie suivante explique en détail.</p>
HTML;
$update->execute(['content' => $content, 'id' => 64]);
echo "✓ Théorie 64\n";

// ================================================================
// Théorie 65 : Gestion automatique des requêtes
// ================================================================
$content = <<<'HTML'
<h2>static:: au lieu de self::</h2>

<p>Pour que la méthode générique de Model utilise le <strong>bon nom de table</strong> selon la classe fille qui l'appelle, on utilise <code>static::</code> (liaison statique différée) plutôt que <code>self::</code>.</p>

<pre><code class="language-php">&lt;?php

abstract class Model {
    protected static $table;

    public static function findAll() {
        // static::$table donne "users" pour User, "articles" pour Article
        $stmt = static::$pdo->query("SELECT * FROM " . static::$table);
        return $stmt->fetchAll();
    }
}

User::findAll();    // Requête sur la table "users"
Article::findAll(); // Requête sur la table "articles", même méthode !</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module6-chap17/requetes-automatiques.png" alt="La même méthode findAll() de Model utilisant static::$table pour générer automatiquement SELECT * FROM users quand appelée via User, et SELECT * FROM articles quand appelée via Article" />
  <figcaption>Figure 1 : static:: adapte automatiquement la requête à la classe appelante</figcaption>
</figure>

<h2>self:: aurait échoué ici</h2>

<p><code>self::$table</code> ferait toujours référence à la classe où le code est <strong>écrit</strong> (Model), pas à celle qui <strong>appelle</strong> réellement la méthode. <code>static::</code> résout ce problème.</p>

<p>Ce piège est subtil et mérite d'être bien compris : si <code>findAll()</code> utilisait <code>self::$table</code>, PHP chercherait la propriété <code>$table</code> définie dans <code>Model</code> elle-même — qui n'en a pas, puisque chaque classe fille définit la sienne. <code>static::</code>, au contraire, regarde le nom de la classe réellement utilisée à l'appel (<code>User</code> ou <code>Article</code>), exactement comme <code>$this</code> le fait déjà pour les objets. C'est ce mécanisme, appelé "liaison statique différée", qui rend une seule méthode générique capable de s'adapter à chaque classe fille sans aucune duplication.</p>
HTML;
$update->execute(['content' => $content, 'id' => 65]);
echo "✓ Théorie 65\n";

// ================================================================
// Théorie 66 : Pattern Active Record simplifié
// ================================================================
$content = <<<'HTML'
<h2>L'objet sait se sauvegarder lui-même</h2>

<p>Le pattern <strong>Active Record</strong> consiste à donner à un objet la responsabilité de gérer sa propre persistance : le même objet contient à la fois les données <strong>et</strong> les méthodes pour les enregistrer, les charger ou les supprimer.</p>

<pre><code class="language-php">&lt;?php

$user = new User();
$user->username = "Alice";
$user->save(); // L'objet User sait comment s'enregistrer lui-même</code></pre>

<figure class="theory-image size-medium">
  <img src="/images/module6-chap17/active-record-pattern.png" alt="Un objet User contenant à la fois ses données (username) et sa propre méthode save(), illustrant le principe Active Record où l'objet gère lui-même sa persistance" />
  <figcaption>Figure 1 : Dans Active Record, l'objet porte à la fois les données et la logique de sauvegarde</figcaption>
</figure>

<h2>Simplicité avant tout</h2>

<p>C'est le pattern le plus simple à comprendre et à utiliser pour de petits projets. Pour des applications plus grandes, on préfère parfois séparer ces responsabilités (pattern Repository), mais Active Record reste un excellent point de départ.</p>

<p>Ce pattern porte bien son nom : l'objet est "actif", il ne se contente pas d'être une simple structure de données passive comme au début de ce cours — il connaît sa propre table, sait comment se sauvegarder, se recharger ou se supprimer. C'est exactement le pattern utilisé par les modèles (<code>User</code>, <code>Module</code>, <code>Chapitre</code>...) de cette plateforme elle-même : chacun hérite d'un comportement de persistance commun, tout en restant responsable de ses propres données.</p>
HTML;
$update->execute(['content' => $content, 'id' => 66]);
echo "✓ Théorie 66\n";

echo "\n=== Chapitre 17 du Module 6 enrichi (voir enrich_module6_content_4.php pour la suite) ===\n";
