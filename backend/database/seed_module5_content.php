<?php

/**
 * Création du contenu du Module 5 (Concepts avancés essentiels) : les 3
 * chapitres existaient en base (chapitres id 12, 13, 14) mais étaient
 * entièrement vides. Contenu écrit directement en HTML avec emplacements
 * d'illustrations (voir docs/ILLUSTRATIONS-POO-CHAPITRE{12,13,14}.md).
 *
 * Usage : php database/seed_module5_content.php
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

echo "=== Création du contenu Module 5 (Concepts avancés essentiels) ===\n\n";

$insertTheory = $pdo->prepare(
    "INSERT INTO theories (chapitre_id, title, content, order_index, estimated_time)
    VALUES (:chapitre_id, :title, :content, :order_index, :estimated_time)"
);

$insertExercice = $pdo->prepare(
    "INSERT INTO exercices (chapitre_id, title, description, instructions, starter_code, solution_code, difficulty, points, order_index)
    VALUES (:chapitre_id, :title, :description, :instructions, :starter_code, :solution_code, :difficulty, :points, :order_index)"
);

// ================================================================
// CHAPITRE 12 : Les Traits
// ================================================================

$theory = '<h2>Réutiliser du code entre classes sans lien de parenté</h2>'
    . '<p>PHP ne permet pas l\'héritage multiple (une classe ne peut avoir qu\'un seul <code>extends</code>). Les <strong>traits</strong> résolvent ce problème : ils permettent d\'injecter un ensemble de méthodes réutilisables dans n\'importe quelle classe, peu importe sa hiérarchie.</p>'
    . codeBlock(<<<'PHP'
<?php

trait Loggable {
    public function log($message) {
        echo "[LOG] " . $message;
    }
}

class Commande {
    use Loggable;
}

class Utilisateur {
    use Loggable;
}

// Deux classes sans aucun lien de parenté, mais qui partagent log()
PHP)
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module5-chap12/trait-concept.png" alt="Comparaison entre l'héritage vertical classique (une seule classe parente) et les traits qui injectent horizontalement les mêmes méthodes dans des classes sans lien de parenté comme Commande et Utilisateur" />
  <figcaption>Figure 1 : Les traits partagent du code horizontalement, sans relation d'héritage</figcaption>
</figure>

<h2>Pourquoi c'est utile</h2>

<ul>
  <li>Éviter de dupliquer le même code dans plusieurs classes indépendantes</li>
  <li>Contourner la limite de l'héritage simple en PHP</li>
  <li>Regrouper des comportements transversaux (logs, horodatage, comparaison...) réutilisables partout</li>
</ul>
HTML;

$insertTheory->execute([
    'chapitre_id' => 12,
    'title' => "Qu'est-ce qu'un trait et pourquoi l'utiliser",
    'content' => $theory,
    'order_index' => 1,
    'estimated_time' => 12,
]);

$theory = '<h2>Déclarer et utiliser un trait</h2>'
    . '<p>Un trait se déclare avec le mot-clé <code>trait</code>, puis s\'insère dans une classe avec <code>use</code>.</p>'
    . codeBlock(<<<'PHP'
<?php

trait Timestampable {
    protected $creeLe;

    public function initialiserDate() {
        $this->creeLe = date("Y-m-d H:i:s");
    }

    public function getDateCreation() {
        return $this->creeLe;
    }
}

class Article {
    use Timestampable;
}

$article = new Article();
$article->initialiserDate();
echo $article->getDateCreation();
PHP)
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module5-chap12/trait-syntaxe.png" alt="Schéma montrant le trait Timestampable avec ses propriétés et méthodes inséré dans la classe Article via le mot-clé use, rendant ses méthodes directement disponibles sur les objets Article" />
  <figcaption>Figure 1 : use insère les méthodes et propriétés du trait directement dans la classe</figcaption>
</figure>

<h2>Comme si le code était copié</h2>

<p>Tout se passe comme si les méthodes et propriétés du trait étaient copiées directement dans la classe qui l'utilise. On peut en utiliser <strong>plusieurs</strong> à la fois, séparés par des virgules.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => 12,
    'title' => 'Syntaxe et utilisation des traits',
    'content' => $theory,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory = '<h2>Quand deux traits se disputent une méthode</h2>'
    . '<p>Si deux traits utilisés dans la même classe définissent une méthode portant le <strong>même nom</strong>, PHP ne sait pas laquelle choisir : il faut résoudre le conflit explicitement.</p>'
    . codeBlock(<<<'PHP'
<?php

trait A {
    public function saluer() { return "Salut depuis A"; }
}

trait B {
    public function saluer() { return "Salut depuis B"; }
}

class MaClasse {
    use A, B {
        A::saluer insteadof B; // On choisit explicitement la version de A
        B::saluer as saluerB;  // On garde aussi celle de B, sous un autre nom
    }
}

$obj = new MaClasse();
echo $obj->saluer();  // "Salut depuis A"
echo $obj->saluerB(); // "Salut depuis B"
PHP)
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module5-chap12/trait-conflits.png" alt="Deux traits A et B définissant chacun une méthode saluer() en conflit dans MaClasse, résolu avec insteadof pour choisir A::saluer et as pour renommer B::saluer en saluerB" />
  <figcaption>Figure 1 : insteadof et as résolvent les conflits entre traits</figcaption>
</figure>
HTML;

$insertTheory->execute([
    'chapitre_id' => 12,
    'title' => 'Résolution de conflits entre traits',
    'content' => $theory,
    'order_index' => 3,
    'estimated_time' => 10,
]);

$theory = '<h2>Trait ou héritage ?</h2>'
    . <<<'HTML'
<figure class="theory-image size-medium">
  <img src="/images/module5-chap12/trait-cas-usage.png" alt="Tableau comparatif : utiliser l'héritage pour une relation est-un (Chien est un Animal), utiliser un trait pour une capacité partagée sans lien logique (Loggable, Timestampable applicables à des classes très différentes)" />
  <figcaption>Figure 1 : Choisir entre héritage et trait selon la nature de la relation</figcaption>
</figure>
HTML
    . '<h2>Utilisez l\'héritage quand...</h2>'
    . '<ul><li>Il existe une vraie relation "est un" (un Chien EST UN Animal)</li></ul>'
    . '<h2>Utilisez un trait quand...</h2>'
    . '<ul>'
    . '<li>Vous voulez partager une <strong>capacité</strong> entre des classes qui n\'ont rien à voir entre elles (Commande, Utilisateur, Produit peuvent tous être Loggable)</li>'
    . '<li>La relation "est un" n\'a pas de sens ("un Article est un Timestampable" sonne étrange, contrairement à "un Article possède un horodatage")</li>'
    . '</ul>';

$insertTheory->execute([
    'chapitre_id' => 12,
    'title' => 'Cas d\'usage appropriés pour les traits',
    'content' => $theory,
    'order_index' => 4,
    'estimated_time' => 10,
]);

echo "✓ Chapitre 12 : 4 théories créées\n";

$insertExercice->execute([
    'chapitre_id' => 12,
    'title' => 'Créer un trait Loggable pour ajouter des logs',
    'description' => "Mettez en pratique un trait réutilisable dans plusieurs classes sans lien de parenté.",
    'instructions' => 'Créez un trait Loggable avec une méthode log($message), puis utilisez-le dans deux classes différentes : Commande et Utilisateur.',
    'starter_code' => <<<'PHP'
<?php

trait Loggable {
    // TODO: Ajouter une méthode log($message) -> "[LOG] [message]"
}

class Commande {
    // TODO: Utiliser le trait Loggable
}

class Utilisateur {
    // TODO: Utiliser le trait Loggable
}

// Test
$commande = new Commande();
echo $commande->log("Commande créée");
PHP,
    'solution_code' => <<<'PHP'
<?php

trait Loggable {
    public function log($message) {
        return "[LOG] " . $message;
    }
}

class Commande {
    use Loggable;
}

class Utilisateur {
    use Loggable;
}

// Test
$commande = new Commande();
echo $commande->log("Commande créée");

$utilisateur = new Utilisateur();
echo $utilisateur->log("Connexion");
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => 12,
    'title' => 'Implémenter un trait Timestampable pour dates de création/modification',
    'description' => "Mettez en pratique un trait avec ses propres propriétés et méthodes.",
    'instructions' => 'Créez un trait Timestampable avec une propriété $creeLe et une méthode initialiserDate(), utilisé dans une classe Article.',
    'starter_code' => <<<'PHP'
<?php

trait Timestampable {
    // TODO: Ajouter une propriété protégée $creeLe
    // TODO: Ajouter une méthode initialiserDate() qui assigne date("Y-m-d")
    // TODO: Ajouter une méthode getDateCreation()
}

class Article {
    // TODO: Utiliser le trait Timestampable
}

// Test
$article = new Article();
$article->initialiserDate();
echo $article->getDateCreation();
PHP,
    'solution_code' => <<<'PHP'
<?php

trait Timestampable {
    protected $creeLe;

    public function initialiserDate() {
        $this->creeLe = date("Y-m-d");
    }

    public function getDateCreation() {
        return $this->creeLe;
    }
}

class Article {
    use Timestampable;
}

// Test
$article = new Article();
$article->initialiserDate();
echo $article->getDateCreation();
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 2,
]);

$insertExercice->execute([
    'chapitre_id' => 12,
    'title' => 'Utiliser plusieurs traits dans une même classe',
    'description' => "Mettez en pratique la combinaison de deux traits indépendants dans une seule classe.",
    'instructions' => 'Combinez les traits Loggable et Timestampable dans une classe Commande, qui doit pouvoir logger et gérer sa date de création.',
    'starter_code' => <<<'PHP'
<?php

trait Loggable {
    public function log($message) {
        return "[LOG] " . $message;
    }
}

trait Timestampable {
    protected $creeLe;

    public function initialiserDate() {
        $this->creeLe = date("Y-m-d");
    }

    public function getDateCreation() {
        return $this->creeLe;
    }
}

class Commande {
    // TODO: Utiliser les deux traits Loggable et Timestampable
}

// Test
$commande = new Commande();
$commande->initialiserDate();
echo $commande->log("Créée le " . $commande->getDateCreation());
PHP,
    'solution_code' => <<<'PHP'
<?php

trait Loggable {
    public function log($message) {
        return "[LOG] " . $message;
    }
}

trait Timestampable {
    protected $creeLe;

    public function initialiserDate() {
        $this->creeLe = date("Y-m-d");
    }

    public function getDateCreation() {
        return $this->creeLe;
    }
}

class Commande {
    use Loggable, Timestampable;
}

// Test
$commande = new Commande();
$commande->initialiserDate();
echo $commande->log("Créée le " . $commande->getDateCreation());
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 3,
]);

echo "✓ Chapitre 12 : 3 exercices créés\n\n";

// ================================================================
// CHAPITRE 13 : Namespaces et organisation du code
// ================================================================

$theory = '<h2>Éviter les collisions de noms</h2>'
    . '<p>Un <strong>namespace</strong> (espace de noms) regroupe des classes sous un préfixe, un peu comme un dossier range des fichiers. Deux classes portant le même nom peuvent coexister si elles sont dans des namespaces différents.</p>'
    . codeBlock(<<<'PHP'
<?php

namespace App\Models;

class User {
    // Représente un utilisateur de l'application
}
PHP)
    . codeBlock(<<<'PHP'
<?php

namespace App\Admin;

class User {
    // Représente un compte administrateur - même nom, autre namespace !
}
PHP)
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module5-chap13/namespace-concept.png" alt="Deux classes portant le même nom User coexistant sans conflit car placées dans deux namespaces différents, App\\Models et App\\Admin, représentés comme deux dossiers séparés" />
  <figcaption>Figure 1 : Deux classes User coexistent grâce à des namespaces différents</figcaption>
</figure>

<h2>Sans namespace</h2>

<p>Sans cette organisation, deux classes du même nom entreraient directement en conflit et PHP refuserait de charger le second fichier.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => 13,
    'title' => 'Introduction aux namespaces',
    'content' => $theory,
    'order_index' => 1,
    'estimated_time' => 12,
]);

$theory = '<h2>Déclarer un namespace</h2>'
    . '<p>La déclaration <code>namespace</code> doit être la toute première instruction du fichier PHP (avant même une éventuelle classe).</p>'
    . codeBlock(<<<'PHP'
<?php

namespace App\Services;

class MailerService {
    // ...
}
PHP)
    . '<h2>Importer une classe avec use</h2>'
    . '<p>Pour utiliser une classe d\'un autre namespace sans réécrire son chemin complet à chaque fois, on l\'importe avec <code>use</code>.</p>'
    . codeBlock(<<<'PHP'
<?php

namespace App\Controllers;

use App\Services\MailerService;

class AuthController {
    public function register() {
        $mailer = new MailerService(); // Plus besoin d'écrire App\Services\MailerService
    }
}
PHP)
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module5-chap13/namespace-use.png" alt="Le fichier AuthController.php déclarant namespace App\\Controllers puis important MailerService via use App\\Services\\MailerService, permettant de l'utiliser simplement comme MailerService dans le code" />
  <figcaption>Figure 1 : use importe une classe pour l'utiliser sans son chemin complet</figcaption>
</figure>
HTML;

$insertTheory->execute([
    'chapitre_id' => 13,
    'title' => 'Déclaration et utilisation avec use',
    'content' => $theory,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory = '<h2>Le namespace reflète la structure des dossiers</h2>'
    . '<p>Par convention, un namespace <code>App\Services\MailerService</code> correspond au fichier situé dans <code>src/Services/MailerService.php</code>. Cette correspondance permet à PHP de <strong>charger automatiquement</strong> le bon fichier quand la classe est utilisée (autoloading), sans avoir à écrire un <code>require</code> pour chaque fichier.</p>'
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module5-chap13/organisation-fichiers.png" alt="Arborescence de dossiers src/Models, src/Services, src/Controllers correspondant exactement aux namespaces App\\Models, App\\Services, App\\Controllers, avec des flèches reliant chaque namespace à son dossier" />
  <figcaption>Figure 1 : La structure des dossiers reflète exactement la structure des namespaces</figcaption>
</figure>

<h2>Pourquoi c'est important</h2>

<ul>
  <li>Plus besoin d'écrire des dizaines de <code>require_once</code> manuellement</li>
  <li>Le code reste organisé et prévisible : on sait où chercher une classe d'après son namespace</li>
</ul>
HTML;

$insertTheory->execute([
    'chapitre_id' => 13,
    'title' => 'Organisation des fichiers et autoloading',
    'content' => $theory,
    'order_index' => 3,
    'estimated_time' => 10,
]);

$theory = '<h2>Un standard partagé par toute la communauté PHP</h2>'
    . '<p><strong>PSR-4</strong> est une convention qui définit précisément comment faire correspondre un namespace à un chemin de fichier. Composer (le gestionnaire de dépendances PHP) sait lire cette convention pour générer un autoloader automatique.</p>'
    . codeBlock(<<<'PHP'
{
    "autoload": {
        "psr-4": {
            "App\\": "src/"
        }
    }
}
PHP)
    . <<<'HTML'
<figure class="theory-image size-medium">
  <img src="/images/module5-chap13/psr4-standard.png" alt="Schéma montrant la configuration composer.json associant le préfixe de namespace App\\ au dossier src/, avec une flèche montrant que App\\Services\\MailerService correspond au fichier src/Services/MailerService.php" />
  <figcaption>Figure 1 : PSR-4 fait correspondre un préfixe de namespace à un dossier racine</figcaption>
</figure>

<h2>Ce que ça change au quotidien</h2>

<p>Une fois configuré, il suffit d'écrire <code>use App\Services\MailerService;</code> : Composer se charge de trouver et charger le bon fichier automatiquement, où qu'il soit dans le projet.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => 13,
    'title' => 'Standards PSR-4 basics',
    'content' => $theory,
    'order_index' => 4,
    'estimated_time' => 10,
]);

echo "✓ Chapitre 13 : 4 théories créées\n";

$insertExercice->execute([
    'chapitre_id' => 13,
    'title' => 'Organiser un mini-projet avec namespaces',
    'description' => "Mettez en pratique la déclaration de namespaces et l'import avec use.",
    'instructions' => 'Déclarez deux classes dans des namespaces différents (App\\Models\\Produit et App\\Services\\Panier), et utilisez Produit depuis Panier via use.',
    'starter_code' => <<<'PHP'
<?php

// TODO: Déclarer le namespace App\Models pour cette classe
class Produit {
    public $nom;
    public $prix;
}
PHP,
    'solution_code' => <<<'PHP'
<?php

namespace App\Models;

class Produit {
    public $nom;
    public $prix;
}

namespace App\Services;

use App\Models\Produit;

class Panier {
    public $produits = [];

    public function ajouter(Produit $produit) {
        $this->produits[] = $produit;
    }
}

// Test
$produit = new Produit();
$produit->nom = "Clavier";
$produit->prix = 49.99;

$panier = new Panier();
$panier->ajouter($produit);
echo count($panier->produits);
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => 13,
    'title' => 'Créer une structure de dossiers cohérente',
    'description' => "Réfléchissez à l'organisation de fichiers correspondant à des namespaces donnés (exercice de conception, sans exécution).",
    'instructions' => 'Pour les classes App\\Models\\User, App\\Controllers\\UserController et App\\Services\\AuthService, écrivez en commentaire le chemin de fichier attendu pour chacune selon la convention PSR-4 (racine : src/).',
    'starter_code' => <<<'PHP'
<?php

// TODO: Écrire en commentaire le chemin de fichier attendu pour chaque classe
// App\Models\User             -> ?
// App\Controllers\UserController -> ?
// App\Services\AuthService    -> ?
PHP,
    'solution_code' => <<<'PHP'
<?php

// App\Models\User                -> src/Models/User.php
// App\Controllers\UserController -> src/Controllers/UserController.php
// App\Services\AuthService       -> src/Services/AuthService.php
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 2,
]);

$insertExercice->execute([
    'chapitre_id' => 13,
    'title' => 'Implémenter un autoloader simple',
    'description' => "Comprenez le fonctionnement d'un autoloader en en écrivant une version simplifiée (sans Composer).",
    'instructions' => 'Complétez la fonction spl_autoload_register() pour qu\'elle transforme un nom de classe avec namespace en chemin de fichier, puis l\'inclue.',
    'starter_code' => <<<'PHP'
<?php

spl_autoload_register(function ($classe) {
    // TODO: Remplacer les "\" du namespace par des "/"
    // TODO: Construire le chemin "src/" + chemin + ".php"
    // TODO: Inclure le fichier avec require si il existe
});

// Exemple d'utilisation : App\Models\Produit chargerait src/Models/Produit.php
PHP,
    'solution_code' => <<<'PHP'
<?php

spl_autoload_register(function ($classe) {
    $chemin = str_replace('\\', '/', $classe);
    $fichier = __DIR__ . '/src/' . $chemin . '.php';

    if (file_exists($fichier)) {
        require $fichier;
    }
});

// Exemple d'utilisation : App\Models\Produit chargerait src/Models/Produit.php
PHP,
    'difficulty' => 'hard',
    'points' => 20,
    'order_index' => 3,
]);

echo "✓ Chapitre 13 : 3 exercices créés\n\n";

// ================================================================
// CHAPITRE 14 : Gestion des erreurs avec les exceptions
// ================================================================

$theory = '<h2>Signaler qu\'une erreur est survenue</h2>'
    . '<p>Une <strong>exception</strong> est un objet représentant une erreur. Le mot-clé <code>throw</code> l\'envoie et interrompt immédiatement l\'exécution normale du code, jusqu\'à ce qu\'elle soit interceptée.</p>'
    . codeBlock(<<<'PHP'
<?php

function diviser($a, $b) {
    if ($b === 0) {
        throw new Exception("Division par zéro impossible");
    }
    return $a / $b;
}

echo diviser(10, 2); // 5
echo diviser(10, 0); // Lève une exception, le script s'arrête ici
PHP)
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module5-chap14/exception-concept.png" alt="Schéma montrant l'appel diviser(10, 0) déclenchant throw new Exception, qui interrompt immédiatement le flux normal d'exécution du script" />
  <figcaption>Figure 1 : throw interrompt immédiatement le flux normal d'exécution</figcaption>
</figure>

<h2>Pourquoi utiliser des exceptions ?</h2>

<ul>
  <li>Signaler clairement qu'une situation anormale s'est produite</li>
  <li>Éviter de continuer à exécuter du code avec des données invalides</li>
  <li>Centraliser la gestion des erreurs plutôt que de vérifier un code de retour partout</li>
</ul>
HTML;

$insertTheory->execute([
    'chapitre_id' => 14,
    'title' => 'Les exceptions en PHP',
    'content' => $theory,
    'order_index' => 1,
    'estimated_time' => 12,
]);

$theory = '<h2>Intercepter une exception</h2>'
    . '<p>Le bloc <code>try</code> exécute du code potentiellement risqué. Si une exception est levée à l\'intérieur, elle est capturée par le bloc <code>catch</code> correspondant, au lieu de faire planter le script.</p>'
    . codeBlock(<<<'PHP'
<?php

try {
    echo diviser(10, 0);
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
} finally {
    echo "Ce bloc s'exécute toujours, erreur ou non.";
}
PHP)
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module5-chap14/try-catch-finally.png" alt="Organigramme montrant un bloc try exécuté, une exception levée redirigeant vers le bloc catch qui affiche le message d'erreur, puis le bloc finally exécuté dans tous les cas, avec ou sans erreur" />
  <figcaption>Figure 1 : try tente, catch intercepte, finally s'exécute toujours</figcaption>
</figure>

<h2>Le rôle de chaque bloc</h2>

<ul>
  <li><strong>try</strong> : le code à risque</li>
  <li><strong>catch</strong> : ce qu'il faut faire si une exception survient</li>
  <li><strong>finally</strong> (optionnel) : du code exécuté dans tous les cas, erreur ou non (ex: fermer une ressource)</li>
</ul>
HTML;

$insertTheory->execute([
    'chapitre_id' => 14,
    'title' => 'Try, catch, finally',
    'content' => $theory,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory = '<h2>Des exceptions sur mesure</h2>'
    . '<p>On peut créer ses propres types d\'exception en héritant de la classe native <code>Exception</code>, pour donner un sens précis à chaque type d\'erreur.</p>'
    . codeBlock(<<<'PHP'
<?php

class ValidationException extends Exception {
}

function creerUtilisateur($age) {
    if ($age < 0) {
        throw new ValidationException("L'âge ne peut pas être négatif");
    }
}

try {
    creerUtilisateur(-5);
} catch (ValidationException $e) {
    echo "Erreur de validation : " . $e->getMessage();
}
PHP)
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module5-chap14/exception-personnalisee.png" alt="Schéma montrant ValidationException héritant de la classe native Exception, avec un catch spécifique pour ValidationException qui intercepte précisément ce type d'erreur" />
  <figcaption>Figure 1 : Une exception personnalisée hérite de la classe Exception native</figcaption>
</figure>

<h2>L'intérêt d'exceptions personnalisées</h2>

<p>On peut ensuite intercepter <strong>spécifiquement</strong> <code>ValidationException</code> sans capturer toutes les autres erreurs possibles, et adapter la réponse selon le type précis d'exception.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => 14,
    'title' => 'Créer ses propres classes d\'exception',
    'content' => $theory,
    'order_index' => 3,
    'estimated_time' => 12,
]);

$theory = '<h2>Quelques règles pour bien gérer les erreurs</h2>'
    . <<<'HTML'
<figure class="theory-image size-medium">
  <img src="/images/module5-chap14/bonnes-pratiques-exceptions.png" alt="Comparaison entre une mauvaise pratique (catch vide qui ignore silencieusement l'erreur) et une bonne pratique (catch qui journalise l'erreur avec un message clair et une action appropriée)" />
  <figcaption>Figure 1 : Ne jamais ignorer silencieusement une exception</figcaption>
</figure>
HTML
    . '<h2>À éviter</h2>'
    . codeBlock(<<<'PHP'
<?php

try {
    fairQuelqueChoseDeRisque();
} catch (Exception $e) {
    // Rien ici : l'erreur disparaît silencieusement, très difficile à déboguer
}
PHP)
    . '<h2>À privilégier</h2>'
    . codeBlock(<<<'PHP'
<?php

try {
    fairQuelqueChoseDeRisque();
} catch (ValidationException $e) {
    // Capturer le type le plus précis en premier
    echo "Donnée invalide : " . $e->getMessage();
} catch (Exception $e) {
    // Puis un cas plus général en dernier recours
    error_log($e->getMessage());
    echo "Une erreur est survenue.";
}
PHP)
    . '<h2>Les bonnes pratiques à retenir</h2>'
    . '<ul>'
    . '<li>Toujours faire quelque chose dans un catch (logger, informer l\'utilisateur) — jamais le laisser vide</li>'
    . '<li>Intercepter les exceptions les plus <strong>spécifiques</strong> avant les plus génériques</li>'
    . '<li>Donner des messages d\'erreur clairs et utiles pour le débogage</li>'
    . '</ul>';

$insertTheory->execute([
    'chapitre_id' => 14,
    'title' => "Bonnes pratiques de gestion d'erreurs",
    'content' => $theory,
    'order_index' => 4,
    'estimated_time' => 10,
]);

echo "✓ Chapitre 14 : 4 théories créées\n";

$insertExercice->execute([
    'chapitre_id' => 14,
    'title' => 'Ajouter la gestion d\'exceptions à une classe Calculator',
    'description' => "Mettez en pratique throw et try/catch sur un cas simple de division par zéro.",
    'instructions' => 'La méthode diviser() doit lever une exception si le diviseur est 0. Encadrez son appel avec un try/catch qui affiche un message clair.',
    'starter_code' => <<<'PHP'
<?php

class Calculator {
    public function diviser($a, $b) {
        // TODO: Lever une Exception si $b === 0
        return $a / $b;
    }
}

// TODO: Encadrer cet appel avec try/catch
$calc = new Calculator();
echo $calc->diviser(10, 0);
PHP,
    'solution_code' => <<<'PHP'
<?php

class Calculator {
    public function diviser($a, $b) {
        if ($b === 0) {
            throw new Exception("Division par zéro impossible");
        }
        return $a / $b;
    }
}

$calc = new Calculator();

try {
    echo $calc->diviser(10, 0);
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
}
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => 14,
    'title' => 'Créer des exceptions personnalisées pour validation',
    'description' => "Mettez en pratique la création d'une exception personnalisée.",
    'instructions' => 'Créez une classe AgeInvalideException héritant d\'Exception, levée par une fonction validerAge() si l\'âge est négatif ou supérieur à 150.',
    'starter_code' => <<<'PHP'
<?php

// TODO: Créer la classe AgeInvalideException extends Exception

function validerAge($age) {
    // TODO: Lever AgeInvalideException si $age < 0 ou $age > 150
    return true;
}

try {
    validerAge(-5);
} catch (AgeInvalideException $e) {
    echo "Erreur : " . $e->getMessage();
}
PHP,
    'solution_code' => <<<'PHP'
<?php

class AgeInvalideException extends Exception {
}

function validerAge($age) {
    if ($age < 0 || $age > 150) {
        throw new AgeInvalideException("L'âge doit être compris entre 0 et 150");
    }
    return true;
}

try {
    validerAge(-5);
} catch (AgeInvalideException $e) {
    echo "Erreur : " . $e->getMessage();
}
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 2,
]);

$insertExercice->execute([
    'chapitre_id' => 14,
    'title' => 'Implémenter un système robuste de gestion d\'erreurs',
    'description' => "Mettez en pratique plusieurs catch ciblés du plus spécifique au plus général.",
    'instructions' => 'Créez deux exceptions (StockInsuffisantException, ProduitIntrouvableException) et une fonction commander() qui lève l\'une ou l\'autre. Interceptez chaque cas spécifiquement, avec un catch générique en dernier recours.',
    'starter_code' => <<<'PHP'
<?php

// TODO: Créer StockInsuffisantException extends Exception
// TODO: Créer ProduitIntrouvableException extends Exception

function commander($produit, $stock, $quantite) {
    if ($produit === null) {
        // TODO: Lever ProduitIntrouvableException
    }
    if ($quantite > $stock) {
        // TODO: Lever StockInsuffisantException
    }
    return "Commande validée";
}

// TODO: Appeler commander(null, 0, 1) avec try/catch gérant les 2 cas + Exception générique
PHP,
    'solution_code' => <<<'PHP'
<?php

class StockInsuffisantException extends Exception {
}

class ProduitIntrouvableException extends Exception {
}

function commander($produit, $stock, $quantite) {
    if ($produit === null) {
        throw new ProduitIntrouvableException("Produit introuvable");
    }
    if ($quantite > $stock) {
        throw new StockInsuffisantException("Stock insuffisant");
    }
    return "Commande validée";
}

try {
    echo commander(null, 0, 1);
} catch (ProduitIntrouvableException $e) {
    echo "Produit : " . $e->getMessage();
} catch (StockInsuffisantException $e) {
    echo "Stock : " . $e->getMessage();
} catch (Exception $e) {
    echo "Erreur inattendue : " . $e->getMessage();
}
PHP,
    'difficulty' => 'hard',
    'points' => 20,
    'order_index' => 3,
]);

echo "✓ Chapitre 14 : 3 exercices créés\n";

echo "\n=== Création du Module 5 terminée ===\n";
