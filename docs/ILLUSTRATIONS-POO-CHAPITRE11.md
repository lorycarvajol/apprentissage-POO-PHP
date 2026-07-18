# Suggestions d'illustrations - Chapitre 11 : Polymorphisme

## 📁 Emplacement des fichiers
`frontend/public/images/module4-chap11/`

## 🤖 IA recommandée : Ideogram

Ces illustrations sont des **diagrammes techniques avec texte précis** (noms de variables, mots-clés, légendes en français) — le point faible historique des IA génératives d'image (Midjourney, DALL·E, Stable Diffusion). **Ideogram** est aujourd'hui l'outil le plus fiable du marché pour restituer du texte lisible dans une image générée.

- Les prompts ci-dessous sont **en anglais** : les IA d'image donnent de bien meilleurs résultats dans cette langue, même pour un rendu final avec du texte français.
- Pour les blocs de code multi-lignes ou les libellés très précis, une retouche manuelle dans Excalidraw/Figma après génération reste recommandée — aucune IA d'image ne garantit un texte 100% exact sur plus de quelques mots.

---

## 🎨 Théorie 1 : Le concept de polymorphisme en POO

### 1. **polymorphisme-concept.png**
**Concept** : Le même appel de méthode produit des résultats différents selon l'objet

**Suggestion de design** :
```
faireParler($animal)

    $animal = new Chien()          $animal = new Chat()
           │                              │
           ▼                              ▼
  $animal->faireDuBruit()        $animal->faireDuBruit()
           │                              │
           ▼                              ▼
        "Wouf !"                       "Miaou !"
```

**Éléments visuels** :
- Un même appel de fonction en haut, se ramifiant en deux chemins
- Icônes chien / chat pour bien différencier visuellement
- Résultats finaux différents malgré un code identique

**🤖 Prompt IA (Ideogram)** :
```
Flat vector diagram, top code label "faireParler($animal)" branching into
two paths. Left path: "$animal = new Chien()" with a dog icon, arrow down
to "faireDuBruit()" resulting in "Wouf !". Right path: "$animal = new
Chat()" with a cat icon, arrow down to the same method call "faireDuBruit()"
resulting in "Miaou !". Clean sans-serif and monospace typography,
minimalist educational diagram style, white background.
```

**Outils recommandés** : Draw.io, Excalidraw

---

## 🎨 Théorie 2 : Polymorphisme par héritage

### 2. **polymorphisme-heritage.png**
**Concept** : Une boucle unique parcourant des objets de classes filles différentes

**Suggestion de design** :
```
$animaux = [Chien, Chat, Chien]

foreach ($animaux as $animal) {
    echo $animal->faireDuBruit();
}
        │
        ▼
   "Wouf !"  "Miaou !"  "Wouf !"
```

**Éléments visuels** :
- Un tableau représenté comme une rangée de cases contenant différents objets
- Une flèche de boucle passant sur chaque case
- Résultats affichés en dessous, alignés avec chaque objet

**🤖 Prompt IA (Ideogram)** :
```
Flat design diagram, a horizontal array of three icon cards labeled
"Chien", "Chat", "Chien" with a looping arrow icon above labeled "foreach
($animaux as $animal)". Below each card, an arrow pointing down to its
resulting text: "Wouf !", "Miaou !", "Wouf !". Clean sans-serif and
monospace typography, minimalist vector illustration style, white
background.
```

---

## 🎨 Théorie 3 : Polymorphisme par interface

### 3. **polymorphisme-interface.png**
**Concept** : Des classes sans lien de parenté, uniformisées par une interface commune

**Suggestion de design** :
```
interface Payable { payer($montant); }
        △                    △
        │ implements          │ implements
  CarteBancaire            Paypal
   (aucun lien entre les deux classes)

$moyens = [CarteBancaire, Paypal]
foreach ($moyens as $moyen) {
    echo $moyen->payer(20);
}
```

**Éléments visuels** :
- Interface en haut, deux classes sans flèche entre elles (pas de lien direct), chacune reliée uniquement à l'interface
- Une boucle en dessous parcourant les deux indifféremment
- Bien montrer l'absence de lien d'héritage entre CarteBancaire et Paypal

**🤖 Prompt IA (Ideogram)** :
```
Flat vector diagram, top box "interface Payable - payer($montant)" with
two separate arrows labeled "implements" going down to two unrelated boxes
"CarteBancaire" and "Paypal" (no arrow between them, showing no
inheritance link). Below, a loop icon labeled "foreach ($moyens as $moyen)"
with both classes feeding into it, resulting in "payer(20)" calls. Clean
sans-serif French labels, minimalist technical illustration style, white
background.
```

**Outils recommandés** : Draw.io, Figma

---

## 🎨 Théorie 4 : Type hinting et vérification de type

### 4. **type-hinting.png**
**Concept** : Le type hinting garantit que seuls les objets compatibles sont acceptés

**Suggestion de design** :
```
function effectuerPaiement(Payable $moyen, $montant) { ... }

effectuerPaiement(new CarteBancaire(), 20)   ✓ Accepté
effectuerPaiement(new Paypal(), 20)          ✓ Accepté
effectuerPaiement("texte", 20)               ❌ Erreur : ne respecte pas Payable
```

**Éléments visuels** :
- La signature de fonction avec le type `Payable` mis en évidence
- Trois tentatives d'appel : deux acceptées (coche verte), une rejetée (croix rouge)
- Icône de "filtre" ou "douane" pour symboliser le contrôle de type

**🤖 Prompt IA (Ideogram)** :
```
Flat design diagram, function signature "effectuerPaiement(Payable $moyen,
$montant)" at top with "Payable" highlighted. Below, three call attempts:
"new CarteBancaire()" with a green checkmark, "new Paypal()" with a green
checkmark, and a plain string "texte" with a red X and caption "ne
respecte pas Payable". Monospace code font, clean sans-serif annotations,
minimalist technical illustration style, white background.
```

---

## 📊 Récapitulatif des illustrations

| # | Fichier | Théorie | Priorité |
|---|---------|---------|----------|
| 1 | polymorphisme-concept.png | 1 | ⭐⭐⭐ Haute |
| 2 | polymorphisme-heritage.png | 2 | ⭐⭐⭐ Haute |
| 3 | polymorphisme-interface.png | 3 | ⭐⭐⭐ Haute |
| 4 | type-hinting.png | 4 | ⭐⭐ Moyenne |

---

## 🎨 Conseils de création

Même charte graphique que les modules précédents :

- **Palette** : `#667eea` (concept/interface), `#48bb78` / `#ed8936` (objets/classes), `#f56565` (erreur/rejeté), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour le code, sans-serif pour le texte
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Module 4 - Chapitre 11 - Polymorphisme
**Nombre total d'illustrations** : 4 (3 prioritaires, 1 secondaire)
