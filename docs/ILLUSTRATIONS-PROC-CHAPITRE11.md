# Suggestions d'illustrations - Chapitre 11 (tronc commun procédural) : Expressions régulières de base

## 📁 Emplacement des fichiers

`frontend/public/images/proc-module4-chap11/`

## 🤖 IA recommandée : Ideogram

Les regex sont un cas d'école pour l'illustration : un motif abstrait devient concret une fois superposé à une chaîne réelle avec les portions correspondantes surlignées — voir `docs/ILLUSTRATIONS-POO-CHAPITRE1.md` pour la justification du choix d'Ideogram sur les diagrammes à texte précis.

---

## 🎨 Théorie 1 : Syntaxe de base des expressions régulières

### 1. **anatomie-regex.png**

**Concept** : Décomposer le motif `/^\d{5}$/` élément par élément, avec une légende pour chaque symbole

**Suggestion de design** :

```
        /  ^   \d{5}   $  /
        │  │     │      │
        │  │     │      └─ fin de chaîne
        │  │     └──────── exactement 5 chiffres
        │  └────────────── début de chaîne
        └───────────────── délimiteur de motif
```

**Éléments visuels** :

- Le motif affiché en grand, en police monospace, avec chaque symbole séparé visuellement
- Une ligne de rappel (flèche ou trait) depuis chaque symbole vers sa légende en dessous
- Couleur différente par "catégorie" de symbole (délimiteur, ancre, classe/quantificateur)

**🤖 Prompt IA (Ideogram)** :

```
Flat design annotated diagram on white background, a large monospace regex
pattern "/^\d{5}$/" at the top, each symbol group in a different color:
slashes in gray (delimiters), "^" and "$" in orange (#ed8936, anchors),
"\d{5}" in blue-violet (#667eea, character class + quantifier). Thin
leader lines connecting each colored symbol down to a short French caption
below: "délimiteur de motif", "début de chaîne", "exactement 5 chiffres",
"fin de chaîne". Clean minimalist technical diagram, monospace for the
pattern, sans-serif for captions.
```

**Priorité** : ⭐⭐⭐ Haute (démystifie la syntaxe regex, souvent perçue comme illisible par les débutants)

---

## 🎨 Théorie 2 : preg_match : tester et extraire

### 2. **preg-match-groupes-capture.png**

**Concept** : Montrer comment les groupes de capture `(...)` d'un motif correspondent aux index de `$matches`

**Suggestion de design** :

```
Motif :  /^([\w.]+)@([\w.]+)$/
Chaîne : "contact@exemple.com"

           groupe 1              groupe 2
         ┌──────────┐          ┌────────────┐
         │ contact  │    @     │exemple.com │
         └──────────┘          └────────────┘
        $matches[1]                $matches[2]

$matches[0] = "contact@exemple.com" (toute la correspondance)
```

**Éléments visuels** :

- La chaîne testée affichée avec les deux portions capturées encadrées et étiquetées "groupe 1" / "groupe 2"
- Une flèche ou une ligne reliant chaque groupe encadré à son index correspondant dans `$matches`
- `$matches[0]` mentionné à part, avec toute la chaîne encadrée

**🤖 Prompt IA (Ideogram)** :

```
Flat design diagram on white background, the string "contact@exemple.com"
displayed in monospace font, with two portions boxed in different colors:
"contact" boxed in blue-violet (#667eea) labeled "groupe 1" above and
"$matches[1]" below, and "exemple.com" boxed in green (#48bb78) labeled
"groupe 2" above and "$matches[2]" below. The "@" symbol between them left
unboxed. A caption at the bottom: "$matches[0] = toute la correspondance".
Clean sans-serif captions, minimalist technical illustration style.
```

**Priorité** : ⭐⭐⭐ Haute (comprendre l'indexation de `$matches` est le principal point de friction de `preg_match`)

---

## 📊 Récapitulatif des illustrations

| # | Fichier                          | Théorie | Priorité    |
| - | ----------------------------------| -------- | ------------ |
| 1 | anatomie-regex.png                 | 1        | ⭐⭐⭐ Haute |
| 2 | preg-match-groupes-capture.png     | 2        | ⭐⭐⭐ Haute |

Pas d'illustration pour la théorie 3 (`preg_replace`) : l'exemple de code (transformation d'une date JJ/MM/AAAA en AAAA-MM-JJ) montre déjà clairement l'entrée et la sortie ; un schéma répéterait l'information sans ajouter de compréhension nouvelle par rapport aux deux illustrations précédentes.

---

## 🎨 Conseils de création

- **Palette** : `#ed8936` (ancres/délimiteurs), `#667eea` (groupe 1 / classes de caractères), `#48bb78` (groupe 2), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour le motif/la chaîne, sans-serif pour les légendes
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Tronc commun procédural - Module 4 - Chapitre 11 - Expressions régulières de base
**Nombre total d'illustrations** : 2 (toutes prioritaires)
