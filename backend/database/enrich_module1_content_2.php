<?php

/**
 * Suite de enrich_module1_content.php : chapitre 3 (Constructeurs et Destructeurs).
 *
 * Usage : php database/enrich_module1_content_2.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$pdo = Database::getConnection();
$update = $pdo->prepare("UPDATE theories SET content = :content WHERE id = :id");

echo "=== Enrichissement Module 1 - chapitre 3 ===\n\n";

// ================================================================
// Théorie 8 : Le rôle du constructeur __construct()
// ================================================================
$content = <<<'HTML'
<h2>À quoi sert le constructeur ?</h2>

<p>Le <strong>constructeur</strong> est une méthode spéciale, nommée <code>__construct()</code>, qui s'exécute <strong>automatiquement</strong> à chaque fois qu'un objet est créé avec <code>new</code>. Il sert à initialiser l'objet dès sa naissance — un peu comme la chaîne de montage qui équipe une voiture neuve avant qu'elle ne quitte l'usine, plutôt que de la livrer vide et d'ajouter les pièces une par une après coup.</p>

<pre><code class="language-php">&lt;?php

class Personne {
    public $nom;

    public function __construct() {
        echo "Un nouvel objet Personne vient d'être créé !";
    }
}

$personne = new Personne();
// Affiche automatiquement : "Un nouvel objet Personne vient d'être créé !"</code></pre>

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

<pre><code class="language-php">&lt;?php

// Sans constructeur : risque d'oubli
$rectangle = new Rectangle();
$rectangle->largeur = 10; // et si on oublie cette ligne ?</code></pre>

<p>Le problème n'est pas seulement l'oubli ponctuel : c'est que rien, dans le code, n'oblige qui que ce soit à fournir cette valeur. N'importe qui peut créer un <code>Rectangle</code> et appeler <code>calculerSurface()</code> sur un objet dont <code>$largeur</code> vaut encore <code>null</code>, provoquant une erreur ou un résultat incohérent. Le constructeur transforme cette initialisation d'une simple habitude en une <strong>règle imposée par le code lui-même</strong>.</p>
HTML;
$update->execute(['content' => $content, 'id' => 8]);
echo "✓ Théorie 8\n";

// ================================================================
// Théorie 9 : Initialisation des propriétés via le constructeur
// ================================================================
$content = <<<'HTML'
<h2>Initialiser les propriétés avec des paramètres</h2>

<p>Le constructeur peut recevoir des <strong>paramètres</strong>, exactement comme n'importe quelle méthode. C'est la façon la plus courante d'initialiser les propriétés d'un objet dès sa création, et c'est la solution directe au problème soulevé dans la théorie précédente : si le constructeur exige un nom et un âge pour créer une <code>Personne</code>, il devient tout simplement impossible d'en créer une sans les fournir.</p>

<pre><code class="language-php">&lt;?php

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
echo $personne->age; // 25</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module1-chap3/constructeur-parametres.png" alt="Schéma montrant les valeurs Alice et 25 passées en paramètres au constructeur, qui les assigne aux propriétés nom et age de l'objet" />
  <figcaption>Figure 1 : Les paramètres du constructeur alimentent les propriétés de l'objet</figcaption>
</figure>

<p>Remarquez le motif <code>$this->nom = $nom;</code> : à gauche, la propriété de l'objet ; à droite, le paramètre reçu. Ce motif — recopier chaque paramètre du constructeur dans la propriété du même nom — revient si souvent en POO qu'il vaut la peine de bien le mémoriser dès maintenant.</p>

<h2>Un objet toujours valide</h2>

<p>En obligeant le constructeur à demander les informations essentielles, on garantit qu'aucun objet <code>Personne</code> ne peut exister sans nom ni âge. Si un jour votre application doit afficher la liste de tous les utilisateurs, vous n'aurez jamais à vous demander « et si celui-ci n'avait pas de nom ? » — le constructeur l'a déjà empêché.</p>
HTML;
$update->execute(['content' => $content, 'id' => 9]);
echo "✓ Théorie 9\n";

// ================================================================
// Théorie 10 : Le destructeur __destruct() et son utilité
// ================================================================
$content = <<<'HTML'
<h2>Le destructeur</h2>

<p>Le <strong>destructeur</strong>, nommé <code>__destruct()</code>, est une méthode spéciale appelée <strong>automatiquement</strong> juste avant qu'un objet soit détruit — par exemple lorsque le script se termine ou que l'objet n'est plus référencé. C'est le pendant exact du constructeur : là où <code>__construct()</code> gère l'arrivée de l'objet, <code>__destruct()</code> gère son départ.</p>

<pre><code class="language-php">&lt;?php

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
// "Connexion fermée."</code></pre>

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

<p>Dans la majorité des scripts PHP simples, PHP se charge très bien de la mémoire tout seul — le destructeur est surtout utile pour les <strong>actions explicites</strong> à effectuer avant la disparition de l'objet, comme fermer proprement une connexion. Imaginez une classe qui ouvre un fichier dans son constructeur : sans destructeur pour le refermer, ce fichier pourrait rester verrouillé bien après que l'objet ne soit plus utilisé, empêchant d'autres parties du programme d'y accéder.</p>
HTML;
$update->execute(['content' => $content, 'id' => 10]);
echo "✓ Théorie 10\n";

// ================================================================
// Théorie 11 : Paramètres par défaut dans le constructeur
// ================================================================
$content = <<<'HTML'
<h2>Des valeurs par défaut pour plus de flexibilité</h2>

<p>On peut donner une <strong>valeur par défaut</strong> à un paramètre du constructeur. Si l'appelant ne fournit pas cette valeur, PHP utilise automatiquement la valeur par défaut — utile pour les paramètres qui ont un cas "normal" évident (un compte bancaire commence en général à 0€), sans pour autant empêcher de préciser une autre valeur quand c'est nécessaire (un compte ouvert avec un dépôt initial).</p>

<pre><code class="language-php">&lt;?php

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
echo $compte2->solde; // 0 (valeur par défaut)</code></pre>

<figure class="theory-image size-medium">
  <img src="/images/module1-chap3/parametres-par-defaut.png" alt="Deux appels au constructeur CompteBancaire : un avec un solde explicite, un sans solde qui utilise automatiquement la valeur par défaut 0" />
  <figcaption>Figure 1 : Un paramètre par défaut s'applique quand aucune valeur n'est fournie</figcaption>
</figure>

<h2>Règle importante</h2>

<p>Les paramètres avec valeur par défaut doivent toujours être placés <strong>après</strong> les paramètres obligatoires dans la liste des paramètres. PHP lit les arguments dans l'ordre où ils sont écrits : si un paramètre optionnel précédait un paramètre obligatoire, PHP ne saurait pas déterminer quel argument fourni correspond à quel paramètre.</p>
HTML;
$update->execute(['content' => $content, 'id' => 11]);
echo "✓ Théorie 11\n";

echo "\n=== Module 1 entièrement enrichi ===\n";
