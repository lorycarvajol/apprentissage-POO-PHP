# Suggestions d'illustrations - Chapitre 6 : Méthodes et propriétés statiques

## 📁 Emplacement des fichiers
`frontend/public/images/module2-chap6/`

## 🤖 IA recommandée : Ideogram

Ces illustrations sont des **diagrammes techniques avec texte précis** (noms de variables, mots-clés, légendes en français) — le point faible historique des IA génératives d'image (Midjourney, DALL·E, Stable Diffusion). **Ideogram** est aujourd'hui l'outil le plus fiable du marché pour restituer du texte lisible dans une image générée.

- Les prompts ci-dessous sont **en anglais** : les IA d'image donnent de bien meilleurs résultats dans cette langue, même pour un rendu final avec du texte français.
- Pour les blocs de code multi-lignes ou les libellés très précis, une retouche manuelle dans Excalidraw/Figma après génération reste recommandée — aucune IA d'image ne garantit un texte 100% exact sur plus de quelques mots.

---

## 🎨 Théorie 1 : Le concept de statique vs instance

### 1. **statique-vs-instance.png**
**Concept** : Chaque objet a ses propres propriétés d'instance, mais tous partagent la même propriété statique

**Suggestion de design** :
```
        class Voiture
        static $nombreCrees = 3   ◄── Une seule copie, partagée
              │
    ┌─────────┼─────────┐
    ▼         ▼         ▼
┌────────┐┌────────┐┌────────┐
│Voiture1││Voiture2││Voiture3│
│Rouge   ││Bleue   ││Verte   │  ◄── Propre à chaque objet
└────────┘└────────┘└────────┘
```

**Éléments visuels** :
- Une seule boîte statique en haut, clairement reliée aux 3 objets par des flèches
- 3 objets en bas, chacun avec sa couleur propre (propriété d'instance)
- Bien montrer "1 seule copie" (statique) vs "3 copies différentes" (instance)

**🤖 Prompt IA (Ideogram)** :
```
Flat vector diagram, single rounded box at top labeled "class Voiture -
static $nombreCrees = 3" in blue, with three arrows pointing down to three
distinct colored car cards labeled "Voiture1 - Rouge", "Voiture2 - Bleue",
"Voiture3 - Verte". Annotation near the top box: "Une seule copie,
partagée". Annotation near the bottom cards: "Propre à chaque objet".
Clean sans-serif French labels, minimalist educational diagram style,
white background.
```

**Outils recommandés** : Draw.io, Excalidraw

---

## 🎨 Théorie 2 : Propriétés statiques et leur utilisation

### 2. **propriete-statique.png**
**Concept** : Chaque nouvelle instance incrémente la même propriété statique partagée

**Suggestion de design** :
```
new Voiture()  →  self::$nombreCrees++  →  nombreCrees = 1
new Voiture()  →  self::$nombreCrees++  →  nombreCrees = 2
new Voiture()  →  self::$nombreCrees++  →  nombreCrees = 3
                                                  │
                                                  ▼
                                    Voiture::$nombreCrees == 3
```

**Éléments visuels** :
- Trois lignes empilées montrant chaque création incrémenter le compteur
- Une flèche finale vers l'accès `Voiture::$nombreCrees`
- Le compteur qui grandit visuellement (barre de progression ou nombre qui grossit)

**🤖 Prompt IA (Ideogram)** :
```
Flat design diagram, three stacked rows each showing "new Voiture()" arrow
into "self::$nombreCrees++" arrow into an incrementing counter value (1,
then 2, then 3). Below, a final arrow pointing to a highlighted result box
"Voiture::$nombreCrees == 3". Monospace code font, clean sans-serif
annotations, minimalist vector illustration style, white background.
```

---

## 🎨 Théorie 3 : Méthodes statiques et self::

### 3. **methode-statique.png**
**Concept** : Une méthode statique s'appelle directement sur la classe, sans instanciation

**Suggestion de design** :
```
APPEL CLASSIQUE (instance)          APPEL STATIQUE

$calc = new Calculatrice();         Calculatrice::additionner(3, 4)
$calc->additionner(3, 4);                    │
       │                                     ▼
       ▼                                    7
      7
(nécessite new)                    (aucune instanciation nécessaire)
```

**Éléments visuels** :
- Deux colonnes comparatives : appel classique vs appel statique
- Croix sur le "new" à droite pour montrer qu'il n'est pas nécessaire
- Flèche directe de la classe vers le résultat côté statique

**🤖 Prompt IA (Ideogram)** :
```
Flat design comparison diagram, two columns side by side. Left column
titled "APPEL CLASSIQUE": code "$calc = new Calculatrice();" then
"$calc->additionner(3, 4)" with arrow to result "7", captioned "nécessite
new". Right column titled "APPEL STATIQUE": code
"Calculatrice::additionner(3, 4)" with direct arrow to result "7",
captioned "aucune instanciation nécessaire", with a crossed-out "new" icon.
Monospace code font, clean sans-serif captions, minimalist vector
illustration style.
```

**Outils recommandés** : Draw.io, Figma

---

## 🎨 Théorie 4 : Constantes de classe

### 4. **constantes-classe.png**
**Concept** : Une constante de classe est fixe, définie une seule fois, accessible sans instanciation

**Suggestion de design** :
```
class CompteBancaire {
    const TAUX_INTERET = 0.02;   ◄── Fixée une fois pour toutes
}

CompteBancaire::TAUX_INTERET  ──→  0.02  (lecture seule, jamais modifiable)
```

**Éléments visuels** :
- Un cadenas sur la constante pour symboliser son immutabilité
- Flèche vers la valeur en lecture seule
- Couleur dorée/jaune pour se démarquer des propriétés statiques classiques

**🤖 Prompt IA (Ideogram)** :
```
Flat vector diagram, a rounded box labeled "class CompteBancaire" containing
a highlighted line "const TAUX_INTERET = 0.02" with a small padlock icon
next to it. An arrow points from "CompteBancaire::TAUX_INTERET" to a result
value "0.02" in a golden-yellow accent color, captioned "lecture seule,
jamais modifiable". Clean sans-serif and monospace typography, minimalist
educational illustration style, white background.
```

---

## 📊 Récapitulatif des illustrations

| # | Fichier | Théorie | Priorité |
|---|---------|---------|----------|
| 1 | statique-vs-instance.png | 1 | ⭐⭐⭐ Haute |
| 2 | propriete-statique.png | 2 | ⭐⭐ Moyenne |
| 3 | methode-statique.png | 3 | ⭐⭐⭐ Haute |
| 4 | constantes-classe.png | 4 | ⭐⭐ Moyenne |

---

## 🎨 Conseils de création

Même charte graphique que les chapitres précédents pour la cohérence du module :

- **Palette** : `#667eea` (concept/classe), `#48bb78` / `#ed8936` / `#f56565` (objets), `#d69e2e` (constantes/statique spécial), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour le code, sans-serif pour le texte
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Module 2 - Chapitre 6 - Méthodes et propriétés statiques
**Nombre total d'illustrations** : 4 (2 prioritaires, 2 secondaires)
