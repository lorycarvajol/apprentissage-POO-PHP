# Suggestions d'illustrations - Chapitre 13 : Namespaces et organisation du code

## 📁 Emplacement des fichiers
`frontend/public/images/module5-chap13/`

## 🤖 IA recommandée : Ideogram

Ces illustrations sont des **diagrammes techniques avec texte précis** (noms de variables, mots-clés, légendes en français) — le point faible historique des IA génératives d'image (Midjourney, DALL·E, Stable Diffusion). **Ideogram** est aujourd'hui l'outil le plus fiable du marché pour restituer du texte lisible dans une image générée.

- Les prompts ci-dessous sont **en anglais** : les IA d'image donnent de bien meilleurs résultats dans cette langue, même pour un rendu final avec du texte français.
- Pour les blocs de code multi-lignes ou les libellés très précis, une retouche manuelle dans Excalidraw/Figma après génération reste recommandée — aucune IA d'image ne garantit un texte 100% exact sur plus de quelques mots.

---

## 🎨 Théorie 1 : Introduction aux namespaces

### 1. **namespace-concept.png**
**Concept** : Deux classes du même nom coexistent grâce à des namespaces différents

**Suggestion de design** :
```
📁 App\Models              📁 App\Admin
┌─────────────┐            ┌─────────────┐
│ class User   │            │ class User   │
│ (utilisateur)│            │ (admin)      │
└─────────────┘            └─────────────┘
     Même nom, aucun conflit : namespaces différents
```

**Éléments visuels** :
- Deux "dossiers" représentés comme des espaces distincts, chacun contenant une classe User
- Bien montrer qu'il n'y a pas de conflit malgré le nom identique
- Icônes de dossier pour renforcer l'analogie namespace = dossier

**🤖 Prompt IA (Ideogram)** :
```
Flat design diagram, two separate folder-style containers side by side.
Left container labeled "App\Models" (folder icon) containing "class User
(utilisateur)". Right container labeled "App\Admin" (folder icon)
containing "class User (admin)". Caption below: "Même nom, aucun conflit :
namespaces différents". Clean sans-serif French labels, minimalist
technical illustration style, white background.
```

**Outils recommandés** : Draw.io, Excalidraw

---

## 🎨 Théorie 2 : Déclaration et utilisation avec use

### 2. **namespace-use.png**
**Concept** : use importe une classe pour l'utiliser sans son chemin complet

**Suggestion de design** :
```
AuthController.php

namespace App\Controllers;

use App\Services\MailerService;  ◄── Importe la classe

class AuthController {
    public function register() {
        $mailer = new MailerService(); ◄── Utilisable directement
    }
}
```

**Éléments visuels** :
- Le fichier représenté avec ses lignes de code clés mises en évidence
- Une flèche partant de `use App\Services\MailerService` vers l'utilisation simplifiée `new MailerService()`
- Style "fichier de code" avec numérotation de lignes

**🤖 Prompt IA (Ideogram)** :
```
Flat design code file mockup, showing lines "namespace App\Controllers;",
highlighted line "use App\Services\MailerService;" with an arrow pointing
down to a later line "new MailerService()" inside a method, showing the
simplified usage. Monospace code font styled like an editor, clean
minimalist illustration style, white background.
```

---

## 🎨 Théorie 3 : Organisation des fichiers et autoloading

### 3. **organisation-fichiers.png**
**Concept** : La structure des dossiers reflète exactement la structure des namespaces

**Suggestion de design** :
```
src/                          Namespace correspondant
├── Models/                   App\Models
│   └── User.php              App\Models\User
├── Services/                 App\Services
│   └── MailerService.php     App\Services\MailerService
└── Controllers/               App\Controllers
    └── AuthController.php     App\Controllers\AuthController
```

**Éléments visuels** :
- Arborescence de dossiers classique à gauche (icônes de dossiers/fichiers)
- Namespace correspondant à droite de chaque ligne, relié par une flèche ou un pointillé
- Mise en couleur cohérente entre dossier et namespace correspondant

**🤖 Prompt IA (Ideogram)** :
```
Flat design file tree diagram on white background, showing folder icons
"src/", "Models/", "Services/", "Controllers/" with file icons "User.php",
"MailerService.php", "AuthController.php" inside. Each row connected by a
dotted line to its matching namespace text on the right: "App\Models\User",
"App\Services\MailerService", "App\Controllers\AuthController". Clean
sans-serif monospace typography, minimalist technical illustration style.
```

**Outils recommandés** : Draw.io, Figma

---

## 🎨 Théorie 4 : Standards PSR-4 basics

### 4. **psr4-standard.png**
**Concept** : PSR-4 fait correspondre un préfixe de namespace à un dossier racine

**Suggestion de design** :
```
composer.json
{
  "autoload": {
    "psr-4": { "App\\": "src/" }
  }
}
                    │
                    ▼
   App\Services\MailerService
                    │
                    ▼
      src/Services/MailerService.php
```

**Éléments visuels** :
- Extrait de configuration composer.json en haut
- Flèche de transformation vers un exemple concret de namespace complet
- Résultat final : chemin de fichier réel
- Icône Composer (éléphant) en petit clin d'œil

**🤖 Prompt IA (Ideogram)** :
```
Flat vector diagram, top code box showing composer.json content: autoload
psr-4 mapping "App\\" to "src/". Arrow down to text "App\Services\MailerService".
Another arrow down to final result "src/Services/MailerService.php" in a
highlighted box. Monospace code font, clean sans-serif annotations,
minimalist technical illustration style, white background.
```

---

## 📊 Récapitulatif des illustrations

| # | Fichier | Théorie | Priorité |
|---|---------|---------|----------|
| 1 | namespace-concept.png | 1 | ⭐⭐⭐ Haute |
| 2 | namespace-use.png | 2 | ⭐⭐ Moyenne |
| 3 | organisation-fichiers.png | 3 | ⭐⭐⭐ Haute |
| 4 | psr4-standard.png | 4 | ⭐⭐ Moyenne |

---

## 🎨 Conseils de création

Même charte graphique que les modules précédents :

- **Palette** : `#667eea` (concept/namespace), `#48bb78` / `#ed8936` (dossiers/classes), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour le code, sans-serif pour le texte
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Module 5 - Chapitre 13 - Namespaces et organisation du code
**Nombre total d'illustrations** : 4 (2 prioritaires, 2 secondaires)
