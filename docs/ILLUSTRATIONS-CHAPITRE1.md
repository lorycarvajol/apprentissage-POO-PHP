# Suggestions d'illustrations - Chapitre 1 : Introduction à la Programmation Orientée Objet

## 📁 Emplacement des fichiers

`frontend/public/images/module1-chap1/`

## 🤖 IA recommandée : Ideogram

Ces illustrations sont des **diagrammes techniques avec texte précis** (noms de variables, mots-clés, légendes en français) — le point faible historique des IA génératives d'image (Midjourney, DALL·E, Stable Diffusion). **Ideogram** est aujourd'hui l'outil le plus fiable du marché pour restituer du texte lisible dans une image générée.

- Les prompts ci-dessous sont **en anglais** : les IA d'image donnent de bien meilleurs résultats dans cette langue, même pour un rendu final avec du texte français.
- Pour les blocs de code multi-lignes ou les libellés très précis, une retouche manuelle dans Excalidraw/Figma après génération reste recommandée — aucune IA d'image ne garantit un texte 100% exact sur plus de quelques mots.

---

## 🎨 Théorie 1 : Qu'est-ce que la POO ?

### 1. **procedural-vs-oop.png**

**Concept** : Comparer visuellement l'organisation du code procédural et orienté objet

**Suggestion de design** :

```
PROGRAMMATION PROCÉDURALE          PROGRAMMATION ORIENTÉE OBJET

┌─────────────┐                    ┌─────────────────────┐
│  Données    │                    │   OBJET Voiture      │
│  $marque    │                    │  ┌────────────────┐  │
│  $vitesse   │   séparées de →    │  │ Données        │  │
└─────────────┘                    │  │ $marque        │  │
┌─────────────┐                    │  │ $vitesse       │  │
│  Fonctions  │                    │  ├────────────────┤  │
│ demarrer()  │                    │  │ Méthodes       │  │
│ freiner()   │                    │  │ demarrer()     │  │
└─────────────┘                    │  │ freiner()      │  │
                                    │  └────────────────┘  │
Instructions exécutées              └─────────────────────┘
dans l'ordre, du haut               Données + comportements
vers le bas                         regroupés dans un objet
```

**Éléments visuels** :

- Deux colonnes clairement séparées (avant/après)
- À gauche : liste verticale d'instructions avec une flèche descendante (séquentiel)
- À droite : un rectangle unique englobant données ET méthodes
- Texte : "Séparé" vs "Regroupé"

**🤖 Prompt IA (Ideogram)** :

```
Flat design educational infographic, split into two clearly separated panels
side by side on a light gray background (#f7fafc). Left panel titled
"Programmation procédurale" in bold dark gray text (#2d3748): a vertical
stack of 3 small rounded rectangles labeled "$marque", "$vitesse",
"demarrer()" connected by a downward arrow, showing data and functions kept
separate. Right panel titled "Programmation orientée objet": one large
rounded rectangle in blue-violet (#667eea) labeled "OBJET Voiture"
containing two inner sections, one labeled "Données" with "$marque",
"$vitesse" and one labeled "Méthodes" with "demarrer()", grouped together
inside the same box. Clean sans-serif typography, subtle drop shadows,
minimalist vector illustration style, no photorealism.
```

**Outils recommandés** : Draw.io, Excalidraw

---

### 2. **avantages-poo.png**

**Concept** : Les 4 avantages de la POO sous forme d'icônes

**Suggestion de design** :

```
┌──────────┐  ┌──────────┐  ┌──────────┐  ┌──────────┐
│    ♻️     │  │    🔧    │  │    🧩    │  │    📦    │
│Réutilisa-│  │Maintenab-│  │Modularité│  │Abstraction│
│ bilité   │  │ ilité    │  │          │  │          │
└──────────┘  └──────────┘  └──────────┘  └──────────┘
```

**Éléments visuels** :

- 4 cartes de même taille, alignées horizontalement (grille 2x2 sur mobile)
- Une icône distincte par avantage (recyclage, clé à outils, puzzle, boîte)
- Couleur de fond légèrement différente par carte pour les distinguer
- Texte court sous chaque icône

**🤖 Prompt IA (Ideogram)** :

```
Flat design vector infographic, four equal rounded square cards arranged in
a horizontal row on a white background, each with a distinct pastel color
accent. Card 1: recycling icon, French label "Réutilisabilité" below. Card
2: wrench/gear icon, label "Maintenabilité". Card 3: puzzle piece icon,
label "Modularité". Card 4: closed box icon, label "Abstraction".
Consistent modern icon style (line icons), bold sans-serif captions, soft
shadows, clean minimal educational graphic.
```

---

## 🎨 Théorie 2 : Les concepts clés de la POO

### 3. **quatre-piliers-poo.png**

**Concept** : Les 4 piliers fondamentaux de la POO

**Suggestion de design** :

```
                  ┌─────────────┐
                  │     POO     │
                  └─────────────┘
                         │
      ┌──────────┬───────┴───────┬──────────┐
      ▼          ▼               ▼          ▼
┌───────────┐┌───────────┐┌───────────┐┌───────────┐
│Encapsula- ││Abstraction││ Héritage  ││Polymorph- │
│   tion    ││           ││           ││   isme    │
│    🔒     ││    👁️     ││    🌳     ││    🎭     │
└───────────┘└───────────┘└───────────┘└───────────┘
```

**Éléments visuels** :

- Structure en pyramide/arbre : POO en haut, 4 branches vers les piliers
- Une icône représentative par pilier (cadenas, œil, arbre généalogique, masques)
- Couleurs distinctes pour chaque pilier (cohérentes avec les autres illustrations du module)

**🤖 Prompt IA (Ideogram)** :

```
Flat vector diagram, tree/hierarchy layout on white background. Top: a
rounded rectangle labeled "POO" in blue-violet (#667eea). Four lines
branching downward to four equal cards labeled "Encapsulation" (lock icon),
"Abstraction" (eye icon), "Héritage" (tree icon), "Polymorphisme" (masks
icon). Each card a distinct color (green, orange, red, purple). Clean
sans-serif French labels, minimalist technical illustration style, no
gradients, no photorealism.
```

**Outils recommandés** : Draw.io, Figma

---

### 4. **vocabulaire-poo.png**

**Concept** : Relier les termes classe / objet / attribut / méthode

**Suggestion de design** :

```
        CLASSE Voiture                    OBJET (instance)
   ┌───────────────────────┐         ┌───────────────────────┐
   │ ATTRIBUTS              │         │ $marque = "Peugeot"   │
   │ • marque               │  new →  │ $couleur = "Rouge"    │
   │ • couleur               │         │                       │
   │ MÉTHODES               │         │ demarrer() → "Vroum"  │
   │ • demarrer()            │         │                       │
   └───────────────────────┘         └───────────────────────┘
```

**Éléments visuels** :

- Classe à gauche (modèle, contours pointillés) → Objet à droite (contours pleins)
- Étiquettes "ATTRIBUTS" et "MÉTHODES" bien visibles
- Une flèche "new" entre les deux

**🤖 Prompt IA (Ideogram)** :

```
Flat design diagram on light background, two rounded rectangles side by
side connected by a bold arrow labeled "new". Left rectangle, dashed
border, gray, titled "CLASSE Voiture" with two sections "ATTRIBUTS" (bullet
list: marque, couleur) and "MÉTHODES" (bullet: demarrer()). Right
rectangle, solid border, colored, titled "OBJET (instance)" showing
concrete values "$marque = Peugeot", "$couleur = Rouge", and
"demarrer() -> Vroum". Clean monospace font for code text, sans-serif for
labels, vector illustration style.
```

---

## 🎨 Théorie 3 : Les objets dans le monde réel

### 5. **voiture-classe-objets.png**

**Concept** : Une classe est un moule, plusieurs objets peuvent en être créés

**Suggestion de design** : (reprendre le même principe que `classe-definition.png` du chapitre 2, avec l'exemple Voiture)

```
┌─────────────────────────────────┐
│      CLASSE Voiture (Moule)     │
│  Attributs: marque, couleur,    │
│  nbPortes, vitesse              │
│  Méthodes: demarrer(),          │
│  accelerer(), freiner()         │
└─────────────────────────────────┘
        ↓  ↓
┌──────────────┐      ┌──────────────┐
│ Ferrari      │      │ Toyota       │
│ Rouge        │      │ Bleue        │
└──────────────┘      └──────────────┘
```

**Éléments visuels** :

- Rectangle "moule" en haut (bleu clair)
- 2 instances en bas avec des couleurs de carrosserie différentes
- Icônes de voiture stylisées

**🤖 Prompt IA (Ideogram)** :

```
Flat vector illustration, top rounded rectangle labeled "CLASSE Voiture
(Moule)" in blue, listing attributes "marque, couleur, nbPortes, vitesse"
and methods "demarrer(), accelerer(), freiner()". Two arrows pointing down
to two smaller car icon cards below: one red car labeled "Ferrari - Rouge",
one blue car labeled "Toyota - Bleue". Simple flat car icons, clean
educational diagram style, sans-serif French labels, white background.
```

---

### 6. **objets-du-quotidien.png**

**Concept** : Trois autres objets courants vus comme des classes (Livre, Compte bancaire, Utilisateur)

**Suggestion de design** :

```
┌────────────────┐  ┌────────────────┐  ┌────────────────┐
│  📖 Livre       │  │  💳 Compte     │  │  👤 Utilisateur │
│─────────────── │  │  bancaire      │  │─────────────── │
│ titre           │  │─────────────── │  │ nom             │
│ auteur          │  │ solde          │  │ email           │
│ nbPages         │  │ titulaire      │  │ motDePasse      │
│─────────────── │  │─────────────── │  │─────────────── │
│ ouvrir()        │  │ deposer()      │  │ s'inscrire()    │
│ fermer()        │  │ retirer()      │  │ seConnecter()   │
│ lire()          │  │ consulter()    │  │ seDeconnecter() │
└────────────────┘  └────────────────┘  └────────────────┘
```

**Éléments visuels** :

- 3 cartes identiques en grille (responsive : empilées sur mobile)
- Une icône par carte
- Séparation visuelle claire entre attributs et méthodes dans chaque carte

**🤖 Prompt IA (Ideogram)** :

```
Flat design vector infographic, three equal rounded rectangle cards in a
horizontal row (stack vertically on mobile) on white background. Card 1
titled "Livre" with book icon, listing "titre, auteur, nbPages" then a
divider then "ouvrir(), fermer(), lire()". Card 2 titled "Compte bancaire"
with credit card icon, listing "solde, titulaire" then "deposer(),
retirer(), consulter()". Card 3 titled "Utilisateur" with person icon,
listing "nom, email, motDePasse" then "s'inscrire(), seConnecter(),
seDeconnecter()". Consistent modern line-icon style, clean sans-serif
typography, subtle color-coded card borders.
```

---

## 📊 Récapitulatif des illustrations

| # | Fichier                   | Théorie | Priorité    |
| - | ------------------------- | -------- | ------------ |
| 1 | procedural-vs-oop.png     | 1        | ⭐⭐⭐ Haute |
| 2 | avantages-poo.png         | 1        | ⭐⭐ Moyenne |
| 3 | quatre-piliers-poo.png    | 2        | ⭐⭐⭐ Haute |
| 4 | vocabulaire-poo.png       | 2        | ⭐⭐ Moyenne |
| 5 | voiture-classe-objets.png | 3        | ⭐⭐⭐ Haute |
| 6 | objets-du-quotidien.png   | 3        | ⭐⭐ Moyenne |

---

## 🎨 Conseils de création

Reprendre la même charte que le chapitre 2 pour garder une cohérence visuelle sur tout le module :

- **Palette** : `#667eea` (bleu-violet, concept/classe), `#48bb78` / `#ed8936` / `#f56565` (objets), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour le code, sans-serif pour le texte
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Module 1 - Chapitre 1 - Introduction à la Programmation Orientée Objet
**Nombre total d'illustrations** : 6 (3 prioritaires, 3 secondaires)
