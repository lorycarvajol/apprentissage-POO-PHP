# Suggestions d'illustrations - Chapitre 4 : Visibilité et encapsulation

## 📁 Emplacement des fichiers
`frontend/public/images/module2-chap4/`

## 🤖 IA recommandée : Ideogram

Ces illustrations sont des **diagrammes techniques avec texte précis** (noms de variables, mots-clés, légendes en français) — le point faible historique des IA génératives d'image (Midjourney, DALL·E, Stable Diffusion). **Ideogram** est aujourd'hui l'outil le plus fiable du marché pour restituer du texte lisible dans une image générée.

- Les prompts ci-dessous sont **en anglais** : les IA d'image donnent de bien meilleurs résultats dans cette langue, même pour un rendu final avec du texte français.
- Pour les blocs de code multi-lignes ou les libellés très précis, une retouche manuelle dans Excalidraw/Figma après génération reste recommandée — aucune IA d'image ne garantit un texte 100% exact sur plus de quelques mots.

---

## 🎨 Théorie 1 : Les niveaux de visibilité (public, private, protected)

### 1. **niveaux-visibilite.png**
**Concept** : Comparer les 3 niveaux d'accès du plus ouvert au plus restreint

**Suggestion de design** :
```
        ┌─────────────────────────────────────┐
        │         PRIVATE (le plus restreint)  │
        │   ┌───────────────────────────────┐  │
        │   │      PROTECTED                │  │
        │   │   ┌───────────────────────┐   │  │
        │   │   │   PUBLIC              │   │  │
        │   │   │  Accessible partout   │   │  │
        │   │   └───────────────────────┘   │  │
        │   │  Accessible dans la classe    │  │
        │   │  et ses classes filles        │  │
        │   └───────────────────────────────┘  │
        │  Accessible uniquement dans la classe│
        └─────────────────────────────────────┘
```

**Éléments visuels** :
- Trois cercles ou rectangles concentriques, du plus grand (public) au plus petit (private)
- Couleur qui se resserre/s'assombrit vers le centre (accès de plus en plus restreint)
- Icônes : un cadenas ouvert (public), un cadenas mi-fermé (protected), un cadenas fermé (private)

**🤖 Prompt IA (Ideogram)** :
```
Flat vector diagram, three concentric rounded rectangles nested inside each
other on a white background. Outer rectangle labeled "PUBLIC - Accessible
partout" in green. Middle rectangle labeled "PROTECTED - Accessible dans la
classe et ses classes filles" in orange. Inner rectangle labeled "PRIVATE -
Accessible uniquement dans la classe" in red. Small padlock icons matching
each level (open padlock for public, half-closed for protected, closed for
private). Clean sans-serif French labels, minimalist technical
illustration style, no photorealism.
```

**Outils recommandés** : Draw.io, Excalidraw

---

## 🎨 Théorie 2 : Pourquoi encapsuler ? Protection des données

### 2. **protection-donnees.png**
**Concept** : Comparer une propriété publique non protégée face à une propriété encapsulée avec validation

**Suggestion de design** :
```
SANS ENCAPSULATION                    AVEC ENCAPSULATION

$compte->solde = -500;                $compte->deposer(-500);
        │                                      │
        ▼                                      ▼
┌─────────────────┐                 ┌─────────────────────┐
│ solde = -500     │                 │  Vérification :      │
│ ⚠️ Valeur invalide│                 │  montant > 0 ?        │
│    acceptée !     │                 │  → Refusé, solde      │
└─────────────────┘                 │    inchangé            │
                                     └─────────────────────┘
```

**Éléments visuels** :
- Deux colonnes comparatives (avant/après)
- À gauche : flèche directe vers une valeur invalide, icône d'alerte ⚠️
- À droite : un "filtre" ou "porte" de validation avant que la donnée n'atteigne l'objet
- Couleur rouge pour l'erreur, verte pour la protection réussie

**🤖 Prompt IA (Ideogram)** :
```
Flat design comparison infographic, two panels side by side on light gray
background. Left panel titled "SANS ENCAPSULATION": an arrow going directly
from code text "$compte->solde = -500" straight into a red warning card
showing "solde = -500, valeur invalide acceptée". Right panel titled "AVEC
ENCAPSULATION": an arrow from "$compte->deposer(-500)" passing through a
shield/gate icon labeled "Vérification : montant > 0 ?" before reaching a
green card showing "Refusé, solde inchangé". Clean sans-serif typography,
monospace for code, minimalist vector illustration style.
```

---

## 🎨 Théorie 3 : Bonnes pratiques de visibilité

### 3. **bonnes-pratiques-visibilite.png**
**Concept** : Arbre de décision pour choisir le bon niveau de visibilité

**Suggestion de design** :
```
        Cette propriété doit-elle être modifiée
        uniquement à l'intérieur de la classe ?
                        │
          ┌─────────────┴─────────────┐
         OUI                          NON
          │                            │
          ▼                            ▼
     ┌─────────┐          Les classes filles doivent-elles
     │ PRIVATE │            y accéder directement ?
     └─────────┘                       │
                          ┌────────────┴────────────┐
                         OUI                        NON
                          │                          │
                          ▼                          ▼
                    ┌───────────┐              ┌──────────┐
                    │ PROTECTED │              │  PUBLIC  │
                    └───────────┘              └──────────┘
```

**Éléments visuels** :
- Structure d'arbre de décision classique (losanges pour les questions, rectangles pour les réponses)
- Couleurs cohérentes avec la Figure 1 du chapitre (vert=public, orange=protected, rouge=private)
- Style épuré, une question à la fois

**🤖 Prompt IA (Ideogram)** :
```
Flat design decision tree flowchart on white background. Top diamond
question shape: "Cette propriété doit-elle être modifiée uniquement à
l'intérieur de la classe ?" with two branches "OUI" leading to a red
rounded box "PRIVATE", and "NON" leading to a second diamond question
"Les classes filles doivent-elles y accéder directement ?" branching to an
orange box "PROTECTED" (OUI) and a green box "PUBLIC" (NON). Clean
sans-serif French labels, consistent flowchart arrows, minimalist
technical diagram style.
```

**Outils recommandés** : Draw.io, Figma

---

## 📊 Récapitulatif des illustrations

| # | Fichier | Théorie | Priorité |
|---|---------|---------|----------|
| 1 | niveaux-visibilite.png | 1 | ⭐⭐⭐ Haute |
| 2 | protection-donnees.png | 2 | ⭐⭐⭐ Haute |
| 3 | bonnes-pratiques-visibilite.png | 3 | ⭐⭐ Moyenne |

---

## 🎨 Conseils de création

Même charte graphique que le Module 1 pour la cohérence visuelle :

- **Palette** : `#48bb78` (public/vert), `#ed8936` (protected/orange), `#f56565` (private/rouge), `#667eea` (concept), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour le code, sans-serif pour le texte
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Module 2 - Chapitre 4 - Visibilité et encapsulation
**Nombre total d'illustrations** : 3 (2 prioritaires, 1 secondaire)
