# Suggestions d'illustrations - Chapitre 3 : Constructeurs et Destructeurs

## 📁 Emplacement des fichiers
`frontend/public/images/module1-chap3/`

## 🤖 IA recommandée : Ideogram

Ces illustrations sont des **diagrammes techniques avec texte précis** (noms de variables, mots-clés, légendes en français) — le point faible historique des IA génératives d'image (Midjourney, DALL·E, Stable Diffusion). **Ideogram** est aujourd'hui l'outil le plus fiable du marché pour restituer du texte lisible dans une image générée.

- Les prompts ci-dessous sont **en anglais** : les IA d'image donnent de bien meilleurs résultats dans cette langue, même pour un rendu final avec du texte français.
- Pour les blocs de code multi-lignes ou les libellés très précis, une retouche manuelle dans Excalidraw/Figma après génération reste recommandée — aucune IA d'image ne garantit un texte 100% exact sur plus de quelques mots.

---

## 🎨 Théorie 1 : Le rôle du constructeur __construct()

### 1. **constructeur-declenchement.png**
**Concept** : `new` déclenche automatiquement l'exécution de `__construct()`

**Suggestion de design** :
```
    $personne = new Personne();
              │
              ▼
    ┌──────────────────────┐
    │   class Personne     │
    │  ┌─────────────────┐ │
    │  │ __construct() { │ │  ◄── Exécuté automatiquement
    │  │   ...           │ │
    │  │ }               │ │
    │  └─────────────────┘ │
    └──────────────────────┘
              │
              ▼
      Objet Personne prêt
```

**Éléments visuels** :
- Flèche verticale descendante depuis `new Personne()`
- Encadré mettant en évidence `__construct()` (couleur distincte, ex: orange)
- Annotation "Automatique !" à côté de la flèche

**🤖 Prompt IA (Ideogram)** :
```
Flat vector diagram on white background, code line "$personne = new
Personne();" at top with a downward arrow into a rounded rectangle labeled
"class Personne" containing a highlighted box "__construct()" in orange,
with annotation "Exécuté automatiquement" and a further arrow down to text
"Objet Personne prêt". Clean monospace code font, sans-serif annotations,
minimalist educational illustration style.
```

**Outils recommandés** : Draw.io, Excalidraw

---

## 🎨 Théorie 2 : Initialisation des propriétés via le constructeur

### 2. **constructeur-parametres.png**
**Concept** : Les paramètres du constructeur alimentent les propriétés de l'objet

**Suggestion de design** :
```
    new Personne("Alice", 25)
              │
     ┌────────┴────────┐
     ▼                 ▼
"Alice"               25
     │                 │
     ▼                 ▼
┌─────────────────────────────┐
│ __construct($nom, $age) {   │
│   $this->nom = $nom;   ─────┼──→ $nom = "Alice"
│   $this->age = $age;   ─────┼──→ $age = 25
│ }                            │
└─────────────────────────────┘
```

**Éléments visuels** :
- Les deux valeurs passées en paramètres, avec des flèches vers les propriétés correspondantes
- Couleurs différentes pour chaque paramètre/propriété (ex: bleu pour nom, vert pour age)
- Résultat final : mini-carte de l'objet avec ses valeurs

**🤖 Prompt IA (Ideogram)** :
```
Flat design diagram, code line "new Personne(Alice, 25)" at top splitting
into two arrows pointing to values "Alice" and "25", which flow down into
a rounded box showing "__construct($nom, $age)" with highlighted lines
"$this->nom = $nom" and "$this->age = $age", each connected by color-coded
arrows (blue for name, green for age) to the resulting values. Monospace
code font, clean vector illustration style, white background.
```

---

## 🎨 Théorie 3 : Le destructeur __destruct() et son utilité

### 3. **cycle-de-vie-objet.png**
**Concept** : Le cycle de vie complet d'un objet, de sa création à sa destruction

**Suggestion de design** :
```
  new Connexion()          Utilisation           Fin du script
       │                        │                      │
       ▼                        ▼                      ▼
┌─────────────┐         ┌──────────────┐       ┌──────────────┐
│__construct()│   ───►  │ Objet actif  │  ───► │ __destruct() │
│"Connexion   │         │ (méthodes    │       │ "Connexion   │
│ ouverte"    │         │  appelées)   │       │  fermée"     │
└─────────────┘         └──────────────┘       └──────────────┘
     🟢                       🔵                      🔴
```

**Éléments visuels** :
- Frise chronologique horizontale en 3 étapes
- Un code couleur par étape (vert = naissance, bleu = vie, rouge = fin)
- Icônes : ampoule qui s'allume, engrenages qui tournent, ampoule qui s'éteint

**🤖 Prompt IA (Ideogram)** :
```
Flat design horizontal timeline infographic with three stages connected by
arrows on a white background. Stage 1 (green icon, lightbulb turning on)
labeled "__construct() - Connexion ouverte". Stage 2 (blue icon, gears
turning) labeled "Objet actif". Stage 3 (red icon, lightbulb turning off)
labeled "__destruct() - Connexion fermée". Clean modern flat icons,
sans-serif French captions, consistent color coding, minimalist technical
illustration.
```

**Outils recommandés** : Draw.io, Figma

---

## 🎨 Théorie 4 : Paramètres par défaut dans le constructeur

### 4. **parametres-par-defaut.png**
**Concept** : Un paramètre par défaut s'applique quand aucune valeur n'est fournie

**Suggestion de design** :
```
new CompteBancaire("Alice", 500)          new CompteBancaire("Bob")
         │                                          │
         ▼                                          ▼
┌─────────────────────┐                 ┌─────────────────────┐
│ titulaire = "Alice"  │                 │ titulaire = "Bob"    │
│ solde = 500          │                 │ solde = 0  ◄── défaut│
└─────────────────────┘                 └─────────────────────┘
   Valeur fournie                          Valeur par défaut
```

**Éléments visuels** :
- Deux appels côte à côte (comparaison directe)
- Le solde par défaut encadré/surligné avec une étiquette "valeur par défaut"
- Couleur distincte (ex: jaune-orange) pour la valeur par défaut, cohérente avec le reste du module

**🤖 Prompt IA (Ideogram)** :
```
Flat vector diagram, two side-by-side code call boxes: left one "new
CompteBancaire(Alice, 500)" resulting in a card showing "titulaire = Alice,
solde = 500"; right one "new CompteBancaire(Bob)" resulting in a card
showing "titulaire = Bob, solde = 0" with "0" highlighted and labeled
"valeur par défaut" in yellow-orange. Monospace code font, clean
sans-serif labels, minimalist educational diagram style, white
background.
```

---

## 📊 Récapitulatif des illustrations

| # | Fichier | Théorie | Priorité |
|---|---------|---------|----------|
| 1 | constructeur-declenchement.png | 1 | ⭐⭐⭐ Haute |
| 2 | constructeur-parametres.png | 2 | ⭐⭐⭐ Haute |
| 3 | cycle-de-vie-objet.png | 3 | ⭐⭐⭐ Haute |
| 4 | parametres-par-defaut.png | 4 | ⭐⭐ Moyenne |

---

## 🎨 Conseils de création

Même charte graphique que les chapitres 1 et 2 pour la cohérence du module :

- **Palette** : `#667eea` (concept), `#48bb78` (succès/vert), `#d69e2e` (valeurs par défaut/spécial), `#f56565` (destruction/fin), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour le code, sans-serif pour le texte
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Module 1 - Chapitre 3 - Constructeurs et Destructeurs
**Nombre total d'illustrations** : 4 (3 prioritaires, 1 secondaire)
