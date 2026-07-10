# Suggestions d'illustrations - Chapitre 7 : Héritage simple

## 📁 Emplacement des fichiers
`frontend/public/images/module3-chap7/`

## 🤖 IA recommandée : Ideogram

Ces illustrations sont des **diagrammes techniques avec texte précis** (noms de variables, mots-clés, légendes en français) — le point faible historique des IA génératives d'image (Midjourney, DALL·E, Stable Diffusion). **Ideogram** est aujourd'hui l'outil le plus fiable du marché pour restituer du texte lisible dans une image générée.

- Les prompts ci-dessous sont **en anglais** : les IA d'image donnent de bien meilleurs résultats dans cette langue, même pour un rendu final avec du texte français.
- Pour les blocs de code multi-lignes ou les libellés très précis, une retouche manuelle dans Excalidraw/Figma après génération reste recommandée — aucune IA d'image ne garantit un texte 100% exact sur plus de quelques mots.

---

## 🎨 Théorie 1 : Le principe d'héritage avec extends

### 1. **heritage-extends.png**
**Concept** : Une classe parente partage ses membres avec plusieurs classes filles via extends

**Suggestion de design** :
```
              class Vehicule
        ┌─────────────────────────┐
        │ $vitesse = 0             │
        │ accelerer()              │
        └─────────────────────────┘
              extends │ extends
        ┌─────────────┴─────────────┐
        ▼                           ▼
┌──────────────────┐      ┌──────────────────┐
│  class Voiture    │      │  class Moto       │
│  (hérite tout)     │      │  (hérite tout)     │
└──────────────────┘      └──────────────────┘
```

**Éléments visuels** :
- Une classe parente en haut (bleu), deux classes filles en bas reliées par des flèches "extends"
- Les éléments hérités listés une seule fois dans le parent
- Icônes de véhicules pour Voiture/Moto

**🤖 Prompt IA (Ideogram)** :
```
Flat vector diagram, top rounded rectangle labeled "class Vehicule" listing
"$vitesse = 0" and "accelerer()", in blue. Two arrows labeled "extends"
pointing down to two child boxes labeled "class Voiture" and "class Moto",
each captioned "hérite tout". Simple flat car and motorcycle icons, clean
sans-serif French labels, minimalist educational diagram style, white
background.
```

**Outils recommandés** : Draw.io, Excalidraw

---

## 🎨 Théorie 2 : Relation parent-enfant entre classes

### 2. **relation-parent-enfant.png**
**Concept** : La relation "est un" entre classe enfant et classe parente

**Suggestion de design** :
```
        ┌─────────────┐
        │   Animal     │  (classe parente)
        └─────────────┘
               ▲
               │ "est un"
        ┌─────────────┐
        │   Chien      │  (classe enfant)
        └─────────────┘

        "Un Chien EST UN Animal"
```

**Éléments visuels** :
- Structure en arbre généalogique simple, 2 niveaux
- Flèche verticale annotée "est un" (is-a)
- Icônes : silhouette générique en haut, silhouette de chien en bas

**🤖 Prompt IA (Ideogram)** :
```
Flat design diagram, two stacked boxes connected by an upward arrow labeled
"est un". Bottom box labeled "class Chien" (classe enfant) with a dog icon,
top box labeled "class Animal" (classe parente) with a generic animal
silhouette icon. Caption below: "Un Chien EST UN Animal". Clean sans-serif
French typography, minimalist family-tree style illustration, white
background.
```

---

## 🎨 Théorie 3 : Héritage des propriétés et méthodes

### 3. **heritage-proprietes-methodes.png**
**Concept** : La classe enfant combine éléments hérités et ses propres ajouts

**Suggestion de design** :
```
┌────────────────────────────────┐
│         class Chien             │
│─────────────────────────────── │
│  Hérité d'Animal (grisé) :      │
│    $nom                         │
│    manger()                     │
│─────────────────────────────── │
│  Propre à Chien (en couleur) :  │
│    aboyer()                     │
└────────────────────────────────┘
```

**Éléments visuels** :
- Une seule boîte représentant l'objet Chien final
- Section grisée pour les éléments hérités, section colorée pour les éléments propres
- Bien différencier visuellement les deux origines

**🤖 Prompt IA (Ideogram)** :
```
Flat design infographic card, single rounded rectangle titled "class
Chien" divided into two sections. Top section in gray tones labeled
"Hérité d'Animal" listing "$nom" and "manger()". Bottom section in vibrant
color labeled "Propre à Chien" listing "aboyer()". Clean sans-serif and
monospace typography, minimalist vector illustration style, white
background.
```

**Outils recommandés** : Draw.io, Figma

---

## 🎨 Théorie 4 : Le mot-clé parent::

### 4. **mot-cle-parent.png**
**Concept** : parent:: permet de réutiliser le comportement de la classe parente

**Suggestion de design** :
```
class Animal {
    seDeplacer() { return "se déplace"; }
}

class Oiseau extends Animal {
    seDeplacer() {
        return parent::seDeplacer() ──┐
               + " en volant !";       │
    }                                  ▼
}                          Réutilise le comportement du parent,
                           puis ajoute le sien
```

**Éléments visuels** :
- Code de la méthode enfant avec `parent::seDeplacer()` mis en évidence (couleur distincte)
- Flèche annotée montrant que ça "remonte" chercher le comportement du parent
- Résultat final combinant les deux textes

**🤖 Prompt IA (Ideogram)** :
```
Flat vector diagram, code snippet showing method "seDeplacer()" inside
"class Oiseau extends Animal", with the line "parent::seDeplacer()"
highlighted in orange and an arrow pointing up to a box labeled "class
Animal - seDeplacer()". Caption: "Réutilise le comportement du parent, puis
ajoute le sien". Monospace code font, clean sans-serif annotations,
minimalist technical illustration style, white background.
```

---

## 📊 Récapitulatif des illustrations

| # | Fichier | Théorie | Priorité |
|---|---------|---------|----------|
| 1 | heritage-extends.png | 1 | ⭐⭐⭐ Haute |
| 2 | relation-parent-enfant.png | 2 | ⭐⭐ Moyenne |
| 3 | heritage-proprietes-methodes.png | 3 | ⭐⭐⭐ Haute |
| 4 | mot-cle-parent.png | 4 | ⭐⭐⭐ Haute |

---

## 🎨 Conseils de création

Même charte graphique que les modules précédents pour la cohérence visuelle globale :

- **Palette** : `#667eea` (classe parente/concept), `#48bb78` / `#ed8936` (classes filles), `#a0aec0` (éléments hérités/grisé), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour le code, sans-serif pour le texte
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Module 3 - Chapitre 7 - Héritage simple
**Nombre total d'illustrations** : 4 (3 prioritaires, 1 secondaire)
