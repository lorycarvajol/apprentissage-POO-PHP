
# Fiche technique — apprentissage-POO-PHP : parité gamification + mise en ligne

**Contexte** : `apprentissage-JS` vient d'être mis en ligne (`js.lorycarvajol.dev`) et a reçu hier deux
correctifs sur son système de trophées, découverts en conditions réelles de production. Le README de
`apprentissage-POO-PHP` liste encore la gamification comme un « prochain chantier » alors qu'elle est en
réalité déjà implémentée (backend, frontend, 19 badges) — mais **sans** les deux correctifs ci-dessous, donc
potentiellement exposée aux deux mêmes bugs le jour où ce projet sera redéployé plusieurs fois ou verra son
contenu de cours réorganisé.

**J'ai comparé les deux dépôts directement** (schema.sql, GamificationService.php, GamificationController.php)
pour établir cette fiche — les deux points ci-dessous sont des écarts réels constatés, pas des suppositions.

---

## 1. Corriger le seed des badges — idempotence (bug déjà survenu en production sur JS)

**Le problème réel, tel que documenté dans le commentaire du schema.sql de JS** : `migrate.php` est rejoué à
chaque démarrage du conteneur backend. Sans contrainte d'unicité sur `badges.name`, chaque redémarrage
réinsère les 19 badges. Constaté en production JS le 17/08/2026 : 95 badges en base après cinq déploiements,
titres obtenus en double, salle des trophées affichant « 7 / 95 » au lieu de « 7 / 19 ».

**`apprentissage-POO-PHP` a exactement le même risque** : sa table `badges` n'a **aucune** contrainte
d'unicité sur `name`, et son seed utilise `INSERT INTO` (pas `INSERT IGNORE`).

### À faire dans `backend/database/schema.sql`

Ajouter la contrainte d'unicité à la définition de la table :

```sql
CREATE TABLE badges (
    ...
    UNIQUE KEY uq_badges_name (name),
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

Remplacer `INSERT INTO badges (...)  VALUES` par `INSERT IGNORE INTO badges (...) VALUES`.

Si des doublons existent déjà en base de dev locale suite à des redémarrages précédents, prévoir un
script de nettoyage ponctuel (`DELETE` en gardant le plus ancien `id` par `name`) avant d'appliquer la
contrainte — sinon `ALTER TABLE` échouera sur les doublons existants.

---

## 2. Corriger la fragilité `complete_module` — `module_id` figé vs `module_order` robuste

**Le problème réel, découvert sur JS** : les badges de type `complete_module` référençaient un `module_id`
technique (auto-incrément) codé en dur dans le seed, écrit *avant* qu'aucun module de contenu n'existe. Si
l'ordre de création réel du contenu ne correspond pas à l'hypothèse du seed (module de test créé puis
supprimé, réorganisation du curriculum), le badge devient **silencieusement inobtenable** — la condition
retourne `false` aussi bien quand le module n'a pas encore assez de chapitres que quand il n'existe pas.

`apprentissage-POO-PHP` a le même seed fragile (`'module_id': 1` pour « Débutant », `'module_id': 2` pour un
badge équivalent).

### À faire dans `backend/src/Services/GamificationService.php`

Reprendre exactement la logique de résolution de JS dans le `case 'complete_module':` de
`isConditionMet()` : accepter un nouveau champ `module_order` dans `condition_value`, qui résout le module
réel via son rang affiché (`order_index`) plutôt que son id technique, tout en gardant `module_id` fonctionnel
pour compatibilité ascendante :

```php
case 'complete_module':
    $moduleId = $conditionValue['module_id'] ?? null;

    if (isset($conditionValue['module_order'])) {
        $stmt = $pdo->prepare(
            "SELECT id FROM modules WHERE order_index = :ordre ORDER BY id ASC LIMIT 1"
        );
        $stmt->execute(['ordre' => (int) $conditionValue['module_order']]);
        $moduleId = $stmt->fetchColumn();

        if ($moduleId === false) {
            return false;
        }
    }

    if ($moduleId === null) {
        return false;
    }
    // ... reste identique (inchangé)
```

### À faire dans `backend/database/schema.sql`

Remplacer, pour les badges dont la condition porte sur un module, `'module_id': N` par `'module_order': N`
dans `condition_value` — sauf si le module concerné est déjà stable et vérifié en base de prod (à vérifier au
cas par cas plutôt qu'à changer aveuglément partout).

---

## 3. Parité de contenu — 6 badges génériques ajoutés côté JS, absents côté PHP

JS a enrichi la liste de badges avec 6 entrées non spécifiques au langage, à reprendre ici avec le libellé
adapté au contexte PHP/POO si besoin (garder les libellés génériques est aussi acceptable) :

```sql
('Le Novice', 'Complétez 3 chapitres', 'novice.png', 'progression', 'complete_chapter', '{"count": 3}', 50),
('Main sûre', 'Réussissez 3 exercices du premier coup', 'steady-hand.png', 'achievement', 'first_try_success', '{"count": 3}', 50),
('Compagnon', 'Complétez le Module 2', 'companion.png', 'progression', 'complete_module', '{"module_order": 2}', 50),
('Bourse garnie', 'Cumulez 500 points', 'purse.png', 'achievement', 'points_total', '{"count": 500}', 75),
('Copiste', 'Complétez 15 chapitres', 'copyist.png', 'progression', 'complete_chapter', '{"count": 15}', 100),
('Veilleur', 'Série de 14 jours consécutifs', 'watchman.png', 'streak', 'streak_days', '{"days": 14}', 200);
```

> Ne pas retirer les badges déjà spécifiques à PHP (« Survivant de PDO », « Tenace ») — ce sont des ajouts
> propres à ce projet, à garder tels quels.

## 4. Vérifier la pyramide de rareté du frontend après l'ajout de badges

`frontend/src/pages/TrophyRoomPage.jsx` répartit les badges par paliers de rareté sur un nombre fixe de
« sceaux » (1, 3, 5, 7, 9, documenté côté JS). Ajouter 6 badges change le total (19 → 25) : vérifier que
cette page calcule la répartition dynamiquement à partir du nombre réel de badges en base, et ne dépend pas
d'un total codé en dur quelque part dans le composant.

---

## 5. Mise en ligne — mêmes prérequis déjà en place, à répliquer

Contrairement à `apprentissage-JS` qui a nécessité de tout créer, la base `apprentissage_poo` et son
utilisateur MySQL dédié existent déjà sur l'instance mutualisée du VPS. Il ne reste qu'à préparer les
fichiers de déploiement, absents de ce dépôt à ce jour (`docker-compose.yml`, `.env.docker.example`,
`DEPLOIEMENT.md`, `docker/*.Dockerfile` n'existent pas encore ici).

**Reprendre la structure exacte de `apprentissage-JS`** (même architecture, mêmes noms de service
`backend`/`web`, mêmes réseaux `app`/`proxy`/`shared-db`), avec les adaptations suivantes :

- `name:` du compose : `apprentissage-poo-php` (pas `apprentissage-js`)
- Nom d'image : `apprentissage-poo-backend` / `apprentissage-poo-web`
- Route Traefik : `Host(`poo-php.lorycarvajol.dev`)`
- `DB_NETWORK` : `mysql-shared` (identique, instance déjà mutualisée)
- Base de données : `apprentissage_poo` (déjà créée, utilisateur déjà créé — à confirmer sur le VPS avant de
  remplir `.env.docker`)
- **HSTS retiré des labels pour le premier déploiement**, comme fait pour JS — à remettre une fois le
  certificat Let's Encrypt confirmé fonctionnel.

### ⚠️ Point de sécurité propre à ce projet, sans équivalent côté JS

Ce projet exécute le code de l'apprenant **côté serveur** via `proc_open` (contrairement à JS qui l'exécute
côté client dans un Web Worker, donc sans risque serveur). Avant l'ouverture publique :

- Le sandbox d'exécution doit tourner dans un **conteneur à part**, sans accès réseau sortant, avec des
  quotas CPU/mémoire stricts et un utilisateur non-root — à vérifier explicitement dans le
  `docker-compose.yml` de production, ce n'est pas un problème que l'architecture JS résout par ricochet.
- Revérifier les fonctions PHP désactivées (`disable_functions`) dans le conteneur sandbox spécifiquement,
  séparément du conteneur applicatif principal.

## 6. Mettre à jour le README

Le README actuel liste encore, dans « Prochaines étapes », l'ajout de la gamification comme un chantier futur
alors qu'elle est déjà implémentée. Le rafraîchir pour refléter l'état réel du projet (backend, frontend,
badges, et une fois fait, la procédure de déploiement comme sur JS) — pas juste cosmétique, ça évite de
retravailler une fonctionnalité déjà faite par erreur plus tard.

---

## Résultat attendu

- `backend/database/schema.sql` : contrainte d'unicité sur `badges.name`, seed en `INSERT IGNORE`, 25 badges
  au total (19 existants + 6 repris de JS), conditions `complete_module` utilisant `module_order` où pertinent.
- `GamificationService::isConditionMet()` : supporte `module_order` en plus de `module_id`.
- `docker-compose.yml`, `.env.docker.example`, `DEPLOIEMENT.md`, Dockerfiles créés, sur le modèle de
  `apprentissage-JS`, ciblant `poo-php.lorycarvajol.dev` et la base `apprentissage_poo` déjà existante.
- Sandbox `proc_open` isolé et durci, vérifié séparément de l'architecture réseau du reste du projet.
