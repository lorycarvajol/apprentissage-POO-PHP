<?php

/**
 * Enrichissement du contenu du Module 2 (Encapsulation).
 * Corrige au passage un bug de données pré-existant : la théorie 21
 * ("Constantes de classe") contenait du contenu corrompu (dupliqué depuis
 * la théorie 22 + fragments de script PHP jamais exécutés).
 *
 * Usage : php database/enrich_module2_content.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$pdo = Database::getConnection();
$update = $pdo->prepare("UPDATE theories SET content = :content WHERE id = :id");

echo "=== Enrichissement Module 2 ===\n\n";

// ================================================================
// Théorie 12 : Les niveaux de visibilité (public, private, protected)
// ================================================================
$content = <<<'HTML'
<h2>Les 3 niveaux de visibilité</h2>

<p>En PHP, chaque propriété et chaque méthode d'une classe possède un <strong>niveau de visibilité</strong> qui détermine d'où elle peut être utilisée. C'est le premier outil concret pour mettre en pratique l'encapsulation évoquée au Module 1 : jusqu'ici, tout ce que vous avez écrit était <code>public</code>, donc librement modifiable depuis n'importe où — ce module va vous montrer pourquoi ce n'est presque jamais souhaitable.</p>

<pre><code class="language-php">&lt;?php

class CompteBancaire {
    public $titulaire;      // Accessible de partout
    protected $solde;        // Accessible dans la classe et ses classes filles
    private $codeSecret;     // Accessible uniquement dans cette classe
}</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module2-chap4/niveaux-visibilite.png" alt="Trois cercles concentriques illustrant les niveaux de visibilité : public accessible de partout, protected accessible dans la classe et ses classes filles, private accessible seulement dans la classe" />
  <figcaption>Figure 1 : public, protected et private, du plus ouvert au plus restreint</figcaption>
</figure>

<h2>Résumé des accès</h2>

<ul>
  <li><strong>public</strong> : accessible depuis n'importe où (à l'intérieur ou à l'extérieur de la classe)</li>
  <li><strong>protected</strong> : accessible depuis la classe elle-même et ses classes filles (héritage)</li>
  <li><strong>private</strong> : accessible uniquement depuis l'intérieur de la classe qui la déclare</li>
</ul>

<p>Pensez à ces trois niveaux comme à trois portes de plus en plus verrouillées. <code>public</code> est la porte d'entrée d'un magasin, ouverte à tous. <code>protected</code> est plutôt la réserve du personnel : accessible aux employés de ce magasin et de ses succursales (les classes filles), mais pas aux clients. <code>private</code> est le coffre-fort du gérant : même les employés n'y ont pas accès, seul le gérant lui-même (la classe qui le déclare).</p>

<pre><code class="language-php">$compte = new CompteBancaire();
$compte->titulaire = "Alice";   // OK : public
$compte->solde = 1000;          // Erreur : protected
$compte->codeSecret = "1234";   // Erreur : private</code></pre>

<p>Ces deux dernières lignes provoquent une véritable erreur fatale PHP si vous les exécutez : ce n'est pas une simple convention que les développeurs respectent par politesse, c'est une règle imposée et vérifiée par le langage lui-même.</p>
HTML;
$update->execute(['content' => $content, 'id' => 12]);
echo "✓ Théorie 12\n";

// ================================================================
// Théorie 13 : Pourquoi encapsuler ? Protection des données
// ================================================================
$content = <<<'HTML'
<h2>Pourquoi cacher les données ?</h2>

<p>Si toutes les propriétés d'une classe sont <code>public</code>, n'importe quel code extérieur peut leur affecter <strong>n'importe quelle valeur</strong>, même invalide. La visibilité que vous venez de découvrir n'est utile que si on l'utilise vraiment pour empêcher ce genre de situation.</p>

<pre><code class="language-php">&lt;?php

class CompteBancaire {
    public $solde;
}

$compte = new CompteBancaire();
$compte->solde = -500; // Un solde négatif à la création ? Rien ne l'empêche !</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module2-chap4/protection-donnees.png" alt="Comparaison : propriété solde publique modifiable directement en valeur invalide (-500) contre propriété protégée uniquement modifiable via une méthode qui valide la valeur" />
  <figcaption>Figure 1 : Sans encapsulation, aucune règle ne protège les données</figcaption>
</figure>

<p>Le vrai danger n'est pas seulement qu'<em>on puisse</em> écrire <code>$compte->solde = -500</code> par erreur — c'est que rien dans le code de la classe elle-même ne s'y oppose. Sur un projet réel avec plusieurs développeurs et des dizaines de fichiers qui manipulent des objets <code>CompteBancaire</code>, il suffit d'un seul endroit oublié pour introduire un solde incohérent, sans qu'aucun message d'erreur ne le signale.</p>

<h2>La solution : encapsuler</h2>

<p>En rendant la propriété <code>protected</code> ou <code>private</code> et en passant par une <strong>méthode</strong> pour la modifier, on peut vérifier que la nouvelle valeur est valide avant de l'accepter.</p>

<pre><code class="language-php">&lt;?php

class CompteBancaire {
    protected $solde = 0;

    public function deposer($montant) {
        if ($montant > 0) {
            $this->solde += $montant;
        }
    }
}</code></pre>

<p>Désormais, la classe <code>CompteBancaire</code> est la seule responsable de la cohérence de son solde : <strong>peu importe combien de fichiers du projet créent ou manipulent des comptes</strong>, aucun d'eux ne peut plus le corrompre, puisque le seul chemin possible passe par <code>deposer()</code>, qui vérifie systématiquement le montant.</p>

<h2>Ce que l'encapsulation apporte</h2>

<ul>
  <li>Empêcher les valeurs invalides ou incohérentes</li>
  <li>Cacher les détails d'implémentation (le code extérieur n'a pas besoin de savoir comment le solde est stocké)</li>
  <li>Faciliter les évolutions futures sans casser le code qui utilise la classe</li>
</ul>

<p>Ce dernier point est souvent sous-estimé en débutant : si demain <code>$solde</code> devait être stocké différemment (par exemple en centimes plutôt qu'en euros, pour éviter des erreurs d'arrondi), seule la classe <code>CompteBancaire</code> aurait besoin d'être modifiée. Tout le reste du programme, qui ne fait qu'appeler <code>deposer()</code>, continuerait de fonctionner sans aucun changement.</p>
HTML;
$update->execute(['content' => $content, 'id' => 13]);
echo "✓ Théorie 13\n";

// ================================================================
// Théorie 14 : Bonnes pratiques de visibilité
// ================================================================
$content = <<<'HTML'
<h2>Comment choisir la bonne visibilité ?</h2>

<p>Une règle simple : commencez toujours par le niveau le plus restrictif (<code>private</code>), puis ouvrez-le seulement si nécessaire. C'est l'inverse du réflexe naturel du débutant, qui tend à tout mettre en <code>public</code> par simplicité — et c'est justement cette simplicité apparente qui pose problème, comme vous l'avez vu dans les deux théories précédentes.</p>

<figure class="theory-image size-large">
  <img src="/images/module2-chap4/bonnes-pratiques-visibilite.png" alt="Arbre de décision : est-ce que cette propriété doit être modifiée uniquement à l'intérieur de la classe (private), aussi par les classes filles (protected), ou par tout le monde (public) ?" />
  <figcaption>Figure 1 : Arbre de décision pour choisir la bonne visibilité</figcaption>
</figure>

<h2>Bonnes pratiques</h2>

<ul>
  <li>Les <strong>propriétés</strong> sont presque toujours <code>private</code> ou <code>protected</code></li>
  <li>Les <strong>méthodes</strong> qui forment l'interface publique de la classe restent <code>public</code></li>
  <li>Utilisez <code>protected</code> plutôt que <code>private</code> uniquement si une classe fille doit y accéder directement</li>
  <li>Exposez l'accès aux propriétés via des méthodes dédiées (voir le chapitre suivant sur les getters/setters)</li>
</ul>

<p>Cette distinction entre propriétés (fermées) et méthodes (ouvertes) forme ce qu'on appelle l'<strong>interface publique</strong> d'une classe : l'ensemble des méthodes que le reste du programme est autorisé à utiliser, un peu comme les boutons visibles sur une télécommande, alors que les circuits internes restent inaccessibles. Tant que cette interface ne change pas, on peut réorganiser librement l'intérieur de la classe sans rien casser ailleurs.</p>

<h2>Exemple à éviter</h2>

<pre><code class="language-php">&lt;?php

// À éviter : tout est public, aucune protection
class Utilisateur {
    public $motDePasse;
}</code></pre>

<h2>Exemple recommandé</h2>

<pre><code class="language-php">&lt;?php

// Recommandé : donnée sensible protégée
class Utilisateur {
    private $motDePasse;

    public function definirMotDePasse($motDePasse) {
        $this->motDePasse = password_hash($motDePasse, PASSWORD_DEFAULT);
    }
}</code></pre>

<p>Cet exemple n'est pas anecdotique : un mot de passe stocké en clair dans une propriété publique pourrait être lu, affiché ou journalisé par erreur n'importe où dans le code. En le rendant <code>private</code> et en imposant son passage par <code>definirMotDePasse()</code>, on garantit qu'il est <em>toujours</em> haché avant d'être stocké — exactement la même logique de sécurité utilisée par cette plateforme elle-même pour vos propres identifiants.</p>
HTML;
$update->execute(['content' => $content, 'id' => 14]);
echo "✓ Théorie 14\n";

echo "\n=== Chapitre 4 du Module 2 enrichi (voir enrich_module2_content_2.php pour la suite) ===\n";
