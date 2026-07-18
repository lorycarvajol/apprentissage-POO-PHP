# Suggestions d'illustrations - Chapitre 6 (tronc commun procédural) : Tableaux multidimensionnels et fonctions avancées

## 📁 Emplacement des fichiers

`frontend/public/images/proc-module2-chap6/`

## 🤖 IA recommandée : Ideogram

Diagrammes de structure de données et de pipelines de transformation, avec texte précis — voir `docs/ILLUSTRATIONS-POO-CHAPITRE1.md` pour la justification du choix d'Ideogram.

---

## 🎨 Théorie 1 : Tableaux multidimensionnels

### 1. **tableau-de-tableaux.png**

**Concept** : Un tableau multidimensionnel comme une liste de "fiches" (chaque élément est lui-même un tableau associatif)

**Suggestion de design** :

```
$personnes = [
  ["nom" => "Alice", "age" => 28],
  ["nom" => "Bob",   "age" => 34],
]

┌─ $personnes[0] ──────────┐   ┌─ $personnes[1] ──────────┐
│ nom : "Alice"            │   │ nom : "Bob"               │
│ age : 28                  │   │ age : 34                  │
└───────────────────────────┘   └───────────────────────────┘
```

**Éléments visuels** :

- Deux "fiches" (cartes) côte à côte, chacune représentant un élément du tableau externe
- À l'intérieur de chaque carte, la structure clé/valeur déjà vue en théorie 5.2 (cohérence visuelle)
- Étiquette d'index externe (`$personnes[0]`, `$personnes[1]`) au-dessus de chaque carte

**🤖 Prompt IA (Ideogram)** :

```
Flat design diagram, two card-style rounded rectangles side by side on
white background, each labeled above with "$personnes[0]" and
"$personnes[1]" respectively. Inside each card, two key-value rows: "nom"
paired with a name value ("Alice" / "Bob"), "age" paired with a number
value (28 / 34), keys shown as small orange pill labels. Consistent style
with an associative-array diagram. Clean sans-serif typography, minimalist
technical illustration, subtle drop shadows on cards.
```

**Priorité** : ⭐⭐⭐ Haute (visualiser l'imbrication est le point de friction principal de ce chapitre)

---

## 🎨 Théorie 2 : array_map, array_filter, array_reduce

### 2. **pipeline-map-filter-reduce.png**

**Concept** : Visualiser les trois fonctions comme un pipeline de transformation d'un même tableau de départ

**Suggestion de design** :

```
[1, 2, 3, 4, 5, 6]
        │
        ├─ array_filter (pair) ──► [2, 4, 6]
        │
        ├─ array_map (×2) ───────► [2, 4, 6, 8, 10, 12]
        │
        └─ array_reduce (somme) ─► 21
```

**Éléments visuels** :

- Un tableau de départ en haut (boîtes numérotées comme en théorie 5.1)
- Trois branches distinctes vers le bas, une par fonction, chacune avec une icône/couleur différente
- Résultat final de chaque branche affiché clairement (nouveau tableau ou valeur unique)

**🤖 Prompt IA (Ideogram)** :

```
Flat design flowchart, a horizontal row of six numbered boxes at the top
representing an input array [1,2,3,4,5,6]. Three arrows branch downward
from it to three labeled outcome boxes: "array_filter" (funnel icon, green
#48bb78) leading to a smaller row of boxes [2,4,6]; "array_map" (transform/
gear icon, blue-violet #667eea) leading to a row of boxes [2,4,6,8,10,12];
"array_reduce" (arrow-converging icon, orange #ed8936) leading to a single
box showing "21". Clean sans-serif French labels, minimalist technical
diagram style, no photorealism.
```

**Priorité** : ⭐⭐⭐ Haute (les trois fonctions sont souvent confondues entre elles)

---

## 📊 Récapitulatif des illustrations

| # | Fichier                          | Théorie | Priorité    |
| - | --------------------------------- | -------- | ------------ |
| 1 | tableau-de-tableaux.png            | 1        | ⭐⭐⭐ Haute |
| 2 | pipeline-map-filter-reduce.png     | 2        | ⭐⭐⭐ Haute |

Pas d'illustration prévue pour la théorie 3 (tri : `sort`/`rsort`/`usort`) : le concept de tri est intuitif et déjà bien montré par l'exemple de code avant/après ; un schéma n'apporterait pas de valeur pédagogique supplémentaire ici.

---

## 🎨 Conseils de création

- **Palette** : `#667eea` (structure/tableaux), `#48bb78` (filter), `#ed8936` (reduce), `#2d3748` (code), `#f7fafc` (fond) — cohérent avec les chapitres 4 et 5
- **Police** : Monospace pour le code/les valeurs, sans-serif pour les libellés
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Tronc commun procédural - Module 2 - Chapitre 6 - Tableaux multidimensionnels et fonctions avancées
**Nombre total d'illustrations** : 2 (toutes prioritaires)
