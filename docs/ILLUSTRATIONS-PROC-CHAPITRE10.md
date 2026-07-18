# Suggestions d'illustrations - Chapitre 10 (tronc commun procédural) : Fonctions de chaînes de caractères

## 📁 Emplacement des fichiers

`frontend/public/images/proc-module4-chap10/`

## 🤖 IA recommandée : Ideogram

Diagramme de structure de données avec texte précis (caractères, index) — voir `docs/ILLUSTRATIONS-POO-CHAPITRE1.md` pour la justification du choix d'Ideogram.

---

## 🎨 Théorie 2 : Découper, assembler et nettoyer une chaîne

### 1. **anatomie-chaine-substr.png**

**Concept** : Une chaîne de caractères vue comme une série de cases indexées à partir de 0 — même logique visuelle que le tableau indexé du Module 2 (`tableau-indexe.png`), appliquée cette fois aux caractères, pour illustrer `substr()`

**Suggestion de design** :

```
$mot = "Programmation"

 Index :  0   1   2   3   4   5   6   7   8   9  10  11  12
        ┌───┬───┬───┬───┬───┬───┬───┬───┬───┬───┬───┬───┬───┐
        │ P │ r │ o │ g │ r │ a │ m │ m │ a │ t │ i │ o │ n │
        └───┴───┴───┴───┴───┴───┴───┴───┴───┴───┴───┴───┴───┘
          └─── substr($mot, 0, 4) ───┘         └── substr($mot, 7) ──┘
                  = "Prog"                          = "mation"
```

**Éléments visuels** :

- Une rangée de petites cases, une lettre par case (même style que `tableau-indexe.png` du Module 2, pour la cohérence visuelle du tronc commun)
- Index affiché au-dessus de chaque case
- Deux accolades en dessous, chacune entourant la portion extraite par un appel `substr()` différent, avec le résultat affiché

**🤖 Prompt IA (Ideogram)** :

```
Flat design diagram, a horizontal row of thirteen small equal square boxes
on white background, each containing one letter spelling "Programmation".
Small index numbers 0 to 12 above each box in gray. Below the boxes, two
curly brace annotations: one under boxes 0-3 labeled "substr($mot, 0, 4) =
Prog", another under boxes 7-12 labeled "substr($mot, 7) = mation". Blue-
violet (#667eea) tint for the letter boxes, consistent with an existing
indexed-array diagram style. Clean sans-serif and monospace mixed
typography, minimalist technical illustration.
```

**Priorité** : ⭐⭐⭐ Haute (le décalage d'index dans `substr` est une source classique d'erreurs de type "off-by-one")

---

## 📊 Récapitulatif des illustrations

| # | Fichier                       | Théorie | Priorité    |
| - | ------------------------------- | -------- | ------------ |
| 1 | anatomie-chaine-substr.png       | 2        | ⭐⭐⭐ Haute |

Pas d'illustration pour les théories 1 (longueur/casse/recherche) et 3 (`sprintf`/`number_format`) : ce sont des transformations de valeur (chaîne → chaîne, chaîne → nombre formaté) sans structure spatiale à schématiser ; les exemples de code montrent directement l'entrée et la sortie.

---

## 🎨 Conseils de création

- **Palette** : `#667eea` (cases de caractères, cohérent avec les tableaux du Module 2), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour les caractères/index, sans-serif pour les libellés
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Tronc commun procédural - Module 4 - Chapitre 10 - Fonctions de chaînes de caractères
**Nombre total d'illustrations** : 1
