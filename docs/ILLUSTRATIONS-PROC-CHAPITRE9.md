# Suggestions d'illustrations - Chapitre 9 (tronc commun procédural) : Inclusion de fichiers

## 📁 Emplacement des fichiers

`frontend/public/images/proc-module3-chap9/`

## 🤖 IA recommandée : Ideogram

Diagramme d'arborescence de fichiers avec texte précis (noms de fichiers, mots-clés `require_once`) — voir `docs/ILLUSTRATIONS-POO-CHAPITRE1.md` pour la justification du choix d'Ideogram.

---

## 🎨 Théorie 2 : include_once/require_once et organisation d'un projet

### 1. **organisation-projet-fichiers.png**

**Concept** : Visualiser la structure à trois fichiers (config/fonctions/index) et le sens des `require_once` entre eux — c'est le seul concept du chapitre qui est intrinsèquement visuel/structurel (contrairement à `include` vs `require`, qui se comprend surtout par l'exemple de code)

**Suggestion de design** :

```
                    ┌────────────────┐
                    │   index.php     │
                    │  (point d'entrée)│
                    └────────┬────────┘
                requires_once │  requires_once
              ┌───────────────┴───────────────┐
              ▼                                ▼
     ┌─────────────────┐              ┌──────────────────┐
     │   config.php     │              │  fonctions.php    │
     │ (constantes,      │              │ (fonctions          │
     │  paramètres)       │              │  réutilisables)     │
     └─────────────────┘              └──────────────────┘
```

**Éléments visuels** :

- Trois "fichiers" représentés comme des icônes de document, reliés par des flèches `require_once`
- `index.php` en haut (point d'entrée), les deux fichiers inclus en dessous
- Une petite icône dossier autour de l'ensemble pour rappeler que ce sont des fichiers physiques distincts (contrairement à tout ce qui précède dans le tronc commun, exécuté dans un seul fichier)

**🤖 Prompt IA (Ideogram)** :

```
Flat design file-tree diagram on white background. Top: a document icon
card labeled "index.php" with subtitle "point d'entrée", in blue-violet
(#667eea). Two arrows labeled "require_once" pointing downward from it to
two document icon cards below: "config.php" (subtitle "constantes,
paramètres") in orange (#ed8936), and "fonctions.php" (subtitle "fonctions
réutilisables") in green (#48bb78). All three cards enclosed in a large
dashed-border folder icon shape labeled "mon-projet/". Clean sans-serif
French labels, minimalist technical illustration style, no photorealism.
```

**Priorité** : ⭐⭐⭐ Haute (seul concept du chapitre qui est fondamentalement spatial/structurel, pas juste syntaxique)

---

## 📊 Récapitulatif des illustrations

| # | Fichier                        | Théorie | Priorité    |
| - | -------------------------------- | -------- | ------------ |
| 1 | organisation-projet-fichiers.png  | 2        | ⭐⭐⭐ Haute |

Pas d'illustration pour les théories 1 (`include` vs `require`) et 3 (garde `function_exists`/extraction de fonction) : ce sont des différences de comportement (avertissement vs erreur fatale) ou des réflexes de code déjà bien montrés par les exemples exécutables — un schéma n'ajouterait rien que le code ne montre déjà.

---

## 🎨 Conseils de création

- **Palette** : `#667eea` (point d'entrée), `#ed8936` (configuration), `#48bb78` (fonctions), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour les noms de fichiers/code, sans-serif pour les libellés
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Tronc commun procédural - Module 3 - Chapitre 9 - Inclusion de fichiers
**Nombre total d'illustrations** : 1
