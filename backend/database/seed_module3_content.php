<?php

/**
 * Création du contenu du Module 3 (Héritage) : les 3 chapitres existaient en
 * base (chapitres id 7, 8, 9) mais étaient entièrement vides. Contenu écrit
 * directement en HTML avec emplacements d'illustrations (voir
 * docs/ILLUSTRATIONS-POO-CHAPITRE{7,8,9}.md).
 *
 * Usage : php database/seed_module3_content.php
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

echo "=== Création du contenu Module 3 (Héritage) ===\n\n";

$insertTheory = $pdo->prepare(
    "INSERT INTO theories (chapitre_id, title, content, order_index, estimated_time)
    VALUES (:chapitre_id, :title, :content, :order_index, :estimated_time)"
);

$insertExercice = $pdo->prepare(
    "INSERT INTO exercices (chapitre_id, title, description, instructions, starter_code, solution_code, difficulty, points, order_index)
    VALUES (:chapitre_id, :title, :description, :instructions, :starter_code, :solution_code, :difficulty, :points, :order_index)"
);

// ================================================================
// CHAPITRE 7 : Héritage simple
// ================================================================

$theory = '<h2>Créer une classe fille avec extends</h2>'
    . "\n\n<p>L'<strong>héritage</strong> permet à une classe de réutiliser les propriétés et méthodes d'une autre classe, grâce au mot-clé <code>extends</code>.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

class Vehicule {
    public $vitesse = 0;

    public function accelerer() {
        $this->vitesse += 10;
    }
}

class Voiture extends Vehicule {
    // Hérite automatiquement de $vitesse et accelerer()
}

$voiture = new Voiture();
$voiture->accelerer();
echo $voiture->vitesse; // 10
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module3-chap7/heritage-extends.png" alt="Schéma montrant la classe Vehicule en haut avec sa propriété vitesse et sa méthode accelerer(), et deux classes Voiture et Moto en dessous héritant de ces éléments via extends" />
  <figcaption>Figure 1 : Voiture et Moto héritent de Vehicule grâce à extends</figcaption>
</figure>

<h2>Ce que l'héritage évite</h2>

<p>Sans héritage, il faudrait réécrire <code>$vitesse</code> et <code>accelerer()</code> dans chaque classe Voiture, Moto, Camion... L'héritage centralise ce code commun dans une seule classe.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => 7,
    'title' => "Le principe d'héritage avec extends",
    'content' => $theory,
    'order_index' => 1,
    'estimated_time' => 12,
]);

$theory = '<h2>Vocabulaire de l\'héritage</h2>'
    . "\n\n"
    . <<<'HTML'
<ul>
  <li>La classe dont on hérite s'appelle la <strong>classe parente</strong> (ou classe mère, super-classe)</li>
  <li>La classe qui hérite s'appelle la <strong>classe enfant</strong> (ou classe fille, sous-classe)</li>
</ul>
HTML
    . "\n\n"
    . codeBlock(<<<'PHP'
<?php

class Animal {       // Classe parente
    // ...
}

class Chien extends Animal {  // Classe enfant
    // ...
}
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module3-chap7/relation-parent-enfant.png" alt="Schéma représentant la relation 'est un' entre une classe enfant Chien et sa classe parente Animal, illustrée comme un arbre généalogique" />
  <figcaption>Figure 1 : Un Chien EST UN Animal — la relation "est un" de l'héritage</figcaption>
</figure>

<h2>La relation "est un"</h2>

<p>L'héritage modélise une relation de type <strong>"est un"</strong> (is-a) : un Chien EST UN Animal, une Voiture EST UN Vehicule. Si cette phrase n'a pas de sens pour votre cas, l'héritage n'est probablement pas le bon outil.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => 7,
    'title' => 'Relation parent-enfant entre classes',
    'content' => $theory,
    'order_index' => 2,
    'estimated_time' => 10,
]);

$theory = '<h2>Ce qui est hérité automatiquement</h2>'
    . "\n\n<p>Une classe enfant hérite de toutes les propriétés et méthodes <code>public</code> et <code>protected</code> de sa classe parente, et peut en ajouter de nouvelles.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

class Animal {
    protected $nom;

    public function manger() {
        return $this->nom . " mange.";
    }
}

class Chien extends Animal {
    // Propriété et méthode supplémentaires, propres à Chien
    public function aboyer() {
        return $this->nom . " aboie !";
    }
}

$chien = new Chien();
$chien->nom = "Rex";
echo $chien->manger(); // Hérité d'Animal
echo $chien->aboyer(); // Propre à Chien
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module3-chap7/heritage-proprietes-methodes.png" alt="Schéma d'une classe Chien contenant en grisé les éléments hérités d'Animal ($nom, manger()) et en couleur ses propres éléments (aboyer())" />
  <figcaption>Figure 1 : La classe enfant combine les éléments hérités et ses propres ajouts</figcaption>
</figure>
HTML;

$insertTheory->execute([
    'chapitre_id' => 7,
    'title' => 'Héritage des propriétés et méthodes',
    'content' => $theory,
    'order_index' => 3,
    'estimated_time' => 12,
]);

$theory = '<h2>Accéder à la classe parente</h2>'
    . "\n\n<p>Le mot-clé <code>parent::</code> permet, depuis une classe enfant, d'appeler explicitement une méthode de la classe parente — même si celle-ci a été redéfinie dans l'enfant.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

class Animal {
    public function seDeplacer() {
        return "L'animal se déplace.";
    }
}

class Oiseau extends Animal {
    public function seDeplacer() {
        // Réutilise le comportement du parent, puis ajoute le sien
        return parent::seDeplacer() . " En volant !";
    }
}

$oiseau = new Oiseau();
echo $oiseau->seDeplacer(); // "L'animal se déplace. En volant !"
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module3-chap7/mot-cle-parent.png" alt="Schéma montrant la méthode seDeplacer() de la classe Oiseau appelant parent::seDeplacer() pour réutiliser le comportement d'Animal avant d'ajouter son propre comportement" />
  <figcaption>Figure 1 : parent:: permet de réutiliser le comportement de la classe parente</figcaption>
</figure>

<h2>À retenir</h2>

<ul>
  <li><code>parent::methode()</code> appelle la version de la méthode définie dans la classe parente</li>
  <li>Très utile pour <strong>étendre</strong> un comportement plutôt que de le réécrire entièrement</li>
</ul>
HTML;

$insertTheory->execute([
    'chapitre_id' => 7,
    'title' => 'Le mot-clé parent::',
    'content' => $theory,
    'order_index' => 4,
    'estimated_time' => 12,
]);

echo "✓ Chapitre 7 : 4 théories créées\n";

$insertExercice->execute([
    'chapitre_id' => 7,
    'title' => 'Créer une hiérarchie Vehicule -> Voiture/Moto',
    'description' => "Mettez en pratique l'héritage simple avec une hiérarchie de véhicules.",
    'instructions' => 'Créez une classe Vehicule avec vitesse et accelerer(), puis Voiture et Moto qui en héritent avec chacune une méthode propre.',
    'starter_code' => <<<'PHP'
<?php

class Vehicule {
    // TODO: Ajouter $vitesse = 0 et une méthode accelerer()
}

class Voiture extends Vehicule {
    // TODO: Ajouter une méthode klaxonner()
}

class Moto extends Vehicule {
    // TODO: Ajouter une méthode fairePetarader()
}

// Test
$voiture = new Voiture();
$voiture->accelerer();
echo $voiture->vitesse;
echo $voiture->klaxonner();
PHP,
    'solution_code' => <<<'PHP'
<?php

class Vehicule {
    public $vitesse = 0;

    public function accelerer() {
        $this->vitesse += 10;
    }
}

class Voiture extends Vehicule {
    public function klaxonner() {
        return "Tut tut !";
    }
}

class Moto extends Vehicule {
    public function fairePetarader() {
        return "Vroooom !";
    }
}

// Test
$voiture = new Voiture();
$voiture->accelerer();
echo $voiture->vitesse; // 10
echo $voiture->klaxonner();
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => 7,
    'title' => 'Implémenter Animal -> Chien/Chat avec comportements spécifiques',
    'description' => 'Mettez en pratique la redéfinition de comportements dans des classes filles distinctes.',
    'instructions' => 'Créez une classe Animal avec nom et manger(), puis Chien et Chat héritant d\'Animal avec chacun une méthode faireDuBruit() différente.',
    'starter_code' => <<<'PHP'
<?php

class Animal {
    // TODO: Ajouter $nom et une méthode manger()
}

class Chien extends Animal {
    // TODO: Ajouter faireDuBruit() qui retourne "Wouf !"
}

class Chat extends Animal {
    // TODO: Ajouter faireDuBruit() qui retourne "Miaou !"
}

// Test
$chien = new Chien();
$chien->nom = "Rex";
echo $chien->manger();
echo $chien->faireDuBruit();
PHP,
    'solution_code' => <<<'PHP'
<?php

class Animal {
    public $nom;

    public function manger() {
        return $this->nom . " mange.";
    }
}

class Chien extends Animal {
    public function faireDuBruit() {
        return "Wouf !";
    }
}

class Chat extends Animal {
    public function faireDuBruit() {
        return "Miaou !";
    }
}

// Test
$chien = new Chien();
$chien->nom = "Rex";
echo $chien->manger();
echo $chien->faireDuBruit();
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 2,
]);

$insertExercice->execute([
    'chapitre_id' => 7,
    'title' => 'Créer une hiérarchie Employe -> Manager/Developpeur',
    'description' => 'Mettez en pratique une hiérarchie à 3 niveaux avec des méthodes propres à chaque sous-classe.',
    'instructions' => 'Créez une classe Employe avec nom et salaire, puis Manager et Developpeur héritant d\'Employe, chacune avec une méthode décrivant sa mission.',
    'starter_code' => <<<'PHP'
<?php

class Employe {
    // TODO: Ajouter $nom et $salaire
}

class Manager extends Employe {
    // TODO: Ajouter une méthode decrireMission() -> "[nom] dirige une équipe."
}

class Developpeur extends Employe {
    // TODO: Ajouter une méthode decrireMission() -> "[nom] écrit du code."
}

// Test
$manager = new Manager();
$manager->nom = "Alice";
echo $manager->decrireMission();
PHP,
    'solution_code' => <<<'PHP'
<?php

class Employe {
    public $nom;
    public $salaire;
}

class Manager extends Employe {
    public function decrireMission() {
        return $this->nom . " dirige une équipe.";
    }
}

class Developpeur extends Employe {
    public function decrireMission() {
        return $this->nom . " écrit du code.";
    }
}

// Test
$manager = new Manager();
$manager->nom = "Alice";
echo $manager->decrireMission();
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 3,
]);

echo "✓ Chapitre 7 : 3 exercices créés\n\n";

// ================================================================
// CHAPITRE 8 : Surcharge et redéfinition
// ================================================================

$theory = '<h2>Redéfinir une méthode héritée</h2>'
    . "\n\n<p>Une classe enfant peut <strong>redéfinir</strong> (override) une méthode héritée en la déclarant à nouveau avec le même nom : c'est sa propre version qui sera exécutée.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

class Forme {
    public function decrire() {
        return "Une forme géométrique.";
    }
}

class Cercle extends Forme {
    public function decrire() {
        return "Un cercle."; // Remplace complètement la version du parent
    }
}

$cercle = new Cercle();
echo $cercle->decrire(); // "Un cercle."
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module3-chap8/redefinir-methode.png" alt="Schéma montrant la méthode decrire() définie différemment dans Forme (classe parente) et Cercle (classe enfant), avec l'appel sur un objet Cercle qui utilise la version de Cercle" />
  <figcaption>Figure 1 : La classe enfant remplace le comportement hérité par sa propre version</figcaption>
</figure>

<h2>Même signature, comportement différent</h2>

<p>Pour qu'une redéfinition soit valide, la méthode enfant doit avoir une signature compatible avec celle du parent (mêmes paramètres, ou compatibles).</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => 8,
    'title' => 'Redéfinir une méthode dans la classe enfant',
    'content' => $theory,
    'order_index' => 1,
    'estimated_time' => 12,
]);

$theory = '<h2>Étendre plutôt que remplacer</h2>'
    . "\n\n<p>Parfois, on ne veut pas remplacer entièrement le comportement du parent, mais l'<strong>enrichir</strong>. On utilise alors <code>parent::</code> à l'intérieur de la méthode redéfinie.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

class Forme {
    public function decrire() {
        return "Une forme géométrique.";
    }
}

class Cercle extends Forme {
    public function decrire() {
        return parent::decrire() . " Plus précisément, un cercle.";
    }
}

$cercle = new Cercle();
echo $cercle->decrire();
// "Une forme géométrique. Plus précisément, un cercle."
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module3-chap8/parent-appel-methode.png" alt="Schéma montrant la méthode decrire() de Cercle appelant d'abord parent::decrire() puis ajoutant son propre texte, illustrant l'extension plutôt que le remplacement du comportement parent" />
  <figcaption>Figure 1 : parent:: permet de compléter le comportement hérité au lieu de le perdre</figcaption>
</figure>
HTML;

$insertTheory->execute([
    'chapitre_id' => 8,
    'title' => 'Appeler la méthode parente avec parent::',
    'content' => $theory,
    'order_index' => 2,
    'estimated_time' => 10,
]);

$theory = '<h2>Le constructeur n\'est pas hérité automatiquement en exécution</h2>'
    . "\n\n<p>Si une classe enfant définit son propre <code>__construct()</code>, celui du parent <strong>n'est plus appelé automatiquement</strong>. Il faut l'appeler explicitement avec <code>parent::__construct()</code>.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

class Animal {
    protected $nom;

    public function __construct($nom) {
        $this->nom = $nom;
    }
}

class Chien extends Animal {
    protected $race;

    public function __construct($nom, $race) {
        parent::__construct($nom); // Initialise $nom via le parent
        $this->race = $race;       // Initialise $race, propre à Chien
    }
}

$chien = new Chien("Rex", "Labrador");
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module3-chap8/constructeur-heritage.png" alt="Schéma montrant le constructeur de Chien appelant d'abord parent::__construct($nom) pour initialiser la partie héritée d'Animal, puis initialisant sa propre propriété race" />
  <figcaption>Figure 1 : Le constructeur enfant délègue l'initialisation héritée au constructeur parent</figcaption>
</figure>

<h2>À retenir</h2>

<ul>
  <li>Sans <code>parent::__construct()</code>, les propriétés initialisées par le parent resteront non initialisées</li>
  <li>L'appel à <code>parent::__construct()</code> se fait généralement en première ligne du constructeur enfant</li>
</ul>
HTML;

$insertTheory->execute([
    'chapitre_id' => 8,
    'title' => "Constructeur dans l'héritage",
    'content' => $theory,
    'order_index' => 3,
    'estimated_time' => 12,
]);

$theory = '<h2>L\'ordre de construction et de destruction</h2>'
    . "\n\n<p>Quand on crée un objet d'une classe enfant, l'ordre d'exécution est précis — encore plus important à comprendre pour la destruction, qui se fait dans l'ordre <strong>inverse</strong>.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

class A {
    public function __construct() { echo "Construction A\n"; }
    public function __destruct() { echo "Destruction A\n"; }
}

class B extends A {
    public function __construct() {
        parent::__construct();
        echo "Construction B\n";
    }
    public function __destruct() {
        echo "Destruction B\n";
        parent::__destruct();
    }
}

$b = new B();
// Affiche : "Construction A" puis "Construction B"
// À la destruction : "Destruction B" puis "Destruction A"
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module3-chap8/ordre-constructeurs-destructeurs.png" alt="Frise chronologique montrant la construction dans l'ordre parent puis enfant (Construction A, Construction B), et la destruction dans l'ordre inverse enfant puis parent (Destruction B, Destruction A)" />
  <figcaption>Figure 1 : Construction du parent vers l'enfant, destruction de l'enfant vers le parent</figcaption>
</figure>

<h2>Pourquoi cet ordre ?</h2>

<p>Le parent doit être entièrement initialisé <strong>avant</strong> que l'enfant ne puisse s'appuyer dessus. Symétriquement, l'enfant doit être détruit <strong>avant</strong> le parent, car il peut encore dépendre de lui jusqu'au bout.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => 8,
    'title' => 'Ordre d\'appel des constructeurs/destructeurs',
    'content' => $theory,
    'order_index' => 4,
    'estimated_time' => 10,
]);

echo "✓ Chapitre 8 : 4 théories créées\n";

$insertExercice->execute([
    'chapitre_id' => 8,
    'title' => 'Surcharger des méthodes dans une hiérarchie de formes géométriques',
    'description' => "Mettez en pratique la redéfinition de méthode avec calcul de surface propre à chaque forme.",
    'instructions' => 'Créez une classe Forme avec calculerSurface() retournant 0, puis Rectangle et Cercle qui redéfinissent cette méthode avec leur propre calcul.',
    'starter_code' => <<<'PHP'
<?php

class Forme {
    public function calculerSurface() {
        return 0;
    }
}

class Rectangle extends Forme {
    public $largeur;
    public $hauteur;

    // TODO: Redéfinir calculerSurface()
}

class Cercle extends Forme {
    public $rayon;

    // TODO: Redéfinir calculerSurface() (rayon * rayon * 3.14159)
}

// Test
$rectangle = new Rectangle();
$rectangle->largeur = 4;
$rectangle->hauteur = 5;
echo $rectangle->calculerSurface(); // 20
PHP,
    'solution_code' => <<<'PHP'
<?php

class Forme {
    public function calculerSurface() {
        return 0;
    }
}

class Rectangle extends Forme {
    public $largeur;
    public $hauteur;

    public function calculerSurface() {
        return $this->largeur * $this->hauteur;
    }
}

class Cercle extends Forme {
    public $rayon;

    public function calculerSurface() {
        return $this->rayon * $this->rayon * 3.14159;
    }
}

// Test
$rectangle = new Rectangle();
$rectangle->largeur = 4;
$rectangle->hauteur = 5;
echo $rectangle->calculerSurface(); // 20
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => 8,
    'title' => 'Gérer les constructeurs dans une hiérarchie de comptes bancaires',
    'description' => "Mettez en pratique l'appel explicite du constructeur parent lors de l'héritage.",
    'instructions' => 'CompteEpargne hérite de CompteBancaire. Son constructeur doit initialiser le solde via le parent, puis son propre taux d\'intérêt.',
    'starter_code' => <<<'PHP'
<?php

class CompteBancaire {
    protected $solde;

    public function __construct($solde) {
        $this->solde = $solde;
    }

    public function getSolde() {
        return $this->solde;
    }
}

class CompteEpargne extends CompteBancaire {
    protected $tauxInteret;

    // TODO: Ajouter un constructeur ($solde, $tauxInteret) qui appelle
    // parent::__construct() puis initialise $tauxInteret
}

// Test
$epargne = new CompteEpargne(1000, 0.02);
echo $epargne->getSolde(); // 1000
PHP,
    'solution_code' => <<<'PHP'
<?php

class CompteBancaire {
    protected $solde;

    public function __construct($solde) {
        $this->solde = $solde;
    }

    public function getSolde() {
        return $this->solde;
    }
}

class CompteEpargne extends CompteBancaire {
    protected $tauxInteret;

    public function __construct($solde, $tauxInteret) {
        parent::__construct($solde);
        $this->tauxInteret = $tauxInteret;
    }
}

// Test
$epargne = new CompteEpargne(1000, 0.02);
echo $epargne->getSolde(); // 1000
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 2,
]);

echo "✓ Chapitre 8 : 2 exercices créés\n\n";

// ================================================================
// CHAPITRE 9 : Classes abstraites
// ================================================================

$theory = '<h2>Une classe qu\'on ne peut pas instancier</h2>'
    . "\n\n<p>Une <strong>classe abstraite</strong> (mot-clé <code>abstract</code>) sert de modèle commun à d'autres classes, mais ne peut <strong>jamais être instanciée directement</strong> avec <code>new</code>.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

abstract class Forme {
    public function afficherType() {
        return "Ceci est une forme.";
    }
}

class Cercle extends Forme {
    // Cercle peut être instanciée normalement
}

// new Forme();  // Erreur ! Impossible d'instancier une classe abstraite
$cercle = new Cercle(); // OK
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module3-chap9/classe-abstraite-concept.png" alt="Schéma montrant new Forme() barré d'une croix rouge (impossible pour une classe abstraite), tandis que new Cercle() est autorisé pour la classe concrète qui en hérite" />
  <figcaption>Figure 1 : Une classe abstraite ne s'instancie jamais directement</figcaption>
</figure>

<h2>À quoi ça sert alors ?</h2>

<p>Une classe abstraite définit un <strong>socle commun</strong> (propriétés, méthodes déjà implémentées) que ses classes filles concrètes viendront compléter.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => 9,
    'title' => "Qu'est-ce qu'une classe abstraite ?",
    'content' => $theory,
    'order_index' => 1,
    'estimated_time' => 12,
]);

$theory = '<h2>Un contrat à respecter</h2>'
    . "\n\n<p>Une classe abstraite peut déclarer des <strong>méthodes abstraites</strong> : des méthodes sans corps, qui n'ont pas d'implémentation. Chaque classe fille concrète est <strong>obligée</strong> de les implémenter.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

abstract class Forme {
    abstract public function calculerSurface();
}

class Rectangle extends Forme {
    public $largeur;
    public $hauteur;

    // Obligatoire : sinon Rectangle resterait abstraite elle aussi
    public function calculerSurface() {
        return $this->largeur * $this->hauteur;
    }
}
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module3-chap9/methodes-abstraites.png" alt="Schéma montrant la méthode abstraite calculerSurface() déclarée sans corps dans Forme, puis implémentée différemment dans Rectangle et Cercle, chacune obligée de fournir sa propre version" />
  <figcaption>Figure 1 : Chaque classe fille doit fournir sa propre implémentation de la méthode abstraite</figcaption>
</figure>

<h2>Si l'implémentation manque</h2>

<p>Si une classe fille n'implémente pas toutes les méthodes abstraites héritées, PHP génère une <strong>erreur fatale</strong> : elle est considérée comme abstraite elle aussi, et ne peut donc pas être instanciée.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => 9,
    'title' => 'Méthodes abstraites et leur implémentation obligatoire',
    'content' => $theory,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory = '<h2>Reconnaître le bon cas d\'usage</h2>'
    . "\n\n<p>Utilisez une classe abstraite quand plusieurs classes partagent une base commune, mais que chacune doit implémenter certains comportements <strong>à sa manière</strong>.</p>\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module3-chap9/quand-utiliser-abstraite.png" alt="Trois exemples d'usage de classe abstraite : Forme (Rectangle, Cercle avec calculerSurface différent), Document (PDF, Word avec exporter différent), Paiement (CarteBancaire, Paypal avec traiter différent)" />
  <figcaption>Figure 1 : Trois exemples classiques où une classe abstraite est pertinente</figcaption>
</figure>

<h2>Bons signaux pour utiliser l'abstraction</h2>

<ul>
  <li>Plusieurs classes doivent obligatoirement implémenter une même méthode, mais différemment</li>
  <li>Vous voulez empêcher l'instanciation directe d'une classe "générique" qui n'a pas de sens seule (ex: une "Forme" sans forme précise)</li>
  <li>Vous voulez partager du code commun (propriétés, méthodes déjà écrites) entre plusieurs classes filles</li>
</ul>

<h2>Quand ce n'est PAS le bon outil</h2>

<p>Si les classes n'ont pas de comportement commun à imposer, ou si une seule classe concrète existe pour l'instant, une classe abstraite est probablement prématurée.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => 9,
    'title' => 'Quand utiliser une classe abstraite',
    'content' => $theory,
    'order_index' => 3,
    'estimated_time' => 10,
]);

$theory = '<h2>Comparaison directe</h2>'
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-medium">
  <img src="/images/module3-chap9/abstraite-vs-concrete.png" alt="Tableau comparatif entre une classe abstraite (ne peut pas être instanciée, peut contenir des méthodes abstraites, sert de base commune) et une classe concrète (peut être instanciée, doit implémenter toutes les méthodes abstraites héritées)" />
  <figcaption>Figure 1 : Classe abstraite et classe concrète, côte à côte</figcaption>
</figure>
HTML
    . "\n\n<table>\n<thead>\n<tr><th>Classe abstraite</th><th>Classe concrète</th></tr>\n</thead>\n<tbody>\n"
    . "<tr><td>Ne peut pas être instanciée</td><td>Peut être instanciée avec <code>new</code></td></tr>\n"
    . "<tr><td>Peut contenir des méthodes abstraites (sans corps)</td><td>Doit implémenter toutes les méthodes abstraites héritées</td></tr>\n"
    . "<tr><td>Sert de base commune à plusieurs classes filles</td><td>Représente un objet utilisable concrètement</td></tr>\n"
    . "</tbody>\n</table>\n\n"
    . '<p>Une classe abstraite peut très bien contenir aussi des méthodes déjà implémentées (non abstraites) : ce n\'est pas tout ou rien.</p>';

$insertTheory->execute([
    'chapitre_id' => 9,
    'title' => 'Différence entre classe abstraite et classe concrète',
    'content' => $theory,
    'order_index' => 4,
    'estimated_time' => 10,
]);

echo "✓ Chapitre 9 : 4 théories créées\n";

$insertExercice->execute([
    'chapitre_id' => 9,
    'title' => 'Créer une classe abstraite Forme avec Rectangle/Cercle',
    'description' => "Mettez en pratique une classe abstraite avec méthode abstraite obligatoire.",
    'instructions' => 'Créez une classe abstraite Forme avec une méthode abstraite calculerSurface(), puis Rectangle et Cercle qui l\'implémentent chacune.',
    'starter_code' => <<<'PHP'
<?php

abstract class Forme {
    // TODO: Déclarer calculerSurface() comme méthode abstraite
}

class Rectangle extends Forme {
    public $largeur;
    public $hauteur;

    // TODO: Implémenter calculerSurface()
}

class Cercle extends Forme {
    public $rayon;

    // TODO: Implémenter calculerSurface()
}

// Test
$rectangle = new Rectangle();
$rectangle->largeur = 4;
$rectangle->hauteur = 5;
echo $rectangle->calculerSurface(); // 20
PHP,
    'solution_code' => <<<'PHP'
<?php

abstract class Forme {
    abstract public function calculerSurface();
}

class Rectangle extends Forme {
    public $largeur;
    public $hauteur;

    public function calculerSurface() {
        return $this->largeur * $this->hauteur;
    }
}

class Cercle extends Forme {
    public $rayon;

    public function calculerSurface() {
        return $this->rayon * $this->rayon * 3.14159;
    }
}

// Test
$rectangle = new Rectangle();
$rectangle->largeur = 4;
$rectangle->hauteur = 5;
echo $rectangle->calculerSurface(); // 20
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => 9,
    'title' => 'Implémenter une classe abstraite Document avec PDF/Word',
    'description' => "Mettez en pratique une classe abstraite imposant un comportement différent selon le format.",
    'instructions' => 'Créez une classe abstraite Document avec une méthode abstraite exporter(), puis DocumentPDF et DocumentWord qui l\'implémentent.',
    'starter_code' => <<<'PHP'
<?php

abstract class Document {
    public $titre;

    // TODO: Déclarer exporter() comme méthode abstraite
}

class DocumentPDF extends Document {
    // TODO: Implémenter exporter() -> "[titre].pdf exporté"
}

class DocumentWord extends Document {
    // TODO: Implémenter exporter() -> "[titre].docx exporté"
}

// Test
$pdf = new DocumentPDF();
$pdf->titre = "Rapport";
echo $pdf->exporter();
PHP,
    'solution_code' => <<<'PHP'
<?php

abstract class Document {
    public $titre;

    abstract public function exporter();
}

class DocumentPDF extends Document {
    public function exporter() {
        return $this->titre . ".pdf exporté";
    }
}

class DocumentWord extends Document {
    public function exporter() {
        return $this->titre . ".docx exporté";
    }
}

// Test
$pdf = new DocumentPDF();
$pdf->titre = "Rapport";
echo $pdf->exporter();
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 2,
]);

$insertExercice->execute([
    'chapitre_id' => 9,
    'title' => 'Créer un système de notifications avec classe abstraite',
    'description' => "Mettez en pratique une classe abstraite avec du code commun ET une méthode abstraite.",
    'instructions' => 'Notification est abstraite avec une méthode formaterMessage() déjà implémentée (code commun) et une méthode abstraite envoyer(). EmailNotification et SmsNotification implémentent envoyer() différemment.',
    'starter_code' => <<<'PHP'
<?php

abstract class Notification {
    public $message;

    public function formaterMessage() {
        return "[Notification] " . $this->message;
    }

    // TODO: Déclarer envoyer() comme méthode abstraite
}

class EmailNotification extends Notification {
    // TODO: Implémenter envoyer() -> "Email envoyé : " . formaterMessage()
}

class SmsNotification extends Notification {
    // TODO: Implémenter envoyer() -> "SMS envoyé : " . formaterMessage()
}

// Test
$email = new EmailNotification();
$email->message = "Bienvenue !";
echo $email->envoyer();
PHP,
    'solution_code' => <<<'PHP'
<?php

abstract class Notification {
    public $message;

    public function formaterMessage() {
        return "[Notification] " . $this->message;
    }

    abstract public function envoyer();
}

class EmailNotification extends Notification {
    public function envoyer() {
        return "Email envoyé : " . $this->formaterMessage();
    }
}

class SmsNotification extends Notification {
    public function envoyer() {
        return "SMS envoyé : " . $this->formaterMessage();
    }
}

// Test
$email = new EmailNotification();
$email->message = "Bienvenue !";
echo $email->envoyer();
PHP,
    'difficulty' => 'hard',
    'points' => 20,
    'order_index' => 3,
]);

echo "✓ Chapitre 9 : 3 exercices créés\n";

echo "\n=== Création du Module 3 terminée ===\n";
