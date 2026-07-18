# Suggestions d'illustrations - Chapitre 4 (tronc commun procédural) : Boucles

## 📁 Emplacement des fichiers

`frontend/public/images/proc-module2-chap4/`

## 🤖 IA recommandée : Ideogram

Ces illustrations sont des **diagrammes de flux avec texte précis** (mots-clés `while`, `for`, conditions, compteurs) — voir `docs/ILLUSTRATIONS-POO-CHAPITRE1.md` pour la justification du choix d'Ideogram sur ce type de visuel.

- Prompts en anglais, rendu final en français.
- Une retouche manuelle (Excalidraw/Figma) reste recommandée pour les libellés de code exacts.

---

## 🎨 Théorie 1 : while et do-while

### 1. **while-vs-do-while.png**

**Concept** : Différence clé entre `while` (condition testée avant) et `do-while` (condition testée après, donc au moins un passage garanti)

**Suggestion de design** :

```
WHILE                              DO-WHILE

┌─────────────┐                    ┌─────────────┐
│  Condition  │──── faux ────┐     │    Bloc     │
└──────┬──────┘              │     └──────┬──────┘
       │ vrai                │            │
       ▼                     │            ▼
┌─────────────┐               │     ┌─────────────┐
│    Bloc     │               │     │  Condition  │──── vrai ──┐
└──────┬──────┘               │     └──────┬──────┘            │
       │                      │            │ faux              │
       └──────────────────────┘            ▼                   │
                              Fin      Fin                      │
                                        ▲───────────────────────┘
```

**Éléments visuels** :

- Deux flowcharts côte à côte, même style visuel
- Losange pour la condition, rectangle pour le bloc de code
- Flèche de boucle bien visible qui revient vers la condition/le bloc
- Légende claire : "testée avant" vs "testée après"

**🤖 Prompt IA (Ideogram)** :

```
Flat design flowchart diagram, two panels side by side on white background.
Left panel titled "while": a diamond shape labeled "Condition" with an arrow
looping back from a rounded rectangle labeled "Bloc" below it, condition
diamond checked first. Right panel titled "do-while": a rounded rectangle
labeled "Bloc" executed first, then a diamond labeled "Condition" with a
loop-back arrow to the block. Blue-violet (#667eea) for condition shapes,
green (#48bb78) for block shapes, bold arrows, clean sans-serif French
labels, minimalist technical diagram style, no photorealism.
```

**Priorité** : ⭐⭐⭐ Haute (différence conceptuelle souvent mal comprise)

---

## 🎨 Théorie 3 : break, continue et boucles imbriquées

### 2. **break-vs-continue.png**

**Concept** : Visualiser l'effet de `break` (sortie immédiate) vs `continue` (saut au tour suivant) sur une boucle qui parcourt 1 à 5

**Suggestion de design** :

```
Boucle for (1 à 5), condition : i === 4

BREAK                              CONTINUE
1 → 2 → 3 → [STOP]                 1 → 2 → 3 → [SKIP 4] → 5
             ✗ 4 ✗ 5                            (4 ignoré, boucle continue)
```

**Éléments visuels** :

- Ligne de nombres 1 à 5, chaque nombre dans un petit cercle
- Pour `break` : les nombres après le déclencheur sont grisés/barrés, un panneau "STOP" rouge
- Pour `continue` : le nombre déclencheur (4) est barré/sauté mais 5 reste actif, une flèche "saute" par-dessus le 4

**🤖 Prompt IA (Ideogram)** :

```
Flat design educational diagram, two horizontal rows on white background.
Top row labeled "break": five small circled numbers 1 to 5 in a horizontal
line, numbers 1-3 in green, a red "STOP" octagon icon after 3, numbers 4
and 5 grayed out/crossed. Bottom row labeled "continue": five small circled
numbers 1 to 5, numbers 1,2,3,5 in green, number 4 crossed out with a small
curved arrow jumping over it to number 5. Bold sans-serif French labels,
clean minimalist vector style, consistent color coding.
```

**Priorité** : ⭐⭐⭐ Haute (confusion fréquente chez les débutants)

---

## 📊 Récapitulatif des illustrations

| # | Fichier                    | Théorie | Priorité    |
| - | --------------------------- | -------- | ------------ |
| 1 | while-vs-do-while.png       | 1        | ⭐⭐⭐ Haute |
| 2 | break-vs-continue.png       | 3        | ⭐⭐⭐ Haute |

Pas d'illustration prévue pour la théorie 2 (`for`/`foreach`) : les exemples de code parlent d'eux-mêmes et un schéma n'apporterait pas grand-chose de plus que les blocs de code déjà présents.

---

## 🎨 Conseils de création

Reprendre la charte du Module 1 (POO) pour la cohérence visuelle globale de la plateforme :

- **Palette** : `#667eea` (bleu-violet, structure de contrôle), `#48bb78` (succès/exécution), `#f56565` (arrêt/erreur), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour le code, sans-serif pour le texte
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Tronc commun procédural - Module 2 - Chapitre 4 - Boucles
**Nombre total d'illustrations** : 2 (toutes prioritaires)
