-- ================================================================
-- Fichier : seed_data.sql
-- Description : Données de démarrage pour le contenu pédagogique
-- ================================================================

USE apprentissage_poo;

-- ================================================================
-- Insertion des chapitres pour chaque module
-- ================================================================

-- MODULE 1 : Fondamentaux de la POO (Chapitres 1-3)
INSERT INTO chapitres (module_id, title, description, order_index) VALUES
(1, 'Introduction à la Programmation Orientée Objet', 'Découvrir les paradigmes de programmation et les 4 piliers de la POO', 1),
(1, 'Premières classes et objets', 'Créer et utiliser des classes et objets en PHP', 2),
(1, 'Constructeurs et Destructeurs', 'Maîtriser le cycle de vie des objets', 3);

-- MODULE 2 : Encapsulation (Chapitres 4-6)
INSERT INTO chapitres (module_id, title, description, order_index) VALUES
(2, 'Visibilité et encapsulation', 'Comprendre public, private et protected', 4),
(2, 'Accesseurs et Mutateurs', 'Implémenter getters et setters correctement', 5),
(2, 'Méthodes et propriétés statiques', 'Utiliser static et les constantes de classe', 6);

-- MODULE 3 : Héritage (Chapitres 7-9)
INSERT INTO chapitres (module_id, title, description, order_index) VALUES
(3, 'Héritage simple', 'Maîtriser extends et la relation parent-enfant', 7),
(3, 'Surcharge et redéfinition', 'Redéfinir des méthodes et utiliser parent::', 8),
(3, 'Classes abstraites', 'Utiliser l\'abstraction pour structurer le code', 9);

-- MODULE 4 : Polymorphisme et Interfaces (Chapitres 10-11)
INSERT INTO chapitres (module_id, title, description, order_index) VALUES
(4, 'Les interfaces', 'Définir et implémenter des contrats avec implements', 10),
(4, 'Polymorphisme', 'Comprendre le polymorphisme par héritage et interface', 11);

-- MODULE 5 : Concepts avancés essentiels (Chapitres 12-14)
INSERT INTO chapitres (module_id, title, description, order_index) VALUES
(5, 'Les Traits', 'Réutiliser du code avec les traits', 12),
(5, 'Namespaces et organisation du code', 'Organiser le code avec les namespaces et PSR-4', 13),
(5, 'Gestion des erreurs avec les exceptions', 'Gérer les erreurs avec try, catch, finally', 14);

-- MODULE 6 : POO et Base de données MySQL (Chapitres 15-18)
INSERT INTO chapitres (module_id, title, description, order_index) VALUES
(6, 'Introduction à PDO orienté objet', 'Utiliser PDO de manière orientée objet', 15),
(6, 'Mapping Objet-Relationnel simple', 'Mapper les tables en classes', 16),
(6, 'Classe Model de base', 'Créer une classe Model réutilisable', 17),
(6, 'Relations entre objets et BDD', 'Gérer les relations One-to-Many et Many-to-Many', 18);

-- ================================================================
-- Insertion d'exemples de théories (Chapitre 1)
-- ================================================================

INSERT INTO theories (chapitre_id, title, content, order_index, estimated_time) VALUES
(1, 'Qu\'est-ce que la POO ?',
'La Programmation Orientée Objet (POO) est un paradigme de programmation qui utilise des "objets" pour modéliser des données et des comportements.

## Comparaison avec la programmation procédurale

**Programmation procédurale :**
- Suite d\'instructions exécutées séquentiellement
- Les données et les fonctions sont séparées
- Difficile à maintenir sur de gros projets

**Programmation orientée objet :**
- Organisation du code autour d\'objets
- Les données et les méthodes sont regroupées
- Facilite la réutilisation et la maintenance

## Avantages de la POO

1. **Réutilisabilité** : Le code peut être réutilisé via l\'héritage
2. **Maintenabilité** : Plus facile à modifier et à étendre
3. **Modularité** : Le code est organisé en modules indépendants
4. **Abstraction** : Cache la complexité interne',
1, 15),

(1, 'Les concepts clés de la POO',
'## Les 4 piliers de la POO

### 1. Encapsulation
Regrouper les données et les méthodes qui les manipulent dans une même unité (classe). Cacher les détails d\'implémentation.

### 2. Abstraction
Montrer uniquement les informations essentielles et cacher les détails complexes.

### 3. Héritage
Créer de nouvelles classes à partir de classes existantes, héritant de leurs propriétés et méthodes.

### 4. Polymorphisme
La capacité d\'un objet à prendre plusieurs formes. Une même interface peut être utilisée pour différents types d\'objets.

## Concepts de base

- **Classe** : Modèle ou plan pour créer des objets
- **Objet** : Instance d\'une classe
- **Attributs** : Variables appartenant à une classe
- **Méthodes** : Fonctions appartenant à une classe',
2, 20),

(1, 'Les objets dans le monde réel',
'## Modéliser le monde réel avec des objets

La POO s\'inspire du monde réel. Prenons l\'exemple d\'une **Voiture** :

**Attributs (caractéristiques) :**
- Marque
- Modèle
- Couleur
- Nombre de portes
- Vitesse actuelle

**Méthodes (actions) :**
- Démarrer
- Arrêter
- Accélérer
- Freiner
- Klaxonner

Chaque voiture réelle est une **instance** (objet) de la classe Voiture. Une Ferrari rouge et une Toyota bleue sont deux objets différents de la même classe.

## Exercice de réflexion

Pensez à d\'autres objets du monde réel :
- Un **Livre** : titre, auteur, nombre de pages / ouvrir(), fermer(), lire()
- Un **Compte bancaire** : solde, titulaire / déposer(), retirer(), consulter()
- Un **Utilisateur** : nom, email, mot de passe / s\'inscrire(), se connecter(), se déconnecter()',
3, 10);

-- ================================================================
-- Insertion d'exemples d'exercices (Chapitre 1)
-- ================================================================

INSERT INTO exercices (chapitre_id, title, description, instructions, starter_code, solution_code, difficulty, points, order_index) VALUES
(1, 'Identifier des objets et leurs caractéristiques',
'Cet exercice vous permet de vous familiariser avec les concepts d\'objets, d\'attributs et de méthodes.',
'Complétez la classe Livre avec les attributs et méthodes appropriés.',
'<?php

class Livre {
    // TODO: Ajouter les propriétés (titre, auteur, nbPages)

    // TODO: Ajouter une méthode afficherInfos()
}

// Test
$livre = new Livre();
',
'<?php

class Livre {
    public $titre;
    public $auteur;
    public $nbPages;

    public function afficherInfos() {
        return "Livre : " . $this->titre . " par " . $this->auteur . " (" . $this->nbPages . " pages)";
    }
}

// Test
$livre = new Livre();
$livre->titre = "1984";
$livre->auteur = "George Orwell";
$livre->nbPages = 328;
echo $livre->afficherInfos();
',
'easy', 10, 1);

-- ================================================================
-- Insertion d'exemples de théories (Chapitre 2)
-- ================================================================

INSERT INTO theories (chapitre_id, title, content, order_index, estimated_time) VALUES
(2, 'Syntaxe de base d\'une classe en PHP',
'## Créer une classe en PHP

La syntaxe de base pour définir une classe en PHP :

```php
<?php

class NomDeLaClasse {
    // Propriétés (attributs)
    public $propriete1;
    public $propriete2;

    // Méthodes
    public function methode1() {
        // Code
    }
}
```

## Règles de nommage

- Le nom de la classe commence par une majuscule
- Utilisez PascalCase (chaque mot commence par une majuscule)
- Le nom doit être descriptif

**Exemples :** `Voiture`, `CompteBancaire`, `UtilisateurPremium`',
1, 10),

(2, 'Propriétés et méthodes simples',
'## Les propriétés

Les propriétés sont des variables qui appartiennent à une classe :

```php
class Rectangle {
    public $largeur;
    public $hauteur;
}
```

## Les méthodes

Les méthodes sont des fonctions qui appartiennent à une classe :

```php
class Rectangle {
    public $largeur;
    public $hauteur;

    public function calculerSurface() {
        return $this->largeur * $this->hauteur;
    }

    public function calculerPerimetre() {
        return 2 * ($this->largeur + $this->hauteur);
    }
}
```',
2, 15),

(2, 'La variable $this',
'## Qu\'est-ce que $this ?

`$this` est une variable spéciale qui fait référence à l\'objet courant. Elle permet d\'accéder aux propriétés et méthodes de l\'objet depuis l\'intérieur de la classe.

```php
class Personne {
    public $nom;
    public $age;

    public function sePresenter() {
        return "Je m\'appelle " . $this->nom . " et j\'ai " . $this->age . " ans.";
    }

    public function vieillir() {
        $this->age++;
    }
}

$personne = new Personne();
$personne->nom = "Alice";
$personne->age = 25;
echo $personne->sePresenter(); // "Je m\'appelle Alice et j\'ai 25 ans."
```

## Points clés

- `$this` représente l\'instance courante
- On utilise `->` pour accéder aux propriétés et méthodes
- `$this` n\'est utilisable qu\'à l\'intérieur d\'une classe',
3, 12);

-- ================================================================
-- Insertion d'exemples d'exercices (Chapitre 2)
-- ================================================================

INSERT INTO exercices (chapitre_id, title, description, instructions, starter_code, solution_code, difficulty, points, order_index) VALUES
(2, 'Créer une classe Rectangle',
'Créez une classe Rectangle avec les méthodes de calcul de surface et périmètre.',
'Complétez la classe Rectangle avec les propriétés et méthodes nécessaires.',
'<?php

class Rectangle {
    // TODO: Ajouter les propriétés largeur et hauteur

    // TODO: Ajouter la méthode calculerSurface()

    // TODO: Ajouter la méthode calculerPerimetre()
}

// Test
$rect = new Rectangle();
$rect->largeur = 10;
$rect->hauteur = 5;
echo "Surface: " . $rect->calculerSurface();
echo "Périmètre: " . $rect->calculerPerimetre();
',
'<?php

class Rectangle {
    public $largeur;
    public $hauteur;

    public function calculerSurface() {
        return $this->largeur * $this->hauteur;
    }

    public function calculerPerimetre() {
        return 2 * ($this->largeur + $this->hauteur);
    }
}

// Test
$rect = new Rectangle();
$rect->largeur = 10;
$rect->hauteur = 5;
echo "Surface: " . $rect->calculerSurface(); // 50
echo "Périmètre: " . $rect->calculerPerimetre(); // 30
',
'easy', 15, 1),

(2, 'Créer une classe Calculatrice',
'Créez une classe Calculatrice avec les 4 opérations de base.',
'Implémentez les méthodes additionner, soustraire, multiplier et diviser.',
'<?php

class Calculatrice {
    // TODO: Implémenter les méthodes
}
',
'<?php

class Calculatrice {
    public function additionner($a, $b) {
        return $a + $b;
    }

    public function soustraire($a, $b) {
        return $a - $b;
    }

    public function multiplier($a, $b) {
        return $a * $b;
    }

    public function diviser($a, $b) {
        if ($b == 0) {
            return "Division par zéro impossible";
        }
        return $a / $b;
    }
}

$calc = new Calculatrice();
echo $calc->additionner(5, 3); // 8
echo $calc->diviser(10, 2); // 5
',
'easy', 15, 2);
