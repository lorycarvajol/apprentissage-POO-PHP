# Suggestions d'illustrations - Chapitre 12 (tronc commun procédural) : Dates et formats

## 📁 Emplacement des fichiers

`frontend/public/images/proc-module4-chap12/`

## 🤖 IA recommandée : Ideogram

Diagramme de type frise chronologique avec texte précis (dates, durées) — voir `docs/ILLUSTRATIONS-POO-CHAPITRE1.md` pour la justification du choix d'Ideogram.

---

## 🎨 Théorie 3 : Différence entre deux dates

### 1. **frise-diff-dates.png**

**Concept** : Visualiser `DateTime::diff()` comme un écart mesuré sur une frise chronologique entre deux dates fixes

**Suggestion de design** :

```
   $naissance                                   $reference
   2000-03-15                                    2026-07-18
       ●───────────────────────────────────────────●
       │◄──────────────── 26 ans ─────────────────►│

       $ecart->y = 26          $ecart->days = nombre total de jours
```

**Éléments visuels** :

- Une ligne horizontale (frise) avec deux points marquant les deux dates, chacune étiquetée
- Une accolade ou flèche double sous la ligne indiquant l'écart, avec le résultat (`26 ans`)
- Une légende séparant clairement `->y` (décomposé) de `->days` (total brut), pour éviter la confusion fréquente entre les deux

**🤖 Prompt IA (Ideogram)** :

```
Flat design timeline diagram on white background, a horizontal line with
two filled circle markers, left one labeled "$naissance 2000-03-15", right
one labeled "$reference 2026-07-18". Below the line, a double-headed arrow
spanning between the two markers labeled "26 ans". Below that, two small
caption boxes side by side: one green (#48bb78) labeled "$ecart->y = 26"
subtitle "décomposé", one orange (#ed8936) labeled "$ecart->days" subtitle
"total en jours". Clean sans-serif French labels, minimalist technical
diagram style, no photorealism.
```

**Priorité** : ⭐⭐⭐ Haute (la différence entre `->y` et `->days` est une confusion fréquente)

---

## 📊 Récapitulatif des illustrations

| # | Fichier                 | Théorie | Priorité    |
| - | ------------------------- | -------- | ------------ |
| 1 | frise-diff-dates.png       | 3        | ⭐⭐⭐ Haute |

Pas d'illustration pour les théories 1 (`date()` et formats) et 2 (`DateTime`, `createFromFormat`) : ce sont des conversions valeur → chaîne formatée sans structure spatiale propre, déjà bien montrées par les exemples de code (entrée/sortie directement lisibles).

---

## 🎨 Conseils de création

- **Palette** : `#667eea` (marqueurs de date), `#48bb78` (écart décomposé), `#ed8936` (écart total), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour les dates/valeurs, sans-serif pour les libellés
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Tronc commun procédural - Module 4 - Chapitre 12 - Dates et formats
**Nombre total d'illustrations** : 1
