# Suggestions d'illustrations - Chapitre 2 : Premières classes et objets

## 📁 Emplacement des fichiers
`frontend/public/images/module1-chap2/`

---

## 🎨 Théorie 1 : Syntaxe de base d'une classe en PHP

### 1. **classe-definition.png**
**Concept** : Illustrer qu'une classe est un modèle/plan de construction

**Suggestion de design** :
```
┌─────────────────────────────────┐
│      CLASSE Voiture (Moule)     │
│  ┌─────────────────────────┐   │
│  │ Propriétés:             │   │
│  │ • marque                │   │
│  │ • couleur               │   │
│  │ • vitesse               │   │
│  │                         │   │
│  │ Méthodes:               │   │
│  │ • demarrer()            │   │
│  │ • accelerer()           │   │
│  └─────────────────────────┘   │
└─────────────────────────────────┘
        ↓  ↓  ↓
┌──────────┐  ┌──────────┐  ┌──────────┐
│ Voiture 1│  │ Voiture 2│  │ Voiture 3│
│ Rouge    │  │ Bleue    │  │ Verte    │
└──────────┘  └──────────┘  └──────────┘
```

**Éléments visuels** :
- Un rectangle principal représentant la classe (couleur : bleu clair)
- Des flèches pointant vers plusieurs instances d'objets
- Utiliser des icônes de voiture pour les objets
- Texte : "Une classe = Un modèle" et "Objets = Instances du modèle"

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

## 🎨 Théorie 2 : Propriétés et méthodes simples

### 2. **classe-vs-objet.png**
**Concept** : Comparaison visuelle entre une classe et des objets créés

**Suggestion de design** :
```
CLASSE (Plan)              OBJETS (Instances)
┌─────────────┐           ┌─────────────┐
│  Produit    │           │ Produit #1  │
│─────────────│           │─────────────│
│ $nom        │    →      │ "Laptop"    │
│ $prix       │           │ 999€        │
│ $stock      │           │ 50          │
│─────────────│           └─────────────┘
│ afficher()  │           ┌─────────────┐
│ vendre()    │    →      │ Produit #2  │
└─────────────┘           │─────────────│
                          │ "Souris"    │
                          │ 29€         │
                          │ 150         │
                          └─────────────┘
```

**Éléments visuels** :
- À gauche : classe abstraite (gris clair, contours pointillés)
- À droite : 2-3 objets concrets (couleurs vives, contours pleins)
- Variables génériques dans la classe ($nom) vs valeurs concrètes dans les objets ("Laptop")
- Flèches "new" reliant la classe aux objets

---

### 3. **multiple-objets.png**
**Concept** : Plusieurs objets différents créés depuis une même classe

**Suggestion de design** :
```
            class CompteBancaire
            ┌─────────────────┐
            │ $titulaire      │
            │ $solde          │
            │ deposer()       │
            │ retirer()       │
            └─────────────────┘
                    ↓
    ┌───────────┬───────────┬───────────┐
    ↓           ↓           ↓           ↓
┌────────┐  ┌────────┐  ┌────────┐  ┌────────┐
│ Alice  │  │  Bob   │  │ Claire │  │ David  │
│ 1500€  │  │  800€  │  │ 2300€  │  │  450€  │
└────────┘  └────────┘  └────────┘  └────────┘
```

**Éléments visuels** :
- Une classe en haut (rectangle bleu)
- 4 objets en bas avec des valeurs différentes
- Chaque objet a une couleur distincte
- Montrer que chaque objet a ses propres données
- Ajouter des icônes de personnes ou de cartes bancaires

---

### 4. **proprietes-methodes.png**
**Concept** : Anatomie d'un objet avec propriétés et méthodes

**Suggestion de design** :
```
┌────────────────────────────────────┐
│         OBJET Voiture              │
├────────────────────────────────────┤
│  DONNÉES (Propriétés)              │
│  🏷️ $marque = "Peugeot"           │
│  🎨 $couleur = "Rouge"             │
│  ⚡ $vitesse = 0                   │
├────────────────────────────────────┤
│  ACTIONS (Méthodes)                │
│  ▶️ demarrer()                     │
│  ⏩ accelerer($vitesse)            │
│  ⏹️ arreter()                      │
│  📊 afficherInfos()                │
└────────────────────────────────────┘
```

**Éléments visuels** :
- Un rectangle divisé en deux parties
- Partie haute : propriétés avec icônes (étiquettes, couleurs, etc.)
- Partie basse : méthodes avec icônes d'actions (play, stop, etc.)
- Couleur différente pour chaque section
- Style : moderne, épuré, avec émojis ou icônes

---

### 5. **acces-proprietes.png**
**Concept** : Accès aux propriétés et méthodes avec l'opérateur ->

**Suggestion de design** :
```
    $voiture = new Voiture();
         ↓
    ┌───────────────┐
    │   $voiture    │  ──→  Accéder à une propriété
    └───────────────┘       $voiture->couleur
            │
            └──→  Appeler une méthode
                  $voiture->demarrer()
                           ↑
                       Opérateur ->
```

**Éléments visuels** :
- Variable objet au centre (bulle ou rectangle)
- Flèches montrant l'accès via ->
- Code PHP stylisé avec coloration syntaxique
- Encadrer l'opérateur -> en rouge pour le mettre en évidence
- Exemples concrets : `$objet->propriete` et `$objet->methode()`

---

## 🎨 Théorie 3 : La variable $this

### 6. **this-illustration.png**
**Concept** : $this représente l'objet courant

**Suggestion de design** :
```
         DANS LA CLASSE
    ┌─────────────────────┐
    │  class Personne     │
    │  ┌───────────────┐  │
    │  │ $nom          │  │
    │  │ $age          │  │
    │  │               │  │
    │  │ sePresenter(){│  │
    │  │   $this ──┐   │  │
    │  │           ↓   │  │
    │  │  "Je suis"    │  │
    │  │  + $this->nom │  │
    │  └───────────────┘  │
    └─────────────────────┘

    $this pointe vers l'objet courant
```

**Éléments visuels** :
- Une classe avec une méthode
- À l'intérieur, montrer $this avec une flèche circulaire pointant vers les propriétés
- Couleur spéciale pour $this (orange ou violet)
- Annotation : "$this = l'objet lui-même"

---

### 7. **this-context.png**
**Concept** : $this change de contexte selon l'objet appelant

**Suggestion de design** :
```
    class CompteBancaire {
        public $titulaire;
        public $solde;

        public function afficher() {
            echo $this->titulaire;  ← $this change !
        }
    }

    $compte1 = new CompteBancaire();     $compte2 = new CompteBancaire();
    $compte1->titulaire = "Alice";       $compte2->titulaire = "Bob";

    $compte1->afficher()                 $compte2->afficher()
         ↓                                    ↓
    $this = $compte1                     $this = $compte2
    Affiche "Alice"                      Affiche "Bob"
```

**Éléments visuels** :
- Deux objets côte à côte (couleurs différentes)
- Flèches montrant $this pointant vers l'objet approprié
- Mise en évidence du contexte d'exécution
- Texte explicatif : "$this est toujours l'objet qui appelle la méthode"

---

### 8. **this-acces.png**
**Concept** : Accès aux propriétés et méthodes via $this

**Suggestion de design** :
```
    À l'intérieur d'une méthode :

    ┌────────────────────────────┐
    │  class Calculatrice        │
    │  ┌──────────────────────┐  │
    │  │ $resultat = 0        │  │
    │  │                      │  │
    │  │ additionner($a, $b) {│  │
    │  │   $this->resultat ───┼──┐
    │  │      = $a + $b;      │  │
    │  │   return $this       │  │
    │  │      ->resultat;     │  │
    │  └──────────────────────┘  │
    └────────────────────────────┘
              ↑
         Accès via $this
```

**Éléments visuels** :
- Code de méthode agrandi
- $this en couleur (orange)
- Flèches montrant l'accès : `$this->propriete`
- Encadrés : "Pour accéder à une propriété" et "Pour appeler une méthode"
- Exemples : `$this->nom`, `$this->calculer()`

---

### 9. **this-chainage.png** (Bonus)
**Concept** : Chaînage de méthodes avec return $this

**Suggestion de design** :
```
    $texte->ajouterTexte("Hello")
           ->mettreEnMajuscules()
           ->afficher();

    Comment ça marche ?

    Méthode 1: ajouterTexte()
    └─ return $this  ──┐
                       ↓
    Méthode 2: mettreEnMajuscules()
    └─ return $this  ──┐
                       ↓
    Méthode 3: afficher()
```

**Éléments visuels** :
- Flèches en cascade montrant le flux
- Code chaîné avec indentation
- return $this mis en évidence
- Annotation : "Chaque méthode retourne l'objet = chaînage possible"

---

## 📊 Récapitulatif des illustrations

| # | Fichier | Théorie | Priorité |
|---|---------|---------|----------|
| 1 | classe-definition.png | 1 | ⭐⭐⭐ Haute |
| 2 | classe-vs-objet.png | 2 | ⭐⭐⭐ Haute |
| 3 | multiple-objets.png | 2 | ⭐⭐⭐ Haute |
| 4 | proprietes-methodes.png | 2 | ⭐⭐ Moyenne |
| 5 | acces-proprietes.png | 2 | ⭐⭐ Moyenne |
| 6 | this-illustration.png | 3 | ⭐⭐⭐ Haute |
| 7 | this-context.png | 3 | ⭐⭐⭐ Haute |
| 8 | this-acces.png | 3 | ⭐⭐ Moyenne |
| 9 | this-chainage.png | 3 | ⭐ Basse (bonus) |

---

## 🎨 Conseils de création

### Palette de couleurs recommandée
- **Classe/Concept** : `#667eea` (bleu-violet)
- **Objets** : `#48bb78` (vert), `#ed8936` (orange), `#f56565` (rouge)
- **$this** : `#d69e2e` (jaune-orange)
- **Code** : `#2d3748` (gris foncé)
- **Fond** : `#f7fafc` (gris très clair)

### Style général
- Police : Monospace pour le code (Fira Code, JetBrains Mono)
- Police : Sans-serif pour le texte (Inter, Roboto)
- Icônes : Material Design Icons ou Font Awesome
- Bordures : Arrondies (8px)
- Ombres : Légères pour la profondeur

### Dimensions recommandées
- Largeur : 800-1200px
- Format : PNG avec fond transparent ou blanc
- Résolution : 72-150 DPI (pour le web)
- Compression : Optimisée avec TinyPNG

---

## 🛠️ Outils recommandés

1. **Draw.io** (diagrams.net)
   - Gratuit, en ligne
   - Parfait pour les schémas techniques
   - Export PNG/SVG

2. **Excalidraw**
   - Gratuit, en ligne
   - Style dessiné à la main
   - Très intuitif

3. **Figma**
   - Gratuit pour usage personnel
   - Design professionnel
   - Collaboration en temps réel

4. **Canva**
   - Templates éducatifs
   - Facilité d'utilisation
   - Bibliothèque d'icônes

5. **Inkscape** (pour SVG)
   - Gratuit, open-source
   - Vectoriel
   - Professionnel

---

## 📝 Notes importantes

- **Cohérence visuelle** : Utiliser le même style pour toutes les illustrations
- **Accessibilité** : Bon contraste de couleurs
- **Clarté** : Éviter la surcharge d'informations
- **Texte** : Utiliser des polices lisibles, taille minimum 14px
- **Exemples réels** : Préférer des exemples concrets (voiture, compte bancaire, etc.)

---

**Date de création** : Octobre 2025
**Chapitre** : Module 1 - Chapitre 2 - Premières classes et objets
**Nombre total d'illustrations** : 9 (6 prioritaires, 3 optionnelles)
