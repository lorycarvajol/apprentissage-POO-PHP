<?php

/**
 * Enrichissement du contenu du Module 1 : ajout de texte explicatif
 * (analogies, conséquences concrètes) autour de la structure existante
 * (titres, listes, figures, code), sans rien retirer.
 *
 * Usage : php database/enrich_module1_content.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$pdo = Database::getConnection();
$update = $pdo->prepare("UPDATE theories SET content = :content WHERE id = :id");

echo "=== Enrichissement Module 1 ===\n\n";

// ================================================================
// Théorie 1 : Qu'est-ce que la POO ?
// ================================================================
$content = <<<'HTML'
<p>La <strong>Programmation Orientée Objet</strong> (POO) est un paradigme de programmation — une manière de structurer sa pensée et son code. Plutôt que d'écrire une suite d'instructions qui manipulent des données éparpillées dans des variables, on modélise le programme comme un ensemble d'<strong>objets</strong> qui collaborent entre eux.</p>

<p>Un objet regroupe dans une seule entité :</p>
<ul>
  <li>des <strong>attributs</strong> : les données qui décrivent son état — une couleur, un solde, un nom...</li>
  <li>des <strong>méthodes</strong> : les actions qu'il sait effectuer — démarrer, déposer de l'argent, se présenter...</li>
</ul>

<p>Prenez l'exemple d'une voiture. Dans la vraie vie, on ne pense jamais à « la couleur » et « la vitesse » comme deux choses séparées flottant dans le vide : elles appartiennent à une voiture précise. La POO cherche à retrouver cette intuition dans le code : au lieu d'une variable <code>$couleurVoiture1</code>, une autre <code>$vitesseVoiture1</code>, encore une autre <code>$couleurVoiture2</code>..., on crée un objet <code>Voiture</code> qui embarque tout ça pour chaque voiture individuellement.</p>

<figure class="theory-image size-large">
  <img src="/images/module1-chap1/procedural-vs-oop.png" alt="Comparaison entre programmation procédurale (instructions et données séparées) et programmation orientée objet (données et méthodes regroupées dans des objets)" />
  <figcaption>Figure 1 : Programmation procédurale vs orientée objet</figcaption>
</figure>

<h2>Comparaison avec la programmation procédurale</h2>

<p>Pour bien saisir l'intérêt de la POO, il faut voir ce qu'elle remplace : la <strong>programmation procédurale</strong>, où le code est une suite de fonctions qui reçoivent des données en paramètres et les transforment.</p>

<h3>Programmation procédurale</h3>
<ul>
  <li>Suite d'instructions exécutées séquentiellement</li>
  <li>Les données et les fonctions sont séparées</li>
  <li>Difficile à maintenir sur de gros projets</li>
</ul>

<p>Imaginez un programme qui gère 50 comptes bancaires en procédural : un tableau de soldes, un tableau de noms de titulaires, et des fonctions comme <code>deposerArgent($soldes, $index, $montant)</code> qu'on appelle en leur passant ces tableaux à chaque fois. Rien n'empêche techniquement d'appeler la fonction avec le mauvais tableau, ou d'oublier de mettre à jour un tableau parallèle quand on modifie l'autre. Plus le projet grossit, plus il devient facile de perdre le fil de qui modifie quoi.</p>

<h3>Programmation orientée objet</h3>
<ul>
  <li>Organisation du code autour d'objets</li>
  <li>Les données et les méthodes sont regroupées</li>
  <li>Facilite la réutilisation et la maintenance</li>
</ul>

<p>En POO, chaque compte bancaire est un objet <code>CompteBancaire</code> autonome, avec son propre solde et sa propre méthode <code>deposer()</code>. Impossible de mélanger les comptes par erreur : chaque objet porte ses données avec lui, et c'est lui-même qui sait comment les modifier correctement.</p>

<h2>Avantages de la POO</h2>

<p>Ces quatre bénéfices reviennent le plus souvent pour justifier l'adoption de la POO sur un projet réel :</p>

<ol>
  <li><strong>Réutilisabilité</strong> : grâce à l'héritage (Module 3), une classe <code>Vehicule</code> déjà écrite peut servir de base à <code>Voiture</code>, <code>Moto</code>, <code>Camion</code>... sans dupliquer le code commun à chacune.</li>
  <li><strong>Maintenabilité</strong> : si la façon de calculer un solde change, un seul endroit à corriger — la classe <code>CompteBancaire</code> — au lieu de traquer toutes les fonctions procédurales qui le manipulaient.</li>
  <li><strong>Modularité</strong> : chaque classe se développe, se teste et se comprend indépendamment des autres, comme une brique autonome du programme.</li>
  <li><strong>Abstraction</strong> : pour utiliser un objet <code>Voiture</code>, il suffit de savoir qu'il a une méthode <code>demarrer()</code> — pas besoin de connaître les détails internes du moteur.</li>
</ol>

<figure class="theory-image size-medium">
  <img src="/images/module1-chap1/avantages-poo.png" alt="Quatre icônes illustrant les avantages de la POO : réutilisabilité, maintenabilité, modularité et abstraction" />
  <figcaption>Figure 2 : Les 4 grands avantages de la POO</figcaption>
</figure>

<h2>En résumé</h2>

<p>La POO n'est pas une syntaxe magique : c'est une façon d'organiser le code qui se rapproche de la manière dont on pense naturellement le monde réel, en objets porteurs de leurs propres données et comportements. Les chapitres suivants montrent comment traduire concrètement cette idée en PHP.</p>
HTML;
$update->execute(['content' => $content, 'id' => 1]);
echo "✓ Théorie 1\n";

// ================================================================
// Théorie 2 : Les concepts clés de la POO
// ================================================================
$content = <<<'HTML'
<p>On appelle souvent l'encapsulation, l'abstraction, l'héritage et le polymorphisme les <strong>« 4 piliers »</strong> de la POO : ce sont les quatre idées sur lesquelles reposent absolument toutes les techniques que vous apprendrez dans ce cours. Comprendre ce qu'ils signifient concrètement, même sans encore savoir les écrire en PHP, va rendre chaque chapitre suivant plus facile à situer.</p>

<h2>Les 4 piliers de la POO</h2>

<figure class="theory-image size-large">
  <img src="/images/module1-chap1/quatre-piliers-poo.png" alt="Schéma des 4 piliers de la POO : encapsulation, abstraction, héritage et polymorphisme" />
  <figcaption>Figure 1 : Les 4 piliers fondamentaux de la POO</figcaption>
</figure>

<h3>1. Encapsulation</h3>
<p>Regrouper les données et les méthodes qui les manipulent dans une même unité (classe), et cacher les détails d'implémentation. Concrètement, un objet <code>CompteBancaire</code> peut interdire de modifier directement son solde de l'extérieur, et n'accepter les changements que via une méthode <code>deposer()</code> qui vérifie que le montant est positif. Vous verrez ce mécanisme en détail au Module 2.</p>

<h3>2. Abstraction</h3>
<p>Montrer uniquement les informations essentielles et cacher les détails complexes. Quand vous utilisez <code>$voiture->demarrer()</code>, vous n'avez pas besoin de savoir comment le moteur s'allume réellement — la méthode cache cette complexité derrière un nom clair.</p>

<h3>3. Héritage</h3>
<p>Créer de nouvelles classes à partir de classes existantes, en héritant de leurs propriétés et méthodes. Une classe <code>Chien</code> et une classe <code>Chat</code> peuvent toutes deux hériter d'une classe <code>Animal</code> qui définit ce qu'elles ont en commun (un nom, la capacité à manger), sans dupliquer ce code. Détaillé au Module 3.</p>

<h3>4. Polymorphisme</h3>
<p>La capacité d'un objet à prendre plusieurs formes : une même instruction, comme <code>$animal->faireDuBruit()</code>, produit un résultat différent selon qu'il s'agit d'un <code>Chien</code> ou d'un <code>Chat</code>, sans que le code appelant ait besoin de le savoir à l'avance. Détaillé au Module 4.</p>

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

<p>Ces quatre mots reviendront à chaque page de ce cours : prenons un exemple pour bien les fixer. <code>Chien</code> est une <strong>classe</strong> : elle décrit ce qu'est un chien en général (il a un nom, une race, il peut aboyer). Rex, le chien de votre voisin, est un <strong>objet</strong> — une instance concrète de cette classe. Son nom ("Rex") et sa race ("Labrador") sont ses <strong>attributs</strong>. Le fait qu'il puisse <code>aboyer()</code> est une de ses <strong>méthodes</strong>.</p>
HTML;
$update->execute(['content' => $content, 'id' => 2]);
echo "✓ Théorie 2\n";

// ================================================================
// Théorie 3 : Les objets dans le monde réel
// ================================================================
$content = <<<'HTML'
<h2>Modéliser le monde réel avec des objets</h2>

<p>La POO s'inspire directement du monde réel — c'est d'ailleurs ce qui la rend plus intuitive que la programmation procédurale une fois qu'on a pris le pli. Avant d'écrire la moindre ligne de PHP, il est utile de s'entraîner à repérer des objets autour de soi et à identifier ce qui, chez eux, relève d'un attribut ou d'une méthode. Prenons l'exemple d'une <strong>Voiture</strong> :</p>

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

<p>Remarquez la distinction : les attributs répondent à la question « qu'est-ce que cet objet <em>a</em> ? » (un état, qui peut changer avec le temps — la vitesse actuelle n'est pas la même après avoir accéléré), tandis que les méthodes répondent à « qu'est-ce que cet objet <em>sait faire</em> ? ». Chaque voiture réelle est une <strong>instance</strong> (objet) de la classe Voiture. Une Ferrari rouge et une Toyota bleue sont deux objets différents de la même classe : même structure (marque, couleur, méthodes disponibles), valeurs différentes.</p>

<h2>Exercice de réflexion</h2>

<p>Pensez à d'autres objets du monde réel : pour chacun, essayez de lister ce qui serait un attribut (une donnée qui varie d'un exemplaire à l'autre) et ce qui serait une méthode (une action qu'il peut effectuer).</p>

<figure class="theory-image size-full">
  <img src="/images/module1-chap1/objets-du-quotidien.png" alt="Trois exemples d'objets du quotidien modélisés en POO : un Livre, un Compte bancaire et un Utilisateur, chacun avec ses attributs et méthodes" />
  <figcaption>Figure 2 : D'autres objets du quotidien vus comme des classes</figcaption>
</figure>

<ul>
  <li>Un <strong>Livre</strong> : titre, auteur, nombre de pages / ouvrir(), fermer(), lire()</li>
  <li>Un <strong>Compte bancaire</strong> : solde, titulaire / déposer(), retirer(), consulter()</li>
  <li>Un <strong>Utilisateur</strong> : nom, email, mot de passe / s'inscrire(), se connecter(), se déconnecter()</li>
</ul>

<p>Ce petit exercice mental est en réalité la première étape de tout développement en POO : avant d'écrire du code, on réfléchit aux objets qui composent le problème à résoudre, à ce qu'ils savent (attributs) et à ce qu'ils savent faire (méthodes). Dans le chapitre suivant, vous allez enfin traduire cette réflexion en une vraie classe PHP.</p>
HTML;
$update->execute(['content' => $content, 'id' => 3]);
echo "✓ Théorie 3\n";

// ================================================================
// Théorie 4 : Syntaxe de base d'une classe en PHP
// ================================================================
$content = <<<'HTML'
<h2>Créer une classe en PHP</h2>

<p>Une classe se déclare avec le mot-clé <code>class</code>, suivi d'un nom, puis d'un bloc <code>{ }</code> qui contient tout ce qui appartient à la classe : ses propriétés et ses méthodes. Voici la syntaxe de base :</p>

<pre><code class="language-php">&lt;?php

class NomDeLaClasse {
    // Propriétés (attributs)
    public $propriete1;
    public $propriete2;

    // Méthodes
    public function methode1() {
        // Code
    }
}</code></pre>

<p>Le mot-clé <code>public</code> devant chaque propriété et méthode indique leur <strong>visibilité</strong> — qui a le droit d'y accéder. Nous verrons au Module 2 pourquoi ce n'est pas toujours le bon choix ; pour l'instant, <code>public</code> suffit pour tout ce que nous écrirons.</p>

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

<p>Ces règles ne sont pas de simples préférences esthétiques : elles forment une convention partagée par toute la communauté PHP (le standard PSR-1), ce qui veut dire que n'importe quel autre développeur PHP reconnaîtra immédiatement <code>UtilisateurPremium</code> comme une classe, et pas comme une variable ou une fonction. Un nom descriptif évite aussi d'avoir à deviner, six mois plus tard, ce que faisait une classe nommée simplement <code>Gestion</code> ou <code>Data</code>.</p>

<p><strong>Exemples :</strong> <code>Voiture</code>, <code>CompteBancaire</code>, <code>UtilisateurPremium</code></p>
HTML;
$update->execute(['content' => $content, 'id' => 4]);
echo "✓ Théorie 4\n";

// ================================================================
// Théorie 7 : Créer et utiliser des objets (instanciation)
// ================================================================
$content = <<<'HTML'
<h2>Instancier une classe</h2>

<p>Une classe seule n'est qu'un modèle : écrire <code>class Rectangle { ... }</code> ne crée aucun rectangle, tout comme un plan architectural ne construit aucune maison. Pour obtenir un objet utilisable, il faut créer un <strong>objet</strong> à partir de la classe avec le mot-clé <code>new</code>. C'est ce qu'on appelle l'<strong>instanciation</strong> : PHP réserve alors de la mémoire pour un nouvel objet Rectangle et vous en donne une référence.</p>

<pre><code class="language-php">&lt;?php

class Rectangle {
    public $largeur;
    public $hauteur;
}

// Instanciation : on crée un objet à partir de la classe
$rectangle = new Rectangle();</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module1-chap2/classe-vs-objet.png" alt="Comparaison entre la classe Produit (modèle avec des variables génériques) et deux objets Produit créés à partir d'elle, avec des valeurs concrètes différentes" />
  <figcaption>Figure 1 : La classe définit la structure, chaque objet a ses propres valeurs</figcaption>
</figure>

<h2>Plusieurs objets, une seule classe</h2>

<p>On peut créer autant d'objets que l'on veut à partir d'une même classe. Chaque objet possède ses propres valeurs, indépendantes des autres — modifier <code>$rectangle1</code> n'a aucun effet sur <code>$rectangle2</code>, même s'ils viennent du même moule.</p>

<pre><code class="language-php">$rectangle1 = new Rectangle();
$rectangle1->largeur = 10;
$rectangle1->hauteur = 5;

$rectangle2 = new Rectangle();
$rectangle2->largeur = 3;
$rectangle2->hauteur = 8;

// $rectangle1 et $rectangle2 sont deux objets distincts</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module1-chap2/multiple-objets.png" alt="Une classe CompteBancaire créant quatre objets distincts (Alice, Bob, Claire, David) chacun avec son propre solde" />
  <figcaption>Figure 2 : Plusieurs objets indépendants créés depuis la même classe</figcaption>
</figure>

<h2>Accéder aux propriétés et méthodes</h2>

<p>On utilise l'opérateur <code>-></code> (une flèche, formée d'un tiret et d'un chevron) pour accéder aux propriétés et méthodes d'un objet — jamais un simple point comme dans d'autres langages. C'est cet opérateur qui indique « je m'adresse à CET objet précis », par opposition à la classe en général.</p>

<figure class="theory-image size-medium">
  <img src="/images/module1-chap2/acces-proprietes.png" alt="Schéma montrant l'opérateur flèche utilisé pour accéder à une propriété ou appeler une méthode d'un objet" />
  <figcaption>Figure 3 : L'opérateur -> pour accéder à un objet</figcaption>
</figure>
HTML;
$update->execute(['content' => $content, 'id' => 7]);
echo "✓ Théorie 7\n";

// ================================================================
// Théorie 5 : Propriétés et méthodes simples
// ================================================================
$content = <<<'HTML'
<h2>Les propriétés</h2>

<p>Les <strong>propriétés</strong> sont des variables qui appartiennent à une classe. Elles représentent l'état ou les caractéristiques d'un objet : contrairement à une variable locale d'une fonction qui disparaît à la fin de son exécution, une propriété reste attachée à l'objet aussi longtemps que celui-ci existe.</p>

<pre><code class="language-php">&lt;?php

class Rectangle {
    public $largeur;
    public $hauteur;
}</code></pre>

<h2>Les méthodes</h2>

<p>Les <strong>méthodes</strong> sont des fonctions qui appartiennent à une classe. Elles définissent les actions qu'un objet peut effectuer, et elles ont un avantage qu'une fonction classique n'a pas : elles peuvent lire et modifier directement les propriétés de l'objet, sans qu'on ait besoin de les lui passer en paramètre à chaque appel.</p>

<pre><code class="language-php">&lt;?php

class Rectangle {
    public $largeur;
    public $hauteur;

    public function calculerSurface() {
        return $this->largeur * $this->hauteur;
    }

    public function calculerPerimetre() {
        return 2 * ($this->largeur + $this->hauteur);
    }
}</code></pre>

<p>Remarquez que <code>calculerSurface()</code> n'a besoin d'aucun paramètre : elle va chercher <code>largeur</code> et <code>hauteur</code> directement sur l'objet auquel elle appartient, via <code>$this</code> (que nous détaillons dans la théorie suivante). En procédural, il aurait fallu écrire quelque chose comme <code>calculerSurface($largeur, $hauteur)</code> et veiller à toujours lui transmettre les bonnes valeurs.</p>

<figure class="theory-image size-large">
  <img src="/images/module1-chap2/proprietes-methodes.png" alt="Anatomie d'un objet Voiture divisé en deux parties : les propriétés (données) en haut et les méthodes (actions) en bas" />
  <figcaption>Figure 1 : Un objet regroupe des données (propriétés) et des actions (méthodes)</figcaption>
</figure>
HTML;
$update->execute(['content' => $content, 'id' => 5]);
echo "✓ Théorie 5\n";

// ================================================================
// Théorie 6 : La variable $this
// ================================================================
$content = <<<'HTML'
<h2>Qu'est-ce que $this ?</h2>

<p><code>$this</code> est une variable spéciale, automatiquement disponible à l'intérieur de toute méthode, qui fait référence à l'<strong>objet courant</strong> — c'est-à-dire l'objet sur lequel la méthode a été appelée. Elle permet d'accéder aux propriétés et méthodes de l'objet depuis l'intérieur de la classe, sans avoir besoin de connaître à l'avance le nom de la variable qui contiendra l'objet une fois créé (on ne sait pas encore, en écrivant la classe, si l'objet s'appellera <code>$personne</code>, <code>$utilisateur1</code> ou autre chose).</p>

<pre><code class="language-php">&lt;?php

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
echo $personne->sePresenter(); // "Je m'appelle Alice et j'ai 25 ans."</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module1-chap2/this-illustration.png" alt="Schéma montrant $this à l'intérieur d'une méthode de la classe Personne, pointant vers les propriétés nom et age de l'objet" />
  <figcaption>Figure 1 : $this pointe vers l'objet courant</figcaption>
</figure>

<h2>$this change selon l'objet appelant</h2>

<p><code>$this</code> représente toujours l'objet qui a appelé la méthode — jamais un autre objet de la même classe, même si plusieurs objets existent en même temps. C'est ce qui permet à une seule et même méthode <code>sePresenter()</code>, écrite une seule fois dans la classe, de produire un résultat différent pour chaque objet.</p>

<pre><code class="language-php">$compte1 = new CompteBancaire();
$compte1->titulaire = "Alice";

$compte2 = new CompteBancaire();
$compte2->titulaire = "Bob";

$compte1->afficher(); // $this = $compte1, affiche "Alice"
$compte2->afficher(); // $this = $compte2, affiche "Bob"</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module1-chap2/this-context.png" alt="Deux objets CompteBancaire distincts (Alice et Bob) appelant la même méthode afficher(), $this pointant à chaque fois vers l'objet appelant" />
  <figcaption>Figure 2 : $this désigne toujours l'objet qui appelle la méthode</figcaption>
</figure>

<h2>Points clés</h2>

<ul>
  <li><code>$this</code> représente l'instance courante</li>
  <li>On utilise <code>-></code> pour accéder aux propriétés et méthodes</li>
  <li><code>$this</code> n'est utilisable qu'à l'intérieur d'une classe</li>
</ul>

<p>Une confusion fréquente en démarrant : <code>$this</code> n'existe que dans le corps d'une méthode. En dehors de la classe, on continue d'utiliser le nom de la variable qui contient l'objet (<code>$personne</code>, <code>$compte1</code>...) — <code>$this</code> est réservé à l'intérieur, précisément parce qu'à l'intérieur de la classe, on ne sait pas encore quel nom portera l'objet une fois utilisé.</p>
HTML;
$update->execute(['content' => $content, 'id' => 6]);
echo "✓ Théorie 6\n";

echo "\n=== Chapitres 1 et 2 du Module 1 enrichis (voir enrich_module1_content_2.php pour le chapitre 3) ===\n";
