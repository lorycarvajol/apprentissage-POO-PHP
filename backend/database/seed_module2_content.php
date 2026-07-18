<?php

/**
 * Création du contenu du Module 2 (Encapsulation) : les 3 chapitres existaient
 * en base (chapitres id 4, 5, 6) mais étaient entièrement vides (0 théorie,
 * 0 exercice). Contenu écrit directement en HTML avec emplacements
 * d'illustrations (voir docs/ILLUSTRATIONS-POO-CHAPITRE{4,5,6}.md).
 *
 * Usage : php database/seed_module2_content.php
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

echo "=== Création du contenu Module 2 (Encapsulation) ===\n\n";

$insertTheory = $pdo->prepare(
    "INSERT INTO theories (chapitre_id, title, content, order_index, estimated_time)
    VALUES (:chapitre_id, :title, :content, :order_index, :estimated_time)"
);

$insertExercice = $pdo->prepare(
    "INSERT INTO exercices (chapitre_id, title, description, instructions, starter_code, solution_code, difficulty, points, order_index)
    VALUES (:chapitre_id, :title, :description, :instructions, :starter_code, :solution_code, :difficulty, :points, :order_index)"
);

// ================================================================
// CHAPITRE 4 : Visibilité et encapsulation
// ================================================================

$theory = "<h2>Les 3 niveaux de visibilité</h2>\n\n"
    . "<p>En PHP, chaque propriété et chaque méthode d'une classe possède un <strong>niveau de visibilité</strong> qui détermine d'où elle peut être utilisée.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

class CompteBancaire {
    public $titulaire;      // Accessible de partout
    protected $solde;        // Accessible dans la classe et ses classes filles
    private $codeSecret;     // Accessible uniquement dans cette classe
}
PHP)
    . "\n\n"
    . <<<'HTML'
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
HTML
    . "\n\n"
    . codeBlock(<<<'PHP'
$compte = new CompteBancaire();
$compte->titulaire = "Alice";   // OK : public
$compte->solde = 1000;          // Erreur : protected
$compte->codeSecret = "1234";   // Erreur : private
PHP);

$insertTheory->execute([
    'chapitre_id' => 4,
    'title' => 'Les niveaux de visibilité (public, private, protected)',
    'content' => $theory,
    'order_index' => 1,
    'estimated_time' => 12,
]);

$theory = "<h2>Pourquoi cacher les données ?</h2>\n\n"
    . "<p>Si toutes les propriétés d'une classe sont <code>public</code>, n'importe quel code extérieur peut leur affecter <strong>n'importe quelle valeur</strong>, même invalide.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

class CompteBancaire {
    public $solde;
}

$compte = new CompteBancaire();
$compte->solde = -500; // Un solde négatif à la création ? Rien ne l'empêche !
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module2-chap4/protection-donnees.png" alt="Comparaison : propriété solde publique modifiable directement en valeur invalide (-500) contre propriété protégée uniquement modifiable via une méthode qui valide la valeur" />
  <figcaption>Figure 1 : Sans encapsulation, aucune règle ne protège les données</figcaption>
</figure>

<h2>La solution : encapsuler</h2>

<p>En rendant la propriété <code>protected</code> ou <code>private</code> et en passant par une <strong>méthode</strong> pour la modifier, on peut vérifier que la nouvelle valeur est valide avant de l'accepter.</p>
HTML
    . "\n\n"
    . codeBlock(<<<'PHP'
<?php

class CompteBancaire {
    protected $solde = 0;

    public function deposer($montant) {
        if ($montant > 0) {
            $this->solde += $montant;
        }
    }
}
PHP)
    . "\n\n<h2>Ce que l'encapsulation apporte</h2>\n\n"
    . <<<'HTML'
<ul>
  <li>Empêcher les valeurs invalides ou incohérentes</li>
  <li>Cacher les détails d'implémentation (le code extérieur n'a pas besoin de savoir comment le solde est stocké)</li>
  <li>Faciliter les évolutions futures sans casser le code qui utilise la classe</li>
</ul>
HTML;

$insertTheory->execute([
    'chapitre_id' => 4,
    'title' => 'Pourquoi encapsuler ? Protection des données',
    'content' => $theory,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory = "<h2>Comment choisir la bonne visibilité ?</h2>\n\n"
    . "<p>Une règle simple : commencez toujours par le niveau le plus restrictif (<code>private</code>), puis ouvrez-le seulement si nécessaire.</p>\n\n"
    . <<<'HTML'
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

<h2>Exemple à éviter</h2>
HTML
    . "\n\n"
    . codeBlock(<<<'PHP'
<?php

// À éviter : tout est public, aucune protection
class Utilisateur {
    public $motDePasse;
}
PHP)
    . "\n\n<h2>Exemple recommandé</h2>\n\n"
    . codeBlock(<<<'PHP'
<?php

// Recommandé : donnée sensible protégée
class Utilisateur {
    private $motDePasse;

    public function definirMotDePasse($motDePasse) {
        $this->motDePasse = password_hash($motDePasse, PASSWORD_DEFAULT);
    }
}
PHP);

$insertTheory->execute([
    'chapitre_id' => 4,
    'title' => 'Bonnes pratiques de visibilité',
    'content' => $theory,
    'order_index' => 3,
    'estimated_time' => 10,
]);

echo "✓ Chapitre 4 : 3 théories créées\n";

$insertExercice->execute([
    'chapitre_id' => 4,
    'title' => 'Transformer une classe avec tout en public vers une encapsulation correcte',
    'description' => "Refactorisez une classe mal conçue (tout en public) en appliquant les bons niveaux de visibilité.",
    'instructions' => 'La classe CompteBancaire ci-dessous expose tout en public. Rendez le solde protégé et ajoutez une méthode deposer() qui valide le montant.',
    'starter_code' => <<<'PHP'
<?php

class CompteBancaire {
    public $titulaire;
    public $solde;
}

// TODO: Rendre $solde protégé
// TODO: Ajouter une méthode deposer($montant) qui n'accepte que les montants positifs

// Test
$compte = new CompteBancaire();
$compte->titulaire = "Alice";
$compte->deposer(100);
$compte->deposer(-50); // Ne doit rien changer
PHP,
    'solution_code' => <<<'PHP'
<?php

class CompteBancaire {
    public $titulaire;
    protected $solde = 0;

    public function deposer($montant) {
        if ($montant > 0) {
            $this->solde += $montant;
        }
    }

    public function getSolde() {
        return $this->solde;
    }
}

// Test
$compte = new CompteBancaire();
$compte->titulaire = "Alice";
$compte->deposer(100);
$compte->deposer(-50); // Ignoré
echo $compte->getSolde(); // 100
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => 4,
    'title' => 'Créer une classe Utilisateur avec données protégées',
    'description' => "Mettez en pratique les niveaux de visibilité sur une classe contenant une donnée sensible.",
    'instructions' => "Créez une classe Utilisateur avec un nom public, un email protégé, et un mot de passe privé (jamais accessible directement de l'extérieur).",
    'starter_code' => <<<'PHP'
<?php

class Utilisateur {
    // TODO: $nom en public
    // TODO: $email en protected
    // TODO: $motDePasse en private

    // TODO: Ajouter une méthode publique afficherNom() qui retourne le nom
}

// Test
$utilisateur = new Utilisateur();
PHP,
    'solution_code' => <<<'PHP'
<?php

class Utilisateur {
    public $nom;
    protected $email;
    private $motDePasse;

    public function afficherNom() {
        return $this->nom;
    }
}

// Test
$utilisateur = new Utilisateur();
$utilisateur->nom = "Alice";
echo $utilisateur->afficherNom(); // "Alice"
// $utilisateur->motDePasse serait une erreur : propriété privée
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 2,
]);

echo "✓ Chapitre 4 : 2 exercices créés\n\n";

// ================================================================
// CHAPITRE 5 : Accesseurs et Mutateurs
// ================================================================

$theory = "<h2>Pourquoi des getters et des setters ?</h2>\n\n"
    . "<p>Quand une propriété est <code>private</code> ou <code>protected</code>, on ne peut plus y accéder directement depuis l'extérieur. On utilise alors des méthodes dédiées :</p>\n\n"
    . <<<'HTML'
<ul>
  <li>Un <strong>getter</strong> (accesseur) pour lire la valeur</li>
  <li>Un <strong>setter</strong> (mutateur) pour la modifier</li>
</ul>
HTML
    . "\n\n"
    . codeBlock(<<<'PHP'
<?php

class Produit {
    private $prix;

    public function getPrix() {
        return $this->prix;
    }

    public function setPrix($prix) {
        $this->prix = $prix;
    }
}

$produit = new Produit();
$produit->setPrix(19.99);
echo $produit->getPrix(); // 19.99
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module2-chap5/getters-setters.png" alt="Schéma montrant une propriété privée prix accessible uniquement via les méthodes getPrix() et setPrix() qui font office de portes d'entrée contrôlées" />
  <figcaption>Figure 1 : Getter et setter comme seuls points d'accès à une propriété privée</figcaption>
</figure>

<h2>Convention de nommage</h2>

<p>En PHP, on préfixe classiquement les getters par <code>get</code> et les setters par <code>set</code>, suivis du nom de la propriété en PascalCase : <code>getPrix()</code>, <code>setPrix()</code>.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => 5,
    'title' => 'Getters et Setters : pourquoi et comment',
    'content' => $theory,
    'order_index' => 1,
    'estimated_time' => 12,
]);

$theory = "<h2>Un setter peut refuser une valeur</h2>\n\n"
    . "<p>L'intérêt principal d'un setter est de <strong>valider</strong> la valeur avant de l'accepter, ce qu'une propriété publique ne permet pas.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

class Personne {
    private $age;

    public function setAge($age) {
        if ($age < 0 || $age > 150) {
            throw new InvalidArgumentException("Âge invalide");
        }
        $this->age = $age;
    }

    public function getAge() {
        return $this->age;
    }
}
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module2-chap5/validation-setter.png" alt="Schéma montrant setAge(-5) bloqué par une validation qui lève une exception, contre setAge(25) accepté et assigné à la propriété" />
  <figcaption>Figure 1 : Le setter filtre les valeurs invalides avant assignation</figcaption>
</figure>

<h2>Que faire en cas de valeur invalide ?</h2>

<ul>
  <li>Lever une exception (<code>throw new InvalidArgumentException(...)</code>) — la méthode la plus stricte</li>
  <li>Ignorer silencieusement la modification</li>
  <li>Corriger automatiquement la valeur (ex: la ramener à une limite valide)</li>
</ul>

<p>Le choix dépend du contexte : une exception est généralement préférable car elle signale clairement l'erreur au lieu de la masquer.</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => 5,
    'title' => 'Validation des données dans les setters',
    'content' => $theory,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory = "<h2>Un getter ne fait pas que lire</h2>\n\n"
    . "<p>Un getter peut aussi <strong>calculer</strong> une valeur à partir d'autres propriétés, sans que cette valeur soit stockée elle-même.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

class Personne {
    private $prenom;
    private $nom;

    public function getNomComplet() {
        return $this->prenom . " " . $this->nom;
    }
}

$personne = new Personne();
// ...
echo $personne->getNomComplet(); // Calculé à la volée, jamais stocké tel quel
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module2-chap5/getter-calcule.png" alt="Schéma montrant le getter getNomComplet() combinant les propriétés prenom et nom pour produire une valeur calculée à la volée, sans propriété nomComplet stockée" />
  <figcaption>Figure 1 : Une propriété dérivée, calculée à chaque appel du getter</figcaption>
</figure>

<h2>Autres exemples de propriétés dérivées</h2>

<ul>
  <li><code>getAgeEnJours()</code> calculé à partir d'une date de naissance</li>
  <li><code>getSurface()</code> calculé à partir de <code>largeur</code> et <code>hauteur</code></li>
  <li><code>getTotalTTC()</code> calculé à partir d'un prix HT et d'un taux de TVA</li>
</ul>

<p>Avantage : la valeur est toujours à jour, puisqu'elle est recalculée à chaque appel plutôt que stockée (et donc potentiellement obsolète).</p>
HTML;

$insertTheory->execute([
    'chapitre_id' => 5,
    'title' => 'Getters calculés et propriétés dérivées',
    'content' => $theory,
    'order_index' => 3,
    'estimated_time' => 10,
]);

$theory = "<h2>Intercepter l'accès aux propriétés</h2>\n\n"
    . "<p>PHP propose deux <strong>méthodes magiques</strong>, <code>__get()</code> et <code>__set()</code>, appelées automatiquement quand on accède à une propriété <strong>inaccessible ou inexistante</strong>.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

class Configuration {
    private $donnees = [];

    public function __get($nom) {
        return $this->donnees[$nom] ?? null;
    }

    public function __set($nom, $valeur) {
        $this->donnees[$nom] = $valeur;
    }
}

$config = new Configuration();
$config->langue = "fr"; // Appelle automatiquement __set('langue', 'fr')
echo $config->langue;   // Appelle automatiquement __get('langue')
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module2-chap5/methodes-magiques-get-set.png" alt="Schéma montrant l'accès à une propriété inexistante ou privée intercepté automatiquement par __get() et __set(), qui redirigent vers un tableau interne de données" />
  <figcaption>Figure 1 : __get() et __set() interceptent les accès aux propriétés non déclarées</figcaption>
</figure>

<h2>À utiliser avec prudence</h2>

<ul>
  <li>Pratique pour des cas génériques (configuration, wrapper de données)</li>
  <li>Rend le code moins explicite : difficile de savoir quelles propriétés existent réellement</li>
  <li>Pour la majorité des classes, des getters/setters classiques restent plus clairs</li>
</ul>
HTML;

$insertTheory->execute([
    'chapitre_id' => 5,
    'title' => 'Méthodes magiques __get() et __set()',
    'content' => $theory,
    'order_index' => 4,
    'estimated_time' => 12,
]);

echo "✓ Chapitre 5 : 4 théories créées\n";

$insertExercice->execute([
    'chapitre_id' => 5,
    'title' => 'Ajouter des getters/setters à une classe Produit',
    'description' => "Mettez en pratique les accesseurs et mutateurs de base.",
    'instructions' => 'Rendez les propriétés de Produit privées et ajoutez les getters/setters correspondants.',
    'starter_code' => <<<'PHP'
<?php

class Produit {
    // TODO: Rendre nom et prix privés

    // TODO: Ajouter getNom(), setNom($nom)
    // TODO: Ajouter getPrix(), setPrix($prix)
}

// Test
$produit = new Produit();
$produit->setNom("Clavier");
$produit->setPrix(49.99);
echo $produit->getNom() . " : " . $produit->getPrix() . "€";
PHP,
    'solution_code' => <<<'PHP'
<?php

class Produit {
    private $nom;
    private $prix;

    public function getNom() {
        return $this->nom;
    }

    public function setNom($nom) {
        $this->nom = $nom;
    }

    public function getPrix() {
        return $this->prix;
    }

    public function setPrix($prix) {
        $this->prix = $prix;
    }
}

// Test
$produit = new Produit();
$produit->setNom("Clavier");
$produit->setPrix(49.99);
echo $produit->getNom() . " : " . $produit->getPrix() . "€";
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => 5,
    'title' => 'Créer une classe Email avec validation dans le setter',
    'description' => "Mettez en pratique la validation de données dans un setter.",
    'instructions' => "Le setter setAdresse() ne doit accepter que des adresses contenant un '@' et un '.', sinon lever une exception.",
    'starter_code' => <<<'PHP'
<?php

class Email {
    private $adresse;

    // TODO: Ajouter setAdresse($adresse) qui valide le format
    // (doit contenir "@" et ".", sinon lever une InvalidArgumentException)

    public function getAdresse() {
        return $this->adresse;
    }
}

// Test
$email = new Email();
$email->setAdresse("alice@example.com"); // OK
PHP,
    'solution_code' => <<<'PHP'
<?php

class Email {
    private $adresse;

    public function setAdresse($adresse) {
        if (!str_contains($adresse, "@") || !str_contains($adresse, ".")) {
            throw new InvalidArgumentException("Adresse email invalide");
        }
        $this->adresse = $adresse;
    }

    public function getAdresse() {
        return $this->adresse;
    }
}

// Test
$email = new Email();
$email->setAdresse("alice@example.com"); // OK
echo $email->getAdresse();
// $email->setAdresse("pas-un-email"); // Lèverait une exception
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 2,
]);

$insertExercice->execute([
    'chapitre_id' => 5,
    'title' => 'Implémenter une classe Age avec vérifications',
    'description' => "Combinez getter, setter avec validation, et une propriété dérivée.",
    'instructions' => "setAnnee() ne doit accepter qu'une année de naissance cohérente (entre 1900 et l'année courante). Ajoutez un getter calculé getAgeApproximatif().",
    'starter_code' => <<<'PHP'
<?php

class Age {
    private $anneeNaissance;

    // TODO: Ajouter setAnnee($annee) qui valide (entre 1900 et l'année courante)
    // TODO: Ajouter getAgeApproximatif() qui calcule l'âge à partir de l'année courante
}

// Test
$age = new Age();
$age->setAnnee(2000);
echo $age->getAgeApproximatif();
PHP,
    'solution_code' => <<<'PHP'
<?php

class Age {
    private $anneeNaissance;

    public function setAnnee($annee) {
        $anneeActuelle = (int) date("Y");
        if ($annee < 1900 || $annee > $anneeActuelle) {
            throw new InvalidArgumentException("Année de naissance invalide");
        }
        $this->anneeNaissance = $annee;
    }

    public function getAgeApproximatif() {
        return ((int) date("Y")) - $this->anneeNaissance;
    }
}

// Test
$age = new Age();
$age->setAnnee(2000);
echo $age->getAgeApproximatif();
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 3,
]);

echo "✓ Chapitre 5 : 3 exercices créés\n\n";

// ================================================================
// CHAPITRE 6 : Méthodes et propriétés statiques
// ================================================================

$theory = "<h2>Propriété d'instance vs propriété statique</h2>\n\n"
    . "<p>Une propriété normale (dite <strong>d'instance</strong>) a une valeur différente pour chaque objet. Une propriété <code>static</code> est <strong>partagée</strong> par toutes les instances de la classe : il n'en existe qu'une seule copie.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

class Voiture {
    public $couleur;              // Propre à chaque objet
    public static $nombreCrees = 0; // Partagée par tous les objets
}
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module2-chap6/statique-vs-instance.png" alt="Schéma montrant trois objets Voiture ayant chacun leur propre propriété couleur, mais partageant tous la même propriété statique nombreCrees" />
  <figcaption>Figure 1 : Chaque objet a sa propre couleur, mais tous partagent le même compteur statique</figcaption>
</figure>

<h2>Quand utiliser le statique ?</h2>

<ul>
  <li>Une donnée partagée par toute la classe (compteur, configuration commune)</li>
  <li>Une fonction utilitaire qui n'a pas besoin des données d'un objet particulier</li>
</ul>
HTML;

$insertTheory->execute([
    'chapitre_id' => 6,
    'title' => 'Le concept de statique vs instance',
    'content' => $theory,
    'order_index' => 1,
    'estimated_time' => 12,
]);

$theory = "<h2>Déclarer et utiliser une propriété statique</h2>\n\n"
    . "<p>On accède à une propriété statique avec l'opérateur <code>::</code> et le nom de la classe (et non <code>-&gt;</code> sur un objet).</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

class Voiture {
    public static $nombreCrees = 0;

    public function __construct() {
        self::$nombreCrees++;
    }
}

new Voiture();
new Voiture();
new Voiture();

echo Voiture::$nombreCrees; // 3
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module2-chap6/propriete-statique.png" alt="Schéma montrant trois créations d'objets Voiture incrémentant chacune la même propriété statique nombreCrees, atteignant la valeur 3, accessible via Voiture::$nombreCrees" />
  <figcaption>Figure 1 : Chaque nouvelle instance incrémente la même propriété partagée</figcaption>
</figure>

<h2>Points clés</h2>

<ul>
  <li>On déclare avec le mot-clé <code>static</code></li>
  <li>On y accède depuis l'extérieur avec <code>NomDeClasse::$propriete</code></li>
  <li>On y accède depuis l'intérieur de la classe avec <code>self::$propriete</code></li>
</ul>
HTML;

$insertTheory->execute([
    'chapitre_id' => 6,
    'title' => 'Propriétés statiques et leur utilisation',
    'content' => $theory,
    'order_index' => 2,
    'estimated_time' => 12,
]);

$theory = "<h2>Des méthodes sans instance</h2>\n\n"
    . "<p>Une méthode <code>static</code> peut être appelée <strong>sans créer d'objet</strong>, directement sur la classe.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

class Calculatrice {
    public static function additionner($a, $b) {
        return $a + $b;
    }
}

echo Calculatrice::additionner(3, 4); // 7 — pas besoin de "new Calculatrice()"
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-large">
  <img src="/images/module2-chap6/methode-statique.png" alt="Schéma montrant l'appel Calculatrice::additionner(3, 4) directement sur la classe, sans passer par new Calculatrice(), contrairement à un appel de méthode d'instance classique" />
  <figcaption>Figure 1 : Appeler une méthode statique directement sur la classe, sans instanciation</figcaption>
</figure>

<h2>Le mot-clé self::</h2>

<p>À l'intérieur de la classe, on utilise <code>self::</code> pour appeler une autre méthode ou propriété statique de la même classe.</p>"
    . codeBlock(<<<'PHP'
<?php

class Calculatrice {
    public static function additionner($a, $b) {
        return $a + $b;
    }

    public static function additionnerTrois($a, $b, $c) {
        return self::additionner(self::additionner($a, $b), $c);
    }
}
PHP);

$insertTheory->execute([
    'chapitre_id' => 6,
    'title' => 'Méthodes statiques et self::',
    'content' => $theory,
    'order_index' => 3,
    'estimated_time' => 12,
]);

$theory = "<h2>Des valeurs qui ne changent jamais</h2>\n\n"
    . "<p>Une <strong>constante de classe</strong> stocke une valeur fixe, définie une fois pour toutes, identique pour toutes les instances et impossible à modifier.</p>\n\n"
    . codeBlock(<<<'PHP'
<?php

class CompteBancaire {
    const TAUX_INTERET = 0.02;
    const DEVISE = "EUR";
}

echo CompteBancaire::TAUX_INTERET; // 0.02
echo CompteBancaire::DEVISE;       // "EUR"
PHP)
    . "\n\n"
    . <<<'HTML'
<figure class="theory-image size-medium">
  <img src="/images/module2-chap6/constantes-classe.png" alt="Schéma montrant une constante de classe TAUX_INTERET définie une seule fois et accessible en lecture seule via CompteBancaire::TAUX_INTERET, sans possibilité de modification" />
  <figcaption>Figure 1 : Une constante de classe, fixe et accessible via ::</figcaption>
</figure>

<h2>Différences avec une propriété statique</h2>

<ul>
  <li>Une constante ne peut <strong>jamais</strong> être modifiée après sa définition</li>
  <li>Pas besoin du symbole <code>$</code> pour l'utiliser : <code>CompteBancaire::DEVISE</code>, pas <code>CompteBancaire::$DEVISE</code></li>
  <li>Convention : les constantes s'écrivent en MAJUSCULES</li>
</ul>
HTML;

$insertTheory->execute([
    'chapitre_id' => 6,
    'title' => 'Constantes de classe',
    'content' => $theory,
    'order_index' => 4,
    'estimated_time' => 10,
]);

echo "✓ Chapitre 6 : 4 théories créées\n";

$insertExercice->execute([
    'chapitre_id' => 6,
    'title' => "Créer un compteur d'instances avec propriété statique",
    'description' => "Mettez en pratique une propriété statique partagée entre toutes les instances.",
    'instructions' => 'La classe Utilisateur doit compter combien d\'objets ont été créés au total, via une propriété statique incrémentée dans le constructeur.',
    'starter_code' => <<<'PHP'
<?php

class Utilisateur {
    // TODO: Ajouter une propriété statique $nombreUtilisateurs, initialisée à 0

    public function __construct() {
        // TODO: Incrémenter la propriété statique
    }
}

// Test
new Utilisateur();
new Utilisateur();
new Utilisateur();
echo Utilisateur::$nombreUtilisateurs; // 3
PHP,
    'solution_code' => <<<'PHP'
<?php

class Utilisateur {
    public static $nombreUtilisateurs = 0;

    public function __construct() {
        self::$nombreUtilisateurs++;
    }
}

// Test
new Utilisateur();
new Utilisateur();
new Utilisateur();
echo Utilisateur::$nombreUtilisateurs; // 3
PHP,
    'difficulty' => 'easy',
    'points' => 10,
    'order_index' => 1,
]);

$insertExercice->execute([
    'chapitre_id' => 6,
    'title' => 'Créer une classe Configuration avec méthodes statiques',
    'description' => "Mettez en pratique les méthodes statiques pour gérer un état partagé simple.",
    'instructions' => 'Complétez la classe Configuration pour stocker et récupérer des paramètres via des méthodes statiques set() et get(), sans jamais instancier la classe.',
    'starter_code' => <<<'PHP'
<?php

class Configuration {
    // TODO: Ajouter une propriété statique privée $parametres = []

    // TODO: Ajouter une méthode statique set($cle, $valeur)
    // TODO: Ajouter une méthode statique get($cle)
}

// Test
Configuration::set("langue", "fr");
echo Configuration::get("langue"); // "fr"
PHP,
    'solution_code' => <<<'PHP'
<?php

class Configuration {
    private static $parametres = [];

    public static function set($cle, $valeur) {
        self::$parametres[$cle] = $valeur;
    }

    public static function get($cle) {
        return self::$parametres[$cle] ?? null;
    }
}

// Test
Configuration::set("langue", "fr");
echo Configuration::get("langue"); // "fr"
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 2,
]);

$insertExercice->execute([
    'chapitre_id' => 6,
    'title' => 'Implémenter une classe Math avec méthodes utilitaires statiques',
    'description' => "Mettez en pratique des méthodes statiques indépendantes de toute instance, ainsi qu'une constante de classe.",
    'instructions' => 'Créez une classe Math avec une constante PI et des méthodes statiques carre($n) et perimetreCercle($rayon).',
    'starter_code' => <<<'PHP'
<?php

class Math {
    // TODO: Ajouter une constante PI = 3.14159

    // TODO: Ajouter une méthode statique carre($n) qui retourne $n * $n
    // TODO: Ajouter une méthode statique perimetreCercle($rayon) qui retourne 2 * PI * rayon
}

// Test
echo Math::carre(4);              // 16
echo Math::perimetreCercle(10);   // 62.8318...
PHP,
    'solution_code' => <<<'PHP'
<?php

class Math {
    const PI = 3.14159;

    public static function carre($n) {
        return $n * $n;
    }

    public static function perimetreCercle($rayon) {
        return 2 * self::PI * $rayon;
    }
}

// Test
echo Math::carre(4);              // 16
echo Math::perimetreCercle(10);   // 62.8318
PHP,
    'difficulty' => 'medium',
    'points' => 15,
    'order_index' => 3,
]);

echo "✓ Chapitre 6 : 3 exercices créés\n";

echo "\n=== Création du Module 2 terminée ===\n";
