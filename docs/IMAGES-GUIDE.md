# Guide d'utilisation des images dans les théories

## 📁 Organisation des fichiers

Les images doivent être placées dans le dossier : `/frontend/public/images/`

Structure recommandée :

```
frontend/public/images/
├── module1-chap1/
│   ├── exemple-classe.png
│   ├── diagramme-uml.png
│   └── illustration-concept.png
├── module1-chap2/
│   └── ...
└── module2-chap1/
    └── ...
```

## 🖼️ Formats d'images disponibles

### 1. Image simple (taille moyenne)

```html
<figure class="theory-image size-medium">
  <img src="/images/module1-chap1/nom-image.png" alt="Description de l'image" />
  <figcaption>Légende de l'image</figcaption>
</figure>
```

**Utilisation** : Image centrée avec légende, taille moyenne (600px max)

---

### 2. Image petite

```html
<figure class="theory-image size-small">
  <img src="/images/module1-chap1/nom-image.png" alt="Description" />
  <figcaption>Légende</figcaption>
</figure>
```

**Utilisation** : Image plus petite (400px max), idéale pour les petits schémas

---

### 3. Image grande

```html
<figure class="theory-image size-large">
  <img src="/images/module1-chap1/nom-image.png" alt="Description" />
  <figcaption>Légende</figcaption>
</figure>
```

**Utilisation** : Grande image (800px max), pour les diagrammes complexes

---

### 4. Image pleine largeur

```html
<figure class="theory-image size-full">
  <img src="/images/module1-chap1/nom-image.png" alt="Description" />
  <figcaption>Légende</figcaption>
</figure>
```

**Utilisation** : Image qui prend toute la largeur disponible

---

### 5. Image mise en valeur (avec fond)

```html
<div class="image-highlight">
  <figure>
    <img src="/images/module1-chap1/nom-image.png" alt="Description importante" />
    <figcaption>Image importante avec fond coloré</figcaption>
  </figure>
</div>
```

**Utilisation** : Pour mettre en avant une image importante (avec fond gris et bordure)

---

### 6. Images côte à côte

```html
<div class="theory-images-row">
  <figure>
    <img src="/images/module1-chap1/image1.png" alt="Description 1" />
    <figcaption>Légende image 1</figcaption>
  </figure>
  <figure>
    <img src="/images/module1-chap1/image2.png" alt="Description 2" />
    <figcaption>Légende image 2</figcaption>
  </figure>
</div>
```

**Utilisation** : Afficher 2 images côte à côte pour comparer ou illustrer des concepts similaires

---

### 7. Grille d'images

```html
<div class="theory-image-grid">
  <figure>
    <img src="/images/module1-chap1/image1.png" alt="Description 1" />
    <figcaption>Légende 1</figcaption>
  </figure>
  <figure>
    <img src="/images/module1-chap1/image2.png" alt="Description 2" />
    <figcaption>Légende 2</figcaption>
  </figure>
  <figure>
    <img src="/images/module1-chap1/image3.png" alt="Description 3" />
    <figcaption>Légende 3</figcaption>
  </figure>
</div>
```

**Utilisation** : Afficher plusieurs images dans une grille responsive (min 3 images)

---

### 8. Image flottante

```html
<img src="/images/module1-chap1/nom-image.png" alt="Description" class="float-left" />
<p>Votre texte continue à côté de l'image. Le texte s'enroule autour de l'image flottante...</p>
<div class="clear"></div>
```

**Options** :

- `class="float-left"` : Image à gauche, texte à droite
- `class="float-right"` : Image à droite, texte à gauche

**Utilisation** : Pour intégrer une petite image dans un paragraphe avec texte autour

**Combiner avec une figure légendée** : `float-left`/`float-right` fonctionne aussi sur un `<figure class="theory-image size-*">` (avec légende), et respecte alors la taille choisie par `size-*` :

```html
<figure class="theory-image size-medium float-right">
  <img src="/images/module1-chap1/nom-image.png" alt="Description" />
  <figcaption>Légende</figcaption>
</figure>
<p>Le texte s'enroule autour...</p>
<div class="clear"></div>
```

⚠️ **Ne combinez pas `align-left/center/right` avec `float-left/right`** sur la même figure : la position horizontale vient déjà du float, ajouter un alignement n'a pas de sens et donne un résultat incohérent.

**Régler l'écart texte/image** : les 4 marges d'une image flottante (`float-left`/`float-right`) sont réglables individuellement via des variables CSS, sans toucher au code — `--img-mt`, `--img-mr`, `--img-mb`, `--img-ml` (top/right/bottom/left). Ajoutez-les en `style` sur la balise qui porte `float-left`/`float-right` (l'`<img>` nu, ou le `<figure>`) ; seuls les côtés précisés changent, les autres gardent leur valeur par défaut (10px / 30px / 20px / 0 ou 30px selon le côté) :

```html
<figure class="theory-image size-small float-left" style="--img-mr: 8px;">
  <img src="/images/module1-chap1/nom-image.png" alt="Description" />
  <figcaption>Légende</figcaption>
</figure>
```

**Personnaliser un cas encore plus précis** : pour un réglage que même les variables ci-dessus ne couvrent pas (une largeur exacte, par exemple), ajoutez le reste directement en `style` — c'est du HTML brut, rien ne l'interdit :

```html
<img src="/images/module1-chap1/nom-image.png" alt="Description" class="float-right" style="--img-ml: 12px; max-width: 320px;" />
```

---

## 🎨 Classes de style supplémentaires

### Tailles disponibles

- `size-small` : 400px max
- `size-medium` : 600px max (par défaut)
- `size-large` : 800px max
- `size-full` : 100% largeur

### Alignement (rarement utilisé)

- `align-left` : Aligner à gauche
- `align-center` : Centrer (par défaut)
- `align-right` : Aligner à droite
- Incompatible avec `float-left`/`float-right` sur la même figure (voir section 8)

---

## 💡 Bonnes pratiques

### 1. **Nommage des fichiers**

- Utilisez des noms descriptifs en minuscules
- Séparez les mots avec des tirets `-`
- Évitez les espaces et caractères spéciaux
- Exemple : `exemple-classe-php.png`, `diagramme-heritage.png`

### 2. **Attribut `alt`**

- Toujours remplir l'attribut `alt` avec une description claire
- Décrivez ce que montre l'image, pas seulement son nom
- Exemple : `alt="Diagramme UML montrant la relation d'héritage entre les classes Animal et Chat"`

### 3. **Légendes**

- Utilisez des légendes courtes et précises
- La légende doit apporter de la valeur ajoutée (pas juste répéter le alt)
- Exemple : `<figcaption>Figure 1 : Architecture MVC en PHP</figcaption>`

### 4. **Optimisation**

- Utilisez des formats optimisés (PNG pour les schémas, JPG pour les photos)
- Compressez vos images avant upload (TinyPNG, ImageOptim, etc.)
- Évitez les images trop lourdes (>500KB)
- Taille recommandée : 800-1200px de largeur max

### 5. **Organisation**

- Un dossier par chapitre : `moduleX-chapY`
- Numérotez si besoin : `01-exemple-classe.png`, `02-heritage.png`

---

## 🚀 Utilisation dans l'interface admin

### Via l'interface web

1. Accédez à `/admin` → **Gestion des Théories**
2. Cliquez sur **Modifier** pour une théorie existante ou **Nouvelle Théorie**
3. Dans le champ **Contenu**, cliquez sur le bouton **🖼️ Ajouter une image**
4. Choisissez le format d'image souhaité parmi les 7 options disponibles
5. Le template HTML sera automatiquement inséré dans le contenu
6. Modifiez le chemin de l'image et les textes selon vos besoins

### Templates disponibles via l'interface

- 🖼️ **Simple** : Image moyenne avec légende
- 📏 **Petite** : Image de petite taille
- 📐 **Grande** : Image de grande taille
- ⭐ **En valeur** : Image mise en avant avec fond
- ↔️ **Côte à côte** : 2 images l'une à côté de l'autre
- ⊞ **Grille** : Grille de 3+ images
- ➡️ **Flottante** : Image intégrée au texte

---

## 📝 Exemple complet

```html
<h3>Les classes en PHP</h3>

<p>Une classe est un modèle qui définit la structure et le comportement d'objets. Voici un exemple simple :</p>

<figure class="theory-image size-medium">
  <img src="/images/module1-chap1/exemple-classe-simple.png" alt="Code PHP montrant une classe Animal avec propriétés et méthodes" />
  <figcaption>Figure 1 : Exemple de déclaration d'une classe en PHP</figcaption>
</figure>

<p>Cette classe contient des propriétés et des méthodes. Voyons maintenant comment l'instancier :</p>

<div class="theory-images-row">
  <figure>
    <img src="/images/module1-chap1/instanciation.png" alt="Code créant un objet Animal" />
    <figcaption>Instanciation de la classe</figcaption>
  </figure>
  <figure>
    <img src="/images/module1-chap1/utilisation.png" alt="Code utilisant l'objet créé" />
    <figcaption>Utilisation de l'objet</figcaption>
  </figure>
</div>

<p>Les concepts clés à retenir sont...</p>
```

---

## 🔧 Dépannage

### L'image ne s'affiche pas

- Vérifiez que le fichier existe dans `/frontend/public/images/`
- Vérifiez que le chemin commence par `/images/` (sans `public`)
- Vérifiez l'extension du fichier (`.png`, `.jpg`, `.jpeg`)
- Vérifiez qu'il n'y a pas d'espaces dans le nom de fichier

### L'image est trop grande

- Utilisez une classe de taille : `size-small`, `size-medium`, ou `size-large`
- Ou redimensionnez l'image source avant upload

### Le style ne s'applique pas

- Vérifiez que vous utilisez les classes CSS correctes
- Vérifiez que les éléments `<figure>` et `<img>` sont bien structurés
- Nettoyez le cache du navigateur (Ctrl+Shift+R)

---

## 📚 Ressources

- **Optimisation d'images** : [TinyPNG](https://tinypng.com/), [ImageOptim](https://imageoptim.com/)
- **Création de diagrammes** : [Draw.io](https://draw.io/), [Excalidraw](https://excalidraw.com/)
- **Accessibilité** : [Guide des attributs alt](https://www.w3.org/WAI/tutorials/images/)

---

**Dernière mise à jour** : Octobre 2025
