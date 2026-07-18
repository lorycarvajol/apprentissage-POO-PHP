# Suggestions d'illustrations - Chapitre 14 : Gestion des erreurs avec les exceptions

## 📁 Emplacement des fichiers
`frontend/public/images/module5-chap14/`

## 🤖 IA recommandée : Ideogram

Ces illustrations sont des **diagrammes techniques avec texte précis** (noms de variables, mots-clés, légendes en français) — le point faible historique des IA génératives d'image (Midjourney, DALL·E, Stable Diffusion). **Ideogram** est aujourd'hui l'outil le plus fiable du marché pour restituer du texte lisible dans une image générée.

- Les prompts ci-dessous sont **en anglais** : les IA d'image donnent de bien meilleurs résultats dans cette langue, même pour un rendu final avec du texte français.
- Pour les blocs de code multi-lignes ou les libellés très précis, une retouche manuelle dans Excalidraw/Figma après génération reste recommandée — aucune IA d'image ne garantit un texte 100% exact sur plus de quelques mots.

---

## 🎨 Théorie 1 : Les exceptions en PHP

### 1. **exception-concept.png**
**Concept** : throw interrompt immédiatement le flux normal d'exécution

**Suggestion de design** :
```
diviser(10, 0)
      │
      ▼
┌─────────────────┐
│  $b === 0 ?      │
└─────────────────┘
      │ OUI
      ▼
┌─────────────────┐
│ throw Exception  │  ⚡ Le flux normal s'arrête ici
└─────────────────┘
      │
      ▼
   (recherche d'un catch...)
```

**Éléments visuels** :
- Un flux vertical normal interrompu brutalement par un éclair ou une explosion stylisée
- Le code continuant normalement en pointillés grisés (ce qui NE s'exécute PAS)
- Couleur rouge/orange pour l'exception

**🤖 Prompt IA (Ideogram)** :
```
Flat design flowchart, vertical flow starting with "diviser(10, 0)" arrow
down to diamond "$b === 0 ?" arrow down (labeled OUI) to a red box "throw
Exception" with a lightning bolt icon, captioned "Le flux normal
s'arrête ici". Below, a dotted grayed-out arrow showing the normal
continuation path that never executes. Clean sans-serif French labels,
minimalist technical illustration style, white background.
```

**Outils recommandés** : Draw.io, Excalidraw

---

## 🎨 Théorie 2 : Try, catch, finally

### 2. **try-catch-finally.png**
**Concept** : try tente, catch intercepte, finally s'exécute toujours

**Suggestion de design** :
```
┌─────────────┐
│    try       │  Code à risque
└─────────────┘
      │
   Erreur ? ──── NON ──────┐
      │ OUI                 │
      ▼                      │
┌─────────────┐              │
│   catch      │              │
│ (intercepte) │              │
└─────────────┘              │
      │                      │
      └──────────┬───────────┘
                 ▼
         ┌─────────────┐
         │  finally     │  Toujours exécuté
         └─────────────┘
```

**Éléments visuels** :
- Un organigramme classique avec un losange de décision ("Erreur ?")
- Deux chemins (avec/sans erreur) convergeant vers le bloc finally
- Couleurs : vert pour try, rouge/orange pour catch, bleu/neutre pour finally

**🤖 Prompt IA (Ideogram)** :
```
Flat design flowchart, top green box "try - Code à risque" leading to a
diamond "Erreur ?". Two paths: "OUI" leading to an orange box "catch -
intercepte", "NON" bypassing it directly. Both paths converge into a blue
box "finally - Toujours exécuté" at the bottom. Clean sans-serif French
labels, minimalist flowchart style, white background.
```

---

## 🎨 Théorie 3 : Créer ses propres classes d'exception

### 3. **exception-personnalisee.png**
**Concept** : Une exception personnalisée hérite de la classe Exception native

**Suggestion de design** :
```
        Exception (classe native PHP)
                  △
                  │ extends
        ┌─────────────────────┐
        │ ValidationException  │
        └─────────────────────┘
                  │
        catch (ValidationException $e) {
            // Capture précisément ce type
        }
```

**Éléments visuels** :
- La classe Exception native en haut (icône PHP ou style "bibliothèque standard")
- La classe personnalisée en dessous reliée par "extends"
- Un bloc catch ciblant spécifiquement le type personnalisé

**🤖 Prompt IA (Ideogram)** :
```
Flat vector diagram, top box styled as a native/built-in class "Exception
(classe native PHP)" with a PHP elephant icon. Arrow labeled "extends"
down to a custom box "ValidationException". Below, a code snippet "catch
(ValidationException $e)" with caption "Capture précisément ce type".
Monospace code font, clean sans-serif labels, minimalist illustration
style, white background.
```

**Outils recommandés** : Draw.io, Figma

---

## 🎨 Théorie 4 : Bonnes pratiques de gestion d'erreurs

### 4. **bonnes-pratiques-exceptions.png**
**Concept** : Ne jamais ignorer silencieusement une exception

**Suggestion de design** :
```
❌ À ÉVITER                          ✓ À PRIVILÉGIER

try {                                try {
  action();                            action();
} catch (Exception $e) {            } catch (ValidationException $e) {
  // (rien)                            echo "Donnée invalide";
}                                    } catch (Exception $e) {
                                        error_log($e->getMessage());
"L'erreur disparaît                    echo "Erreur survenue";
 silencieusement"                   }
```

**Éléments visuels** :
- Deux blocs de code côte à côte, l'un barré en rouge (mauvaise pratique), l'autre validé en vert
- Icône "boîte noire"/disparition pour le mauvais exemple
- Icône "journal"/log pour le bon exemple

**🤖 Prompt IA (Ideogram)** :
```
Flat design comparison diagram, two code panels side by side. Left panel
titled "À ÉVITER" with red X icon: empty catch block commented "(rien)",
caption "L'erreur disparaît silencieusement". Right panel titled "À
PRIVILÉGIER" with green check icon: catch block with error_log and clear
user message. Monospace code font, clean sans-serif captions, minimalist
illustration style, white background.
```

---

## 📊 Récapitulatif des illustrations

| # | Fichier | Théorie | Priorité |
|---|---------|---------|----------|
| 1 | exception-concept.png | 1 | ⭐⭐⭐ Haute |
| 2 | try-catch-finally.png | 2 | ⭐⭐⭐ Haute |
| 3 | exception-personnalisee.png | 3 | ⭐⭐ Moyenne |
| 4 | bonnes-pratiques-exceptions.png | 4 | ⭐⭐ Moyenne |

---

## 🎨 Conseils de création

Même charte graphique que les modules précédents :

- **Palette** : `#667eea` (concept), `#48bb78` (try/succès), `#ed8936` (catch), `#f56565` (erreur/à éviter), `#2d3748` (code), `#f7fafc` (fond)
- **Police** : Monospace pour le code, sans-serif pour le texte
- **Dimensions** : 800-1200px de large, PNG, compressé (TinyPNG)

**Outils recommandés** : Draw.io, Excalidraw, Figma

---

**Chapitre** : Module 5 - Chapitre 14 - Gestion des erreurs avec les exceptions
**Nombre total d'illustrations** : 4 (2 prioritaires, 2 secondaires)
