# Suggestions d'illustrations - Chapitre 17 (tronc commun procédural) : Structurer les données avant la POO

## 📁 Emplacement des fichiers

`frontend/public/images/proc-module6-chap17/`

## 🤖 IA recommandée : Ideogram

Diagramme comparatif avec texte précis — voir `docs/ILLUSTRATIONS-POO-CHAPITRE1.md` pour la justification du choix d'Ideogram.

---

## 🎨 Théorie 3 : Les limites du pseudo-objet

### 1. **pseudo-objet-vs-objet.png**

**Concept** : Montrer, côte à côte, ce qui ressemble à un objet dans un tableau associatif ("pseudo-objet") et ce qu'un vrai objet ajoute par-dessus (structure garantie, protection, méthodes rattachées) — prépare directement le schéma des "4 piliers de la POO" du module suivant

**Suggestion de design** :

```
PSEUDO-OBJET (tableau associatif)         VRAI OBJET (aperçu, module suivant)

┌──────────────────────────┐              ┌──────────────────────────┐
│ $compte = [                │              │ class CompteBancaire      │
│   "titulaire" => "Dupont",  │              │   private $titulaire       │
│   "solde" => 1200            │              │   private $solde           │
│ ]                            │              │   function deposer()...    │
└──────────────────────────┘              └──────────────────────────┘
  ✗ clé "sold" au lieu de                    ✓ propriétés déclarées :
    "solde" : erreur silencieuse                faute de frappe = erreur
  ✗ $compte["solde"] = -500 :                  détectée immédiatement
    modifiable par n'importe qui             ✓ private : modification
  ✗ deposer() pas rattachée                    contrôlée uniquement
    formellement à $compte                     par les méthodes de la classe
```

**Éléments visuels** :

- Deux cartes côte à côte, même structure visuelle (pour souligner la ressemblance de surface) mais avec des icônes différentes : un tableau ouvert (pseudo-objet) vs un cadenas/coffre (vrai objet, protégé)
- Sous chaque carte, une liste à puces : croix rouges pour les limites du pseudo-objet, coches vertes pour les garanties du vrai objet
- Reprendre la palette du schéma `procedural-vs-oop.png` du Module 1 POO (même bleu-violet `#667eea`) pour que la continuité visuelle soit explicite d'un module à l'autre

**🤖 Prompt IA (Ideogram)** :

```
Flat design comparison diagram, two cards side by side on white background.
Left card titled "Pseudo-objet (tableau associatif)" with an open folder/
array icon, showing PHP-like array syntax with keys "titulaire" and
"solde", in gray-blue tones. Below it, three items with red X icons: "clé
mal orthographiée = erreur silencieuse", "modifiable par n'importe qui",
"fonction pas rattachée au tableau". Right card titled "Vrai objet (aperçu)"
with a padlock/vault icon, showing a class outline with private properties
and a method, in blue-violet (#667eea). Below it, three items with green
checkmark icons: "structure garantie", "modification contrôlée", "méthodes
rattachées à la classe". Clean sans-serif French labels, minimalist
technical illustration style, no photorealism.
```

**Priorité** : ⭐⭐⭐ Haute (synthèse visuelle de tout l'argumentaire du module, sert de transition directe vers le Module 1 POO)

---

## 📊 Récapitulatif des illustrations

| # | Fichier                     | Théorie | Priorité    |
| - | ------------------------------| -------- | ------------ |
| 1 | pseudo-objet-vs-objet.png       | 3        | ⭐⭐⭐ Haute |

Pas d'illustration pour les théories 1 (le tableau associatif comme pseudo-objet) et 2 (le manipuler par référence) : ce sont des constats directement lisibles sur les exemples de code, sans structure supplémentaire à schématiser par rapport à ce qui a déjà été illustré aux Modules 2 (`tableau-associatif.png`) et 3.

---

## 🎨 Conseils de création

- **Palette** : `#667eea` (vrai objet / protection — cohérent avec `procedural-vs-oop.png` du Module 1 POO), gris-bleu neutre (pseudo-objet), rouge/vert pour les listes à puces
- **Police** : Monospace pour le code, sans-serif pour le texte
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Tronc commun procédural - Module 6 - Chapitre 17 - Structurer les données avant la POO
**Nombre total d'illustrations** : 1
