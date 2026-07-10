<?php

/**
 * Suite de enrich_module3_content.php : chapitre 9 (Classes abstraites).
 *
 * Usage : php database/enrich_module3_content_2.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$pdo = Database::getConnection();
$update = $pdo->prepare("UPDATE theories SET content = :content WHERE id = :id");

echo "=== Enrichissement Module 3 - chapitre 9 ===\n\n";

// ================================================================
// Théorie 31 : Qu'est-ce qu'une classe abstraite ?
// ================================================================
$content = <<<'HTML'
<h2>Une classe qu'on ne peut pas instancier</h2>

<p>Une <strong>classe abstraite</strong> (mot-clé <code>abstract</code>) sert de modèle commun à d'autres classes, mais ne peut <strong>jamais être instanciée directement</strong> avec <code>new</code>. C'est une nuance importante par rapport à l'héritage vu au chapitre précédent : jusqu'ici, une classe parente (comme <code>Animal</code> ou <code>Vehicule</code>) pouvait très bien être instanciée seule. Une classe abstraite, elle, l'interdit explicitement.</p>

<pre><code class="language-php">&lt;?php

abstract class Forme {
    public function afficherType() {
        return "Ceci est une forme.";
    }
}

class Cercle extends Forme {
    // Cercle peut être instanciée normalement
}

// new Forme();  // Erreur ! Impossible d'instancier une classe abstraite
$cercle = new Cercle(); // OK</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module3-chap9/classe-abstraite-concept.png" alt="Schéma montrant new Forme() barré d'une croix rouge (impossible pour une classe abstraite), tandis que new Cercle() est autorisé pour la classe concrète qui en hérite" />
  <figcaption>Figure 1 : Une classe abstraite ne s'instancie jamais directement</figcaption>
</figure>

<h2>À quoi ça sert alors ?</h2>

<p>Une classe abstraite définit un <strong>socle commun</strong> (propriétés, méthodes déjà implémentées) que ses classes filles concrètes viendront compléter.</p>

<p>Demandez-vous : qu'est-ce qu'une "forme géométrique" en général, indépendamment de savoir si c'est un cercle ou un rectangle ? Elle n'a pas de rayon précis, pas de largeur précise — elle n'existe concrètement qu'à travers ses déclinaisons (<code>Cercle</code>, <code>Rectangle</code>...). En interdisant <code>new Forme()</code>, PHP empêche justement de créer cet objet sans identité réelle, et vous oblige à toujours passer par une classe fille concrète qui, elle, a un sens.</p>
HTML;
$update->execute(['content' => $content, 'id' => 31]);
echo "✓ Théorie 31\n";

// ================================================================
// Théorie 32 : Méthodes abstraites et leur implémentation obligatoire
// ================================================================
$content = <<<'HTML'
<h2>Un contrat à respecter</h2>

<p>Une classe abstraite peut déclarer des <strong>méthodes abstraites</strong> : des méthodes sans corps, qui n'ont pas d'implémentation. Chaque classe fille concrète est <strong>obligée</strong> de les implémenter.</p>

<pre><code class="language-php">&lt;?php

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
}</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module3-chap9/methodes-abstraites.png" alt="Schéma montrant la méthode abstraite calculerSurface() déclarée sans corps dans Forme, puis implémentée différemment dans Rectangle et Cercle, chacune obligée de fournir sa propre version" />
  <figcaption>Figure 1 : Chaque classe fille doit fournir sa propre implémentation de la méthode abstraite</figcaption>
</figure>

<h2>Si l'implémentation manque</h2>

<p>Si une classe fille n'implémente pas toutes les méthodes abstraites héritées, PHP génère une <strong>erreur fatale</strong> : elle est considérée comme abstraite elle aussi, et ne peut donc pas être instanciée.</p>

<p>C'est précisément l'intérêt de la méthode abstraite : elle transforme une intention de conception ("toute Forme doit savoir calculer sa surface") en une règle vérifiée automatiquement par PHP, plutôt que de reposer sur la mémoire ou la discipline du développeur. Sans <code>abstract</code>, rien n'empêcherait quelqu'un d'ajouter une classe <code>Triangle extends Forme</code> et d'oublier <code>calculerSurface()</code> — le bug ne serait découvert que le jour où quelqu'un essaierait d'appeler cette méthode manquante.</p>
HTML;
$update->execute(['content' => $content, 'id' => 32]);
echo "✓ Théorie 32\n";

// ================================================================
// Théorie 33 : Quand utiliser une classe abstraite
// ================================================================
$content = <<<'HTML'
<h2>Reconnaître le bon cas d'usage</h2>

<p>Utilisez une classe abstraite quand plusieurs classes partagent une base commune, mais que chacune doit implémenter certains comportements <strong>à sa manière</strong>.</p>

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

<p>Ce dernier point mérite d'être souligné : il est tentant, en découvrant les classes abstraites, de vouloir en placer partout "au cas où" d'autres variantes apparaîtraient un jour. Résistez à cette tentation tant qu'une seule classe concrète existe réellement — vous pourrez toujours transformer une classe normale en classe abstraite plus tard, le jour où une deuxième variante apparaît vraiment. Une abstraction ajoutée trop tôt, sur une hypothèse qui ne se réalise jamais, ne fait que compliquer le code sans bénéfice réel.</p>
HTML;
$update->execute(['content' => $content, 'id' => 33]);
echo "✓ Théorie 33\n";

// ================================================================
// Théorie 34 : Différence entre classe abstraite et classe concrète
// ================================================================
$content = <<<'HTML'
<h2>Comparaison directe</h2>

<figure class="theory-image size-medium">
  <img src="/images/module3-chap9/abstraite-vs-concrete.png" alt="Tableau comparatif entre une classe abstraite (ne peut pas être instanciée, peut contenir des méthodes abstraites, sert de base commune) et une classe concrète (peut être instanciée, doit implémenter toutes les méthodes abstraites héritées)" />
  <figcaption>Figure 1 : Classe abstraite et classe concrète, côte à côte</figcaption>
</figure>

<table>
<thead>
<tr><th>Classe abstraite</th><th>Classe concrète</th></tr>
</thead>
<tbody>
<tr><td>Ne peut pas être instanciée</td><td>Peut être instanciée avec <code>new</code></td></tr>
<tr><td>Peut contenir des méthodes abstraites (sans corps)</td><td>Doit implémenter toutes les méthodes abstraites héritées</td></tr>
<tr><td>Sert de base commune à plusieurs classes filles</td><td>Représente un objet utilisable concrètement</td></tr>
</tbody>
</table>

<p>Une classe abstraite peut très bien contenir aussi des méthodes déjà implémentées (non abstraites) : ce n'est pas tout ou rien.</p>

<p>C'est un point qui surprend souvent en découvrant les classes abstraites pour la première fois : on les imagine parfois comme de simples "listes de méthodes à implémenter", proches d'une interface (que vous découvrirez au module suivant). En réalité, rien n'empêche une classe abstraite de fournir un comportement entièrement fonctionnel pour certaines méthodes (comme <code>afficherType()</code> vu plus tôt dans ce chapitre) tout en laissant d'autres méthodes abstraites à la charge des classes filles. C'est exactement ce mélange — du code partagé et prêt à l'emploi, combiné à des points d'extension obligatoires — qui rend les classes abstraites si utiles en pratique.</p>
HTML;
$update->execute(['content' => $content, 'id' => 34]);
echo "✓ Théorie 34\n";

echo "\n=== Module 3 entièrement enrichi ===\n";
