# Suggestions d'illustrations - Chapitre 18 (tronc commun procédural) : Premiers pas de refactorisation vers des classes

## 📁 Emplacement des fichiers

`frontend/public/images/proc-module6-chap18/`

## 🤖 IA recommandée : Ideogram

Diagramme de correspondance code-à-code avec texte précis — voir `docs/ILLUSTRATIONS-POO-CHAPITRE1.md` pour la justification du choix d'Ideogram.

---

## 🎨 Théories 1 et 2 : de la fonction au constructeur, de la fonction à la méthode

### 1. **fonction-vers-methode.png**

**Concept** : Mettre en vis-à-vis le code procédural déjà écrit dans ce chapitre et son équivalent objet (aperçu), avec des flèches reliant chaque élément à ce qu'il devient — le seul schéma du tronc commun qui montre une transformation ligne par ligne plutôt qu'un concept isolé

**Suggestion de design** :

```
PROCÉDURAL (ce que vous savez déjà écrire)      OBJET (aperçu, module suivant)

function creerCompte($titulaire, $solde) {  ───► public function __construct(
    return [...];                                  private string $titulaire,
}                                                   private float $solde
                                             ───►  ) {}

function deposer(&$compte, $montant) {      ───► public function deposer($montant) {
    $compte["solde"] += $montant;                    $this->solde += $montant;
}                                            ───► }

deposer($compte1, 100);                     ───► $compte1->deposer(100);
```

**Éléments visuels** :

- Deux colonnes de code (procédural à gauche, objet à droite), alignées ligne par ligne
- Une flèche courte entre chaque paire d'éléments correspondants (fonction → méthode, paramètre `&$compte` → `$this`, appel `deposer($compte1, 100)` → `$compte1->deposer(100)`)
- Mise en évidence (surlignage) de la disparition du paramètre `$compte`/`&$compte` côté objet, remplacé par `$this`

**🤖 Prompt IA (Ideogram)** :

```
Flat design side-by-side code comparison diagram on white background. Left
column titled "Procédural", monospace code showing a function
"creerCompte" and a function "deposer(&$compte, $montant)". Right column
titled "Objet (aperçu)", monospace code showing a class constructor and a
method "deposer($montant)" using "$this->solde". Three short curved arrows
connecting corresponding lines between the two columns. The "&$compte"
parameter on the left and "$this" on the right highlighted in matching
orange (#ed8936) to show the transformation. Clean monospace code
typography, minimalist technical diagram style, no photorealism.
```

**Priorité** : ⭐⭐⭐ Haute (synthèse "aha moment" de tout le tronc commun : ce n'est pas un nouveau paradigme, juste une réécriture plus sûre de ce qui est déjà su)

---

## 📊 Récapitulatif des illustrations

| # | Fichier                    | Théorie | Priorité    |
| - | ------------------------------| -------- | ------------ |
| 1 | fonction-vers-methode.png      | 1 et 2   | ⭐⭐⭐ Haute |

Pas d'illustration pour la théorie 3 (ce qui vous attend dans le module suivant) : c'est une liste d'annonces textuelles (mots-clés à venir), sans contenu à schématiser — le schéma de la théorie 1/2 de ce chapitre couvre déjà la transition de façon plus concrète qu'une liste ne pourrait le faire.

---

## 🎨 Conseils de création

- **Palette** : gris-bleu neutre (procédural), `#667eea` (objet, cohérent avec le reste de la plateforme POO), `#ed8936` (éléments transformés mis en évidence)
- **Police** : Monospace pour tout le code des deux colonnes
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Tronc commun procédural - Module 6 - Chapitre 18 - Premiers pas de refactorisation vers des classes
**Nombre total d'illustrations** : 1
