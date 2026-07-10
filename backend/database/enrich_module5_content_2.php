<?php

/**
 * Suite de enrich_module5_content.php : chapitre 14 (Exceptions).
 *
 * Usage : php database/enrich_module5_content_2.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$pdo = Database::getConnection();
$update = $pdo->prepare("UPDATE theories SET content = :content WHERE id = :id");

echo "=== Enrichissement Module 5 - chapitre 14 ===\n\n";

// ================================================================
// Théorie 51 : Les exceptions en PHP
// ================================================================
$content = <<<'HTML'
<h2>Signaler qu'une erreur est survenue</h2>

<p>Une <strong>exception</strong> est un objet représentant une erreur. Le mot-clé <code>throw</code> l'envoie et interrompt immédiatement l'exécution normale du code, jusqu'à ce qu'elle soit interceptée.</p>

<pre><code class="language-php">&lt;?php

function diviser($a, $b) {
    if ($b === 0) {
        throw new Exception("Division par zéro impossible");
    }
    return $a / $b;
}

echo diviser(10, 2); // 5
echo diviser(10, 0); // Lève une exception, le script s'arrête ici</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module5-chap14/exception-concept.png" alt="Schéma montrant l'appel diviser(10, 0) déclenchant throw new Exception, qui interrompt immédiatement le flux normal d'exécution du script" />
  <figcaption>Figure 1 : throw interrompt immédiatement le flux normal d'exécution</figcaption>
</figure>

<h2>Pourquoi utiliser des exceptions ?</h2>

<ul>
  <li>Signaler clairement qu'une situation anormale s'est produite</li>
  <li>Éviter de continuer à exécuter du code avec des données invalides</li>
  <li>Centraliser la gestion des erreurs plutôt que de vérifier un code de retour partout</li>
</ul>

<p>Sans exception, <code>diviser($a, $b)</code> devrait retourner une valeur spéciale (comme <code>false</code> ou <code>null</code>) pour signaler l'erreur, et <strong>chaque appelant</strong> devrait penser à vérifier cette valeur avant de continuer. Il suffit d'un seul oubli pour que le programme continue silencieusement avec une valeur incohérente. L'exception, elle, rend cet oubli impossible : si personne ne l'intercepte, le script s'arrête bruyamment plutôt que de continuer avec des données invalides.</p>
HTML;
$update->execute(['content' => $content, 'id' => 51]);
echo "✓ Théorie 51\n";

// ================================================================
// Théorie 52 : Try, catch, finally
// ================================================================
$content = <<<'HTML'
<h2>Intercepter une exception</h2>

<p>Le bloc <code>try</code> exécute du code potentiellement risqué. Si une exception est levée à l'intérieur, elle est capturée par le bloc <code>catch</code> correspondant, au lieu de faire planter le script.</p>

<pre><code class="language-php">&lt;?php

try {
    echo diviser(10, 0);
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
} finally {
    echo "Ce bloc s'exécute toujours, erreur ou non.";
}</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module5-chap14/try-catch-finally.png" alt="Organigramme montrant un bloc try exécuté, une exception levée redirigeant vers le bloc catch qui affiche le message d'erreur, puis le bloc finally exécuté dans tous les cas, avec ou sans erreur" />
  <figcaption>Figure 1 : try tente, catch intercepte, finally s'exécute toujours</figcaption>
</figure>

<h2>Le rôle de chaque bloc</h2>

<ul>
  <li><strong>try</strong> : le code à risque</li>
  <li><strong>catch</strong> : ce qu'il faut faire si une exception survient</li>
  <li><strong>finally</strong> (optionnel) : du code exécuté dans tous les cas, erreur ou non (ex: fermer une ressource)</li>
</ul>

<p><code>finally</code> mérite une attention particulière : il s'exécute que le bloc <code>try</code> ait réussi, échoué, ou même contienne un <code>return</code>. C'est l'endroit idéal pour du code de nettoyage qui doit absolument s'exécuter — fermer un fichier ouvert, libérer une connexion à la base de données — peu importe la façon dont le bloc <code>try</code> s'est terminé. Sans <code>finally</code>, il faudrait dupliquer ce nettoyage à la fois dans le chemin normal et dans chaque bloc <code>catch</code>, au risque d'en oublier un.</p>
HTML;
$update->execute(['content' => $content, 'id' => 52]);
echo "✓ Théorie 52\n";

// ================================================================
// Théorie 53 : Créer ses propres classes d'exception
// ================================================================
$content = <<<'HTML'
<h2>Des exceptions sur mesure</h2>

<p>On peut créer ses propres types d'exception en héritant de la classe native <code>Exception</code>, pour donner un sens précis à chaque type d'erreur. C'est une application directe de l'héritage (Module 3) : <code>ValidationException</code> hérite de tout le comportement d'<code>Exception</code> (message, code, trace...) sans avoir à le réécrire.</p>

<pre><code class="language-php">&lt;?php

class ValidationException extends Exception {
}

function creerUtilisateur($age) {
    if ($age < 0) {
        throw new ValidationException("L'âge ne peut pas être négatif");
    }
}

try {
    creerUtilisateur(-5);
} catch (ValidationException $e) {
    echo "Erreur de validation : " . $e->getMessage();
}</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module5-chap14/exception-personnalisee.png" alt="Schéma montrant ValidationException héritant de la classe native Exception, avec un catch spécifique pour ValidationException qui intercepte précisément ce type d'erreur" />
  <figcaption>Figure 1 : Une exception personnalisée hérite de la classe Exception native</figcaption>
</figure>

<h2>L'intérêt d'exceptions personnalisées</h2>

<p>On peut ensuite intercepter <strong>spécifiquement</strong> <code>ValidationException</code> sans capturer toutes les autres erreurs possibles, et adapter la réponse selon le type précis d'exception.</p>

<p>Imaginez une fonction qui peut échouer pour plusieurs raisons très différentes : une donnée invalide, une connexion réseau perdue, un fichier introuvable. Avec une seule classe <code>Exception</code> générique pour tous les cas, le code appelant ne pourrait distinguer ces situations qu'en analysant le texte du message d'erreur — fragile et peu fiable. Avec des classes dédiées (<code>ValidationException</code>, <code>ConnexionException</code>, <code>FichierIntrouvableException</code>...), chaque <code>catch</code> peut cibler précisément le type d'erreur qu'il sait gérer, et laisser les autres remonter.</p>
HTML;
$update->execute(['content' => $content, 'id' => 53]);
echo "✓ Théorie 53\n";

// ================================================================
// Théorie 54 : Bonnes pratiques de gestion d'erreurs
// ================================================================
$content = <<<'HTML'
<h2>Quelques règles pour bien gérer les erreurs</h2>

<figure class="theory-image size-medium">
  <img src="/images/module5-chap14/bonnes-pratiques-exceptions.png" alt="Comparaison entre une mauvaise pratique (catch vide qui ignore silencieusement l'erreur) et une bonne pratique (catch qui journalise l'erreur avec un message clair et une action appropriée)" />
  <figcaption>Figure 1 : Ne jamais ignorer silencieusement une exception</figcaption>
</figure>

<h2>À éviter</h2>

<pre><code class="language-php">&lt;?php

try {
    fairQuelqueChoseDeRisque();
} catch (Exception $e) {
    // Rien ici : l'erreur disparaît silencieusement, très difficile à déboguer
}</code></pre>

<h2>À privilégier</h2>

<pre><code class="language-php">&lt;?php

try {
    fairQuelqueChoseDeRisque();
} catch (ValidationException $e) {
    // Capturer le type le plus précis en premier
    echo "Donnée invalide : " . $e->getMessage();
} catch (Exception $e) {
    // Puis un cas plus général en dernier recours
    error_log($e->getMessage());
    echo "Une erreur est survenue.";
}</code></pre>

<h2>Les bonnes pratiques à retenir</h2>

<ul>
  <li>Toujours faire quelque chose dans un catch (logger, informer l'utilisateur) — jamais le laisser vide</li>
  <li>Intercepter les exceptions les plus <strong>spécifiques</strong> avant les plus génériques</li>
  <li>Donner des messages d'erreur clairs et utiles pour le débogage</li>
</ul>

<p>Un catch vide (le premier exemple) est l'une des pires pratiques en programmation : l'erreur ne provoque plus aucun plantage visible, mais le programme continue à s'exécuter dans un état potentiellement incohérent, sans que personne ne le sache — jusqu'à ce qu'un bug bien plus difficile à diagnostiquer apparaisse ailleurs, sans lien apparent avec sa cause réelle. L'ordre des blocs <code>catch</code> compte aussi : PHP évalue les blocs dans l'ordre où ils sont écrits, donc un <code>catch (Exception $e)</code> placé en premier intercepterait <em>tout</em>, empêchant les blocs plus spécifiques placés après de jamais s'exécuter.</p>
HTML;
$update->execute(['content' => $content, 'id' => 54]);
echo "✓ Théorie 54\n";

echo "\n=== Module 5 entièrement enrichi ===\n";
