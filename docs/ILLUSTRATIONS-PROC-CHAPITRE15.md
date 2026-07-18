# Suggestions d'illustrations - Chapitre 15 (tronc commun procédural) : Fichiers et données

## 📁 Emplacement des fichiers

`frontend/public/images/proc-module5-chap15/`

## 🤖 IA recommandée : Ideogram

Diagramme de correspondance structurelle avec texte précis (clés/valeurs, syntaxe JSON) — voir `docs/ILLUSTRATIONS-POO-CHAPITRE1.md` pour la justification du choix d'Ideogram.

---

## 🎨 Théories 2 et 3 : json_encode / json_decode

### 1. **tableau-php-vers-json.png**

**Concept** : Montrer la correspondance directe entre un tableau associatif PHP et sa représentation JSON, dans les deux sens (`json_encode` / `json_decode`)

**Suggestion de design** :

```
TABLEAU PHP                              JSON

$produit = [                     json_encode      {
  "nom" => "Clavier",         ───────────────►       "nom": "Clavier",
  "prix" => 45,                                       "prix": 45,
  "disponible" => true                                "disponible": true
]                                 ◄───────────────   }
                                  json_decode(..., true)
```

**Éléments visuels** :

- Deux blocs de code côte à côte (tableau PHP à gauche, JSON à droite), avec une mise en forme identique pour souligner la correspondance clé/valeur
- Deux flèches opposées entre les blocs, une par sens de conversion, chacune étiquetée avec la fonction correspondante
- Couleur cohérente par paire clé/valeur pour relier visuellement chaque ligne PHP à sa ligne JSON équivalente

**🤖 Prompt IA (Ideogram)** :

```
Flat design diagram, two monospace code blocks side by side on white
background. Left block titled "Tableau PHP" showing an associative array
with keys "nom", "prix", "disponible" and their values, in blue-violet
(#667eea) card. Right block titled "JSON" showing the equivalent JSON
object with matching keys and values, in green (#48bb78) card. Two curved
arrows between the blocks: top arrow pointing right labeled "json_encode",
bottom arrow pointing left labeled "json_decode(..., true)". Each
corresponding key-value pair connected by a thin dotted line across the two
blocks. Clean sans-serif captions, minimalist technical illustration.
```

**Priorité** : ⭐⭐⭐ Haute (rend visible la correspondance 1:1 entre structure PHP et JSON, cœur du chapitre)

---

## 📊 Récapitulatif des illustrations

| # | Fichier                     | Théorie | Priorité    |
| - | ------------------------------| -------- | ------------ |
| 1 | tableau-php-vers-json.png       | 2 et 3   | ⭐⭐⭐ Haute |

Pas d'illustration pour la théorie 1 (lecture/écriture de fichiers) : ces fonctions (`fopen`/`fwrite`/`file_put_contents`) ne sont pas exécutables dans le sandbox d'exercices actuel (`disable_functions`), le contenu reste donc volontairement bref et illustré uniquement par les exemples de code — un schéma n'apporterait pas de valeur pédagogique supplémentaire pour une notion qui ne sera pas pratiquée sur la plateforme.

---

## 🎨 Conseils de création

- **Palette** : `#667eea` (structure PHP), `#48bb78` (JSON), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour tout le contenu (code des deux côtés), sans-serif uniquement pour les titres de blocs
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Tronc commun procédural - Module 5 - Chapitre 15 - Fichiers et données
**Nombre total d'illustrations** : 1
