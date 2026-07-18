# Suggestions d'illustrations - Chapitre 9 : Classes abstraites

## 📁 Emplacement des fichiers
`frontend/public/images/module3-chap9/`

## 🤖 IA recommandée : Ideogram

Ces illustrations sont des **diagrammes techniques avec texte précis** (noms de variables, mots-clés, légendes en français) — le point faible historique des IA génératives d'image (Midjourney, DALL·E, Stable Diffusion). **Ideogram** est aujourd'hui l'outil le plus fiable du marché pour restituer du texte lisible dans une image générée.

- Les prompts ci-dessous sont **en anglais** : les IA d'image donnent de bien meilleurs résultats dans cette langue, même pour un rendu final avec du texte français.
- Pour les blocs de code multi-lignes ou les libellés très précis, une retouche manuelle dans Excalidraw/Figma après génération reste recommandée — aucune IA d'image ne garantit un texte 100% exact sur plus de quelques mots.

---

## 🎨 Théorie 1 : Qu'est-ce qu'une classe abstraite ?

### 1. **classe-abstraite-concept.png**
**Concept** : Une classe abstraite ne peut jamais être instanciée directement

**Suggestion de design** :
```
   ❌ new Forme();              ✓ new Cercle();
   (classe abstraite)           (classe concrète, hérite de Forme)
        │                              │
        ▼                              ▼
  ┌───────────┐                  ┌───────────┐
  │  Erreur !  │                  │  Objet     │
  │            │                  │  créé      │
  └───────────┘                  └───────────┘
```

**Éléments visuels** :
- Deux tentatives d'instanciation côte à côte, l'une barrée en rouge, l'autre validée en vert
- Icône de cadenas ou de croix sur la classe abstraite
- Icône de coche verte sur la classe concrète

**🤖 Prompt IA (Ideogram)** :
```
Flat design comparison diagram, two panels side by side on white
background. Left panel: code "new Forme()" with a red X icon and caption
"classe abstraite - Erreur !". Right panel: code "new Cercle()" with a
green checkmark icon and caption "classe concrète - Objet créé". Clean
sans-serif and monospace typography, minimalist vector illustration style.
```

**Outils recommandés** : Draw.io, Excalidraw

---

## 🎨 Théorie 2 : Méthodes abstraites et leur implémentation obligatoire

### 2. **methodes-abstraites.png**
**Concept** : Chaque classe fille doit fournir sa propre implémentation de la méthode abstraite

**Suggestion de design** :
```
        abstract class Forme
        ┌─────────────────────────────┐
        │ abstract calculerSurface()   │  ◄── Pas de corps, juste une signature
        └─────────────────────────────┘
                     │
        ┌────────────┴────────────┐
        ▼                         ▼
┌──────────────────┐    ┌──────────────────┐
│ class Rectangle    │    │ class Cercle      │
│ calculerSurface() { │    │ calculerSurface() {│
│  return l * h;      │    │  return r*r*π;      │
│ }                    │    │ }                    │
└──────────────────┘    └──────────────────┘
```

**Éléments visuels** :
- Une méthode "vide" (pointillés ou icône de contrat) dans la classe abstraite
- Deux implémentations concrètes différentes en dessous, chacune avec son propre calcul
- Symbole de "contrat" ou "obligation" (icône de document/checklist)

**🤖 Prompt IA (Ideogram)** :
```
Flat vector diagram, top rounded rectangle labeled "abstract class Forme"
containing a dashed-outline placeholder line "abstract calculerSurface()"
with a contract/checklist icon. Two arrows down to two boxes: "class
Rectangle" showing "calculerSurface() { return largeur * hauteur; }" and
"class Cercle" showing "calculerSurface() { return rayon * rayon * pi; }".
Monospace code font, clean sans-serif labels, minimalist technical
illustration style, white background.
```

---

## 🎨 Théorie 3 : Quand utiliser une classe abstraite

### 3. **quand-utiliser-abstraite.png**
**Concept** : Trois exemples classiques d'usage pertinent d'une classe abstraite

**Suggestion de design** :
```
┌─────────────┐   ┌─────────────┐   ┌─────────────┐
│   Forme      │   │  Document    │   │  Paiement    │
│  abstract    │   │  abstract    │   │  abstract    │
├─────────────┤   ├─────────────┤   ├─────────────┤
│ Rectangle    │   │ PDF          │   │ CarteBancaire│
│ Cercle       │   │ Word         │   │ Paypal       │
└─────────────┘   └─────────────┘   └─────────────┘
```

**Éléments visuels** :
- Trois cartes identiques en grille, une par exemple de domaine
- Chaque carte : la classe abstraite en haut, ses classes filles en dessous
- Icônes distinctes par domaine (formes géométriques, documents, moyens de paiement)

**🤖 Prompt IA (Ideogram)** :
```
Flat design vector infographic, three equal cards in a horizontal row on
white background. Card 1 titled "Forme (abstract)" listing "Rectangle,
Cercle" with geometric shape icons. Card 2 titled "Document (abstract)"
listing "PDF, Word" with document icons. Card 3 titled "Paiement
(abstract)" listing "CarteBancaire, Paypal" with payment icons. Consistent
modern icon style, clean sans-serif typography, subtle color-coded
borders.
```

**Outils recommandés** : Draw.io, Figma

---

## 🎨 Théorie 4 : Différence entre classe abstraite et classe concrète

### 4. **abstraite-vs-concrete.png**
**Concept** : Tableau comparatif visuel entre les deux types de classes

**Suggestion de design** :
```
   CLASSE ABSTRAITE          │      CLASSE CONCRÈTE
───────────────────────────  │  ───────────────────────────
 ❌ Ne peut pas être          │   ✓ Peut être instanciée
    instanciée                │
 Peut contenir des méthodes   │   Doit implémenter toutes
 abstraites (sans corps)      │   les méthodes abstraites
 Sert de base commune         │   Représente un objet
                               │   utilisable concrètement
```

**Éléments visuels** :
- Deux colonnes clairement séparées par une ligne verticale
- Icônes croix/coche pour l'instanciation
- Couleur grise/pointillée pour l'abstrait, couleur pleine pour le concret

**🤖 Prompt IA (Ideogram)** :
```
Flat design comparison table infographic, two columns separated by a
vertical divider line on white background. Left column titled "CLASSE
ABSTRAITE" with dashed gray border, listing "Ne peut pas être instanciée"
(red X icon), "Peut contenir des méthodes abstraites", "Sert de base
commune". Right column titled "CLASSE CONCRÈTE" with solid colored border,
listing "Peut être instanciée" (green check icon), "Doit implémenter
toutes les méthodes abstraites", "Représente un objet utilisable". Clean
sans-serif French typography, minimalist infographic style.
```

---

## 📊 Récapitulatif des illustrations

| # | Fichier | Théorie | Priorité |
|---|---------|---------|----------|
| 1 | classe-abstraite-concept.png | 1 | ⭐⭐⭐ Haute |
| 2 | methodes-abstraites.png | 2 | ⭐⭐⭐ Haute |
| 3 | quand-utiliser-abstraite.png | 3 | ⭐⭐ Moyenne |
| 4 | abstraite-vs-concrete.png | 4 | ⭐⭐ Moyenne |

---

## 🎨 Conseils de création

Même charte graphique que les modules précédents :

- **Palette** : `#667eea` (classe abstraite/concept), `#48bb78` / `#ed8936` (classes concrètes), `#a0aec0` (éléments abstraits/pointillés), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour le code, sans-serif pour le texte
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Module 3 - Chapitre 9 - Classes abstraites
**Nombre total d'illustrations** : 4 (2 prioritaires, 2 secondaires)
