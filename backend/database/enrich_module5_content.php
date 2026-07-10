<?php

/**
 * Enrichissement du contenu du Module 5 - chapitres 12 (Traits) et 13 (Namespaces).
 *
 * Usage : php database/enrich_module5_content.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$pdo = Database::getConnection();
$update = $pdo->prepare("UPDATE theories SET content = :content WHERE id = :id");

echo "=== Enrichissement Module 5 - chapitres 12 et 13 ===\n\n";

// ================================================================
// Théorie 43 : Qu'est-ce qu'un trait et pourquoi l'utiliser
// ================================================================
$content = <<<'HTML'
<h2>Réutiliser du code entre classes sans lien de parenté</h2>

<p>PHP ne permet pas l'héritage multiple (une classe ne peut avoir qu'un seul <code>extends</code>). Les <strong>traits</strong> résolvent ce problème : ils permettent d'injecter un ensemble de méthodes réutilisables dans n'importe quelle classe, peu importe sa hiérarchie.</p>

<pre><code class="language-php">&lt;?php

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

// Deux classes sans aucun lien de parenté, mais qui partagent log()</code></pre>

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

<p>Le mot "horizontal" employé ici n'est pas anodin. L'héritage (Module 3) organise les classes verticalement, de la plus générale à la plus spécifique : un Chien EST UN Animal. Mais <code>Commande</code> et <code>Utilisateur</code> n'ont clairement aucune relation "est un" entre elles — elles partagent simplement une capacité pratique (journaliser des messages). Les traits permettent précisément de partager ce genre de capacité transversale, sans forcer une fausse relation de parenté juste pour réutiliser du code.</p>
HTML;
$update->execute(['content' => $content, 'id' => 43]);
echo "✓ Théorie 43\n";

// ================================================================
// Théorie 44 : Syntaxe et utilisation des traits
// ================================================================
$content = <<<'HTML'
<h2>Déclarer et utiliser un trait</h2>

<p>Un trait se déclare avec le mot-clé <code>trait</code>, puis s'insère dans une classe avec <code>use</code>.</p>

<pre><code class="language-php">&lt;?php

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
echo $article->getDateCreation();</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module5-chap12/trait-syntaxe.png" alt="Schéma montrant le trait Timestampable avec ses propriétés et méthodes inséré dans la classe Article via le mot-clé use, rendant ses méthodes directement disponibles sur les objets Article" />
  <figcaption>Figure 1 : use insère les méthodes et propriétés du trait directement dans la classe</figcaption>
</figure>

<h2>Comme si le code était copié</h2>

<p>Tout se passe comme si les méthodes et propriétés du trait étaient copiées directement dans la classe qui l'utilise. On peut en utiliser <strong>plusieurs</strong> à la fois, séparés par des virgules.</p>

<p>Cette image du "copier-coller automatique" est la bonne façon de penser un trait : après l'instruction <code>use Timestampable;</code>, la classe <code>Article</code> se comporte exactement comme si vous aviez recopié à la main les propriétés <code>$creeLe</code> et les méthodes <code>initialiserDate()</code>/<code>getDateCreation()</code> directement dans son corps — sauf que PHP le fait pour vous, dans une seule source de vérité partagée par toutes les classes qui l'utilisent.</p>
HTML;
$update->execute(['content' => $content, 'id' => 44]);
echo "✓ Théorie 44\n";

// ================================================================
// Théorie 45 : Résolution de conflits entre traits
// ================================================================
$content = <<<'HTML'
<h2>Quand deux traits se disputent une méthode</h2>

<p>Si deux traits utilisés dans la même classe définissent une méthode portant le <strong>même nom</strong>, PHP ne sait pas laquelle choisir : il faut résoudre le conflit explicitement.</p>

<pre><code class="language-php">&lt;?php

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
echo $obj->saluerB(); // "Salut depuis B"</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module5-chap12/trait-conflits.png" alt="Deux traits A et B définissant chacun une méthode saluer() en conflit dans MaClasse, résolu avec insteadof pour choisir A::saluer et as pour renommer B::saluer en saluerB" />
  <figcaption>Figure 1 : insteadof et as résolvent les conflits entre traits</figcaption>
</figure>

<p>Ce conflit est en réalité le prix à payer pour la flexibilité des traits : PHP ne choisit jamais silencieusement une version au hasard, il refuse le code tant que le conflit n'est pas résolu explicitement. C'est cohérent avec un principe déjà rencontré (les méthodes abstraites, Module 3) : PHP préfère systématiquement une erreur visible et immédiate à un comportement ambigu qui ne se révélerait qu'à l'exécution.</p>
HTML;
$update->execute(['content' => $content, 'id' => 45]);
echo "✓ Théorie 45\n";

// ================================================================
// Théorie 46 : Cas d'usage appropriés pour les traits
// ================================================================
$content = <<<'HTML'
<h2>Trait ou héritage ?</h2>

<figure class="theory-image size-medium">
  <img src="/images/module5-chap12/trait-cas-usage.png" alt="Tableau comparatif : utiliser l'héritage pour une relation est-un (Chien est un Animal), utiliser un trait pour une capacité partagée sans lien logique (Loggable, Timestampable applicables à des classes très différentes)" />
  <figcaption>Figure 1 : Choisir entre héritage et trait selon la nature de la relation</figcaption>
</figure>

<h2>Utilisez l'héritage quand...</h2>

<ul><li>Il existe une vraie relation "est un" (un Chien EST UN Animal)</li></ul>

<h2>Utilisez un trait quand...</h2>

<ul>
<li>Vous voulez partager une <strong>capacité</strong> entre des classes qui n'ont rien à voir entre elles (Commande, Utilisateur, Produit peuvent tous être Loggable)</li>
<li>La relation "est un" n'a pas de sens ("un Article est un Timestampable" sonne étrange, contrairement à "un Article possède un horodatage")</li>
</ul>

<p>Ce chapitre boucle une réflexion entamée au Module 3 : le test de la phrase "est un" vous avait déjà servi à valider un héritage. Il vous sert maintenant, en creux, à repérer les cas où l'héritage serait un mauvais choix — et où un trait exprime bien mieux l'intention réelle du code. Retenez ce réflexe pour la suite de votre parcours : à chaque fois que vous hésitez entre <code>extends</code> et <code>use</code>, formulez la phrase "est un" et laissez-la trancher.</p>
HTML;
$update->execute(['content' => $content, 'id' => 46]);
echo "✓ Théorie 46\n";

// ================================================================
// Théorie 47 : Introduction aux namespaces
// ================================================================
$content = <<<'HTML'
<h2>Éviter les collisions de noms</h2>

<p>Un <strong>namespace</strong> (espace de noms) regroupe des classes sous un préfixe, un peu comme un dossier range des fichiers. Deux classes portant le même nom peuvent coexister si elles sont dans des namespaces différents.</p>

<pre><code class="language-php">&lt;?php

namespace App\Models;

class User {
    // Représente un utilisateur de l'application
}</code></pre>

<pre><code class="language-php">&lt;?php

namespace App\Admin;

class User {
    // Représente un compte administrateur - même nom, autre namespace !
}</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module5-chap13/namespace-concept.png" alt="Deux classes portant le même nom User coexistant sans conflit car placées dans deux namespaces différents, App\\Models et App\\Admin, représentés comme deux dossiers séparés" />
  <figcaption>Figure 1 : Deux classes User coexistent grâce à des namespaces différents</figcaption>
</figure>

<h2>Sans namespace</h2>

<p>Sans cette organisation, deux classes du même nom entreraient directement en conflit et PHP refuserait de charger le second fichier.</p>

<p>Ce problème devient très concret dès qu'un projet grandit ou utilise des bibliothèques externes : le nom <code>User</code> est tellement courant qu'il y a de fortes chances qu'une bibliothèque tierce déclare, elle aussi, sa propre classe <code>User</code>. Sans namespace, impossible de faire coexister la vôtre et la sienne dans le même projet. Avec des namespaces, <code>App\Models\User</code> et <code>VendorLib\User</code> ne se marchent jamais dessus, exactement comme deux fichiers <code>index.php</code> peuvent coexister dans deux dossiers différents sans conflit.</p>
HTML;
$update->execute(['content' => $content, 'id' => 47]);
echo "✓ Théorie 47\n";

// ================================================================
// Théorie 48 : Déclaration et utilisation avec use
// ================================================================
$content = <<<'HTML'
<h2>Déclarer un namespace</h2>

<p>La déclaration <code>namespace</code> doit être la toute première instruction du fichier PHP (avant même une éventuelle classe).</p>

<pre><code class="language-php">&lt;?php

namespace App\Services;

class MailerService {
    // ...
}</code></pre>

<h2>Importer une classe avec use</h2>

<p>Pour utiliser une classe d'un autre namespace sans réécrire son chemin complet à chaque fois, on l'importe avec <code>use</code>.</p>

<pre><code class="language-php">&lt;?php

namespace App\Controllers;

use App\Services\MailerService;

class AuthController {
    public function register() {
        $mailer = new MailerService(); // Plus besoin d'écrire App\Services\MailerService
    }
}</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module5-chap13/namespace-use.png" alt="Le fichier AuthController.php déclarant namespace App\\Controllers puis important MailerService via use App\\Services\\MailerService, permettant de l'utiliser simplement comme MailerService dans le code" />
  <figcaption>Figure 1 : use importe une classe pour l'utiliser sans son chemin complet</figcaption>
</figure>

<p>Sans cet import, il faudrait écrire <code>new \App\Services\MailerService()</code> à chaque utilisation dans le fichier — parfaitement fonctionnel, mais lourd à lire dès que la classe est utilisée plusieurs fois. L'instruction <code>use</code> en haut du fichier fait ce travail une seule fois pour tout le fichier : c'est une convention de lisibilité autant qu'une nécessité technique.</p>
HTML;
$update->execute(['content' => $content, 'id' => 48]);
echo "✓ Théorie 48\n";

// ================================================================
// Théorie 49 : Organisation des fichiers et autoloading
// ================================================================
$content = <<<'HTML'
<h2>Le namespace reflète la structure des dossiers</h2>

<p>Par convention, un namespace <code>App\Services\MailerService</code> correspond au fichier situé dans <code>src/Services/MailerService.php</code>. Cette correspondance permet à PHP de <strong>charger automatiquement</strong> le bon fichier quand la classe est utilisée (autoloading), sans avoir à écrire un <code>require</code> pour chaque fichier.</p>

<figure class="theory-image size-large">
  <img src="/images/module5-chap13/organisation-fichiers.png" alt="Arborescence de dossiers src/Models, src/Services, src/Controllers correspondant exactement aux namespaces App\\Models, App\\Services, App\\Controllers, avec des flèches reliant chaque namespace à son dossier" />
  <figcaption>Figure 1 : La structure des dossiers reflète exactement la structure des namespaces</figcaption>
</figure>

<h2>Pourquoi c'est important</h2>

<ul>
  <li>Plus besoin d'écrire des dizaines de <code>require_once</code> manuellement</li>
  <li>Le code reste organisé et prévisible : on sait où chercher une classe d'après son namespace</li>
</ul>

<p>Ce dernier point est peut-être le plus précieux au quotidien : dans un projet de plusieurs centaines de fichiers, retrouver la classe <code>App\Services\Auth\TokenService</code> ne demande aucune recherche — son chemin se déduit directement de son nom : <code>src/Services/Auth/TokenService.php</code>. Cette prévisibilité, gratuite une fois la convention respectée, fait gagner un temps considérable à quiconque explore un projet PHP pour la première fois — vous y compris, sur ce projet.</p>
HTML;
$update->execute(['content' => $content, 'id' => 49]);
echo "✓ Théorie 49\n";

// ================================================================
// Théorie 50 : Standards PSR-4 basics
// ================================================================
$content = <<<'HTML'
<h2>Un standard partagé par toute la communauté PHP</h2>

<p><strong>PSR-4</strong> est une convention qui définit précisément comment faire correspondre un namespace à un chemin de fichier. Composer (le gestionnaire de dépendances PHP) sait lire cette convention pour générer un autoloader automatique.</p>

<pre><code class="language-php">{
    "autoload": {
        "psr-4": {
            "App\\": "src/"
        }
    }
}</code></pre>

<figure class="theory-image size-medium">
  <img src="/images/module5-chap13/psr4-standard.png" alt="Schéma montrant la configuration composer.json associant le préfixe de namespace App\\ au dossier src/, avec une flèche montrant que App\\Services\\MailerService correspond au fichier src/Services/MailerService.php" />
  <figcaption>Figure 1 : PSR-4 fait correspondre un préfixe de namespace à un dossier racine</figcaption>
</figure>

<h2>Ce que ça change au quotidien</h2>

<p>Une fois configuré, il suffit d'écrire <code>use App\Services\MailerService;</code> : Composer se charge de trouver et charger le bon fichier automatiquement, où qu'il soit dans le projet.</p>

<p>Le "PSR" de PSR-4 signifie "PHP Standard Recommendation" : ce n'est pas une règle imposée par PHP lui-même, mais une convention adoptée collectivement par l'écosystème PHP pour que tous les projets s'organisent de la même façon. C'est justement grâce à PSR-4 que ce projet lui-même fonctionne : chaque classe sous <code>backend/src/</code> est chargée automatiquement dès qu'elle est utilisée, sans le moindre <code>require</code> écrit à la main — vous l'avez utilisé dans chaque exemple de code depuis le début de ce cours sans même vous en rendre compte.</p>
HTML;
$update->execute(['content' => $content, 'id' => 50]);
echo "✓ Théorie 50\n";

echo "\n=== Chapitres 12 et 13 du Module 5 enrichis (voir enrich_module5_content_2.php pour la suite) ===\n";
