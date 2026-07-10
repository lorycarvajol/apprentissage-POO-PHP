<?php

/**
 * Suite de enrich_module6_content_3.php : chapitre 18 (Relations entre modèles).
 *
 * Usage : php database/enrich_module6_content_4.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$pdo = Database::getConnection();
$update = $pdo->prepare("UPDATE theories SET content = :content WHERE id = :id");

echo "=== Enrichissement Module 6 - chapitre 18 ===\n\n";

// ================================================================
// Théorie 67 : Relations One-to-Many en POO
// ================================================================
$content = <<<'HTML'
<h2>Un auteur, plusieurs livres</h2>

<p>Une relation <strong>One-to-Many</strong> (un-à-plusieurs) existe quand un enregistrement est lié à plusieurs autres. Par exemple, un Auteur peut avoir écrit plusieurs Livres.</p>

<pre><code class="language-php">&lt;?php

// Table livres(id, titre, auteur_id) — auteur_id est la clé étrangère

class Auteur {
    public $id;
    public $nom;
    private $pdo;

    public function getLivres() {
        $stmt = $this->pdo->prepare("SELECT * FROM livres WHERE auteur_id = :id");
        $stmt->execute(['id' => $this->id]);
        return $stmt->fetchAll();
    }
}</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module6-chap18/relation-one-to-many.png" alt="Un objet Auteur relié par une flèche à plusieurs objets Livre, chaque Livre contenant une clé étrangère auteur_id pointant vers l'auteur unique qui l'a écrit" />
  <figcaption>Figure 1 : Un Auteur a plusieurs Livres, chaque Livre appartient à un seul Auteur</figcaption>
</figure>

<p>Ce type de relation est probablement le plus fréquent dans n'importe quelle base de données réelle : un utilisateur a plusieurs commandes, un module a plusieurs chapitres, un chapitre a plusieurs théories — cette plateforme elle-même en est truffée. La clé étrangère <code>auteur_id</code> dans la table <code>livres</code> est ce qui matérialise ce lien côté base de données ; <code>getLivres()</code> est ce qui le rend utilisable naturellement côté objet, sans que le code appelant ait besoin d'écrire lui-même la moindre requête SQL.</p>
HTML;
$update->execute(['content' => $content, 'id' => 67]);
echo "✓ Théorie 67\n";

// ================================================================
// Théorie 68 : Relations Many-to-Many basics
// ================================================================
$content = <<<'HTML'
<h2>Quand chaque côté peut en avoir plusieurs</h2>

<p>Une relation <strong>Many-to-Many</strong> (plusieurs-à-plusieurs) existe quand un Étudiant peut suivre plusieurs Cours, et qu'un Cours peut avoir plusieurs Étudiants. Ce type de relation nécessite une <strong>table pivot</strong> intermédiaire.</p>

<pre><code class="language-php">&lt;?php

// Table pivot : inscriptions(etudiant_id, cours_id)

class Etudiant {
    public $id;
    private $pdo;

    public function getCours() {
        $stmt = $this->pdo->prepare(
            "SELECT cours.* FROM cours
             JOIN inscriptions ON cours.id = inscriptions.cours_id
             WHERE inscriptions.etudiant_id = :id"
        );
        $stmt->execute(['id' => $this->id]);
        return $stmt->fetchAll();
    }
}</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module6-chap18/relation-many-to-many.png" alt="Plusieurs objets Etudiant et plusieurs objets Cours reliés indirectement via une table pivot inscriptions contenant etudiant_id et cours_id, chaque étudiant pouvant suivre plusieurs cours et chaque cours accueillant plusieurs étudiants" />
  <figcaption>Figure 1 : La table pivot relie deux entités qui peuvent chacune en avoir plusieurs de l'autre côté</figcaption>
</figure>

<p>La différence essentielle avec la relation One-to-Many précédente : ici, aucune des deux tables <code>etudiants</code> ou <code>cours</code> ne peut contenir directement la clé étrangère de l'autre, puisque chaque étudiant a plusieurs cours <strong>et</strong> chaque cours a plusieurs étudiants. La table pivot <code>inscriptions</code> résout cette impasse en stockant chaque combinaison (étudiant, cours) sous forme d'une ligne indépendante — une seule inscription supplémentaire suffit à ajouter un lien, sans jamais dupliquer les données de l'étudiant ou du cours eux-mêmes.</p>
HTML;
$update->execute(['content' => $content, 'id' => 68]);
echo "✓ Théorie 68\n";

// ================================================================
// Théorie 69 : Chargement des relations
// ================================================================
$content = <<<'HTML'
<h2>Quand charger les données liées ?</h2>

<p>Il existe deux stratégies pour charger une relation : le <strong>lazy loading</strong> (chargement différé) et l'<strong>eager loading</strong> (chargement anticipé).</p>

<h2>Lazy loading</h2>

<p>Les livres d'un auteur ne sont chargés que si on appelle explicitement <code>getLivres()</code> — potentiellement jamais.</p>

<pre><code class="language-php">&lt;?php

$auteur = Auteur::find(1); // Une seule requête pour l'auteur
// ... $auteur->getLivres() n'est appelé que si besoin, plus tard</code></pre>

<h2>Eager loading</h2>

<p>Les livres sont chargés en même temps que l'auteur, dès le départ, généralement en une requête combinée.</p>

<figure class="theory-image size-large">
  <img src="/images/module6-chap18/chargement-relations.png" alt="Comparaison entre lazy loading (les livres sont chargés seulement si getLivres() est appelé plus tard) et eager loading (les livres sont chargés immédiatement avec l'auteur, dès la première requête)" />
  <figcaption>Figure 1 : Lazy loading charge à la demande, eager loading charge par anticipation</figcaption>
</figure>

<h2>Comment choisir ?</h2>

<ul>
  <li><strong>Lazy loading</strong> : plus simple, évite de charger des données inutilisées</li>
  <li><strong>Eager loading</strong> : plus performant quand on sait qu'on aura besoin de la relation (évite de multiplier les requêtes)</li>
</ul>

<p>Le vrai piège du lazy loading apparaît en boucle : imaginez afficher une liste de 50 auteurs, et appeler <code>getLivres()</code> sur chacun pour afficher leur nombre de livres. Cela déclencherait 50 requêtes SQL supplémentaires, une par auteur — un problème bien connu sous le nom de "N+1 requêtes". L'eager loading évite ce piège en récupérant tous les livres de tous les auteurs en une seule requête combinée, puis en les répartissant en mémoire entre les objets <code>Auteur</code> correspondants.</p>
HTML;
$update->execute(['content' => $content, 'id' => 69]);
echo "✓ Théorie 69\n";

// ================================================================
// Théorie 70 : Intégrité référentielle
// ================================================================
$content = <<<'HTML'
<h2>Empêcher les données orphelines</h2>

<p>L'<strong>intégrité référentielle</strong> garantit qu'une clé étrangère pointe toujours vers un enregistrement qui existe réellement. MySQL peut appliquer cette règle automatiquement avec une contrainte <code>FOREIGN KEY</code>.</p>

<pre><code class="language-php">CREATE TABLE livres (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(200),
    auteur_id INT,
    FOREIGN KEY (auteur_id) REFERENCES auteurs(id) ON DELETE CASCADE
);</code></pre>

<figure class="theory-image size-large">
  <img src="/images/module6-chap18/integrite-referentielle.png" alt="Un auteur supprimé de la base entraînant automatiquement, grâce à ON DELETE CASCADE, la suppression de tous ses livres associés plutôt que de laisser des livres orphelins avec un auteur_id invalide" />
  <figcaption>Figure 1 : ON DELETE CASCADE évite les enregistrements orphelins après une suppression</figcaption>
</figure>

<h2>Pourquoi c'est essentiel</h2>

<ul>
  <li>Empêche de créer un livre avec un <code>auteur_id</code> qui n'existe pas</li>
  <li><code>ON DELETE CASCADE</code> supprime automatiquement les données liées quand le parent est supprimé</li>
  <li>Évite les incohérences que le code PHP seul pourrait laisser passer par erreur</li>
</ul>

<p>Cette contrainte illustre un principe qui traverse tout ce module : ne jamais faire reposer sur la seule discipline du code PHP ce que la base de données peut garantir elle-même de façon absolue. Un développeur pourrait oublier une vérification avant de supprimer un auteur ; MySQL, lui, ne l'oubliera jamais — <code>ON DELETE CASCADE</code> agit au niveau du moteur de base de données, quel que soit le code (bien ou mal écrit) qui déclenche la suppression. C'est exactement le même filet de sécurité que les clés étrangères de cette plateforme utilisent pour supprimer proprement toutes les données liées à un compte lors d'une suppression de compte.</p>
HTML;
$update->execute(['content' => $content, 'id' => 70]);
echo "✓ Théorie 70\n";

echo "\n=== Module 6 entièrement enrichi ===\n";
