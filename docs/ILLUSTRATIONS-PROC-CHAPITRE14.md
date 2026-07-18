# Suggestions d'illustrations - Chapitre 14 (tronc commun procédural) : Superglobales et formulaires

## 📁 Emplacement des fichiers

`frontend/public/images/proc-module5-chap14/`

## 🤖 IA recommandée : Ideogram

Diagramme de flux de données avec texte précis (noms de superglobales, étapes) — voir `docs/ILLUSTRATIONS-POO-CHAPITRE1.md` pour la justification du choix d'Ideogram.

---

## 🎨 Théorie 1 : $_GET et $_POST

### 1. **flux-formulaire-vers-post.png**

**Concept** : Montrer le trajet des données depuis un formulaire HTML jusqu'au tableau `$_POST` côté PHP — rendre concret un mécanisme souvent vécu comme "magique" par les débutants

**Suggestion de design** :

```
┌─────────────────────────┐        Soumission        ┌──────────────────────┐
│  <form method="POST">    │ ────────────────────────► │  $_POST               │
│   <input name="email">   │                            │  ["email"] =>         │
│  </form>                 │                            │    "camille@ex.com"   │
└─────────────────────────┘                            └──────────────────────┘
      (navigateur)                                            (script PHP)
```

**Éléments visuels** :

- Deux zones clairement séparées : "navigateur" (formulaire HTML) à gauche, "script PHP" (tableau `$_POST`) à droite
- Une flèche "soumission" entre les deux, avec une icône d'envoi
- Le nom du champ HTML (`name="email"`) relié visuellement à la clé correspondante dans `$_POST`

**🤖 Prompt IA (Ideogram)** :

```
Flat design diagram, two panels connected by a bold arrow labeled
"Soumission" on white background. Left panel: a browser window icon
containing a simple HTML form mockup with one labeled input field "email",
titled "navigateur". Right panel: a rounded rectangle titled "$_POST"
(PHP script side) showing "[\"email\"] => \"camille@ex.com\"" in monospace
text, blue-violet (#667eea) accent. A thin connecting line between the
input field name and the matching array key. Clean sans-serif labels,
minimalist technical illustration style.
```

**Priorité** : ⭐⭐⭐ Haute (rend concret le lien entre formulaire HTML et superglobale, souvent abstrait pour un débutant)

---

## 📊 Récapitulatif des illustrations

| # | Fichier                          | Théorie | Priorité    |
| - | ----------------------------------| -------- | ------------ |
| 1 | flux-formulaire-vers-post.png       | 1        | ⭐⭐⭐ Haute |

Pas d'illustration pour les théories 2 (`$_SESSION`) et 3 (validation des données reçues) : la persistance de session à travers plusieurs requêtes est difficile à schématiser utilement en une seule image statique sans complexifier inutilement, et la validation (théorie 3) est un simple enchaînement de conditions déjà clair dans l'exemple de code.

---

## 🎨 Conseils de création

- **Palette** : `#667eea` (formulaire/données), `#48bb78` (validation réussie), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour le code/les noms de champs, sans-serif pour les libellés
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Tronc commun procédural - Module 5 - Chapitre 14 - Superglobales et formulaires
**Nombre total d'illustrations** : 1
