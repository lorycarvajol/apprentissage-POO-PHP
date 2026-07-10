# Suggestions d'illustrations - Chapitre 10 : Les interfaces

## 📁 Emplacement des fichiers
`frontend/public/images/module4-chap10/`

## 🤖 IA recommandée : Ideogram

Ces illustrations sont des **diagrammes techniques avec texte précis** (noms de variables, mots-clés, légendes en français) — le point faible historique des IA génératives d'image (Midjourney, DALL·E, Stable Diffusion). **Ideogram** est aujourd'hui l'outil le plus fiable du marché pour restituer du texte lisible dans une image générée.

- Les prompts ci-dessous sont **en anglais** : les IA d'image donnent de bien meilleurs résultats dans cette langue, même pour un rendu final avec du texte français.
- Pour les blocs de code multi-lignes ou les libellés très précis, une retouche manuelle dans Excalidraw/Figma après génération reste recommandée — aucune IA d'image ne garantit un texte 100% exact sur plus de quelques mots.

---

## 🎨 Théorie 1 : Définition et rôle d'une interface

### 1. **interface-definition.png**
**Concept** : Une interface est un contrat, sans aucune implémentation

**Suggestion de design** :
```
        ┌─────────────────────────────┐
        │   interface Payable          │
        │   📄 payer($montant)          │  ◄── Contrat, pas de code
        └─────────────────────────────┘
              signé par │ signé par
        ┌─────────────┴─────────────┐
        ▼                           ▼
┌──────────────────┐      ┌──────────────────┐
│  CarteBancaire     │      │  Paypal            │
└──────────────────┘      └──────────────────┘
```

**Éléments visuels** :
- L'interface représentée comme un document/parchemin (icône de contrat)
- Deux classes "signant" le contrat en dessous, reliées par des flèches
- Style formel pour bien évoquer l'idée d'engagement

**🤖 Prompt IA (Ideogram)** :
```
Flat vector diagram, top rounded rectangle styled like a contract/document
with a document icon, labeled "interface Payable" containing "payer($montant)"
captioned "Contrat, pas de code". Two arrows labeled "signé par" pointing
down to two boxes labeled "CarteBancaire" and "Paypal". Clean sans-serif
French labels, minimalist formal illustration style, white background.
```

**Outils recommandés** : Draw.io, Excalidraw

---

## 🎨 Théorie 2 : Implémentation avec implements

### 2. **interface-implements.png**
**Concept** : Deux classes différentes respectant le même contrat, chacune à sa façon

**Suggestion de design** :
```
interface Payable { payer($montant); }

class CarteBancaire implements Payable {    class Paypal implements Payable {
    payer($montant) {                          payer($montant) {
        return "... par carte";                    return "... via Paypal";
    }                                           }
}                                            }
```

**Éléments visuels** :
- L'interface en haut, deux classes en dessous côte à côte
- Chaque classe avec sa propre implémentation clairement différenciée par couleur
- Icônes carte bancaire / logo Paypal stylisé

**🤖 Prompt IA (Ideogram)** :
```
Flat design diagram, top box "interface Payable" with signature
"payer($montant)". Two boxes below side by side: "class CarteBancaire
implements Payable" with method body returning "par carte" text, and
"class Paypal implements Payable" with method body returning "via Paypal"
text, each in a distinct color. Simple credit card and payment icons,
monospace code font, clean sans-serif labels, minimalist illustration
style.
```

---

## 🎨 Théorie 3 : Interfaces multiples

### 3. **interfaces-multiples.png**
**Concept** : Une seule classe peut implémenter plusieurs interfaces simultanément

**Suggestion de design** :
```
interface Payable { payer(); }        interface Remboursable { rembourser(); }
              │                                    │
              └───────────┬────────────────────────┘
                           ▼
              class CarteBancaire
              implements Payable, Remboursable
              ┌─────────────────────┐
              │ payer()              │
              │ rembourser()          │
              └─────────────────────┘
```

**Éléments visuels** :
- Deux interfaces en haut, convergeant vers une seule classe en bas
- La classe contient les méthodes des deux interfaces
- Bien montrer la convergence (contrairement à l'héritage simple)

**🤖 Prompt IA (Ideogram)** :
```
Flat vector diagram, two separate interface boxes at top labeled
"interface Payable - payer()" and "interface Remboursable - rembourser()",
both with arrows converging down into a single class box labeled "class
CarteBancaire implements Payable, Remboursable" containing both methods
"payer()" and "rembourser()". Clean sans-serif French labels, minimalist
technical illustration style, white background.
```

**Outils recommandés** : Draw.io, Figma

---

## 🎨 Théorie 4 : Interfaces vs classes abstraites

### 4. **interface-vs-abstraite.png**
**Concept** : Tableau comparatif entre interface et classe abstraite

**Suggestion de design** :
```
      INTERFACE              │        CLASSE ABSTRAITE
────────────────────────────  │  ────────────────────────────
 Aucune implémentation        │   Peut contenir du code partagé
 Plusieurs implémentables      │   Une seule extensible
 Contrat pur                   │   Contrat + code
```

**Éléments visuels** :
- Deux colonnes séparées par une ligne verticale
- Icône de document vide (interface) vs icône de document à moitié rempli (classe abstraite)
- Même style que le tableau comparatif du chapitre 9 pour la cohérence

**🤖 Prompt IA (Ideogram)** :
```
Flat design comparison table infographic, two columns separated by a
vertical divider on white background. Left column titled "INTERFACE" with
an empty document icon, listing "Aucune implémentation", "Plusieurs
implémentables", "Contrat pur". Right column titled "CLASSE ABSTRAITE"
with a half-filled document icon, listing "Peut contenir du code
partagé", "Une seule extensible", "Contrat + code". Clean sans-serif
French typography, minimalist infographic style.
```

---

## 📊 Récapitulatif des illustrations

| # | Fichier | Théorie | Priorité |
|---|---------|---------|----------|
| 1 | interface-definition.png | 1 | ⭐⭐⭐ Haute |
| 2 | interface-implements.png | 2 | ⭐⭐⭐ Haute |
| 3 | interfaces-multiples.png | 3 | ⭐⭐⭐ Haute |
| 4 | interface-vs-abstraite.png | 4 | ⭐⭐ Moyenne |

---

## 🎨 Conseils de création

Même charte graphique que les modules précédents :

- **Palette** : `#667eea` (interface/concept), `#48bb78` / `#ed8936` (classes implémentantes), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour le code, sans-serif pour le texte
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Module 4 - Chapitre 10 - Les interfaces
**Nombre total d'illustrations** : 4 (3 prioritaires, 1 secondaire)
