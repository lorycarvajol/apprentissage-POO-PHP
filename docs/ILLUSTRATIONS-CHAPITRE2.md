# Suggestions d'illustrations - Chapitre 2 : Premières classes et objets

## 📁 Emplacement des fichiers

`frontend/public/images/module1-chap2/`

## 🤖 IA recommandée : Ideogram

Ces illustrations sont des **diagrammes techniques avec texte précis** (noms de variables, mots-clés, légendes en français) — le point faible historique des IA génératives d'image (Midjourney, DALL·E, Stable Diffusion). **Ideogram** est aujourd'hui l'outil le plus fiable du marché pour restituer du texte lisible dans une image générée.

- Les prompts ci-dessous sont **en anglais** : les IA d'image donnent de bien meilleurs résultats dans cette langue, même pour un rendu final avec du texte français.
- Pour les blocs de code multi-lignes ou les libellés très précis, une retouche manuelle dans Excalidraw/Figma après génération reste recommandée — aucune IA d'image ne garantit un texte 100% exact sur plus de quelques mots.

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

**🤖 Prompt IA (Ideogram)** :

```
Flat vector diagram, top rounded rectangle labeled "CLASSE Voiture (Moule)"
in blue-violet listing "Propriétés: marque, couleur, vitesse" and
"Méthodes: demarrer(), accelerer()". Three downward arrows to three smaller
colored car cards below labeled "Voiture 1 - Rouge", "Voiture 2 - Bleue",
"Voiture 3 - Verte". Clean minimalist educational illustration, sans-serif
French labels, white background, no photorealism.
```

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

**🤖 Prompt IA (Ideogram)** :

```
Flat design diagram, two columns side by side on light background. Left
column titled "CLASSE (Plan)", dashed gray border, showing generic fields
"$nom", "$prix", "$stock" and methods "afficher()", "vendre()". Right
column titled "OBJETS (Instances)", two solid colorful cards labeled
"Produit #1" with concrete values "Laptop, 999€, 50" and "Produit #2" with
"Souris, 29€, 150". Arrows labeled "new" connecting class to each object.
Clean sans-serif and monospace mixed typography, vector illustration
style.
```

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

**🤖 Prompt IA (Ideogram)** :

```
Flat vector diagram, one rounded rectangle at top labeled "class
CompteBancaire" listing "$titulaire, $solde, deposer(), retirer()", in
blue. Four arrows branching down to four distinct colored person-icon
cards labeled "Alice - 1500€", "Bob - 800€", "Claire - 2300€", "David -
450€". Simple flat icons, clean educational diagram, sans-serif French
labels, white background.
```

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

**🤖 Prompt IA (Ideogram)** :

```
Flat design infographic card, single rounded rectangle titled "OBJET
Voiture" divided into two horizontal sections. Top section labeled
"DONNÉES (Propriétés)" with icon-prefixed lines "marque = Peugeot",
"couleur = Rouge", "vitesse = 0". Bottom section labeled "ACTIONS
(Méthodes)" with icon-prefixed lines "demarrer()", "accelerer()",
"arreter()". Distinct background tint for each section, modern clean
typography, vector illustration style.
```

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

**🤖 Prompt IA (Ideogram)** :

```
Flat vector diagram on white background, a rounded bubble labeled
"$voiture" in the center, with two arrows: one pointing to text
"$voiture->couleur" labeled "Accéder à une propriété", another pointing to
"$voiture->demarrer()" labeled "Appeler une méthode". The arrow symbol "->"
highlighted in red/orange. Monospace font for code, sans-serif for labels,
minimalist technical diagram style.
```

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

**🤖 Prompt IA (Ideogram)** :

```
Flat design diagram, a rounded rectangle labeled "class Personne"
containing properties "$nom", "$age" and a method box "sePresenter()" with
a circular arrow inside pointing from "$this" to the properties above, in
orange/purple accent color. Caption below: "$this pointe vers l'objet
courant". Clean sans-serif and monospace typography, vector illustration
style, white background.
```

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

**🤖 Prompt IA (Ideogram)** :

```
Flat vector diagram, two separate rounded object cards side by side in
different colors, one labeled "$compte1 - titulaire: Alice", another
labeled "$compte2 - titulaire: Bob". Each has an arrow labeled "$this"
pointing from a shared method box down to its own card, illustrating that
$this changes depending on which object calls the method. Clean
minimalist educational diagram, sans-serif French labels.
```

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

**🤖 Prompt IA (Ideogram)** :

```
Flat design diagram, a rounded rectangle titled "class Calculatrice"
containing a method box "additionner($a, $b)" with highlighted code line
"$this->resultat = $a + $b" in orange, with two arrow callouts labeled
"Pour accéder à une propriété" and "Pour appeler une méthode". Monospace
font for code, sans-serif for annotations, clean technical illustration
style.
```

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

**🤖 Prompt IA (Ideogram)** :

```
Flat vector diagram showing a vertical cascade of three connected boxes
labeled "ajouterTexte()", "mettreEnMajuscules()", "afficher()", each with
an arrow labeled "return $this" flowing into the next box below,
illustrating method chaining. Clean minimalist diagram style, sans-serif
labels, monospace code snippets, white background.
```

---

## 📊 Récapitulatif des illustrations

| # | Fichier                 | Théorie | Priorité        |
| - | ----------------------- | -------- | ---------------- |
| 1 | classe-definition.png   | 1        | ⭐⭐⭐ Haute     |
| 2 | classe-vs-objet.png     | 2        | ⭐⭐⭐ Haute     |
| 3 | multiple-objets.png     | 2        | ⭐⭐⭐ Haute     |
| 4 | proprietes-methodes.png | 2        | ⭐⭐ Moyenne     |
| 5 | acces-proprietes.png    | 2        | ⭐⭐ Moyenne     |
| 6 | this-illustration.png   | 3        | ⭐⭐⭐ Haute     |
| 7 | this-context.png        | 3        | ⭐⭐⭐ Haute     |
| 8 | this-acces.png          | 3        | ⭐⭐ Moyenne     |
| 9 | this-chainage.png       | 3        | ⭐ Basse (bonus) |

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
