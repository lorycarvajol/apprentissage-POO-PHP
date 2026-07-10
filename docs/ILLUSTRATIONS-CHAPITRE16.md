# Suggestions d'illustrations - Chapitre 16 : Mapping Objet-Relationnel simple

## 📁 Emplacement des fichiers
`frontend/public/images/module6-chap16/`

## 🤖 IA recommandée : Ideogram

Ces illustrations sont des **diagrammes techniques avec texte précis** (noms de variables, mots-clés, légendes en français) — le point faible historique des IA génératives d'image (Midjourney, DALL·E, Stable Diffusion). **Ideogram** est aujourd'hui l'outil le plus fiable du marché pour restituer du texte lisible dans une image générée.

- Les prompts ci-dessous sont **en anglais** : les IA d'image donnent de bien meilleurs résultats dans cette langue, même pour un rendu final avec du texte français.
- Pour les blocs de code multi-lignes ou les libellés très précis, une retouche manuelle dans Excalidraw/Figma après génération reste recommandée — aucune IA d'image ne garantit un texte 100% exact sur plus de quelques mots.

---

## 🎨 Théorie 1 : Correspondance entre tables et classes

### 1. **table-vers-classe.png**
**Concept** : Une table devient une classe, une ligne devient un objet

**Suggestion de design** :
```
Table SQL "users"              Classe PHP "User"
┌────┬──────────┬───────┐      ┌─────────────────┐
│ id │ username │ email │  ──→ │ class User {     │
├────┼──────────┼───────┤      │   $id            │
│ 1  │ alice    │ ...   │  ──→ │   $username      │
│ 2  │ bob      │ ...   │      │   $email         │
└────┴──────────┴───────┘      │ }                │
                                └─────────────────┘
  Chaque ligne devient un objet User
```

**Éléments visuels** :
- Une table SQL classique à gauche (grille avec en-têtes)
- Une classe PHP à droite avec les mêmes noms de propriétés
- Flèches reliant colonnes et propriétés une par une

**🤖 Prompt IA (Ideogram)** :
```
Flat design diagram, a SQL table on the left labeled "users" with columns
"id", "username", "email" and two sample rows, each row connected by an
arrow to a PHP class box on the right labeled "class User" containing
matching properties "$id", "$username", "$email". Caption below: "Chaque
ligne devient un objet User". Monospace code font, clean sans-serif
labels, minimalist technical illustration style, white background.
```

**Outils recommandés** : Draw.io, Excalidraw

---

## 🎨 Théorie 2 : Propriétés et colonnes

### 2. **proprietes-colonnes.png**
**Concept** : Chaque colonne SQL correspond à une propriété PHP typée

**Suggestion de design** :
```
Colonne SQL                    Propriété PHP
id INT                    ──→  public int $id;
username VARCHAR(50)      ──→  public string $username;
is_active BOOLEAN         ──→  public bool $isActive;
                                     ▲
                          snake_case devient camelCase
```

**Éléments visuels** :
- Liste de colonnes à gauche, liste de propriétés à droite, flèches de correspondance
- Mise en évidence de la transformation snake_case → camelCase pour is_active/$isActive
- Couleurs distinctes par type (INT, VARCHAR, BOOLEAN)

**🤖 Prompt IA (Ideogram)** :
```
Flat vector diagram, three rows each showing a SQL column definition on
the left ("id INT", "username VARCHAR(50)", "is_active BOOLEAN") with an
arrow to its matching PHP property on the right ("public int $id;",
"public string $username;", "public bool $isActive;"). The last row
highlights the snake_case to camelCase transformation with a small
annotation arrow. Monospace code font, clean sans-serif labels,
minimalist technical illustration style.
```

---

## 🎨 Théorie 3 : Méthodes CRUD de base

### 3. **methodes-crud.png**
**Concept** : Les 4 opérations CRUD gravitant autour de l'objet

**Suggestion de design** :
```
              create()
                 │
   delete() ── User ── update()
                 │
              find() (Read)
```

**Éléments visuels** :
- L'objet User au centre, les 4 méthodes CRUD disposées en croix ou en cercle autour
- Une icône par opération (plus pour create, loupe pour read, crayon pour update, corbeille pour delete)
- Couleurs distinctes par opération

**🤖 Prompt IA (Ideogram)** :
```
Flat design circular diagram, a central box labeled "User" surrounded by
four labeled nodes at top, bottom, left, right: "create()" with a plus
icon, "find() (Read)" with a magnifying glass icon, "update()" with a
pencil icon, "delete()" with a trash icon. Each node a distinct color,
connected to the center with short lines. Clean sans-serif French labels,
minimalist vector illustration style, white background.
```

**Outils recommandés** : Draw.io, Figma

---

## 🎨 Théorie 4 : Hydratation d'objets depuis la BDD

### 4. **hydratation-objets.png**
**Concept** : L'hydratation transforme un tableau de données brutes en objet utilisable

**Suggestion de design** :
```
Résultat SQL brut                    Objet hydraté
['id' => 1,                          User {
 'username' => 'alice',    ──────→     $id = 1
 'email' => '...']         hydrate()   $username = 'alice'
                                        $email = '...'
                                      }
```

**Éléments visuels** :
- Un tableau associatif brut à gauche (style "array PHP")
- Une flèche "hydrate()" transformant ce tableau en objet à droite
- L'objet final avec ses propriétés déjà remplies

**🤖 Prompt IA (Ideogram)** :
```
Flat vector diagram, left box showing a raw PHP associative array
"['id' => 1, 'username' => 'alice', 'email' => '...']" with an arrow
labeled "hydrate()" pointing right to a "User" object box showing filled
properties "$id = 1", "$username = alice", "$email = ...". Monospace code
font, clean sans-serif annotation, minimalist technical illustration
style, white background.
```

---

## 📊 Récapitulatif des illustrations

| # | Fichier | Théorie | Priorité |
|---|---------|---------|----------|
| 1 | table-vers-classe.png | 1 | ⭐⭐⭐ Haute |
| 2 | proprietes-colonnes.png | 2 | ⭐⭐ Moyenne |
| 3 | methodes-crud.png | 3 | ⭐⭐⭐ Haute |
| 4 | hydratation-objets.png | 4 | ⭐⭐⭐ Haute |

---

## 🎨 Conseils de création

Même charte graphique que les modules précédents :

- **Palette** : `#667eea` (concept/classe), `#48bb78` / `#ed8936` / `#f56565` (opérations CRUD), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour le code, sans-serif pour le texte
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Module 6 - Chapitre 16 - Mapping Objet-Relationnel simple
**Nombre total d'illustrations** : 4 (3 prioritaires, 1 secondaire)
