# Suggestions d'illustrations - Chapitre 13 (tronc commun procédural) : Gestion des erreurs en procédural

## 📁 Emplacement des fichiers

`frontend/public/images/proc-module5-chap13/`

## 🤖 IA recommandée : Ideogram

Diagramme de flux avec texte précis (mots-clés `try`/`catch`/`finally`) — voir `docs/ILLUSTRATIONS-POO-CHAPITRE1.md` pour la justification du choix d'Ideogram.

---

## 🎨 Théorie 1 : try, catch et finally

### 1. **flux-try-catch-finally.png**

**Concept** : Visualiser les deux chemins possibles (avec ou sans exception) à travers un bloc `try`/`catch`/`finally`, et le fait que `finally` s'exécute toujours

**Suggestion de design** :

```
                    ┌───────────┐
                    │    try     │
                    └─────┬─────┘
                          │
              ┌───────────┴───────────┐
              │                       │
      pas d'exception          exception levée
              │                       │
              ▼                       ▼
        (rien, on continue)    ┌───────────┐
              │                 │   catch    │
              │                 └─────┬─────┘
              │                       │
              └───────────┬───────────┘
                          ▼
                    ┌───────────┐
                    │  finally   │  (toujours exécuté)
                    └───────────┘
```

**Éléments visuels** :

- Un rectangle `try` en haut, qui se divise en deux chemins (losange de décision implicite : "exception ?")
- Un chemin direct (pas d'exception) et un chemin passant par `catch` (exception levée)
- Les deux chemins convergent vers un bloc `finally` commun, avec une mention "toujours exécuté"

**🤖 Prompt IA (Ideogram)** :

```
Flat design flowchart on white background. Top box labeled "try" in
blue-violet (#667eea). Two paths diverge below it: left path labeled "pas
d'exception" going straight down; right path labeled "exception levée"
going through a red (#f56565) box labeled "catch". Both paths converge into
a single green (#48bb78) box at the bottom labeled "finally" with a small
caption "toujours exécuté". Bold arrows, clean sans-serif French labels,
minimalist technical diagram style.
```

**Priorité** : ⭐⭐⭐ Haute (le comportement de `finally`, exécuté dans tous les cas, est souvent mal compris)

---

## 📊 Récapitulatif des illustrations

| # | Fichier                          | Théorie | Priorité    |
| - | ----------------------------------| -------- | ------------ |
| 1 | flux-try-catch-finally.png         | 1        | ⭐⭐⭐ Haute |

Pas d'illustration pour les théories 2 (lancer ses propres exceptions) et 3 (valider une entrée) : ce sont des techniques de code direct (un `throw`, un test conditionnel) sans structure de flux supplémentaire par rapport au diagramme déjà couvert en théorie 1.

---

## 🎨 Conseils de création

- **Palette** : `#667eea` (bloc try), `#f56565` (catch / erreur), `#48bb78` (finally / résolution), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour les mots-clés, sans-serif pour les libellés
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Tronc commun procédural - Module 5 - Chapitre 13 - Gestion des erreurs en procédural
**Nombre total d'illustrations** : 1
