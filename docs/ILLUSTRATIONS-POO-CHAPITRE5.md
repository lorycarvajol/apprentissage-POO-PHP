# Suggestions d'illustrations - Chapitre 5 : Accesseurs et Mutateurs

## 📁 Emplacement des fichiers
`frontend/public/images/module2-chap5/`

## 🤖 IA recommandée : Ideogram

Ces illustrations sont des **diagrammes techniques avec texte précis** (noms de variables, mots-clés, légendes en français) — le point faible historique des IA génératives d'image (Midjourney, DALL·E, Stable Diffusion). **Ideogram** est aujourd'hui l'outil le plus fiable du marché pour restituer du texte lisible dans une image générée.

- Les prompts ci-dessous sont **en anglais** : les IA d'image donnent de bien meilleurs résultats dans cette langue, même pour un rendu final avec du texte français.
- Pour les blocs de code multi-lignes ou les libellés très précis, une retouche manuelle dans Excalidraw/Figma après génération reste recommandée — aucune IA d'image ne garantit un texte 100% exact sur plus de quelques mots.

---

## 🎨 Théorie 1 : Getters et Setters : pourquoi et comment

### 1. **getters-setters.png**
**Concept** : Une propriété privée accessible uniquement via des méthodes dédiées

**Suggestion de design** :
```
                 ┌─────────────────────┐
   getPrix() ──→ │                     │ ──→ 19.99
                 │  private $prix      │
   setPrix(25) ──→│                     │
                 └─────────────────────┘
                  Aucun accès direct possible
```

**Éléments visuels** :
- Une propriété privée représentée comme une "boîte fermée" au centre
- Deux portes d'entrée/sortie clairement identifiées : une pour lire (getter), une pour écrire (setter)
- Style "gatekeeper" / poste de contrôle

**🤖 Prompt IA (Ideogram)** :
```
Flat vector diagram, a locked box in the center labeled "private $prix"
with a padlock icon. Two labeled arrows: one entering the box captioned
"setPrix(25)" with a door icon, one leaving the box captioned "getPrix()
-> 19.99" with a different door icon. Caption below: "Aucun accès direct
possible". Clean sans-serif and monospace mixed typography, minimalist
gatekeeper-style illustration, white background.
```

**Outils recommandés** : Draw.io, Excalidraw

---

## 🎨 Théorie 2 : Validation des données dans les setters

### 2. **validation-setter.png**
**Concept** : Le setter filtre les valeurs invalides avant de les accepter

**Suggestion de design** :
```
setAge(-5)                          setAge(25)
    │                                    │
    ▼                                    ▼
┌─────────────────┐              ┌─────────────────┐
│ Vérification :   │              │ Vérification :   │
│ 0 <= age <= 150 ?│              │ 0 <= age <= 150 ?│
└─────────────────┘              └─────────────────┘
    │                                    │
    ▼ NON                                ▼ OUI
┌─────────────────┐              ┌─────────────────┐
│ ❌ Exception      │              │ ✓ $age = 25       │
│    levée          │              │   assigné          │
└─────────────────┘              └─────────────────┘
```

**Éléments visuels** :
- Deux flux parallèles (valeur rejetée à gauche en rouge, valeur acceptée à droite en vert)
- Un losange de validation identique dans les deux cas
- Icônes croix rouge / coche verte pour le résultat

**🤖 Prompt IA (Ideogram)** :
```
Flat design flowchart, two parallel vertical flows side by side on white
background. Left flow: code text "setAge(-5)" arrow down into a diamond
"Vérification : 0 <= age <= 150 ?" arrow down into a red card "Exception
levée" with a red X icon. Right flow: code text "setAge(25)" arrow down
into the same diamond shape into a green card "$age = 25 assigné" with a
green check icon. Clean sans-serif and monospace typography, minimalist
flowchart style.
```

---

## 🎨 Théorie 3 : Getters calculés et propriétés dérivées

### 3. **getter-calcule.png**
**Concept** : Un getter combine plusieurs propriétés pour produire une valeur calculée à la volée

**Suggestion de design** :
```
   private $prenom = "Alice"  ─┐
                                ├──→  getNomComplet()  ──→  "Alice Dupont"
   private $nom = "Dupont"    ─┘
                              (calculé à chaque appel, jamais stocké)
```

**Éléments visuels** :
- Deux propriétés sources fusionnant vers une seule méthode getter
- Résultat final affiché à droite, avec une icône "calculatrice" ou "engrenage"
- Annotation claire : "pas de propriété nomComplet stockée"

**🤖 Prompt IA (Ideogram)** :
```
Flat vector diagram, two labeled property boxes "private $prenom = Alice"
and "private $nom = Dupont" merging with arrows into a gear/calculator
icon labeled "getNomComplet()", which outputs an arrow to a final result
card "Alice Dupont". Caption below: "calculé à chaque appel, jamais
stocké". Clean sans-serif typography, minimalist vector illustration
style, white background.
```

**Outils recommandés** : Draw.io, Figma

---

## 🎨 Théorie 4 : Méthodes magiques __get() et __set()

### 4. **methodes-magiques-get-set.png**
**Concept** : `__get()` et `__set()` interceptent automatiquement l'accès aux propriétés non déclarées

**Suggestion de design** :
```
    $config->langue = "fr";              echo $config->langue;
            │                                     │
            ▼                                     ▼
     ┌─────────────┐                       ┌─────────────┐
     │  __set()     │                       │  __get()     │
     │  interceptE  │                       │  interceptE  │
     └─────────────┘                       └─────────────┘
            │                                     │
            ▼                                     ▼
     ┌───────────────────────────────────────────────┐
     │     private $donnees = ['langue' => 'fr']       │
     └───────────────────────────────────────────────┘
```

**Éléments visuels** :
- Deux flux (écriture à gauche, lecture à droite) convergeant vers un tableau interne unique
- Icône "aiguillage" ou "interception" pour __get()/__set()
- Couleur distincte pour bien montrer que ce sont des méthodes "magiques" (violet ou doré)

**🤖 Prompt IA (Ideogram)** :
```
Flat design diagram, two flows converging into a single internal storage
box. Left flow: code "$config->langue = fr" arrow down through a purple
box labeled "__set() intercepte". Right flow: code "echo $config->langue"
arrow down through a purple box labeled "__get() intercepte". Both arrows
converge into a shared box at the bottom labeled "private $donnees =
[langue => fr]". Clean sans-serif and monospace typography, minimalist
technical illustration style, white background.
```

---

## 📊 Récapitulatif des illustrations

| # | Fichier | Théorie | Priorité |
|---|---------|---------|----------|
| 1 | getters-setters.png | 1 | ⭐⭐⭐ Haute |
| 2 | validation-setter.png | 2 | ⭐⭐⭐ Haute |
| 3 | getter-calcule.png | 3 | ⭐⭐ Moyenne |
| 4 | methodes-magiques-get-set.png | 4 | ⭐⭐ Moyenne |

---

## 🎨 Conseils de création

Même charte graphique que les chapitres précédents pour la cohérence du module :

- **Palette** : `#667eea` (concept), `#48bb78` (validation réussie/vert), `#f56565` (erreur/rouge), `#805ad5` (méthodes magiques/violet), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour le code, sans-serif pour le texte
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Module 2 - Chapitre 5 - Accesseurs et Mutateurs
**Nombre total d'illustrations** : 4 (2 prioritaires, 2 secondaires)
