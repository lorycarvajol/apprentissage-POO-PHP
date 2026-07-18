# Suggestions d'illustrations - Chapitre 5 (tronc commun procédural) : Tableaux indexés et associatifs

## 📁 Emplacement des fichiers

`frontend/public/images/proc-module2-chap5/`

## 🤖 IA recommandée : Ideogram

Diagrammes de structure de données avec texte précis (clés, index, valeurs) — voir `docs/ILLUSTRATIONS-POO-CHAPITRE1.md` pour la justification du choix d'Ideogram.

---

## 🎨 Théorie 1 : Tableaux indexés

### 1. **tableau-indexe.png**

**Concept** : Représenter visuellement un tableau indexé comme une série de cases numérotées à partir de 0

**Suggestion de design** :

```
$couleurs = ["rouge", "vert", "bleu"]

 Index :   0        1        2
        ┌────────┬────────┬────────┐
Valeur: │ "rouge" │ "vert" │ "bleu" │
        └────────┴────────┴────────┘
```

**Éléments visuels** :

- Une rangée de cases (façon tableau/étagère), une valeur par case
- Numéro d'index affiché au-dessus de chaque case, en commençant à 0
- Couleur de fond différente pour la ligne d'index (petit label) vs la ligne de valeurs

**🤖 Prompt IA (Ideogram)** :

```
Flat design diagram, a horizontal row of three equal rounded rectangle
boxes on white background, representing an array. Above the boxes, small
index labels "0", "1", "2" in gray. Inside the boxes, the string values
"rouge", "vert", "bleu" in bold dark text, each box a light blue-violet
tint (#667eea at low opacity). Title above: "$couleurs". Clean sans-serif
typography, minimalist technical diagram style, no photorealism.
```

**Priorité** : ⭐⭐⭐ Haute (base visuelle réutilisable pour tout le chapitre)

---

## 🎨 Théorie 2 : Tableaux associatifs

### 2. **tableau-associatif.png**

**Concept** : Montrer la différence avec le tableau indexé : des clés textuelles à la place des index numériques

**Suggestion de design** :

```
$utilisateur = ["nom" => "Dupont", "age" => 32, "ville" => "Paris"]

  Clé  :    "nom"      "age"      "ville"
        ┌──────────┬──────────┬──────────┐
Valeur: │ "Dupont" │    32    │  "Paris" │
        └──────────┴──────────┴──────────┘
```

**Éléments visuels** :

- Même structure visuelle que le tableau indexé (théorie 1) pour la cohérence, mais avec des clés textuelles au-dessus au lieu de nombres
- Une flèche ou une couleur distincte pour souligner "clé → valeur"

**🤖 Prompt IA (Ideogram)** :

```
Flat design diagram, a horizontal row of three equal rounded rectangle
boxes on white background, representing an associative array. Above each
box, a string key label in a small pill shape: "nom", "age", "ville" in
orange (#ed8936). Inside the boxes, the corresponding values "Dupont", "32",
"Paris" in bold dark text. Title above: "$utilisateur". Small arrow icons
between each key pill and its value box. Clean sans-serif typography,
minimalist technical diagram style, consistent with an indexed-array
companion diagram using blue-violet tones.
```

**Priorité** : ⭐⭐⭐ Haute (contraste direct avec le tableau indexé, clé pédagogique du chapitre)

---

## 📊 Récapitulatif des illustrations

| # | Fichier                  | Théorie | Priorité    |
| - | ------------------------- | -------- | ------------ |
| 1 | tableau-indexe.png         | 1        | ⭐⭐⭐ Haute |
| 2 | tableau-associatif.png     | 2        | ⭐⭐⭐ Haute |

Pas d'illustration prévue pour la théorie 3 (fonctions de modification : `unset`, `array_merge`, `print_r`) : ce sont des opérations sur la structure déjà illustrée en théories 1 et 2, les exemples de code (avec la sortie de `print_r` incluse) suffisent à montrer le résultat.

---

## 🎨 Conseils de création

- **Palette** : `#667eea` (tableaux indexés / index numériques), `#ed8936` (clés de tableaux associatifs), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour le code/les valeurs, sans-serif pour les libellés
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Tronc commun procédural - Module 2 - Chapitre 5 - Tableaux indexés et associatifs
**Nombre total d'illustrations** : 2 (toutes prioritaires)
