# Suggestions d'illustrations - Chapitre 17 : Classe Model de base

## 📁 Emplacement des fichiers
`frontend/public/images/module6-chap17/`

## 🤖 IA recommandée : Ideogram

Ces illustrations sont des **diagrammes techniques avec texte précis** (noms de variables, mots-clés, légendes en français) — le point faible historique des IA génératives d'image (Midjourney, DALL·E, Stable Diffusion). **Ideogram** est aujourd'hui l'outil le plus fiable du marché pour restituer du texte lisible dans une image générée.

- Les prompts ci-dessous sont **en anglais** : les IA d'image donnent de bien meilleurs résultats dans cette langue, même pour un rendu final avec du texte français.
- Pour les blocs de code multi-lignes ou les libellés très précis, une retouche manuelle dans Excalidraw/Figma après génération reste recommandée — aucune IA d'image ne garantit un texte 100% exact sur plus de quelques mots.

---

## 🎨 Théorie 1 : Créer une classe parent pour tous les modèles

### 1. **model-classe-parente.png**
**Concept** : Model centralise ce qui est commun, chaque entité ne définit que sa spécificité

**Suggestion de design** :
```
        abstract class Model
        ┌─────────────────────────┐
        │ $pdo (connexion partagée) │
        └─────────────────────────┘
              extends │ extends
        ┌─────────────┴─────────────┐
        ▼                           ▼
┌──────────────────┐      ┌──────────────────┐
│  class User        │      │  class Article    │
│  $table = "users"   │      │  $table = "articles"│
└──────────────────┘      └──────────────────┘
```

**Éléments visuels** :
- Model en haut avec la connexion partagée
- Deux classes filles en dessous, chacune ne définissant qu'une seule ligne spécifique
- Bien montrer la simplicité de ce que chaque classe fille ajoute

**🤖 Prompt IA (Ideogram)** :
```
Flat vector diagram, top rounded rectangle labeled "abstract class Model"
containing "$pdo (connexion partagée)", in blue. Two arrows labeled
"extends" pointing down to two child boxes: "class User - $table = users"
and "class Article - $table = articles". Clean sans-serif and monospace
typography, minimalist educational diagram style, white background.
```

**Outils recommandés** : Draw.io, Excalidraw

---

## 🎨 Théorie 2 : Méthodes communes et réutilisables

### 2. **methodes-communes.png**
**Concept** : Une seule implémentation de find(), réutilisée par toutes les entités

**Suggestion de design** :
```
        abstract class Model
        ┌─────────────────────────┐
        │  find($id) { ... }        │  ◄── Écrite une seule fois
        └─────────────────────────┘
                │           │
                ▼           ▼
      User::find(1)   Article::find(1)
```

**Éléments visuels** :
- La méthode unique en haut avec une icône "une seule fois" (étoile ou cadenas)
- Deux appels différents en bas partageant la même flèche d'origine
- Style épuré mettant en avant la non-duplication

**🤖 Prompt IA (Ideogram)** :
```
Flat design diagram, top box "abstract class Model - find($id) { ... }"
with a "écrite une seule fois" badge icon. Two arrows branching down to
two usage examples: "User::find(1)" and "Article::find(1)". Monospace
code font, clean sans-serif annotations, minimalist technical illustration
style, white background.
```

---

## 🎨 Théorie 3 : Gestion automatique des requêtes

### 3. **requetes-automatiques.png**
**Concept** : static:: adapte automatiquement la requête à la classe appelante

**Suggestion de design** :
```
        findAll() { ... static::$table ... }

   User::findAll()              Article::findAll()
         │                              │
         ▼                              ▼
SELECT * FROM users          SELECT * FROM articles
```

**Éléments visuels** :
- La méthode générique en haut avec `static::$table` mis en évidence
- Deux appels différents en bas, chacun produisant une requête SQL différente
- Flèches montrant la génération dynamique de la requête

**🤖 Prompt IA (Ideogram)** :
```
Flat design diagram, top code box "findAll() { ... static::$table ... }"
with "static::$table" highlighted in orange. Two branches below: left
"User::findAll()" arrow down to "SELECT * FROM users", right
"Article::findAll()" arrow down to "SELECT * FROM articles". Monospace
code font, clean sans-serif annotations, minimalist technical illustration
style, white background.
```

**Outils recommandés** : Draw.io, Figma

---

## 🎨 Théorie 4 : Pattern Active Record simplifié

### 4. **active-record-pattern.png**
**Concept** : Dans Active Record, l'objet porte à la fois les données et la logique de sauvegarde

**Suggestion de design** :
```
┌────────────────────────────────┐
│           User                  │
│─────────────────────────────── │
│  DONNÉES                        │
│    $username = "Alice"           │
│─────────────────────────────── │
│  PERSISTANCE                    │
│    save()                       │
│    delete()                     │
└────────────────────────────────┘
```

**Éléments visuels** :
- Un objet unique divisé en deux sections : données et persistance
- Icônes distinctes pour chaque section (étiquette pour données, disquette pour persistance)
- Bien montrer que c'est le MÊME objet qui porte les deux responsabilités

**🤖 Prompt IA (Ideogram)** :
```
Flat design infographic card, single rounded rectangle titled "User"
divided into two sections. Top section labeled "DONNÉES" with a tag icon,
showing "$username = Alice". Bottom section labeled "PERSISTANCE" with a
save/floppy disk icon, showing "save()" and "delete()". Clean sans-serif
and monospace typography, minimalist vector illustration style, white
background.
```

---

## 📊 Récapitulatif des illustrations

| # | Fichier | Théorie | Priorité |
|---|---------|---------|----------|
| 1 | model-classe-parente.png | 1 | ⭐⭐⭐ Haute |
| 2 | methodes-communes.png | 2 | ⭐⭐⭐ Haute |
| 3 | requetes-automatiques.png | 3 | ⭐⭐ Moyenne |
| 4 | active-record-pattern.png | 4 | ⭐⭐ Moyenne |

---

## 🎨 Conseils de création

Même charte graphique que les modules précédents :

- **Palette** : `#667eea` (Model/concept), `#48bb78` / `#ed8936` (classes filles), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour le code, sans-serif pour le texte
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Module 6 - Chapitre 17 - Classe Model de base
**Nombre total d'illustrations** : 4 (2 prioritaires, 2 secondaires)
