<?php

/**
 * Reprise du contenu du Module 1 (Fondamentaux de la POO) :
 * - conversion du contenu Markdown existant en HTML propre
 * - ajout des emplacements d'illustrations (voir docs/ILLUSTRATIONS-POO-CHAPITRE*.md)
 * - complétion des théories/exercices manquants (dont le chapitre 3, vide)
 *
 * Usage : php database/seed_module1_rework.php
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

echo "=== Reprise du contenu Module 1 ===\n\n";

// ================================================================
// CHAPITRE 1 : Introduction à la POO — réécriture HTML
// ================================================================

$theory1 = <<<HTML
<p>La <strong>Programmation Orientée Objet</strong> (POO) est un paradigme de programmation qui organise le code autour d'<strong>objets</strong>, plutôt que d'une simple suite d'instructions. Un objet regroupe des données (ses caractéristiques) et les actions qu'il peut effectuer.</p>

<figure class="theory-image size-large">
  <img src="/images/module1-chap1/procedural-vs-oop.png" alt="Comparaison entre programmation procédurale (instructions et données séparées) et programmation orientée objet (données et méthodes regroupées dans des objets)" />
  <figcaption>Figure 1 : Programmation procédurale vs orientée objet</figcaption>
</figure>

<h2>Comparaison avec la programmation procédurale</h2>

<h3>Programmation procédurale</h3>
<ul>
  <li>Suite d'instructions exécutées séquentiellement</li>
  <li>Les données et les fonctions sont séparées</li>
  <li>Difficile à maintenir sur de gros projets</li>
</ul>

<h3>Programmation orientée objet</h3>
<ul>
  <li>Organisation du code autour d'objets</li>
  <li>Les données et les méthodes sont regroupées</li>
  <li>Facilite la réutilisation et la maintenance</li>
</ul>

<h2>Avantages de la POO</h2>

<ol>
  <li><strong>Réutilisabilité</strong> : le code peut être réutilisé via l'héritage</li>
  <li><strong>Maintenabilité</strong> : plus facile à modifier et à étendre</li>
  <li><strong>Modularité</strong> : le code est organisé en modules indépendants</li>
  <li><strong>Abstraction</strong> : cache la complexité interne</li>
</ol>

<figure class="theory-image size-medium">
  <img src="/images/module1-chap1/avantages-poo.png" alt="Quatre icônes illustrant les avantages de la POO : réutilisabilité, maintenabilité, modularité et abstraction" />
  <figcaption>Figure 2 : Les 4 grands avantages de la POO</figcaption>
</figure>
HTML;

$theory2 = <<<HTML
<h2>Les 4 piliers de la POO</h2>

<figure class="theory-image size-large">
  <img src="/images/module1-chap1/quatre-piliers-poo.png" alt="Schéma des 4 piliers de la POO : encapsulation, abstraction, héritage et polymorphisme" />
  <figcaption>Figure 1 : Les 4 piliers fondamentaux de la POO</figcaption>
</figure>

<h3>1. Encapsulation</h3>
<p>Regrouper les données et les méthodes qui les manipulent dans une même unité (classe). Cacher les détails d'implémentation.</p>

<h3>2. Abstraction</h3>
<p>Montrer uniquement les informations essentielles et cacher les détails complexes.</p>

<h3>3. Héritage</h3>
<p>Créer de nouvelles classes à partir de classes existantes, héritant de leurs propriétés et méthodes.</p>

<h3>4. Polymorphisme</h3>
<p>La capacité d'un objet à prendre plusieurs formes. Une même interface peut être utilisée pour différents types d'objets.</p>

<h2>Concepts de base</h2>

<figure class="theory-image size-medium">
  <img src="/images/module1-chap1/vocabulaire-poo.png" alt="Schéma reliant les termes classe, objet, attribut et méthode" />
  <figcaption>Figure 2 : Le vocabulaire essentiel de la POO</figcaption>
</figure>

<ul>
  <li><strong>Classe</strong> : modèle ou plan pour créer des objets</li>
  <li><strong>Objet</strong> : instance d'une classe</li>
  <li><strong>Attributs</strong> : variables appartenant à une classe</li>
  <li><strong>Méthodes</strong> : fonctions appartenant à une classe</li>
</ul>
HTML;

$theory3 = <<<HTML
<h2>Modéliser le monde réel avec des objets</h2>

<p>La POO s'inspire du monde réel. Prenons l'exemple d'une <strong>Voiture</strong> :</p>

<figure class="theory-image size-large">
  <img src="/images/module1-chap1/voiture-classe-objets.png" alt="La classe Voiture représentée comme un moule, avec plusieurs objets Voiture (Ferrari rouge, Toyota bleue) créés à partir de ce moule" />
  <figcaption>Figure 1 : Une classe est un modèle, les objets en sont des instances</figcaption>
</figure>

<h3>Attributs (caractéristiques)</h3>
<ul>
  <li>Marque</li>
  <li>Modèle</li>
  <li>Couleur</li>
  <li>Nombre de portes</li>
  <li>Vitesse actuelle</li>
</ul>

<h3>Méthodes (actions)</h3>
<ul>
  <li>Démarrer</li>
  <li>Arrêter</li>
  <li>Accélérer</li>
  <li>Freiner</li>
  <li>Klaxonner</li>
</ul>

<p>Chaque voiture réelle est une <strong>instance</strong> (objet) de la classe Voiture. Une Ferrari rouge et une Toyota bleue sont deux objets différents de la même classe.</p>

<h2>Exercice de réflexion</h2>

<p>Pensez à d'autres objets du monde réel :</p>

<figure class="theory-image size-full">
  <img src="/images/module1-chap1/objets-du-quotidien.png" alt="Trois exemples d'objets du quotidien modélisés en POO : un Livre, un Compte bancaire et un Utilisateur, chacun avec ses attributs et méthodes" />
  <figcaption>Figure 2 : D'autres objets du quotidien vus comme des classes</figcaption>
</figure>

<ul>
  <li>Un <strong>Livre</strong> : titre, auteur, nombre de pages / ouvrir(), fermer(), lire()</li>
  <li>Un <strong>Compte bancaire</strong> : solde, titulaire / déposer(), retirer(), consulter()</li>
  <li>Un <strong>Utilisateur</strong> : nom, email, mot de passe / s'inscrire(), se connecter(), se déconnecter()</li>
</ul>
HTML;

$updateTheory = $pdo->prepare("UPDATE theories SET content = :content WHERE id = :id");
$updateTheory->execute(['content' => $theory1, 'id' => 1]);
$updateTheory->execute(['content' => $theory2, 'id' => 2]);
$updateTheory->execute(['content' => $theory3, 'id' => 3]);
echo "✓ Chapitre 1 : théories 1-3 réécrites en HTML\n";

// ================================================================
// CHAPITRE 2 : Premières classes et objets — réécriture HTML
// ================================================================

$theory4 = "<h2>Créer une classe en PHP</h2>\n\n"
    . "<p>La syntaxe de base pour définir une classe en PHP :</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

class NomDeLaClasse {
    // Propriétés (attributs)
    public $propriete1;
    public $propriete2;

    // Méthodes
    public function methode1() {
        // Code
    }
}
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module1-chap2/classe-definition.png" alt="Schéma montrant une classe Voiture comme un moule permettant de créer plusieurs instances (Voiture 1, Voiture 2, Voiture 3)" />
  <figcaption>Figure 1 : Une classe = un modèle, des objets = des instances du modèle</figcaption>
</figure>

<h2>Règles de nommage</h2>

<ul>
  <li>Le nom de la classe commence par une majuscule</li>
  <li>Utilisez PascalCase (chaque mot commence par une majuscule)</li>
  <li>Le nom doit être descriptif</li>
</ul>

<p><strong>Exemples :</strong> <code>Voiture</code>, <code>CompteBancaire</code>, <code>UtilisateurPremium</code></p>
HTML;

$theoryInstanciation = "<h2>Instancier une classe</h2>\n\n"
    . "<p>Une classe seule n'est qu'un modèle : pour l'utiliser, il faut créer un <strong>objet</strong> à partir d'elle avec le mot-clé <code>new</code>. C'est ce qu'on appelle l'<strong>instanciation</strong>.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

class Rectangle {
    public $largeur;
    public $hauteur;
}

// Instanciation : on crée un objet à partir de la classe
$rectangle = new Rectangle();
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module1-chap2/classe-vs-objet.png" alt="Comparaison entre la classe Produit (modèle avec des variables génériques) et deux objets Produit créés à partir d'elle, avec des valeurs concrètes différentes" />
  <figcaption>Figure 1 : La classe définit la structure, chaque objet a ses propres valeurs</figcaption>
</figure>

<h2>Plusieurs objets, une seule classe</h2>

<p>On peut créer autant d'objets que l'on veut à partir d'une même classe. Chaque objet possède ses propres valeurs, indépendantes des autres.</p>
HTML
    . "\n\n"
    . codeBlock(<<<'PHP'
$rectangle1 = new Rectangle();
$rectangle1->largeur = 10;
$rectangle1->hauteur = 5;

$rectangle2 = new Rectangle();
$rectangle2->largeur = 3;
$rectangle2->hauteur = 8;

// $rectangle1 et $rectangle2 sont deux objets distincts
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module1-chap2/multiple-objets.png" alt="Une classe CompteBancaire créant quatre objets distincts (Alice, Bob, Claire, David) chacun avec son propre solde" />
  <figcaption>Figure 2 : Plusieurs objets indépendants créés depuis la même classe</figcaption>
</figure>

<h2>Accéder aux propriétés et méthodes</h2>

<p>On utilise l'opérateur <code>-&gt;</code> pour accéder aux propriétés et méthodes d'un objet.</p>

<figure class="theory-image size-medium">
  <img src="/images/module1-chap2/acces-proprietes.png" alt="Schéma montrant l'opérateur flèche utilisé pour accéder à une propriété ou appeler une méthode d'un objet" />
  <figcaption>Figure 3 : L'opérateur -> pour accéder à un objet</figcaption>
</figure>
HTML;

$theory5 = "<h2>Les propriétés</h2>\n\n"
    . "<p>Les <strong>propriétés</strong> sont des variables qui appartiennent à une classe. Elles représentent l'état ou les caractéristiques d'un objet.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

class Rectangle {
    public $largeur;
    public $hauteur;
}
PHP)
    . "\n\n<h2>Les méthodes</h2>\n\n"
    . "<p>Les <strong>méthodes</strong> sont des fonctions qui appartiennent à une classe. Elles définissent les actions qu'un objet peut effectuer.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

class Rectangle {
    public $largeur;
    public $hauteur;

    public function calculerSurface() {
        return $this->largeur * $this->hauteur;
    }

    public function calculerPerimetre() {
        return 2 * ($this->largeur + $this->hauteur);
    }
}
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module1-chap2/proprietes-methodes.png" alt="Anatomie d'un objet Voiture divisé en deux parties : les propriétés (données) en haut et les méthodes (actions) en bas" />
  <figcaption>Figure 1 : Un objet regroupe des données (propriétés) et des actions (méthodes)</figcaption>
</figure>
HTML;

$theory6 = "<h2>Qu'est-ce que \$this ?</h2>\n\n"
    . "<p><code>\$this</code> est une variable spéciale qui fait référence à l'<strong>objet courant</strong>. Elle permet d'accéder aux propriétés et méthodes de l'objet depuis l'intérieur de la classe.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

class Personne {
    public $nom;
    public $age;

    public function sePresenter() {
        return "Je m'appelle " . $this->nom . " et j'ai " . $this->age . " ans.";
    }

    public function vieillir() {
        $this->age++;
    }
}

$personne = new Personne();
$personne->nom = "Alice";
$personne->age = 25;
echo $personne->sePresenter(); // "Je m'appelle Alice et j'ai 25 ans."
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module1-chap2/this-illustration.png" alt="Schéma montrant $this à l'intérieur d'une méthode de la classe Personne, pointant vers les propriétés nom et age de l'objet" />
  <figcaption>Figure 1 : $this pointe vers l'objet courant</figcaption>
</figure>

<h2>$this change selon l'objet appelant</h2>

<p><code>$this</code> représente toujours l'objet qui a appelé la méthode — pas un autre objet de la même classe.</p>
HTML
    . "\n\n"
    . codeBlock(<<<'PHP'
$compte1 = new CompteBancaire();
$compte1->titulaire = "Alice";

$compte2 = new CompteBancaire();
$compte2->titulaire = "Bob";

$compte1->afficher(); // $this = $compte1, affiche "Alice"
$compte2->afficher(); // $this = $compte2, affiche "Bob"
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module1-chap2/this-context.png" alt="Deux objets CompteBancaire distincts (Alice et Bob) appelant la même méthode afficher(), $this pointant à chaque fois vers l'objet appelant" />
  <figcaption>Figure 2 : $this désigne toujours l'objet qui appelle la méthode</figcaption>
</figure>

<h2>Points clés</h2>

<ul>
  <li><code>$this</code> représente l'instance courante</li>
  <li>On utilise <code>-&gt;</code> pour accéder aux propriétés et méthodes</li>
  <li><code>$this</code> n'est utilisable qu'à l'intérieur d'une classe</li>
</ul>
HTML;

$updateTheory->execute(['content' => $theory4, 'id' => 4]);
$updateTheory->execute(['content' => $theory5, 'id' => 5]);
$updateTheory->execute(['content' => $theory6, 'id' => 6]);
echo "✓ Chapitre 2 : théories existantes (4, 5, 6) réécrites en HTML\n";

// Nouvelle théorie "instanciation" insérée entre la syntaxe (order_index 1) et
// les propriétés/méthodes (qui passe de l'order_index 2 à 3)
$pdo->prepare("UPDATE theories SET order_index = 3 WHERE id = 5")->execute();
$pdo->prepare("UPDATE theories SET order_index = 4 WHERE id = 6")->execute();

$insertTheory = $pdo->prepare(
    "INSERT INTO theories (chapitre_id, title, content, order_index, estimated_time)
    VALUES (:chapitre_id, :title, :content, :order_index, :estimated_time)"
);
$insertTheory->execute([
    'chapitre_id' => 2,
    'title' => 'Créer et utiliser des objets (instanciation)',
    'content' => $theoryInstanciation,
    'order_index' => 2,
    'estimated_time' => 12,
]);
echo "✓ Chapitre 2 : nouvelle théorie \"instanciation\" ajoutée (order_index décalés)\n";

// ================================================================
// CHAPITRE 3 : Constructeurs et Destructeurs — entièrement vide, à créer
// ================================================================

$theoryConstructRole = "<h2>À quoi sert le constructeur ?</h2>\n\n"
    . "<p>Le <strong>constructeur</strong> est une méthode spéciale, nommée <code>__construct()</code>, qui s'exécute <strong>automatiquement</strong> à chaque fois qu'un objet est créé avec <code>new</code>. Il sert à initialiser l'objet dès sa naissance.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

class Personne {
    public $nom;

    public function __construct() {
        echo "Un nouvel objet Personne vient d'être créé !";
    }
}

$personne = new Personne();
// Affiche automatiquement : "Un nouvel objet Personne vient d'être créé !"
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module1-chap3/constructeur-declenchement.png" alt="Schéma montrant que l'appel à new Personne() déclenche automatiquement l'exécution de la méthode __construct()" />
  <figcaption>Figure 1 : new déclenche automatiquement __construct()</figcaption>
</figure>

<h2>Pourquoi utiliser un constructeur ?</h2>

<ul>
  <li>Éviter d'oublier d'initialiser une propriété importante</li>
  <li>Garantir qu'un objet est toujours créé dans un état valide</li>
  <li>Regrouper la logique d'initialisation à un seul endroit</li>
</ul>

<p>Sans constructeur, il faut initialiser chaque propriété manuellement après la création de l'objet — ce qui est facile à oublier :</p>
HTML
    . "\n\n"
    . codeBlock(<<<'PHP'
<?php

// Sans constructeur : risque d'oubli
$rectangle = new Rectangle();
$rectangle->largeur = 10; // et si on oublie cette ligne ?
PHP);

$theoryConstructInit = "<h2>Initialiser les propriétés avec des paramètres</h2>\n\n"
    . "<p>Le constructeur peut recevoir des <strong>paramètres</strong>, exactement comme n'importe quelle méthode. C'est la façon la plus courante d'initialiser les propriétés d'un objet dès sa création.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

class Personne {
    public $nom;
    public $age;

    public function __construct($nom, $age) {
        $this->nom = $nom;
        $this->age = $age;
    }
}

// Le constructeur est appelé automatiquement avec les valeurs fournies
$personne = new Personne("Alice", 25);
echo $personne->nom; // "Alice"
echo $personne->age; // 25
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module1-chap3/constructeur-parametres.png" alt="Schéma montrant les valeurs Alice et 25 passées en paramètres au constructeur, qui les assigne aux propriétés nom et age de l'objet" />
  <figcaption>Figure 1 : Les paramètres du constructeur alimentent les propriétés de l'objet</figcaption>
</figure>

<h2>Un objet toujours valide</h2>

<p>En obligeant le constructeur à demander les informations essentielles, on garantit qu'aucun objet <code>Personne</code> ne peut exister sans nom ni âge.</p>
HTML;

$theoryDestruct = "<h2>Le destructeur</h2>\n\n"
    . "<p>Le <strong>destructeur</strong>, nommé <code>__destruct()</code>, est une méthode spéciale appelée <strong>automatiquement</strong> juste avant qu'un objet soit détruit — par exemple lorsque le script se termine ou que l'objet n'est plus référencé.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

class Connexion {
    public function __construct() {
        echo "Connexion ouverte.\n";
    }

    public function __destruct() {
        echo "Connexion fermée.\n";
    }
}

$connexion = new Connexion();
// "Connexion ouverte."
// ... le script continue ...
// À la fin du script (ou de la portée), PHP appelle automatiquement :
// "Connexion fermée."
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module1-chap3/cycle-de-vie-objet.png" alt="Cycle de vie d'un objet : création avec new et __construct(), utilisation, puis destruction automatique avec __destruct()" />
  <figcaption>Figure 1 : Le cycle de vie complet d'un objet</figcaption>
</figure>

<h2>À quoi sert le destructeur ?</h2>

<ul>
  <li>Fermer une connexion (base de données, fichier, réseau)</li>
  <li>Libérer des ressources utilisées par l'objet</li>
  <li>Écrire un dernier log avant la disparition de l'objet</li>
</ul>

<p>Dans la majorité des scripts PHP simples, PHP se charge très bien de la mémoire tout seul — le destructeur est surtout utile pour les <strong>actions explicites</strong> à effectuer avant la disparition de l'objet, comme fermer proprement une connexion.</p>
HTML;

$theoryDefaultParams = "<h2>Des valeurs par défaut pour plus de flexibilité</h2>\n\n"
    . "<p>On peut donner une <strong>valeur par défaut</strong> à un paramètre du constructeur. Si l'appelant ne fournit pas cette valeur, PHP utilise automatiquement la valeur par défaut.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

class CompteBancaire {
    public $titulaire;
    public $solde;

    public function __construct($titulaire, $solde = 0) {
        $this->titulaire = $titulaire;
        $this->solde = $solde;
    }
}

$compte1 = new CompteBancaire("Alice", 500);
echo $compte1->solde; // 500

$compte2 = new CompteBancaire("Bob"); // solde non précisé
echo $compte2->solde; // 0 (valeur par défaut)
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-medium">
  <img src="/images/module1-chap3/parametres-par-defaut.png" alt="Deux appels au constructeur CompteBancaire : un avec un solde explicite, un sans solde qui utilise automatiquement la valeur par défaut 0" />
  <figcaption>Figure 1 : Un paramètre par défaut s'applique quand aucune valeur n'est fournie</figcaption>
</figure>

<h2>Règle importante</h2>

<p>Les paramètres avec valeur par défaut doivent toujours être placés <strong>après</strong> les paramètres obligatoires dans la liste des paramètres.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => 3,
    'title' => 'Le rôle du constructeur __construct()',
    'content' => $theoryConstructRole,
    'order_index' => 1,
    'estimated_time' => 12,
]);
$insertTheory->execute([
    'chapitre_id' => 3,
    'title' => 'Initialisation des propriétés via le constructeur',
    'content' => $theoryConstructInit,
    'order_index' => 2,
    'estimated_time' => 12,
]);
$insertTheory->execute([
    'chapitre_id' => 3,
    'title' => 'Le destructeur __destruct() et son utilité',
    'content' => $theoryDestruct,
    'order_index' => 3,
    'estimated_time' => 12,
]);
$insertTheory->execute([
    'chapitre_id' => 3,
    'title' => 'Paramètres par défaut dans le constructeur',
    'content' => $theoryDefaultParams,
    'order_index' => 4,
    'estimated_time' => 10,
]);
echo "✓ Chapitre 3 : 4 nouvelles théories créées (chapitre était vide)\n";

// ================================================================
// EXERCICES
// ================================================================

$insertExercice = $pdo->prepare(
    "INSERT INTO exercices (chapitre_id, title, description, instructions, starter_code, solution_code, difficulty, points, order_index)
    VALUES (:chapitre_id, :title, :description, :instructions, :starter_code, :solution_code, :difficulty, :points, :order_index)"
);

// Chapitre 1 : exercice manquant (le format quiz/QCM prévu n'existe pas dans le
// système d'exercices actuel, qui ne gère que des exercices de code — voir note
// dans le message associé). Adapté en exercice de code sur un nouvel objet
// (Animal) pour ne pas dupliquer l'exercice Livre existant.
$insertExercice->execute([
    'chapitre_id' => 1,
    'title' => 'Modéliser un objet du quotidien',
    'description' => "Cet exercice vous permet de mettre en pratique l'identification des attributs et méthodes d'un objet du monde réel.",
    'instructions' => 'Complétez la classe Animal avec les propriétés et méthodes appropriées.',
    'starter_code' => <<<'PHP'
<?php

class Animal {
    // TODO: Ajouter les propriétés (nom, espece, age)

    // TODO: Ajouter une méthode seDeplacer() qui retourne une phrase
    // TODO: Ajouter une méthode sePresenter() qui retourne une description de l'animal
}

// Test
$animal = new Animal();
PHP,
    'solution_code' => <<<'PHP'
<?php

class Animal {
    public $nom;
    public $espece;
    public $age;

    public function seDeplacer() {
        return $this->nom . " se déplace.";
    }

    public function sePresenter() {
        return "Je m'appelle " . $this->nom . ", je suis un(e) " . $this->espece . " de " . $this->age . " ans.";
    }
}

// Test
$animal = new Animal();
$animal->nom = "Rex";
$animal->espece = "chien";
$animal->age = 3;
echo $animal->sePresenter();
echo $animal->seDeplacer();
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 2,
]);
echo "✓ Chapitre 1 : nouvel exercice \"Modéliser un objet du quotidien\"\n";

// Chapitre 2 : exercice manquant (Livre) — recentré sur l'instanciation multiple
// pour ne pas dupliquer l'exercice Livre du chapitre 1
$insertExercice->execute([
    'chapitre_id' => 2,
    'title' => 'Créer et afficher plusieurs objets Livre',
    'description' => "Mettez en pratique l'instanciation en créant plusieurs objets à partir d'une même classe.",
    'instructions' => 'Complétez la classe Livre puis créez deux objets Livre différents et affichez leurs informations.',
    'starter_code' => <<<'PHP'
<?php

class Livre {
    // TODO: Ajouter les propriétés (titre, auteur, disponible)

    // TODO: Ajouter une méthode afficherInfos()
}

// TODO: Créer deux objets Livre avec des valeurs différentes
// TODO: Afficher les informations des deux livres
PHP,
    'solution_code' => <<<'PHP'
<?php

class Livre {
    public $titre;
    public $auteur;
    public $disponible;

    public function afficherInfos() {
        $statut = $this->disponible ? "disponible" : "emprunté";
        return $this->titre . " par " . $this->auteur . " (" . $statut . ")";
    }
}

$livre1 = new Livre();
$livre1->titre = "1984";
$livre1->auteur = "George Orwell";
$livre1->disponible = true;

$livre2 = new Livre();
$livre2->titre = "Le Petit Prince";
$livre2->auteur = "Antoine de Saint-Exupéry";
$livre2->disponible = false;

echo $livre1->afficherInfos();
echo $livre2->afficherInfos();
PHP,
    'difficulty' => 'easy',
    'points' => 15,
    'order_index' => 3,
]);
echo "✓ Chapitre 2 : nouvel exercice \"Créer et afficher plusieurs objets Livre\"\n";

// Chapitre 3 : 3 exercices (chapitre était vide)
$insertExercice->execute([
    'chapitre_id' => 3,
    'title' => 'Créer une classe Personne avec constructeur paramétré',
    'description' => "Mettez en pratique l'utilisation d'un constructeur pour initialiser un objet dès sa création.",
    'instructions' => 'Complétez la classe Personne avec un constructeur qui initialise nom et age.',
    'starter_code' => <<<'PHP'
<?php

class Personne {
    // TODO: Ajouter les propriétés (nom, age)

    // TODO: Ajouter un constructeur qui initialise nom et age

    // TODO: Ajouter une méthode sePresenter()
}

// Test
$personne = new Personne("Alice", 25);
echo $personne->sePresenter();
PHP,
    'solution_code' => <<<'PHP'
<?php

class Personne {
    public $nom;
    public $age;

    public function __construct($nom, $age) {
        $this->nom = $nom;
        $this->age = $age;
    }

    public function sePresenter() {
        return "Je m'appelle " . $this->nom . " et j'ai " . $this->age . " ans.";
    }
}

// Test
$personne = new Personne("Alice", 25);
echo $personne->sePresenter();
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => 3,
    'title' => 'Créer une classe CompteBancaire avec initialisation',
    'description' => "Utilisez un constructeur avec valeur par défaut pour initialiser un compte bancaire.",
    'instructions' => 'Complétez la classe CompteBancaire : constructeur (solde par défaut à 0), dépôt et affichage du solde.',
    'starter_code' => <<<'PHP'
<?php

class CompteBancaire {
    // TODO: Ajouter les propriétés (titulaire, solde)

    // TODO: Ajouter un constructeur avec solde par défaut à 0

    // TODO: Ajouter une méthode deposer($montant)
    // TODO: Ajouter une méthode afficherSolde()
}

// Test
$compte = new CompteBancaire("Bob");
$compte->deposer(200);
echo $compte->afficherSolde();
PHP,
    'solution_code' => <<<'PHP'
<?php

class CompteBancaire {
    public $titulaire;
    public $solde;

    public function __construct($titulaire, $solde = 0) {
        $this->titulaire = $titulaire;
        $this->solde = $solde;
    }

    public function deposer($montant) {
        $this->solde += $montant;
    }

    public function afficherSolde() {
        return $this->titulaire . " a un solde de " . $this->solde . "€";
    }
}

// Test
$compte = new CompteBancaire("Bob");
$compte->deposer(200);
echo $compte->afficherSolde(); // "Bob a un solde de 200€"
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 2,
]);

$insertExercice->execute([
    'chapitre_id' => 3,
    'title' => 'Implémenter un système de connexion avec destructeur',
    'description' => "Utilisez le constructeur et le destructeur pour tracer l'ouverture et la fermeture d'une connexion.",
    'instructions' => "Complétez la classe Connexion : le constructeur affiche l'ouverture, le destructeur affiche la fermeture.",
    'starter_code' => <<<'PHP'
<?php

class Connexion {
    public $utilisateur;

    // TODO: Ajouter un constructeur qui affiche "Connexion ouverte pour [utilisateur]"

    // TODO: Ajouter un destructeur qui affiche "Connexion fermée pour [utilisateur]"
}

// Test
$connexion = new Connexion("Alice");
echo "Le script continue...\n";
PHP,
    'solution_code' => <<<'PHP'
<?php

class Connexion {
    public $utilisateur;

    public function __construct($utilisateur) {
        $this->utilisateur = $utilisateur;
        echo "Connexion ouverte pour " . $this->utilisateur . "\n";
    }

    public function __destruct() {
        echo "Connexion fermée pour " . $this->utilisateur . "\n";
    }
}

// Test
$connexion = new Connexion("Alice");
echo "Le script continue...\n";
// À la fin du script, PHP appelle automatiquement __destruct()
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 3,
]);
echo "✓ Chapitre 3 : 3 nouveaux exercices créés (chapitre était vide)\n";

echo "\n=== Reprise du Module 1 terminée ===\n";
