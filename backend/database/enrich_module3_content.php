<?php

/**
 * Enrichissement du contenu du Module 3 (Héritage) - chapitres 7 et 8.
 *
 * Usage : php database/enrich_module3_content.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$pdo = Database::getConnection();
$update = $pdo->prepare("UPDATE theories SET content = :content WHERE id = :id");

echo "=== Enrichissement Module 3 - chapitres 7 et 8 ===\n\n";

// ================================================================
// Théorie 23 : Le principe d'héritage avec extends
// ================================================================
$content = <<<'HTML'
<h2>Créer une classe fille avec extends</h2>

<p>L'<strong>héritage</strong> permet à une classe de réutiliser les propriétés et méthodes d'une autre classe, grâce au mot-clé <code>extends</code>. C'est l'un des piliers de la POO : jusqu'ici, chaque classe que vous avez écrite était totalement indépendante des autres. L'héritage introduit la première vraie relation de parenté entre deux classes.</p>

<pre><code class="language-php">&lt;?php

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
echo $voiture->vitesse; // 10</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module3-chap7/heritage-extends.png" alt="Schéma montrant la classe Vehicule en haut avec sa propriété vitesse et sa méthode accelerer(), et deux classes Voiture et Moto en dessous héritant de ces éléments via extends" />
  <figcaption>Figure 1 : Voiture et Moto héritent de Vehicule grâce à extends</figcaption>
</figure>

<h2>Ce que l'héritage évite</h2>

<p>Sans héritage, il faudrait réécrire <code>$vitesse</code> et <code>accelerer()</code> dans chaque classe Voiture, Moto, Camion... L'héritage centralise ce code commun dans une seule classe.</p>

<p>L'intérêt ne se limite pas à économiser quelques lignes au moment de l'écriture. Imaginez que vous découvriez un bug dans <code>accelerer()</code>, ou que vous vouliez y ajouter une limite de vitesse maximale : sans héritage, il faudrait corriger ce code dans chaque classe de véhicule séparément, avec le risque d'en oublier une. Avec <code>extends</code>, une seule correction dans <code>Vehicule</code> profite instantanément à <code>Voiture</code>, <code>Moto</code> et toute autre classe qui en hérite.</p>
HTML;
$update->execute(['content' => $content, 'id' => 23]);
echo "✓ Théorie 23\n";

// ================================================================
// Théorie 24 : Relation parent-enfant entre classes
// ================================================================
$content = <<<'HTML'
<h2>Vocabulaire de l'héritage</h2>

<ul>
  <li>La classe dont on hérite s'appelle la <strong>classe parente</strong> (ou classe mère, super-classe)</li>
  <li>La classe qui hérite s'appelle la <strong>classe enfant</strong> (ou classe fille, sous-classe)</li>
</ul>

<pre><code class="language-php">&lt;?php

class Animal {       // Classe parente
    // ...
}

class Chien extends Animal {  // Classe enfant
    // ...
}</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module3-chap7/relation-parent-enfant.png" alt="Schéma représentant la relation 'est un' entre une classe enfant Chien et sa classe parente Animal, illustrée comme un arbre généalogique" />
  <figcaption>Figure 1 : Un Chien EST UN Animal — la relation "est un" de l'héritage</figcaption>
</figure>

<h2>La relation "est un"</h2>

<p>L'héritage modélise une relation de type <strong>"est un"</strong> (is-a) : un Chien EST UN Animal, une Voiture EST UN Vehicule. Si cette phrase n'a pas de sens pour votre cas, l'héritage n'est probablement pas le bon outil.</p>

<p>Ce test de la phrase est plus utile qu'il n'y paraît pour éviter un héritage mal choisi. On pourrait être tenté d'écrire <code>class Roue extends Voiture</code> simplement parce qu'une voiture "a" des roues — mais "Une Roue EST UNE Voiture" n'a aucun sens : une roue n'est pas une sorte de voiture, elle en fait partie. Cette relation-là (posséder plutôt qu'être) porte un autre nom en POO, la composition, et se modélise différemment. Avant d'écrire <code>extends</code>, prenez l'habitude de formuler la phrase "est un" à voix haute : si elle sonne faux, l'héritage n'est probablement pas la bonne solution.</p>
HTML;
$update->execute(['content' => $content, 'id' => 24]);
echo "✓ Théorie 24\n";

// ================================================================
// Théorie 25 : Héritage des propriétés et méthodes
// ================================================================
$content = <<<'HTML'
<h2>Ce qui est hérité automatiquement</h2>

<p>Une classe enfant hérite de toutes les propriétés et méthodes <code>public</code> et <code>protected</code> de sa classe parente, et peut en ajouter de nouvelles. Notez l'exception : une propriété ou méthode <code>private</code> (vue au Module 2) n'est <strong>pas</strong> accessible depuis la classe enfant — c'est justement pour ce cas de figure que <code>protected</code> existe.</p>

<pre><code class="language-php">&lt;?php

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
echo $chien->aboyer(); // Propre à Chien</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module3-chap7/heritage-proprietes-methodes.png" alt="Schéma d'une classe Chien contenant en grisé les éléments hérités d'Animal ($nom, manger()) et en couleur ses propres éléments (aboyer())" />
  <figcaption>Figure 1 : La classe enfant combine les éléments hérités et ses propres ajouts</figcaption>
</figure>

<p>Remarquez que <code>$chien->nom = "Rex";</code> fonctionne alors que <code>$nom</code> est déclarée <code>protected</code> dans <code>Animal</code>, pas dans <code>Chien</code> : la classe enfant n'a pas besoin de redéclarer une propriété héritée pour y accéder depuis l'intérieur de ses propres méthodes (comme <code>aboyer()</code>). C'est exactement ce que <code>protected</code> autorise, là où <code>private</code> l'aurait empêché.</p>
HTML;
$update->execute(['content' => $content, 'id' => 25]);
echo "✓ Théorie 25\n";

// ================================================================
// Théorie 26 : Le mot-clé parent::
// ================================================================
$content = <<<'HTML'
<h2>Accéder à la classe parente</h2>

<p>Le mot-clé <code>parent::</code> permet, depuis une classe enfant, d'appeler explicitement une méthode de la classe parente — même si celle-ci a été redéfinie dans l'enfant.</p>

<pre><code class="language-php">&lt;?php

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
echo $oiseau->seDeplacer(); // "L'animal se déplace. En volant !"</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module3-chap7/mot-cle-parent.png" alt="Schéma montrant la méthode seDeplacer() de la classe Oiseau appelant parent::seDeplacer() pour réutiliser le comportement d'Animal avant d'ajouter son propre comportement" />
  <figcaption>Figure 1 : parent:: permet de réutiliser le comportement de la classe parente</figcaption>
</figure>

<h2>À retenir</h2>

<ul>
  <li><code>parent::methode()</code> appelle la version de la méthode définie dans la classe parente</li>
  <li>Très utile pour <strong>étendre</strong> un comportement plutôt que de le réécrire entièrement</li>
</ul>

<p>Sans <code>parent::</code>, une classe enfant qui redéfinit une méthode devrait tout réécrire depuis zéro, même la partie du comportement qui reste identique à celle du parent — au risque de la dupliquer ou de la réécrire légèrement différemment par erreur. <code>parent::</code> permet de garder une seule version du comportement commun (dans la classe parente) tout en le complétant localement, exactement comme un texte de loi qui renvoie à un article général avant d'y ajouter ses propres exceptions.</p>
HTML;
$update->execute(['content' => $content, 'id' => 26]);
echo "✓ Théorie 26\n";

// ================================================================
// Théorie 27 : Redéfinir une méthode dans la classe enfant
// ================================================================
$content = <<<'HTML'
<h2>Redéfinir une méthode héritée</h2>

<p>Une classe enfant peut <strong>redéfinir</strong> (override) une méthode héritée en la déclarant à nouveau avec le même nom : c'est sa propre version qui sera exécutée. C'est différent de l'héritage simple vu au chapitre précédent, où la classe enfant se contentait de réutiliser tel quel le comportement du parent — ici, elle décide de le remplacer complètement.</p>

<pre><code class="language-php">&lt;?php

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
echo $cercle->decrire(); // "Un cercle."</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module3-chap8/redefinir-methode.png" alt="Schéma montrant la méthode decrire() définie différemment dans Forme (classe parente) et Cercle (classe enfant), avec l'appel sur un objet Cercle qui utilise la version de Cercle" />
  <figcaption>Figure 1 : La classe enfant remplace le comportement hérité par sa propre version</figcaption>
</figure>

<h2>Même signature, comportement différent</h2>

<p>Pour qu'une redéfinition soit valide, la méthode enfant doit avoir une signature compatible avec celle du parent (mêmes paramètres, ou compatibles).</p>

<p>Cette possibilité de redéfinir est justement ce qui rendra le polymorphisme possible, un peu plus loin dans votre parcours (Module 4) : différentes classes filles d'une même classe parente pourront chacune avoir leur propre version de <code>decrire()</code>, et le code appelant pourra traiter tous ces objets de façon uniforme sans se soucier de savoir laquelle est réellement utilisée.</p>
HTML;
$update->execute(['content' => $content, 'id' => 27]);
echo "✓ Théorie 27\n";

// ================================================================
// Théorie 28 : Appeler la méthode parente avec parent::
// ================================================================
$content = <<<'HTML'
<h2>Étendre plutôt que remplacer</h2>

<p>Parfois, on ne veut pas remplacer entièrement le comportement du parent, mais l'<strong>enrichir</strong>. On utilise alors <code>parent::</code> à l'intérieur de la méthode redéfinie — combinant ainsi la redéfinition vue à l'instant avec le mot-clé <code>parent::</code> découvert au chapitre précédent.</p>

<pre><code class="language-php">&lt;?php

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
// "Une forme géométrique. Plus précisément, un cercle."</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module3-chap8/parent-appel-methode.png" alt="Schéma montrant la méthode decrire() de Cercle appelant d'abord parent::decrire() puis ajoutant son propre texte, illustrant l'extension plutôt que le remplacement du comportement parent" />
  <figcaption>Figure 1 : parent:: permet de compléter le comportement hérité au lieu de le perdre</figcaption>
</figure>

<p>La différence avec la théorie précédente est subtile mais importante : dans <code>Cercle::decrire()</code> ci-dessus, la phrase du parent ("Une forme géométrique.") n'est jamais perdue, elle sert de base à laquelle s'ajoute la précision de l'enfant. C'est le choix à faire à chaque redéfinition : remplacer intégralement (comme à la théorie précédente) quand le comportement parent n'a plus de sens dans l'enfant, ou étendre (ici) quand il reste pertinent mais incomplet.</p>
HTML;
$update->execute(['content' => $content, 'id' => 28]);
echo "✓ Théorie 28\n";

// ================================================================
// Théorie 29 : Constructeur dans l'héritage
// ================================================================
$content = <<<'HTML'
<h2>Le constructeur n'est pas hérité automatiquement en exécution</h2>

<p>Si une classe enfant définit son propre <code>__construct()</code>, celui du parent <strong>n'est plus appelé automatiquement</strong>. Il faut l'appeler explicitement avec <code>parent::__construct()</code> — c'est un cas particulier, mais important, du principe de redéfinition vu dans ce chapitre : le constructeur est une méthode comme une autre, et la redéfinir masque celle du parent exactement de la même façon.</p>

<pre><code class="language-php">&lt;?php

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

$chien = new Chien("Rex", "Labrador");</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module3-chap8/constructeur-heritage.png" alt="Schéma montrant le constructeur de Chien appelant d'abord parent::__construct($nom) pour initialiser la partie héritée d'Animal, puis initialisant sa propre propriété race" />
  <figcaption>Figure 1 : Le constructeur enfant délègue l'initialisation héritée au constructeur parent</figcaption>
</figure>

<h2>À retenir</h2>

<ul>
  <li>Sans <code>parent::__construct()</code>, les propriétés initialisées par le parent resteront non initialisées</li>
  <li>L'appel à <code>parent::__construct()</code> se fait généralement en première ligne du constructeur enfant</li>
</ul>

<p>C'est une erreur fréquente chez les débutants : oublier <code>parent::__construct($nom)</code> dans l'exemple ci-dessus laisserait <code>$nom</code> à <code>null</code> pour tout objet <code>Chien</code>, sans qu'aucune erreur ne le signale immédiatement — le bug ne se manifesterait que plus tard, en essayant d'utiliser <code>$chien->manger()</code> ou d'afficher son nom. Prenez l'habitude de toujours vous demander, en écrivant le constructeur d'une classe enfant, si le parent a lui aussi besoin d'être initialisé.</p>
HTML;
$update->execute(['content' => $content, 'id' => 29]);
echo "✓ Théorie 29\n";

// ================================================================
// Théorie 30 : Ordre d'appel des constructeurs/destructeurs
// ================================================================
$content = <<<'HTML'
<h2>L'ordre de construction et de destruction</h2>

<p>Quand on crée un objet d'une classe enfant, l'ordre d'exécution est précis — encore plus important à comprendre pour la destruction, qui se fait dans l'ordre <strong>inverse</strong>.</p>

<pre><code class="language-php">&lt;?php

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
// À la destruction : "Destruction B" puis "Destruction A"</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module3-chap8/ordre-constructeurs-destructeurs.png" alt="Frise chronologique montrant la construction dans l'ordre parent puis enfant (Construction A, Construction B), et la destruction dans l'ordre inverse enfant puis parent (Destruction B, Destruction A)" />
  <figcaption>Figure 1 : Construction du parent vers l'enfant, destruction de l'enfant vers le parent</figcaption>
</figure>

<h2>Pourquoi cet ordre ?</h2>

<p>Le parent doit être entièrement initialisé <strong>avant</strong> que l'enfant ne puisse s'appuyer dessus. Symétriquement, l'enfant doit être détruit <strong>avant</strong> le parent, car il peut encore dépendre de lui jusqu'au bout.</p>

<p>Pensez à un immeuble construit sur des fondations : on coule les fondations (le parent) avant de monter les étages (l'enfant), puisque les étages reposent dessus. À la démolition, on procède forcément dans l'ordre inverse — on retire les étages avant de casser les fondations, car un étage a besoin des fondations pour tenir jusqu'au bout. PHP applique exactement cette même logique à la construction et à la destruction des objets.</p>
HTML;
$update->execute(['content' => $content, 'id' => 30]);
echo "✓ Théorie 30\n";

echo "\n=== Chapitres 7 et 8 du Module 3 enrichis (voir enrich_module3_content_2.php pour la suite) ===\n";
