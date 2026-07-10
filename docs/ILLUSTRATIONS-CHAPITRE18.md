# Suggestions d'illustrations - Chapitre 18 : Relations entre objets et BDD

## 📁 Emplacement des fichiers
`frontend/public/images/module6-chap18/`

## 🤖 IA recommandée : Ideogram

Ces illustrations sont des **diagrammes techniques avec texte précis** (noms de variables, mots-clés, légendes en français) — le point faible historique des IA génératives d'image (Midjourney, DALL·E, Stable Diffusion). **Ideogram** est aujourd'hui l'outil le plus fiable du marché pour restituer du texte lisible dans une image générée.

- Les prompts ci-dessous sont **en anglais** : les IA d'image donnent de bien meilleurs résultats dans cette langue, même pour un rendu final avec du texte français.
- Pour les blocs de code multi-lignes ou les libellés très précis, une retouche manuelle dans Excalidraw/Figma après génération reste recommandée — aucune IA d'image ne garantit un texte 100% exact sur plus de quelques mots.

---

## 🎨 Théorie 1 : Relations One-to-Many en POO

### 1. **relation-one-to-many.png**
**Concept** : Un Auteur a plusieurs Livres, chaque Livre appartient à un seul Auteur

**Suggestion de design** :
```
              Auteur #1 (Victor Hugo)
                      │
        ┌─────────────┼─────────────┐
        ▼             ▼             ▼
   Livre "Les      Livre "Notre-   Livre "Les
   Misérables"     Dame de Paris"  Contemplations"
   auteur_id: 1     auteur_id: 1    auteur_id: 1
```

**Éléments visuels** :
- Un auteur en haut, plusieurs livres en dessous reliés par des flèches
- Chaque livre affichant sa clé étrangère `auteur_id` pointant vers le même auteur
- Icône de livre pour chaque instance

**🤖 Prompt IA (Ideogram)** :
```
Flat vector diagram, top box "Auteur #1 (Victor Hugo)" with three arrows
pointing down to three book icon cards labeled "Les Misérables", "Notre-
Dame de Paris", "Les Contemplations", each showing "auteur_id: 1". Clean
sans-serif French labels, minimalist educational diagram style, white
background.
```

**Outils recommandés** : Draw.io, Excalidraw

---

## 🎨 Théorie 2 : Relations Many-to-Many basics

### 2. **relation-many-to-many.png**
**Concept** : La table pivot relie deux entités qui peuvent chacune en avoir plusieurs de l'autre côté

**Suggestion de design** :
```
Etudiant 1 ──┐                    ┌── Cours A
             ├── table pivot ─────┤
Etudiant 2 ──┤   inscriptions     ├── Cours B
             │  (etudiant_id,     │
Etudiant 3 ──┘   cours_id)        └── Cours C
```

**Éléments visuels** :
- Colonne d'étudiants à gauche, colonne de cours à droite
- Une table pivot au centre avec ses deux colonnes de clés étrangères
- Lignes croisées montrant que plusieurs combinaisons sont possibles des deux côtés

**🤖 Prompt IA (Ideogram)** :
```
Flat design diagram, left column of three student icon cards "Etudiant 1",
"Etudiant 2", "Etudiant 3", right column of three course icon cards "Cours
A", "Cours B", "Cours C", both columns connected through a central pivot
table box labeled "inscriptions (etudiant_id, cours_id)" with crossing
lines showing multiple connections. Clean sans-serif French labels,
minimalist technical illustration style, white background.
```

---

## 🎨 Théorie 3 : Chargement des relations

### 3. **chargement-relations.png**
**Concept** : Lazy loading charge à la demande, eager loading charge par anticipation

**Suggestion de design** :
```
LAZY LOADING                         EAGER LOADING

Auteur::find(1)                      Auteur::find(1)
   │ (1 requête)                        │ (requête combinée)
   ▼                                     ▼
Auteur chargé                        Auteur + Livres
   │                                  chargés ensemble
   │ (si besoin, plus tard)              immédiatement
   ▼
$auteur->getLivres()
   │ (2e requête, à la demande)
   ▼
Livres chargés
```

**Éléments visuels** :
- Deux frises verticales comparatives
- Lazy loading : deux étapes séparées dans le temps
- Eager loading : une seule étape combinée
- Icônes d'horloge pour symboliser le "moment" du chargement

**🤖 Prompt IA (Ideogram)** :
```
Flat design comparison diagram, two vertical timelines side by side. Left
timeline titled "LAZY LOADING": "Auteur::find(1)" then later, separated by
a clock icon, "$auteur->getLivres()" labeled "requête à la demande". Right
timeline titled "EAGER LOADING": a single step "Auteur::find(1)" resulting
immediately in "Auteur + Livres chargés ensemble". Clean sans-serif French
labels, minimalist technical illustration style, white background.
```

**Outils recommandés** : Draw.io, Figma

---

## 🎨 Théorie 4 : Intégrité référentielle

### 4. **integrite-referentielle.png**
**Concept** : ON DELETE CASCADE évite les enregistrements orphelins après une suppression

**Suggestion de design** :
```
DELETE FROM auteurs WHERE id = 1
              │
              ▼
   FOREIGN KEY ... ON DELETE CASCADE
              │
              ▼
  Tous les livres avec auteur_id = 1
  sont automatiquement supprimés aussi
  (pas de livre orphelin)
```

**Éléments visuels** :
- Une suppression d'auteur en haut
- La contrainte FOREIGN KEY mise en évidence au milieu
- Effet en cascade illustré par plusieurs livres disparaissant simultanément

**🤖 Prompt IA (Ideogram)** :
```
Flat vector diagram, top code "DELETE FROM auteurs WHERE id = 1" arrow
down to a highlighted constraint box "FOREIGN KEY ... ON DELETE CASCADE"
arrow down to several book icon cards fading out simultaneously, captioned
"Tous les livres associés sont automatiquement supprimés, pas de livre
orphelin". Clean sans-serif French labels, minimalist technical
illustration style, white background.
```

---

## 📊 Récapitulatif des illustrations

| # | Fichier | Théorie | Priorité |
|---|---------|---------|----------|
| 1 | relation-one-to-many.png | 1 | ⭐⭐⭐ Haute |
| 2 | relation-many-to-many.png | 2 | ⭐⭐⭐ Haute |
| 3 | chargement-relations.png | 3 | ⭐⭐ Moyenne |
| 4 | integrite-referentielle.png | 4 | ⭐⭐ Moyenne |

---

## 🎨 Conseils de création

Même charte graphique que les modules précédents — et dernier module du plan de cours, donc l'occasion de vérifier la cohérence visuelle sur l'ensemble des 18 chapitres :

- **Palette** : `#667eea` (concept/relation), `#48bb78` / `#ed8936` (entités liées), `#f56565` (suppression/cascade), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour le code, sans-serif pour le texte
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Module 6 - Chapitre 18 - Relations entre objets et BDD
**Nombre total d'illustrations** : 4 (2 prioritaires, 2 secondaires)
