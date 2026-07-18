<?php

/**
 * Création du contenu du Module 4 (Polymorphisme et Interfaces) : les 2
 * chapitres existaient en base (chapitres id 10, 11) mais étaient
 * entièrement vides. Contenu écrit directement en HTML avec emplacements
 * d'illustrations (voir docs/ILLUSTRATIONS-POO-CHAPITRE{10,11}.md).
 *
 * Usage : php database/seed_module4_content.php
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

echo "=== Création du contenu Module 4 (Polymorphisme et Interfaces) ===\n\n";

$insertTheory = $pdo->prepare(
    "INSERT INTO theories (chapitre_id, title, content, order_index, estimated_time)
    VALUES (:chapitre_id, :title, :content, :order_index, :estimated_time)"
);

$insertExercice = $pdo->prepare(
    "INSERT INTO exercices (chapitre_id, title, description, instructions, starter_code, solution_code, difficulty, points, order_index)
    VALUES (:chapitre_id, :title, :description, :instructions, :starter_code, :solution_code, :difficulty, :points, :order_index)"
);

// ================================================================
// CHAPITRE 10 : Les interfaces
// ================================================================

$theory = '<h2>Un contrat, sans aucune implémentation</h2>'
    . "\n\n<p>Une <strong>interface</strong> définit une liste de méthodes qu'une classe s'engage à fournir, sans en donner le code. C'est un pur <strong>contrat</strong>.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

interface Payable {
    public function payer($montant);
}
PHP)
    . "\n\n"
    . <<<'HTML'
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
HTML;

$insertTheory->execute([
    'chapitre_id' => 10,
    'title' => "Définition et rôle d'une interface",
    'content' => $theory,
    'order_index' => 1,
    'estimated_time' => 12,
]);

$theory = '<h2>Signer le contrat avec implements</h2>'
    . "\n\n<p>Une classe utilise le mot-clé <code>implements</code> pour s'engager à respecter une interface. Elle doit alors fournir <strong>toutes</strong> les méthodes déclarées.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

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
}
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module4-chap10/interface-implements.png" alt="Interface Payable implémentée différemment par CarteBancaire et Paypal, chacune fournissant sa propre version de la méthode payer()" />
  <figcaption>Figure 1 : Deux classes très différentes respectant le même contrat Payable</figcaption>
</figure>

<h2>Une méthode manquante ?</h2>

<p>Si une classe <code>implements</code> une interface sans fournir toutes ses méthodes, PHP génère une <strong>erreur fatale</strong> à l'exécution.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => 10,
    'title' => 'Implémentation avec implements',
    'content' => $theory,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory = '<h2>Implémenter plusieurs interfaces à la fois</h2>'
    . "\n\n<p>Contrairement à l'héritage (une seule classe parente possible avec <code>extends</code>), une classe peut implémenter <strong>plusieurs interfaces</strong> en même temps, séparées par des virgules.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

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
}
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module4-chap10/interfaces-multiples.png" alt="Une seule classe CarteBancaire implémentant simultanément deux interfaces Payable et Remboursable, avec les deux méthodes correspondantes" />
  <figcaption>Figure 1 : Une classe peut respecter plusieurs contrats à la fois</figcaption>
</figure>

<h2>Une grande liberté de conception</h2>

<p>Cette possibilité permet de combiner des "capacités" indépendantes (payable, exportable, notifiable...) sans les contraintes du modèle d'héritage simple.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => 10,
    'title' => 'Interfaces multiples',
    'content' => $theory,
    'order_index' => 3,
    'estimated_time' => 10,
]);

$theory = '<h2>Deux outils différents, deux usages différents</h2>'
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-medium">
  <img src="/images/module4-chap10/interface-vs-abstraite.png" alt="Tableau comparatif entre une interface (aucune implémentation, une classe peut en implémenter plusieurs) et une classe abstraite (peut contenir du code partagé, une classe ne peut en étendre qu'une seule)" />
  <figcaption>Figure 1 : Interface et classe abstraite, deux outils complémentaires</figcaption>
</figure>
HTML
    . "\n\n<table>\n<thead>\n<tr><th>Interface</th><th>Classe abstraite</th></tr>\n</thead>\n<tbody>\n"
    . "<tr><td>Aucune implémentation (juste des signatures)</td><td>Peut contenir des méthodes déjà implémentées</td></tr>\n"
    . "<tr><td>Une classe peut en implémenter plusieurs</td><td>Une classe ne peut en étendre qu'une seule</td></tr>\n"
    . "<tr><td>Définit uniquement un contrat</td><td>Définit un contrat + du code partagé</td></tr>\n"
    . "</tbody>\n</table>\n\n"
    . '<h2>Comment choisir ?</h2>'
    . "\n\n<ul>\n"
    . "<li>Utilisez une <strong>interface</strong> pour garantir qu'un ensemble de classes très différentes offrent une capacité commune (ex: Payable, Exportable)</li>\n"
    . "<li>Utilisez une <strong>classe abstraite</strong> quand les classes filles partagent aussi du code, pas seulement une signature</li>\n"
    . "<li>Les deux sont souvent combinés dans un même projet</li>\n"
    . "</ul>";

$insertTheory->execute([
    'chapitre_id' => 10,
    'title' => 'Interfaces vs classes abstraites',
    'content' => $theory,
    'order_index' => 4,
    'estimated_time' => 10,
]);

echo "✓ Chapitre 10 : 4 théories créées\n";

$insertExercice->execute([
    'chapitre_id' => 10,
    'title' => 'Créer une interface Payable pour différents modes de paiement',
    'description' => "Mettez en pratique une interface implémentée par plusieurs classes de paiement différentes.",
    'instructions' => 'Créez une interface Payable avec payer($montant), puis CarteBancaire et Paypal qui l\'implémentent chacune différemment.',
    'starter_code' => <<<'PHP'
<?php

interface Payable {
    // TODO: Déclarer la méthode payer($montant)
}

class CarteBancaire implements Payable {
    // TODO: Implémenter payer($montant) -> "Paiement de [montant]€ par carte"
}

class Paypal implements Payable {
    // TODO: Implémenter payer($montant) -> "Paiement de [montant]€ via Paypal"
}

// Test
$carte = new CarteBancaire();
echo $carte->payer(50);
PHP,
    'solution_code' => <<<'PHP'
<?php

interface Payable {
    public function payer($montant);
}

class CarteBancaire implements Payable {
    public function payer($montant) {
        return "Paiement de " . $montant . "€ par carte";
    }
}

class Paypal implements Payable {
    public function payer($montant) {
        return "Paiement de " . $montant . "€ via Paypal";
    }
}

// Test
$carte = new CarteBancaire();
echo $carte->payer(50);
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => 10,
    'title' => 'Implémenter une interface Exportable pour différents formats',
    'description' => "Mettez en pratique une interface pour uniformiser des formats d'export différents.",
    'instructions' => 'Créez une interface Exportable avec exporter(), puis ExportCSV et ExportJSON qui l\'implémentent différemment.',
    'starter_code' => <<<'PHP'
<?php

interface Exportable {
    // TODO: Déclarer la méthode exporter()
}

class ExportCSV implements Exportable {
    // TODO: Implémenter exporter() -> "Export au format CSV"
}

class ExportJSON implements Exportable {
    // TODO: Implémenter exporter() -> "Export au format JSON"
}

// Test
$export = new ExportJSON();
echo $export->exporter();
PHP,
    'solution_code' => <<<'PHP'
<?php

interface Exportable {
    public function exporter();
}

class ExportCSV implements Exportable {
    public function exporter() {
        return "Export au format CSV";
    }
}

class ExportJSON implements Exportable {
    public function exporter() {
        return "Export au format JSON";
    }
}

// Test
$export = new ExportJSON();
echo $export->exporter();
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 2,
]);

$insertExercice->execute([
    'chapitre_id' => 10,
    'title' => 'Créer des interfaces pour un système de messagerie',
    'description' => "Mettez en pratique l'implémentation de plusieurs interfaces par une même classe.",
    'instructions' => 'Créez deux interfaces Envoyable (envoyer()) et Lisible (lire()), puis une classe Message qui implémente les deux.',
    'starter_code' => <<<'PHP'
<?php

interface Envoyable {
    // TODO: Déclarer envoyer()
}

interface Lisible {
    // TODO: Déclarer lire()
}

class Message implements Envoyable, Lisible {
    public $contenu;

    // TODO: Implémenter envoyer() -> "Message envoyé"
    // TODO: Implémenter lire() -> retourne $this->contenu
}

// Test
$message = new Message();
$message->contenu = "Bonjour !";
echo $message->envoyer();
echo $message->lire();
PHP,
    'solution_code' => <<<'PHP'
<?php

interface Envoyable {
    public function envoyer();
}

interface Lisible {
    public function lire();
}

class Message implements Envoyable, Lisible {
    public $contenu;

    public function envoyer() {
        return "Message envoyé";
    }

    public function lire() {
        return $this->contenu;
    }
}

// Test
$message = new Message();
$message->contenu = "Bonjour !";
echo $message->envoyer();
echo $message->lire();
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 3,
]);

echo "✓ Chapitre 10 : 3 exercices créés\n\n";

// ================================================================
// CHAPITRE 11 : Polymorphisme
// ================================================================

$theory = '<h2>Une même méthode, des comportements différents</h2>'
    . '<p>Le <strong>polymorphisme</strong> (« plusieurs formes ») désigne la capacité d\'appeler la même méthode sur des objets de classes différentes, chacun réagissant à sa manière.</p>'
    . codeBlock(<<<'PHP'
<?php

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
faireParler(new Chat());  // "Miaou !"
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module4-chap11/polymorphisme-concept.png" alt="Le même appel faireDuBruit() produisant Wouf pour un objet Chien et Miaou pour un objet Chat, illustrant qu'un même appel de méthode peut avoir des résultats différents selon le type réel de l'objet" />
  <figcaption>Figure 1 : Le même appel de méthode, des résultats différents selon l'objet</figcaption>
</figure>

<h2>L'intérêt du polymorphisme</h2>

<p>La fonction <code>faireParler()</code> n'a pas besoin de savoir si elle reçoit un Chien ou un Chat : elle fait confiance à l'objet pour savoir comment réagir. Le code appelant reste simple, même si de nouveaux types d'animaux sont ajoutés plus tard.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => 11,
    'title' => 'Le concept de polymorphisme en POO',
    'content' => $theory,
    'order_index' => 1,
    'estimated_time' => 12,
]);

$theory = '<h2>Parcourir une hiérarchie de classes</h2>'
    . "\n\n<p>Une forme courante de polymorphisme : une liste d'objets de classes filles différentes, toutes héritant d'une même classe parente, parcourue avec la même boucle.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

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
}
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module4-chap11/polymorphisme-heritage.png" alt="Une boucle foreach parcourant un tableau d'objets Chien et Chat héritant d'Animal, chaque appel à faireDuBruit() produisant un résultat différent selon le type réel de l'objet" />
  <figcaption>Figure 1 : Une seule boucle, un comportement différent par objet</figcaption>
</figure>
HTML;

$insertTheory->execute([
    'chapitre_id' => 11,
    'title' => 'Polymorphisme par héritage',
    'content' => $theory,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory = '<h2>Le polymorphisme sans lien de parenté</h2>'
    . "\n\n<p>Le polymorphisme fonctionne aussi entre classes qui n'ont <strong>aucun lien d'héritage</strong>, tant qu'elles implémentent la même interface.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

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
}
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module4-chap11/polymorphisme-interface.png" alt="Un tableau contenant des objets CarteBancaire et Paypal sans lien d'héritage entre eux, mais partageant l'interface Payable, parcouru par une boucle appelant payer() sur chacun" />
  <figcaption>Figure 1 : Des classes sans lien de parenté, uniformisées par une interface commune</figcaption>
</figure>

<h2>Pourquoi c'est puissant</h2>

<p>On peut ajouter un nouveau moyen de paiement (ex: Bitcoin) sans jamais modifier le code qui les utilise, tant qu'il implémente <code>Payable</code>.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => 11,
    'title' => 'Polymorphisme par interface',
    'content' => $theory,
    'order_index' => 3,
    'estimated_time' => 12,
]);

$theory = '<h2>Restreindre les types acceptés</h2>'
    . "\n\n<p>Le <strong>type hinting</strong> permet d'indiquer, dans la signature d'une méthode, quel type d'objet est attendu — généralement une interface ou une classe abstraite pour profiter du polymorphisme.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

interface Payable {
    public function payer($montant);
}

function effectuerPaiement(Payable $moyen, $montant) {
    echo $moyen->payer($montant);
}

effectuerPaiement(new CarteBancaire(), 20); // OK
effectuerPaiement(new Paypal(), 20);        // OK aussi
// effectuerPaiement("texte", 20);          // Erreur : ne respecte pas Payable
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module4-chap11/type-hinting.png" alt="La fonction effectuerPaiement(Payable $moyen, $montant) acceptant des objets CarteBancaire et Paypal qui respectent l'interface Payable, mais rejetant une simple chaîne de texte qui ne l'implémente pas" />
  <figcaption>Figure 1 : Le type hinting garantit que seuls les objets compatibles sont acceptés</figcaption>
</figure>

<h2>Vérifier un type avec instanceof</h2>

<p>L'opérateur <code>instanceof</code> permet de vérifier, au cas par cas, si un objet respecte un type donné.</p>
HTML
    . "\n\n"
    . codeBlock(<<<'PHP'
<?php

if ($moyen instanceof Payable) {
    echo "Ce moyen de paiement est utilisable.";
}
PHP);

$insertTheory->execute([
    'chapitre_id' => 11,
    'title' => 'Type hinting et vérification de type',
    'content' => $theory,
    'order_index' => 4,
    'estimated_time' => 12,
]);

echo "✓ Chapitre 11 : 4 théories créées\n";

$insertExercice->execute([
    'chapitre_id' => 11,
    'title' => 'Créer un système polymorphe de calcul de salaires',
    'description' => "Mettez en pratique le polymorphisme par héritage sur un calcul métier.",
    'instructions' => 'Employe est abstraite avec calculerSalaire() abstraite. CDI et Freelance l\'implémentent différemment. Parcourez un tableau des deux types avec une seule boucle.',
    'starter_code' => <<<'PHP'
<?php

abstract class Employe {
    public $nom;

    // TODO: Déclarer calculerSalaire() comme méthode abstraite
}

class CDI extends Employe {
    public $salaireFixe;

    // TODO: Implémenter calculerSalaire() -> retourne $salaireFixe
}

class Freelance extends Employe {
    public $tauxJournalier;
    public $joursTravailles;

    // TODO: Implémenter calculerSalaire() -> tauxJournalier * joursTravailles
}

// Test : parcourir un tableau des deux types avec la même boucle
$employes = [];
foreach ($employes as $employe) {
    echo $employe->nom . " : " . $employe->calculerSalaire() . "€";
}
PHP,
    'solution_code' => <<<'PHP'
<?php

abstract class Employe {
    public $nom;

    abstract public function calculerSalaire();
}

class CDI extends Employe {
    public $salaireFixe;

    public function calculerSalaire() {
        return $this->salaireFixe;
    }
}

class Freelance extends Employe {
    public $tauxJournalier;
    public $joursTravailles;

    public function calculerSalaire() {
        return $this->tauxJournalier * $this->joursTravailles;
    }
}

// Test
$cdi = new CDI();
$cdi->nom = "Alice";
$cdi->salaireFixe = 3000;

$freelance = new Freelance();
$freelance->nom = "Bob";
$freelance->tauxJournalier = 400;
$freelance->joursTravailles = 10;

$employes = [$cdi, $freelance];
foreach ($employes as $employe) {
    echo $employe->nom . " : " . $employe->calculerSalaire() . "€";
}
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => 11,
    'title' => 'Implémenter un gestionnaire de médias polymorphe',
    'description' => "Mettez en pratique le polymorphisme par interface entre classes sans lien de parenté.",
    'instructions' => 'Créez une interface Lisible avec lire(), puis Video et Audio (aucun lien d\'héritage entre elles) qui l\'implémentent. Parcourez un tableau des deux avec une seule boucle.',
    'starter_code' => <<<'PHP'
<?php

interface Lisible {
    // TODO: Déclarer lire()
}

class Video implements Lisible {
    public $titre;

    // TODO: Implémenter lire() -> "Lecture de la vidéo : [titre]"
}

class Audio implements Lisible {
    public $titre;

    // TODO: Implémenter lire() -> "Lecture audio : [titre]"
}

// Test
$medias = [];
foreach ($medias as $media) {
    echo $media->lire();
}
PHP,
    'solution_code' => <<<'PHP'
<?php

interface Lisible {
    public function lire();
}

class Video implements Lisible {
    public $titre;

    public function lire() {
        return "Lecture de la vidéo : " . $this->titre;
    }
}

class Audio implements Lisible {
    public $titre;

    public function lire() {
        return "Lecture audio : " . $this->titre;
    }
}

// Test
$video = new Video();
$video->titre = "Tutoriel PHP";

$audio = new Audio();
$audio->titre = "Podcast POO";

$medias = [$video, $audio];
foreach ($medias as $media) {
    echo $media->lire();
}
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 2,
]);

$insertExercice->execute([
    'chapitre_id' => 11,
    'title' => 'Créer un système de tri avec différents algorithmes',
    'description' => "Mettez en pratique le polymorphisme par interface pour rendre un algorithme interchangeable.",
    'instructions' => 'Créez une interface TrieStrategie avec trier($tableau), puis TriCroissant et TriDecroissant qui l\'implémentent différemment.',
    'starter_code' => <<<'PHP'
<?php

interface TrieStrategie {
    // TODO: Déclarer trier($tableau)
}

class TriCroissant implements TrieStrategie {
    // TODO: Implémenter trier($tableau) avec sort()
}

class TriDecroissant implements TrieStrategie {
    // TODO: Implémenter trier($tableau) avec rsort()
}

// Test
$strategie = new TriCroissant();
$nombres = [5, 2, 8, 1];
print_r($strategie->trier($nombres));
PHP,
    'solution_code' => <<<'PHP'
<?php

interface TrieStrategie {
    public function trier($tableau);
}

class TriCroissant implements TrieStrategie {
    public function trier($tableau) {
        sort($tableau);
        return $tableau;
    }
}

class TriDecroissant implements TrieStrategie {
    public function trier($tableau) {
        rsort($tableau);
        return $tableau;
    }
}

// Test
$strategie = new TriCroissant();
$nombres = [5, 2, 8, 1];
print_r($strategie->trier($nombres)); // [1, 2, 5, 8]
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 3,
]);

echo "✓ Chapitre 11 : 3 exercices créés\n";

echo "\n=== Création du Module 4 terminée ===\n";
