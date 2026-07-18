# Suggestions d'illustrations - Chapitre 8 (tronc commun procédural) : Portée et fonctions avancées

## 📁 Emplacement des fichiers

`frontend/public/images/proc-module3-chap8/`

## 🤖 IA recommandée : Ideogram

Diagrammes techniques avec texte précis (noms de variables, appels de fonction) — voir `docs/ILLUSTRATIONS-POO-CHAPITRE1.md` pour la justification du choix d'Ideogram.

---

## 🎨 Théorie 1 : Portée des variables (local, global, static)

### 1. **portee-locale-globale.png**

**Concept** : Montrer qu'une variable globale n'est pas visible dans une fonction sans le mot-clé `global`, et qu'une variable locale ne "fuit" pas vers l'extérieur

**Suggestion de design** :

```
PORTÉE GLOBALE
┌─────────────────────────────────────────┐
│  $compteur = 0                            │
│                                            │
│   function afficherCompteur() {            │
│  ┌─────────────────────────────────────┐  │
│  │ PORTÉE LOCALE (isolée)               │  │
│  │ $compteur invisible ici              │  │
│  │ sans le mot-clé "global"              │  │
│  └─────────────────────────────────────┘  │
│   }                                       │
└─────────────────────────────────────────┘
```

**Éléments visuels** :

- Un grand rectangle "portée globale" contenant un rectangle plus petit "portée locale" (la fonction)
- Une frontière visuellement marquée (pointillés, couleur différente) entre les deux zones
- Un symbole "barré"/"non accessible" entre `$compteur` (globale) et l'intérieur de la fonction

**🤖 Prompt IA (Ideogram)** :

```
Flat design diagram, a large outer rounded rectangle labeled "Portée
globale" in blue-violet (#667eea) containing the text "$compteur = 0" at
top. Inside it, a smaller inner rounded rectangle with a dashed border,
labeled "Portée locale (fonction)", containing the text "$compteur
invisible ici". A small "no entry" / blocked icon on the dashed boundary
between the two zones. Clean sans-serif French labels, minimalist
technical illustration style, no photorealism.
```

**Priorité** : ⭐⭐⭐ Haute (la portée des variables est une source d'erreurs très fréquente chez les débutants)

---

## 🎨 Théorie 3 : Arguments variadiques et récursivité

### 2. **pile-appels-recursifs.png**

**Concept** : Visualiser la pile d'appels de `factorielle(5)` qui s'empile jusqu'au cas de base puis se "dépile" en calculant le résultat

**Suggestion de design** :

```
Empilement (descente)              Dépilement (calcul du résultat)

factorielle(5)                     factorielle(5) = 5 × 24 = 120
 └ factorielle(4)                   └ factorielle(4) = 4 × 6 = 24
    └ factorielle(3)                   └ factorielle(3) = 3 × 2 = 6
       └ factorielle(2)                   └ factorielle(2) = 2 × 1 = 2
          └ factorielle(1) = 1 (cas de base)
```

**Éléments visuels** :

- Une pile verticale de cartes empilées, une par appel imbriqué (`factorielle(5)` en haut, `factorielle(1)` tout en bas)
- Une flèche descendante "appels" à gauche, une flèche montante "résultats calculés" à droite
- Le cas de base (`factorielle(1)`) mis en évidence avec une couleur distincte (point d'arrêt de la récursion)

**🤖 Prompt IA (Ideogram)** :

```
Flat design vertical stack diagram on white background, five overlapping
rounded rectangle cards representing nested function calls, labeled from
top to bottom: "factorielle(5)", "factorielle(4)", "factorielle(3)",
"factorielle(2)", "factorielle(1)". The bottom card ("factorielle(1)") in
green (#48bb78) with a "cas de base" label, others in blue-violet
(#667eea). A downward arrow on the left labeled "appels", an upward arrow
on the right labeled "résultats calculés" with small multiplication values
next to each card (×1, ×2, ×3, ×4, ×5). Clean sans-serif French typography,
minimalist technical diagram style.
```

**Priorité** : ⭐⭐⭐ Haute (la pile d'appels est le point de blocage classique pour comprendre la récursivité)

---

## 📊 Récapitulatif des illustrations

| # | Fichier                       | Théorie | Priorité    |
| - | ------------------------------ | -------- | ------------ |
| 1 | portee-locale-globale.png       | 1        | ⭐⭐⭐ Haute |
| 2 | pile-appels-recursifs.png       | 3        | ⭐⭐⭐ Haute |

Pas d'illustration prévue pour la théorie 2 (fonctions anonymes/arrow functions) : la différence entre `function() use ($x)` et `fn() => ...` se comprend bien directement sur les exemples de code, un schéma n'apporterait pas de valeur ajoutée nette.

---

## 🎨 Conseils de création

- **Palette** : `#667eea` (portée/structure), `#48bb78` (cas de base / succès), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour le code, sans-serif pour le texte
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Tronc commun procédural - Module 3 - Chapitre 8 - Portée et fonctions avancées
**Nombre total d'illustrations** : 2 (toutes prioritaires)
