<?php

/**
 * Suite de enrich_module2_content.php : chapitres 5 (Accesseurs et Mutateurs)
 * et 6 (Méthodes et propriétés statiques).
 *
 * Corrige au passage un bug de données pré-existant : la théorie 21
 * ("Constantes de classe") contenait du contenu corrompu (dupliqué depuis
 * la théorie 22 + fragments de script PHP jamais exécutés) — remplacée ici
 * par son contenu correct.
 *
 * Usage : php database/enrich_module2_content_2.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$pdo = Database::getConnection();
$update = $pdo->prepare("UPDATE theories SET content = :content WHERE id = :id");

echo "=== Enrichissement Module 2 - chapitres 5 et 6 ===\n\n";

// ================================================================
// Théorie 15 : Getters et Setters : pourquoi et comment
// ================================================================
$content = <<<'HTML'
<h2>Getters et setters : la porte d'accès contrôlée</h2>

<p>Un <strong>getter</strong> est une méthode qui retourne la valeur d'une propriété privée ou protégée. Un <strong>setter</strong> est une méthode qui modifie cette valeur. Ensemble, ils forment le mécanisme concret qui permet d'appliquer tout ce qui a été dit au chapitre précédent : garder les propriétés fermées, mais offrir un accès contrôlé via des méthodes.</p>

<pre><code class="language-php">&lt;?php

class Personne {
    private $nom;

    public function getNom() {
        return $this->nom;
    }

    public function setNom($nom) {
        $this->nom = $nom;
    }
}

$personne = new Personne();
$personne->setNom("Alice");
echo $personne->getNom(); // "Alice"</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module2-chap5/getters-setters.png" alt="Schéma d'une propriété privée nom entourée de deux méthodes publiques : getNom() qui lit la valeur, setNom() qui l'écrit après contrôle" />
  <figcaption>Figure 1 : getNom() et setNom() sont les seules portes d'accès à la propriété privée</figcaption>
</figure>

<h2>Convention de nommage</h2>

<ul>
  <li><code>get</code> + nom de la propriété en CamelCase pour le getter</li>
  <li><code>set</code> + nom de la propriété en CamelCase pour le setter</li>
</ul>

<p>Cette convention n'est pas qu'une question d'esthétique : elle rend le code prévisible pour n'importe quel développeur qui rejoint le projet. Voir <code>getSolde()</code> dans une classe inconnue suffit à deviner qu'il existe une propriété <code>$solde</code> quelque part, sans avoir besoin de lire tout le code de la classe pour le confirmer.</p>

<p>À première vue, écrire un getter qui ne fait que retourner la valeur telle quelle peut sembler être une étape inutile par rapport à un accès direct <code>public</code>. La différence devient flagrante dès que la théorie suivante entre en jeu : le setter, lui, peut refuser une valeur invalide — ce qu'une propriété publique ne pourra jamais faire.</p>
HTML;
$update->execute(['content' => $content, 'id' => 15]);
echo "✓ Théorie 15\n";

// ================================================================
// Théorie 16 : Validation des données dans les setters
// ================================================================
$content = <<<'HTML'
<h2>Le setter comme point de contrôle</h2>

<p>L'intérêt majeur d'un setter par rapport à une propriété publique, c'est qu'il peut <strong>valider</strong> la valeur avant de l'accepter. C'est exactement le rôle qu'une propriété publique ne peut jamais remplir, puisqu'elle accepte n'importe quelle valeur sans poser de question.</p>

<pre><code class="language-php">&lt;?php

class CompteBancaire {
    private $solde = 0;

    public function setSolde($solde) {
        if ($solde < 0) {
            throw new InvalidArgumentException("Le solde ne peut pas être négatif.");
        }
        $this->solde = $solde;
    }

    public function getSolde() {
        return $this->solde;
    }
}</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module2-chap5/validation-setter.png" alt="Diagramme de flux : une valeur entre dans setSolde(), passe par un test de validation, puis soit rejetée avec une exception soit acceptée et stockée" />
  <figcaption>Figure 1 : Le setter agit comme un filtre avant le stockage de la valeur</figcaption>
</figure>

<h2>Pourquoi c'est essentiel</h2>

<ul>
  <li>Empêcher des états incohérents (âge négatif, email mal formé, stock négatif...)</li>
  <li>Centraliser la règle de validation à un seul endroit</li>
  <li>Émettre une erreur claire dès que la donnée est invalide, plutôt que de laisser le bug apparaître plus tard ailleurs</li>
</ul>

<p>Ce dernier point est important : sans validation dans le setter, un solde négatif entré par erreur ne provoquerait aucune erreur immédiate — le programme continuerait à s'exécuter normalement, et le bug ne se révélerait que bien plus tard, au moment d'un retrait ou d'un affichage, rendant sa cause beaucoup plus difficile à retrouver. En validant dès l'entrée, l'erreur est signalée à l'endroit exact où la donnée invalide a été introduite.</p>
HTML;
$update->execute(['content' => $content, 'id' => 16]);
echo "✓ Théorie 16\n";

// ================================================================
// Théorie 17 : Getters calculés et propriétés dérivées
// ================================================================
$content = <<<'HTML'
<h2>Un getter ne se contente pas toujours de retourner une valeur brute</h2>

<p>Un getter peut aussi <strong>calculer</strong> une valeur à la volée à partir d'autres propriétés, plutôt que de se limiter à retourner une propriété stockée telle quelle. On parle alors de <strong>propriété dérivée</strong> : une information qui se déduit d'autres données déjà présentes dans l'objet, sans jamais être stockée elle-même.</p>

<pre><code class="language-php">&lt;?php

class Rectangle {
    private $largeur;
    private $hauteur;

    public function __construct($largeur, $hauteur) {
        $this->largeur = $largeur;
        $this->hauteur = $hauteur;
    }

    public function getSurface() {
        return $this->largeur * $this->hauteur;
    }
}

$rectangle = new Rectangle(5, 3);
echo $rectangle->getSurface(); // 15</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module2-chap5/getter-calcule.png" alt="Schéma montrant getSurface() qui ne lit pas une propriété stockée mais calcule largeur multipliée par hauteur à chaque appel" />
  <figcaption>Figure 1 : getSurface() ne stocke rien, elle recalcule à chaque appel</figcaption>
</figure>

<h2>Pourquoi ne pas simplement stocker la surface ?</h2>

<p>On pourrait être tenté d'ajouter une propriété <code>$surface</code> et de la recalculer manuellement à chaque modification de <code>$largeur</code> ou <code>$hauteur</code>. Le risque : oublier de la mettre à jour un jour, et se retrouver avec une surface incohérente avec les dimensions réelles du rectangle. En la calculant à la demande dans le getter, elle est <strong>garantie</strong> d'être toujours exacte, puisqu'elle est recalculée à chaque appel à partir des valeurs actuelles.</p>

<p>C'est un principe à retenir au-delà de cet exemple : chaque fois qu'une valeur peut être déduite d'autres données déjà connues, préférez la calculer plutôt que la stocker séparément. Vous éliminez ainsi tout un risque de désynchronisation.</p>
HTML;
$update->execute(['content' => $content, 'id' => 17]);
echo "✓ Théorie 17\n";

// ================================================================
// Théorie 18 : Méthodes magiques __get() et __set()
// ================================================================
$content = <<<'HTML'
<h2>Intercepter les accès avec __get() et __set()</h2>

<p>PHP propose deux <strong>méthodes magiques</strong>, <code>__get()</code> et <code>__set()</code>, appelées automatiquement lorsqu'on tente d'accéder à une propriété <strong>inaccessible ou inexistante</strong> depuis l'extérieur de la classe. Elles permettent d'intercepter cet accès plutôt que de définir un getter/setter explicite pour chaque propriété une par une.</p>

<pre><code class="language-php">&lt;?php

class Personne {
    private $donnees = [];

    public function __get($nom) {
        return $this->donnees[$nom] ?? null;
    }

    public function __set($nom, $valeur) {
        $this->donnees[$nom] = $valeur;
    }
}

$personne = new Personne();
$personne->nom = "Alice"; // Déclenche __set('nom', 'Alice')
echo $personne->nom;      // Déclenche __get('nom'), affiche "Alice"</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module2-chap5/methodes-magiques.png" alt="Schéma montrant $personne->nom = 'Alice' intercepté par __set() et $personne->nom en lecture intercepté par __get(), aucune propriété nom n'existant réellement" />
  <figcaption>Figure 1 : __get() et __set() interceptent des accès à des propriétés qui n'existent pas réellement</figcaption>
</figure>

<h2>À utiliser avec précaution</h2>

<p>Ces méthodes sont puissantes mais rendent le code moins explicite : en lisant seulement la déclaration de la classe, il devient impossible de savoir quelles propriétés existent vraiment, puisque tout accès passe par ce mécanisme générique. C'est un compromis à bien peser : pour la grande majorité des classes que vous écrirez, des getters/setters explicites (comme dans les théories précédentes) restent plus lisibles et plus faciles à maintenir. Réservez <code>__get()</code>/<code>__set()</code> aux cas où le nombre de propriétés est réellement dynamique ou inconnu à l'avance, par exemple lors du remplissage d'un objet à partir d'un résultat de base de données dont les colonnes ne sont pas fixées d'avance.</p>
HTML;
$update->execute(['content' => $content, 'id' => 18]);
echo "✓ Théorie 18\n";

// ================================================================
// Théorie 19 : Le concept de statique vs instance
// ================================================================
$content = <<<'HTML'
<h2>Deux mondes différents : instance et statique</h2>

<p>Jusqu'ici, chaque propriété appartenait à un <strong>objet précis</strong> : deux instances de <code>Personne</code> ont chacune leur propre <code>$nom</code>, indépendant l'un de l'autre. Une propriété ou méthode <strong>statique</strong> fonctionne différemment : elle appartient à la <strong>classe elle-même</strong>, et non à une instance particulière — elle est donc partagée par tous les objets créés à partir de cette classe.</p>

<pre><code class="language-php">&lt;?php

class Compteur {
    public static $nombreInstances = 0;

    public function __construct() {
        self::$nombreInstances++;
    }
}

$a = new Compteur();
$b = new Compteur();
$c = new Compteur();

echo Compteur::$nombreInstances; // 3</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module2-chap6/statique-vs-instance.png" alt="Schéma comparant trois objets Compteur ayant chacun leurs propres propriétés d'instance séparées, mais partageant tous une seule et même propriété statique nombreInstances" />
  <figcaption>Figure 1 : Les propriétés d'instance sont propres à chaque objet, la propriété statique est unique et partagée</figcaption>
</figure>

<h2>La différence clé</h2>

<ul>
  <li><strong>Propriété d'instance</strong> : une copie par objet (via <code>$this-></code>)</li>
  <li><strong>Propriété statique</strong> : une seule copie partagée par tous (via <code>self::</code> ou <code>NomClasse::</code>)</li>
</ul>

<p>Reprenez l'exemple ci-dessus : que vous créiez 3 ou 300 objets <code>Compteur</code>, il n'existe qu'une seule variable <code>$nombreInstances</code> en mémoire, incrémentée à chaque création. C'est ce qui la rend utile pour ce genre de besoin : compter, partager une configuration commune, ou stocker une donnée qui a du sens au niveau de la classe entière plutôt qu'au niveau d'un objet individuel.</p>
HTML;
$update->execute(['content' => $content, 'id' => 19]);
echo "✓ Théorie 19\n";

// ================================================================
// Théorie 20 : Propriétés statiques et leur utilisation
// ================================================================
$content = <<<'HTML'
<h2>Déclarer et utiliser une propriété statique</h2>

<p>Une propriété statique se déclare avec le mot-clé <code>static</code>. Contrairement à une propriété d'instance, on y accède non pas via <code>$this-></code> mais via <code>self::</code> (depuis l'intérieur de la classe) ou <code>NomClasse::</code> (depuis l'extérieur).</p>

<pre><code class="language-php">&lt;?php

class Configuration {
    public static $nomApplication = "Mon App";

    public static function afficherNom() {
        echo self::$nomApplication;
    }
}

echo Configuration::$nomApplication; // Accès direct depuis l'extérieur
Configuration::afficherNom();        // Accès via une méthode statique</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module2-chap6/acces-propriete-statique.png" alt="Deux flèches : une depuis l'extérieur de la classe utilisant NomClasse::, une depuis l'intérieur de la classe utilisant self::, pointant toutes deux vers la même propriété statique" />
  <figcaption>Figure 1 : self:: à l'intérieur, NomClasse:: à l'extérieur — deux chemins vers la même donnée</figcaption>
</figure>

<h2>Cas d'usage typiques</h2>

<ul>
  <li>Compter des instances créées (comme vu dans la théorie précédente)</li>
  <li>Stocker une configuration partagée par toute l'application</li>
  <li>Mettre en cache une donnée commune à tous les objets, pour éviter de la recalculer pour chacun</li>
</ul>

<p>Un piège classique à connaître : contrairement à une propriété d'instance qui disparaît avec son objet, une propriété statique reste en mémoire tant que le script s'exécute. Utilisée à mauvais escient — par exemple pour stocker un état qui devrait en réalité être propre à chaque objet — elle peut provoquer des bugs difficiles à repérer, où une valeur semble "fuiter" d'un objet à l'autre alors qu'ils devraient être totalement indépendants.</p>
HTML;
$update->execute(['content' => $content, 'id' => 20]);
echo "✓ Théorie 20\n";

// ================================================================
// Théorie 22 : Méthodes statiques et self::
// ================================================================
$content = <<<'HTML'
<h2>Des méthodes sans instance</h2>

<p>Une <strong>méthode statique</strong> peut être appelée directement sur la classe, sans avoir besoin de créer un objet au préalable. Elle est utile pour des actions qui n'ont pas besoin de données propres à une instance particulière — typiquement des fonctions utilitaires ou des méthodes de fabrique.</p>

<pre><code class="language-php">&lt;?php

class Calculatrice {
    public static function additionner($a, $b) {
        return $a + $b;
    }
}

// Pas besoin de "new Calculatrice()" !
echo Calculatrice::additionner(5, 3); // 8</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module2-chap6/methode-statique-appel.png" alt="Comparaison : appel d'une méthode d'instance nécessitant new puis $objet->methode(), contre appel direct NomClasse::methode() sans création d'objet" />
  <figcaption>Figure 1 : Une méthode statique s'appelle sans jamais créer d'objet</figcaption>
</figure>

<h2>self:: à l'intérieur de la classe</h2>

<p>À l'intérieur d'une méthode statique, on ne peut pas utiliser <code>$this</code> (il n'y a pas d'instance !). Pour appeler une autre méthode ou propriété statique de la même classe, on utilise <code>self::</code>.</p>

<pre><code class="language-php">&lt;?php

class Calculatrice {
    public static $precision = 2;

    public static function arrondir($nombre) {
        return round($nombre, self::$precision);
    }
}</code></pre>

<p>Cette règle découle directement du fait qu'une méthode statique peut être appelée sans qu'aucun objet n'existe : PHP n'a donc littéralement aucun objet à désigner par <code>$this</code>. <code>self::</code> résout ce problème en pointant vers la classe elle-même plutôt que vers une instance, ce qui fonctionne aussi bien qu'un objet ait été créé ou non.</p>
HTML;
$update->execute(['content' => $content, 'id' => 22]);
echo "✓ Théorie 22\n";

// ================================================================
// Théorie 21 : Constantes de classe
// (contenu corrompu en base — remplacé intégralement ici)
// ================================================================
$content = <<<'HTML'
<h2>Des valeurs qui ne changent jamais</h2>

<p>Une <strong>constante de classe</strong> est une valeur liée à une classe qui, contrairement à une propriété statique, ne peut <strong>jamais être modifiée</strong> après sa déclaration. Elle sert à représenter des valeurs fixes qui ont un sens au niveau de la classe entière : un statut, une limite, un taux, une catégorie.</p>

<pre><code class="language-php">&lt;?php

class Commande {
    const STATUT_EN_ATTENTE = "en_attente";
    const STATUT_EXPEDIEE = "expediee";
    const STATUT_LIVREE = "livree";

    public $statut = self::STATUT_EN_ATTENTE;
}

echo Commande::STATUT_LIVREE; // "livree"</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module2-chap6/constantes-classe.png" alt="Trois constantes de classe STATUT_EN_ATTENTE, STATUT_EXPEDIEE, STATUT_LIVREE représentées comme des valeurs figées gravées dans la classe Commande, contrairement aux propriétés modifiables" />
  <figcaption>Figure 1 : Les constantes sont gravées dans la classe, impossibles à modifier ensuite</figcaption>
</figure>

<h2>Pourquoi pas simplement écrire la chaîne directement ?</h2>

<p>On pourrait être tenté d'écrire <code>if ($commande->statut === "livree")</code> directement plutôt que de passer par une constante. Le problème apparaît dès qu'une faute de frappe se glisse quelque part : <code>"livrée"</code> ou <code>"livre"</code> ne provoqueraient aucune erreur PHP, mais casseraient silencieusement la comparaison. En utilisant <code>Commande::STATUT_LIVREE</code>, une faute de frappe dans le nom de la constante provoque immédiatement une erreur fatale et visible, au lieu d'un bug silencieux découvert bien plus tard.</p>

<h2>Constante vs propriété statique</h2>

<ul>
  <li><strong>Constante</strong> (<code>const</code>) : valeur fixe, définie une fois pour toutes, ne prend jamais <code>$</code></li>
  <li><strong>Propriété statique</strong> (<code>static</code>) : valeur partagée mais modifiable au fil de l'exécution</li>
</ul>

<p>Retenez cette distinction simple : si la valeur ne doit jamais changer, utilisez une constante ; si elle doit pouvoir évoluer (comme le compteur d'instances vu précédemment), utilisez une propriété statique.</p>
HTML;
$update->execute(['content' => $content, 'id' => 21]);
echo "✓ Théorie 21 (contenu corrompu corrigé)\n";

echo "\n=== Module 2 entièrement enrichi ===\n";
