<?php

/**
 * Enrichissement du contenu du Module 4 (Polymorphisme et Interfaces).
 *
 * Usage : php database/enrich_module4_content.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$pdo = Database::getConnection();
$update = $pdo->prepare("UPDATE theories SET content = :content WHERE id = :id");

echo "=== Enrichissement Module 4 ===\n\n";

// ================================================================
// Théorie 35 : Définition et rôle d'une interface
// ================================================================
$content = <<<'HTML'
<h2>Un contrat, sans aucune implémentation</h2>

<p>Une <strong>interface</strong> définit une liste de méthodes qu'une classe s'engage à fournir, sans en donner le code. C'est un pur <strong>contrat</strong> — et il diffère nettement de la classe abstraite vue au module précédent, qui pouvait déjà contenir du code réel. Une interface, elle, ne contient jamais aucune implémentation, seulement des signatures de méthodes.</p>

<pre><code class="language-php">&lt;?php

interface Payable {
    public function payer($montant);
}</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module4-chap10/interface-definition.png" alt="Une interface Payable représentée comme un contrat/document listant la signature payer($montant), signé par plusieurs classes qui s'engagent à l'implémenter" />
  <figcaption>Figure 1 : Une interface est un contrat que les classes s'engagent à respecter</figcaption>
</figure>

<h2>Pourquoi utiliser une interface ?</h2>

<ul>
  <li>Garantir que plusieurs classes, même très différentes, offrent toutes une méthode donnée</li>
  <li>Permettre d'écrire du code qui manipule ces objets sans connaître leur classe exacte</li>
  <li>Découpler le "quoi" (la méthode existe) du "comment" (son implémentation)</li>
</ul>

<p>Imaginez une interface comme une prise électrique standardisée : peu importe la marque de l'appareil que vous branchez (une lampe, un four, un ordinateur), tant que sa fiche respecte le même standard, elle fonctionnera. L'interface <code>Payable</code> joue exactement ce rôle pour du code : une carte bancaire, un virement ou une cryptomonnaie peuvent tous "brancher" la même méthode <code>payer()</code>, même si leur fonctionnement interne n'a rien en commun.</p>
HTML;
$update->execute(['content' => $content, 'id' => 35]);
echo "✓ Théorie 35\n";

// ================================================================
// Théorie 36 : Implémentation avec implements
// ================================================================
$content = <<<'HTML'
<h2>Signer le contrat avec implements</h2>

<p>Une classe utilise le mot-clé <code>implements</code> pour s'engager à respecter une interface. Elle doit alors fournir <strong>toutes</strong> les méthodes déclarées.</p>

<pre><code class="language-php">&lt;?php

interface Payable {
    public function payer($montant);
}

class CarteBancaire implements Payable {
    public function payer($montant) {
        return "Paiement de $montant€ par carte bancaire";
    }
}

class Paypal implements Payable {
    public function payer($montant) {
        return "Paiement de $montant€ via Paypal";
    }
}</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module4-chap10/interface-implements.png" alt="Interface Payable implémentée différemment par CarteBancaire et Paypal, chacune fournissant sa propre version de la méthode payer()" />
  <figcaption>Figure 1 : Deux classes très différentes respectant le même contrat Payable</figcaption>
</figure>

<h2>Une méthode manquante ?</h2>

<p>Si une classe <code>implements</code> une interface sans fournir toutes ses méthodes, PHP génère une <strong>erreur fatale</strong> à l'exécution.</p>

<p>Cette vérification stricte est précisément ce qui rend une interface fiable en tant que contrat : elle garantit qu'aucune classe ne peut prétendre être <code>Payable</code> sans réellement savoir <code>payer()</code>. Sans cette contrainte, du code qui appelle <code>$moyen->payer($montant)</code> sur n'importe quel objet déclaré <code>Payable</code> pourrait planter en pleine exécution — l'interface transforme ce risque en une erreur détectée dès la définition de la classe.</p>
HTML;
$update->execute(['content' => $content, 'id' => 36]);
echo "✓ Théorie 36\n";

// ================================================================
// Théorie 37 : Interfaces multiples
// ================================================================
$content = <<<'HTML'
<h2>Implémenter plusieurs interfaces à la fois</h2>

<p>Contrairement à l'héritage (une seule classe parente possible avec <code>extends</code>), une classe peut implémenter <strong>plusieurs interfaces</strong> en même temps, séparées par des virgules.</p>

<pre><code class="language-php">&lt;?php

interface Payable {
    public function payer($montant);
}

interface Remboursable {
    public function rembourser($montant);
}

class CarteBancaire implements Payable, Remboursable {
    public function payer($montant) {
        return "Paiement de $montant€";
    }

    public function rembourser($montant) {
        return "Remboursement de $montant€";
    }
}</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module4-chap10/interfaces-multiples.png" alt="Une seule classe CarteBancaire implémentant simultanément deux interfaces Payable et Remboursable, avec les deux méthodes correspondantes" />
  <figcaption>Figure 1 : Une classe peut respecter plusieurs contrats à la fois</figcaption>
</figure>

<h2>Une grande liberté de conception</h2>

<p>Cette possibilité permet de combiner des "capacités" indépendantes (payable, exportable, notifiable...) sans les contraintes du modèle d'héritage simple.</p>

<p>C'est justement l'une des limites de l'héritage simple que les interfaces permettent de contourner : une classe <code>CarteBancaire</code> ne peut hériter que d'une seule classe parente avec <code>extends</code>, mais rien ne l'empêche d'implémenter <code>Payable</code>, <code>Remboursable</code>, et une troisième interface <code>Traçable</code> en même temps. Chaque interface représente une capacité indépendante, et une classe peut en cumuler autant que nécessaire.</p>
HTML;
$update->execute(['content' => $content, 'id' => 37]);
echo "✓ Théorie 37\n";

// ================================================================
// Théorie 38 : Interfaces vs classes abstraites
// ================================================================
$content = <<<'HTML'
<h2>Deux outils différents, deux usages différents</h2>

<figure class="theory-image size-medium">
  <img src="/images/module4-chap10/interface-vs-abstraite.png" alt="Tableau comparatif entre une interface (aucune implémentation, une classe peut en implémenter plusieurs) et une classe abstraite (peut contenir du code partagé, une classe ne peut en étendre qu'une seule)" />
  <figcaption>Figure 1 : Interface et classe abstraite, deux outils complémentaires</figcaption>
</figure>

<table>
<thead>
<tr><th>Interface</th><th>Classe abstraite</th></tr>
</thead>
<tbody>
<tr><td>Aucune implémentation (juste des signatures)</td><td>Peut contenir des méthodes déjà implémentées</td></tr>
<tr><td>Une classe peut en implémenter plusieurs</td><td>Une classe ne peut en étendre qu'une seule</td></tr>
<tr><td>Définit uniquement un contrat</td><td>Définit un contrat + du code partagé</td></tr>
</tbody>
</table>

<h2>Comment choisir ?</h2>

<ul>
<li>Utilisez une <strong>interface</strong> pour garantir qu'un ensemble de classes très différentes offrent une capacité commune (ex: Payable, Exportable)</li>
<li>Utilisez une <strong>classe abstraite</strong> quand les classes filles partagent aussi du code, pas seulement une signature</li>
<li>Les deux sont souvent combinés dans un même projet</li>
</ul>

<p>Une bonne question à se poser : "ces classes partagent-elles du code réel, ou seulement une promesse de comportement ?" Si <code>CarteBancaire</code> et <code>Paypal</code> n'ont absolument rien en commun sinon le fait de savoir <code>payer()</code>, une interface suffit. Mais si plusieurs classes de moyens de paiement partagent aussi une logique de journalisation ou de validation identique, une classe abstraite (voire les deux combinés : une classe abstraite qui implémente elle-même l'interface) devient pertinente.</p>
HTML;
$update->execute(['content' => $content, 'id' => 38]);
echo "✓ Théorie 38\n";

// ================================================================
// Théorie 39 : Le concept de polymorphisme en POO
// ================================================================
$content = <<<'HTML'
<h2>Une même méthode, des comportements différents</h2>

<p>Le <strong>polymorphisme</strong> (« plusieurs formes ») désigne la capacité d'appeler la même méthode sur des objets de classes différentes, chacun réagissant à sa manière. Vous en avez déjà vu une première forme sans le nommer explicitement : la redéfinition de méthode (Module 3) est la brique de base qui rend le polymorphisme possible.</p>

<pre><code class="language-php">&lt;?php

class Chien {
    public function faireDuBruit() { return "Wouf !"; }
}

class Chat {
    public function faireDuBruit() { return "Miaou !"; }
}

function faireParler($animal) {
    echo $animal->faireDuBruit(); // Même appel, résultat différent selon l'objet
}

faireParler(new Chien()); // "Wouf !"
faireParler(new Chat());  // "Miaou !"</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module4-chap11/polymorphisme-concept.png" alt="Le même appel faireDuBruit() produisant Wouf pour un objet Chien et Miaou pour un objet Chat, illustrant qu'un même appel de méthode peut avoir des résultats différents selon le type réel de l'objet" />
  <figcaption>Figure 1 : Le même appel de méthode, des résultats différents selon l'objet</figcaption>
</figure>

<h2>L'intérêt du polymorphisme</h2>

<p>La fonction <code>faireParler()</code> n'a pas besoin de savoir si elle reçoit un Chien ou un Chat : elle fait confiance à l'objet pour savoir comment réagir. Le code appelant reste simple, même si de nouveaux types d'animaux sont ajoutés plus tard.</p>

<p>C'est un changement de perspective important par rapport à la programmation procédurale classique, où l'on écrirait plutôt un <code>if</code>/<code>else</code> ou un <code>switch</code> pour tester le type de l'animal et choisir le bon comportement. Avec le polymorphisme, cette logique de choix disparaît du code appelant : chaque classe sait elle-même comment réagir, et <code>faireParler()</code> n'a jamais besoin d'être modifiée pour accepter un nouveau type d'animal.</p>
HTML;
$update->execute(['content' => $content, 'id' => 39]);
echo "✓ Théorie 39\n";

// ================================================================
// Théorie 40 : Polymorphisme par héritage
// ================================================================
$content = <<<'HTML'
<h2>Parcourir une hiérarchie de classes</h2>

<p>Une forme courante de polymorphisme : une liste d'objets de classes filles différentes, toutes héritant d'une même classe parente, parcourue avec la même boucle. C'est la rencontre directe entre la classe abstraite (Module 3) et le polymorphisme : la méthode abstraite garantit que chaque classe fille a bien implémenté <code>faireDuBruit()</code>, et le polymorphisme permet de les appeler toutes de façon identique.</p>

<pre><code class="language-php">&lt;?php

abstract class Animal {
    abstract public function faireDuBruit();
}

class Chien extends Animal {
    public function faireDuBruit() { return "Wouf !"; }
}

class Chat extends Animal {
    public function faireDuBruit() { return "Miaou !"; }
}

$animaux = [new Chien(), new Chat(), new Chien()];

foreach ($animaux as $animal) {
    echo $animal->faireDuBruit(); // Chaque objet répond à sa façon
}</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module4-chap11/polymorphisme-heritage.png" alt="Une boucle foreach parcourant un tableau d'objets Chien et Chat héritant d'Animal, chaque appel à faireDuBruit() produisant un résultat différent selon le type réel de l'objet" />
  <figcaption>Figure 1 : Une seule boucle, un comportement différent par objet</figcaption>
</figure>

<p>Remarquez la puissance de ce code : la boucle <code>foreach</code> ne contient aucune logique spécifique à <code>Chien</code> ou à <code>Chat</code>. Si demain une classe <code>Vache extends Animal</code> est ajoutée, elle rejoindra simplement le tableau <code>$animaux</code> et la même boucle continuera de fonctionner sans la moindre modification.</p>
HTML;
$update->execute(['content' => $content, 'id' => 40]);
echo "✓ Théorie 40\n";

// ================================================================
// Théorie 41 : Polymorphisme par interface
// ================================================================
$content = <<<'HTML'
<h2>Le polymorphisme sans lien de parenté</h2>

<p>Le polymorphisme fonctionne aussi entre classes qui n'ont <strong>aucun lien d'héritage</strong>, tant qu'elles implémentent la même interface. C'est la deuxième voie vers le polymorphisme, complémentaire de celle par héritage vue à l'instant : là où <code>Chien</code> et <code>Chat</code> partageaient un ancêtre commun <code>Animal</code>, <code>CarteBancaire</code> et <code>Paypal</code> n'ont rien en commun sinon leur interface.</p>

<pre><code class="language-php">&lt;?php

interface Payable {
    public function payer($montant);
}

class CarteBancaire implements Payable {
    public function payer($montant) { return "Carte : $montant€"; }
}

class Paypal implements Payable {
    public function payer($montant) { return "Paypal : $montant€"; }
}

$moyensDePaiement = [new CarteBancaire(), new Paypal()];

foreach ($moyensDePaiement as $moyen) {
    echo $moyen->payer(20); // Fonctionne quel que soit le type réel
}</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module4-chap11/polymorphisme-interface.png" alt="Un tableau contenant des objets CarteBancaire et Paypal sans lien d'héritage entre eux, mais partageant l'interface Payable, parcouru par une boucle appelant payer() sur chacun" />
  <figcaption>Figure 1 : Des classes sans lien de parenté, uniformisées par une interface commune</figcaption>
</figure>

<h2>Pourquoi c'est puissant</h2>

<p>On peut ajouter un nouveau moyen de paiement (ex: Bitcoin) sans jamais modifier le code qui les utilise, tant qu'il implémente <code>Payable</code>.</p>

<p>Cette forme de polymorphisme est souvent la plus utile en pratique, car dans un vrai projet, les classes qui doivent collaborer n'ont pas toujours de lien de parenté naturel. Un système de paiement, un système d'export de documents, un système de notifications : dans chaque cas, l'interface permet d'unifier des classes qui n'ont techniquement rien à voir les unes avec les autres, tout en gardant le code appelant simple et stable.</p>
HTML;
$update->execute(['content' => $content, 'id' => 41]);
echo "✓ Théorie 41\n";

// ================================================================
// Théorie 42 : Type hinting et vérification de type
// ================================================================
$content = <<<'HTML'
<h2>Restreindre les types acceptés</h2>

<p>Le <strong>type hinting</strong> permet d'indiquer, dans la signature d'une méthode, quel type d'objet est attendu — généralement une interface ou une classe abstraite pour profiter du polymorphisme.</p>

<pre><code class="language-php">&lt;?php

interface Payable {
    public function payer($montant);
}

function effectuerPaiement(Payable $moyen, $montant) {
    echo $moyen->payer($montant);
}

effectuerPaiement(new CarteBancaire(), 20); // OK
effectuerPaiement(new Paypal(), 20);        // OK aussi
// effectuerPaiement("texte", 20);          // Erreur : ne respecte pas Payable</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module4-chap11/type-hinting.png" alt="La fonction effectuerPaiement(Payable $moyen, $montant) acceptant des objets CarteBancaire et Paypal qui respectent l'interface Payable, mais rejetant une simple chaîne de texte qui ne l'implémente pas" />
  <figcaption>Figure 1 : Le type hinting garantit que seuls les objets compatibles sont acceptés</figcaption>
</figure>

<p>Sans ce type hinting, la fonction <code>effectuerPaiement()</code> accepterait n'importe quelle valeur, y compris un texte ou un nombre sans aucune méthode <code>payer()</code> — l'erreur ne surviendrait qu'au moment de l'appel <code>$moyen->payer($montant)</code>, avec un message confus. En précisant <code>Payable $moyen</code>, PHP vérifie la compatibilité <strong>avant</strong> même d'entrer dans la fonction, et produit une erreur beaucoup plus claire, désignant exactement l'argument fautif.</p>

<h2>Vérifier un type avec instanceof</h2>

<p>L'opérateur <code>instanceof</code> permet de vérifier, au cas par cas, si un objet respecte un type donné.</p>

<pre><code class="language-php">&lt;?php

if ($moyen instanceof Payable) {
    echo "Ce moyen de paiement est utilisable.";
}</code></pre>

<p><code>instanceof</code> est surtout utile quand le type hinting seul ne suffit pas — par exemple pour adapter un comportement selon le type réel reçu, ou pour vérifier une variable dont le type n'est pas garanti à l'avance. Il complète le type hinting sans le remplacer : préférez toujours restreindre le type dans la signature quand c'est possible, et réservez <code>instanceof</code> aux cas où une vérification ponctuelle est réellement nécessaire.</p>
HTML;
$update->execute(['content' => $content, 'id' => 42]);
echo "✓ Théorie 42\n";

echo "\n=== Module 4 entièrement enrichi ===\n";
