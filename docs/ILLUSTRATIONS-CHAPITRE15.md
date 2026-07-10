# Suggestions d'illustrations - Chapitre 15 : Introduction à PDO orienté objet

## 📁 Emplacement des fichiers
`frontend/public/images/module6-chap15/`

## 🤖 IA recommandée : Ideogram

Ces illustrations sont des **diagrammes techniques avec texte précis** (noms de variables, mots-clés, légendes en français) — le point faible historique des IA génératives d'image (Midjourney, DALL·E, Stable Diffusion). **Ideogram** est aujourd'hui l'outil le plus fiable du marché pour restituer du texte lisible dans une image générée.

- Les prompts ci-dessous sont **en anglais** : les IA d'image donnent de bien meilleurs résultats dans cette langue, même pour un rendu final avec du texte français.
- Pour les blocs de code multi-lignes ou les libellés très précis, une retouche manuelle dans Excalidraw/Figma après génération reste recommandée — aucune IA d'image ne garantit un texte 100% exact sur plus de quelques mots.

---

## 🎨 Théorie 1 : PDO vs mysqli en contexte objet

### 1. **pdo-vs-mysqli.png**
**Concept** : Tableau comparatif entre les deux outils de connexion MySQL

**Suggestion de design** :
```
         PDO                  │       mysqli
────────────────────────────  │  ────────────────────────────
 Multi-bases de données       │   MySQL uniquement
 (MySQL, PostgreSQL, SQLite)  │
 API 100% orientée objet       │   API mixte (procédural/objet)
 Prepared statements uniformes │   Prepared statements verbeux
```

**Éléments visuels** :
- Deux colonnes séparées par une ligne verticale
- Icônes représentant plusieurs bases de données (PDO) vs une seule (mysqli)
- Style tableau épuré, cohérent avec les tableaux comparatifs déjà utilisés dans les modules précédents

**🤖 Prompt IA (Ideogram)** :
```
Flat design comparison table infographic, two columns separated by a
vertical divider on white background. Left column titled "PDO" with a
multi-database icon (several database cylinders), listing "Multi-bases de
données", "API 100% orientée objet", "Prepared statements uniformes".
Right column titled "mysqli" with a single database icon, listing "MySQL
uniquement", "API mixte", "Prepared statements verbeux". Clean sans-serif
French typography, minimalist infographic style.
```

**Outils recommandés** : Draw.io, Excalidraw

---

## 🎨 Théorie 2 : Connexion à MySQL avec PDO

### 2. **pdo-connexion.png**
**Concept** : Le DSN décrit à PDO comment et où se connecter

**Suggestion de design** :
```
mysql:host=localhost;dbname=ma_base;charset=utf8mb4
  │         │              │              │
  ▼         ▼              ▼              ▼
pilote    serveur      base à utiliser   encodage
                    │
                    ▼
         new PDO($dsn, $user, $pass)
```

**Éléments visuels** :
- La chaîne DSN décomposée en segments colorés, chacun annoté en dessous
- Une flèche finale vers la création de l'objet PDO
- Style "anatomie d'une chaîne de connexion"

**🤖 Prompt IA (Ideogram)** :
```
Flat vector diagram, a DSN string "mysql:host=localhost;dbname=ma_base;
charset=utf8mb4" broken into four color-coded segments, each with a
downward arrow to a label: "pilote", "serveur", "base à utiliser",
"encodage". Below, an arrow pointing to "new PDO($dsn, $user, $pass)" in
a rounded box. Monospace code font, clean sans-serif annotations,
minimalist technical illustration style, white background.
```

---

## 🎨 Théorie 3 : Prepared statements et sécurité

### 3. **prepared-statements.png**
**Concept** : Les requêtes préparées séparent le SQL des données utilisateur

**Suggestion de design** :
```
❌ DANGEREUX                          ✓ SÉCURISÉ

$pdo->query(                         $stmt = $pdo->prepare(
  "... WHERE email =                    "... WHERE email = :email"
   '$email'"                          );
)                                     $stmt->execute(['email' => $email]);

Donnée injectée directement          Donnée toujours traitée
dans le SQL                          comme une donnée, jamais comme du code
```

**Éléments visuels** :
- Deux blocs de code côte à côte, l'un barré/rouge, l'autre validé/vert
- Icône de "bouclier" pour la version sécurisée
- Icône d'alerte pour la version vulnérable

**🤖 Prompt IA (Ideogram)** :
```
Flat design comparison diagram, two code panels side by side. Left panel
titled "DANGEREUX" with red warning icon: code concatenating "$email"
directly into a SQL string. Right panel titled "SÉCURISÉ" with a green
shield icon: code using "prepare()" and "execute(['email' => $email])".
Caption below left panel: "Donnée injectée dans le SQL". Caption below
right panel: "Donnée toujours traitée comme une donnée". Monospace code
font, clean sans-serif captions, minimalist illustration style.
```

**Outils recommandés** : Draw.io, Figma

---

## 🎨 Théorie 4 : Gestion des erreurs PDO

### 4. **gestion-erreurs-pdo.png**
**Concept** : ERRMODE_EXCEPTION transforme les erreurs SQL en exceptions PHP classiques

**Suggestion de design** :
```
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                    │
                    ▼
      $pdo->query("SELECT * FROM table_inexistante")
                    │
                    ▼
            ⚡ PDOException levée
                    │
                    ▼
         catch (PDOException $e) { ... }
```

**Éléments visuels** :
- Configuration en haut, requête invalide au milieu, exception levée en bas
- Flèche finale vers un bloc catch
- Icône d'éclair pour symboliser l'exception

**🤖 Prompt IA (Ideogram)** :
```
Flat vector diagram, top code box "PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION"
arrow down to a query box "$pdo->query(invalid SQL)" arrow down to a red
box with lightning icon "PDOException levée" arrow down to a final box
"catch (PDOException $e)". Monospace code font, clean sans-serif
annotations, minimalist technical illustration style, white background.
```

---

## 📊 Récapitulatif des illustrations

| # | Fichier | Théorie | Priorité |
|---|---------|---------|----------|
| 1 | pdo-vs-mysqli.png | 1 | ⭐⭐ Moyenne |
| 2 | pdo-connexion.png | 2 | ⭐⭐⭐ Haute |
| 3 | prepared-statements.png | 3 | ⭐⭐⭐ Haute |
| 4 | gestion-erreurs-pdo.png | 4 | ⭐⭐ Moyenne |

---

## 🎨 Conseils de création

Même charte graphique que les modules précédents :

- **Palette** : `#667eea` (concept), `#48bb78` (sécurisé/succès), `#f56565` (danger/erreur), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour le code, sans-serif pour le texte
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Module 6 - Chapitre 15 - Introduction à PDO orienté objet
**Nombre total d'illustrations** : 4 (2 prioritaires, 2 secondaires)
