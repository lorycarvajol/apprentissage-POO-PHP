# Suggestions d'illustrations - Chapitre 8 : Surcharge et redéfinition

## 📁 Emplacement des fichiers
`frontend/public/images/module3-chap8/`

## 🤖 IA recommandée : Ideogram

Ces illustrations sont des **diagrammes techniques avec texte précis** (noms de variables, mots-clés, légendes en français) — le point faible historique des IA génératives d'image (Midjourney, DALL·E, Stable Diffusion). **Ideogram** est aujourd'hui l'outil le plus fiable du marché pour restituer du texte lisible dans une image générée.

- Les prompts ci-dessous sont **en anglais** : les IA d'image donnent de bien meilleurs résultats dans cette langue, même pour un rendu final avec du texte français.
- Pour les blocs de code multi-lignes ou les libellés très précis, une retouche manuelle dans Excalidraw/Figma après génération reste recommandée — aucune IA d'image ne garantit un texte 100% exact sur plus de quelques mots.

---

## 🎨 Théorie 1 : Redéfinir une méthode dans la classe enfant

### 1. **redefinir-methode.png**
**Concept** : La classe enfant remplace complètement le comportement hérité

**Suggestion de design** :
```
class Forme {                      class Cercle extends Forme {
  decrire() {                        decrire() {
    return "Une forme.";               return "Un cercle.";  ◄── Remplace
  }                                  }                            totalement
}                                  }

         $cercle = new Cercle();
         $cercle->decrire();  ──→  "Un cercle."
```

**Éléments visuels** :
- Deux blocs de code côte à côte (Forme à gauche, Cercle à droite) montrant la même méthode avec un contenu différent
- Flèche finale montrant quel résultat est réellement utilisé (celui de l'enfant)
- Croix ou icône "remplacé" sur la version du parent

**🤖 Prompt IA (Ideogram)** :
```
Flat design comparison diagram, two code boxes side by side: left box
"class Forme" with method "decrire()" returning "Une forme.", right box
"class Cercle extends Forme" with the same method name "decrire()"
returning "Un cercle." highlighted in a different color, labeled
"Remplace totalement". Below, an arrow showing "$cercle->decrire()"
resulting in "Un cercle.". Monospace code font, clean sans-serif
annotations, minimalist technical illustration style.
```

**Outils recommandés** : Draw.io, Excalidraw

---

## 🎨 Théorie 2 : Appeler la méthode parente avec parent::

### 2. **parent-appel-methode.png**
**Concept** : parent:: permet de compléter le comportement hérité au lieu de le perdre

**Suggestion de design** :
```
class Cercle extends Forme {
    decrire() {
        return parent::decrire()  ──→  "Une forme géométrique."
               . " Plus précisément, un cercle.";
    }
}
                                        ▼
                    "Une forme géométrique. Plus précisément, un cercle."
```

**Éléments visuels** :
- Le code de la méthode enfant avec `parent::decrire()` mis en évidence
- Flèche montrant le texte du parent qui est récupéré et complété
- Résultat final combinant les deux morceaux de texte, bien visible

**🤖 Prompt IA (Ideogram)** :
```
Flat vector diagram, code snippet "class Cercle extends Forme" showing
method "decrire()" with highlighted line "parent::decrire()" in orange,
an arrow pointing to text "Une forme géométrique.", which combines with
additional text "Plus précisément, un cercle." into a final result box.
Monospace code font, clean sans-serif annotations, minimalist technical
illustration style, white background.
```

---

## 🎨 Théorie 3 : Constructeur dans l'héritage

### 3. **constructeur-heritage.png**
**Concept** : Le constructeur enfant délègue l'initialisation héritée au constructeur parent

**Suggestion de design** :
```
new Chien("Rex", "Labrador")
         │
         ▼
┌──────────────────────────────┐
│ __construct($nom, $race) {    │
│   parent::__construct($nom) ──┼──→  Initialise $nom (via Animal)
│   $this->race = $race;    ────┼──→  Initialise $race (propre à Chien)
│ }                              │
└──────────────────────────────┘
```

**Éléments visuels** :
- Appel `new Chien(...)` en haut avec flèche vers le constructeur
- Deux flèches sortantes : une vers "Animal" (via parent::), une vers la propriété propre
- Couleurs distinctes pour bien séparer la part héritée de la part propre

**🤖 Prompt IA (Ideogram)** :
```
Flat design diagram, code call "new Chien(Rex, Labrador)" at top with arrow
down into a constructor box "__construct($nom, $race)" containing two
highlighted lines: "parent::__construct($nom)" with an arrow labeled
"Initialise $nom via Animal", and "$this->race = $race" with an arrow
labeled "Initialise race, propre à Chien". Monospace code font, clean
vector illustration style, white background.
```

**Outils recommandés** : Draw.io, Figma

---

## 🎨 Théorie 4 : Ordre d'appel des constructeurs/destructeurs

### 4. **ordre-constructeurs-destructeurs.png**
**Concept** : Construction du parent vers l'enfant, destruction de l'enfant vers le parent

**Suggestion de design** :
```
CONSTRUCTION                          DESTRUCTION
(parent → enfant)                     (enfant → parent)

┌─────────────┐                       ┌─────────────┐
│ Construction A│  1er                 │ Destruction B │  1er
└─────────────┘                       └─────────────┘
       │                                     │
       ▼                                     ▼
┌─────────────┐                       ┌─────────────┐
│ Construction B│  2e                  │ Destruction A │  2e
└─────────────┘                       └─────────────┘
```

**Éléments visuels** :
- Deux colonnes/frises verticales (construction à gauche, destruction à droite)
- Flèches numérotées montrant l'ordre exact
- Symétrie visuelle claire entre les deux frises (miroir inversé)

**🤖 Prompt IA (Ideogram)** :
```
Flat design diagram, two vertical timelines side by side. Left timeline
titled "CONSTRUCTION (parent -> enfant)": step 1 "Construction A", arrow
down to step 2 "Construction B". Right timeline titled "DESTRUCTION
(enfant -> parent)": step 1 "Destruction B", arrow down to step 2
"Destruction A". Numbered steps, consistent color coding between matching
classes, clean sans-serif French labels, minimalist technical illustration
style, white background.
```

---

## 📊 Récapitulatif des illustrations

| # | Fichier | Théorie | Priorité |
|---|---------|---------|----------|
| 1 | redefinir-methode.png | 1 | ⭐⭐⭐ Haute |
| 2 | parent-appel-methode.png | 2 | ⭐⭐ Moyenne |
| 3 | constructeur-heritage.png | 3 | ⭐⭐⭐ Haute |
| 4 | ordre-constructeurs-destructeurs.png | 4 | ⭐⭐⭐ Haute |

---

## 🎨 Conseils de création

Même charte graphique que les modules précédents :

- **Palette** : `#667eea` (classe parente/concept), `#48bb78` / `#ed8936` (classes filles), `#f56565` (destruction), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour le code, sans-serif pour le texte
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Module 3 - Chapitre 8 - Surcharge et redéfinition
**Nombre total d'illustrations** : 4 (3 prioritaires, 1 secondaire)
