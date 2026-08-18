# Déploiement — apprentissage-POO-PHP

Mise en ligne du projet sur le VPS mutualisé, sur le modèle de ce qui a déjà été fait pour le
projet jumeau `apprentissage-JS`.

**Sous-domaine cible** : `php.lorycarvajol.dev`
**Stack déployée** : trois conteneurs — `web` (nginx : SPA React + passerelle `/api`),
`backend` (PHP 8.2-FPM) et `sandbox` (exécution isolée du code des apprenants).

---

## Architecture de la mise en ligne

```
                    ┌──────────────────────────────────────────────┐
   Internet ──TLS──▶│ Traefik  (réseau `proxy`, partagé, hors repo)│
                    └───────────────────┬──────────────────────────┘
                                        │ HTTP, Host: php.lorycarvajol.dev
                    ┌───────────────────▼──────────────────────────┐
                    │ web  — nginx                                 │
                    │   /       → SPA React (fichiers statiques)   │
                    │   /api    → FastCGI vers backend:9000        │
                    └───────────────────┬──────────────────────────┘
                                        │ réseau `app` (privé au projet)
                    ┌───────────────────▼──────────────────────────┐
                    │ backend — php-fpm 8.2                        │
                    └──────┬─────────────────────────────┬─────────┘
                           │ réseau `mysql-shared`       │ réseau `sandbox`
                           │                             │ (internal: true)
        ┌──────────────────▼───────────────┐   ┌─────────▼────────────────────┐
        │ MySQL mutualisée (hors repo)     │   │ sandbox — php 8.2-cli        │
        │   conteneur `mysql-shared-mysql-1`│   │   exécute le code soumis     │
        │   base `apprentissage_poo`       │   │   AUCUN accès sortant        │
        │   + utilisateur dédié (existants)│   │   AUCUN secret dans son env  │
        └──────────────────────────────────┘   └──────────────────────────────┘
```

**Le choix structurant : une seule origine.** nginx sert à la fois le SPA et l'API. Deux
conséquences directes :

- La question du CORS est réglée par construction. Un appel du front vers `/api` est
  same-origin : le navigateur n'envoie pas d'en-tête `Origin` et ne fait aucune requête
  préliminaire. `CORS_ORIGIN` ne sert plus que de garde-fou pour d'éventuels appels externes.
- Le cookie httpOnly du refresh token reste en `SameSite=Lax`. S'il avait fallu séparer
  `api.lorycarvajol.dev` de `php.lorycarvajol.dev`, il aurait fallu passer en
  `SameSite=None`, donc accepter un cookie envoyé en contexte tiers.

**La différence majeure avec `apprentissage-JS` : ici, le code de l'apprenant s'exécute sur le
serveur.** Là-bas il tourne dans le navigateur (Web Worker), et le déploiement n'a donc aucun
risque de ce côté. Ici, une soumission d'exercice lance un vrai processus PHP côté VPS. C'est la
raison d'être du troisième conteneur — voir la section « Le sandbox » plus bas, à lire avant
d'ouvrir le site au public.

---

## Prérequis sur le VPS

**Tout est déjà en place sur le VPS** — vérifié le 17/08/2026 lors de la mise en ligne de
`apprentissage-JS`. Rien à créer ; ce qui suit documente l'existant, et sert à revalider après
une réinstallation.

| Ressource | Valeur réelle | Vérification |
|---|---|---|
| Réseau Traefik | `proxy` | `docker network inspect proxy --format '{{range .Containers}}{{.Name}} {{end}}'` |
| Réseau MySQL | `mysql-shared` (**pas** `shared-db`) | `docker network ls` |
| Conteneur MySQL | `mysql-shared-mysql-1`, MySQL 8.0.46 | `docker exec mysql-shared-mysql-1 mysql --version` |
| Entrypoint TLS | `websecure` (443), avec redirection depuis `web` (80) | `docker inspect traefik-traefik-1` |
| Resolver ACME | `myresolver` (**pas** `letsencrypt`), challenge HTTP-01 | idem |
| DNS | `php.lorycarvajol.dev` → `51.75.194.109` | `dig +short php.lorycarvajol.dev` |

Deux de ces valeurs diffèrent des noms « canoniques » et sont la cause d'échec la plus probable
d'un premier déploiement : le réseau MySQL s'appelle `mysql-shared`, et le resolver ACME
`myresolver`. Les deux sont renseignés dans `.env.docker.example`, et les valeurs par défaut de
`docker-compose.yml` ont été alignées dessus.

L'enregistrement DNS **A** de `php.lorycarvajol.dev` doit être propagé **avant** le premier
démarrage, sinon la demande de certificat Let's Encrypt échoue et Traefik la met en quarantaine
quelques minutes.

---

## 1. Vérifier la base et l'utilisateur MySQL

Contrairement à `apprentissage-JS`, où tout était à créer, **la base `apprentissage_poo` et son
utilisateur dédié existent déjà** sur l'instance mutualisée. Il ne s'agit donc que de confirmer
leur état et de récupérer le mot de passe à reporter dans `.env.docker` :

```bash
docker exec -it <conteneur-mysql> mysql -uroot -p -e "SHOW DATABASES LIKE 'apprentissage_poo';"
docker exec -it <conteneur-mysql> mysql -uroot -p -e "SHOW GRANTS FOR 'apprentissage_poo'@'%';"
```

Les droits attendus sont `SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, INDEX, REFERENCES` sur
`apprentissage_poo.*` — et **pas** `DROP`. Si `ALTER` manque, l'ajouter : c'est lui qui permet à
`database/migrate_dedupe_badges.php` de poser la contrainte d'unicité sur `badges.name`.

Si l'un des deux manque (VPS réinstallé), ou si le mot de passe est perdu :

```bash
# Après avoir remplacé le mot de passe d'exemple dans le fichier
docker exec -i <conteneur-mysql> mysql -uroot -p < docker/mysql/init-apprentissage-poo.sql
```

> Le script est en `IF NOT EXISTS` : rejoué sur l'existant, il ne casse rien — mais il ne
> réinitialise pas non plus le mot de passe d'un utilisateur déjà créé. Pour cela, un
> `ALTER USER 'apprentissage_poo'@'%' IDENTIFIED BY '...'` explicite est nécessaire.

Le script ne crée que la base et l'utilisateur. Les tables et les badges sont posés
automatiquement à l'étape 3 par `database/migrate.php`.

---

## 2. Renseigner les secrets

```bash
cd ~/apps/apprentissage-POO-PHP       # les projets du VPS vivent dans ~/apps
cp .env.docker.example .env.docker
chmod 600 .env.docker
```

Puis remplis `.env.docker`. Les valeurs à ne pas bâcler :

| Variable | Remarque |
|---|---|
| `APP_DOMAIN` | `php.lorycarvajol.dev` — sert à la règle de routage Traefik |
| `TRAEFIK_CERTRESOLVER` | `myresolver` — le nom réel du resolver ACME de ce VPS |
| `DB_HOST` | `mysql-shared-mysql-1` — le conteneur MySQL sur le réseau `mysql-shared` |
| `DB_PASS` | celui de l'utilisateur **déjà existant**, récupéré à l'étape 1 |
| `JWT_SECRET` | **à générer**, jamais celui du dev ni celui du projet JS jumeau |
| `API_URL` / `FRONTEND_URL` | `https://php.lorycarvajol.dev` — utilisés dans les liens des e-mails |
| `MAIL_*` | un vrai relais SMTP : Mailtrap ne délivre rien aux vrais destinataires |

```bash
openssl rand -hex 32        # valeur pour JWT_SECRET
```

> `JWT_SECRET` doit être unique à cette instance. Réutiliser celui du projet JS jumeau
> permettrait à un token émis par l'un d'être accepté par l'autre. Le code refuse d'ailleurs de
> démarrer sur la valeur d'exemple (`JwtConfig::getSecret()` lève une `RuntimeException`).

`.env.docker` est ignoré par git. Seul `.env.docker.example`, sans valeurs, est versionné.

---

## 3. Déployer

```bash
docker compose --env-file .env.docker up -d --build
```

Le `--env-file` n'est pas optionnel : il alimente à la fois l'interpolation des `${VARIABLES}` du
`docker-compose.yml` et l'environnement injecté dans le conteneur backend.

Au démarrage, `docker/backend-entrypoint.sh` attend que MySQL réponde, puis joue
`database/migrate.php` — le schéma est donc appliqué **automatiquement**, sans commande manuelle.
Le script est idempotent : le relancer à chaque redémarrage est sans effet sur une base déjà à
jour.

> **`migrate.php` a été réparé pour cette mise en ligne, et c'est un point à ne pas perdre.** Son
> découpage de `schema.sql` écartait tout morceau commençant par `--` ; or chaque `CREATE TABLE`
> du fichier est précédé d'un bloc de commentaires sans point-virgule entre les deux. Mesuré sur
> ce dépôt : **18 instructions dans le fichier, 1 seule exécutée** (`USE apprentissage_poo`).
> Aucune table n'était créée, aucun badge inséré, et pas une erreur affichée — un premier
> déploiement se serait terminé sur une base vide avec un « ✓ Migration terminée avec succès ».
> Les commentaires sont désormais retirés *avant* le découpage, et les `USE` / `CREATE DATABASE`
> codés en dur dans les fichiers SQL sont ignorés au profit de `DB_NAME` (sans quoi une migration
> lancée sur une autre base écrivait silencieusement dans `apprentissage_poo`).

### 3 bis. Base déjà peuplée : les deux migrations de badges

Sur une base **neuve**, `schema.sql` suffit : `badges.name` y est `UNIQUE` et le seed est en
`INSERT IGNORE`. Rien à faire.

Sur une base **existante** (la base de développement locale, ou `apprentissage_poo` si elle a
déjà servi), `migrate.php` pose lui-même les contraintes d'unicité manquantes sur `badges.name` et
`modules.title` — un `CREATE TABLE` déjà joué ne le ferait jamais. S'il n'y parvient pas parce que
des doublons existent déjà, il **saute le seed concerné** plutôt que d'en rajouter, et affiche
quelle commande lancer. Ces deux corrections restent à appliquer une fois, **dans cet ordre** :

```bash
docker compose --env-file .env.docker exec backend php database/migrate_dedupe_badges.php
docker compose --env-file .env.docker exec backend php database/migrate_badges_module_order.php
```

- `migrate_dedupe_badges.php` supprime les doublons de badges accumulés par les redémarrages
  successifs, en préservant les titres réellement acquis (les `user_badges` sont repointés vers
  le badge survivant **avant** toute suppression), puis pose `UNIQUE KEY uq_badges_name`.
  Un `CREATE TABLE` déjà joué ne l'ajoutera jamais tout seul.
- `migrate_badges_module_order.php` fait basculer « Débutant » et « Survivant de PDO » de
  `module_id` (identifiant technique, fragile) vers `module_order` (rang affiché du module).

**Ce second script est aussi à rejouer après tout seed qui réorganise le curriculum**, et pas
seulement une fois pour toutes. « Survivant de PDO » ne désigne pas un rang mais un contenu — le
module MySQL — et ce module se déplace : `seed_module_procedural_A.php` décale les six modules
POO des rangs 1-6 vers 7-12 pour insérer le tronc commun procédural devant, et les seeds
procéduraux suivants décalent encore. Le script relit donc le rang réel depuis la base, par le
titre du module, au lieu de faire confiance à une valeur écrite dans `schema.sql`. Sans ce
rattrapage, le badge viserait « Pont vers la POO » et ne serait plus jamais décerné, sans que
rien ne le signale — exactement le bug que toute cette correction cherche à éliminer.

Les deux sont idempotents : les relancer ne fait rien de plus. En développement local, les mêmes
commandes sans Docker :

```bash
cd backend
/c/wamp64/bin/php/php8.2.26/php.exe database/migrate_dedupe_badges.php
/c/wamp64/bin/php/php8.2.26/php.exe database/migrate_badges_module_order.php
```

---

## 4. Vérifier

```bash
# Le backend a bien vu MySQL et appliqué le schéma
docker compose --env-file .env.docker logs backend | head -30
#   [entrypoint] MySQL est joignable.
#   [entrypoint] Application du schéma (database/migrate.php)...
#   ✓ Migration terminée avec succès !

# L'API répond à travers Traefik
curl https://php.lorycarvajol.dev/api/health
#   {"status":"ok","timestamp":"...","version":"1.0.0"}

# Le certificat est bien émis
curl -sI https://php.lorycarvajol.dev | head -1

# CORS : une origine non listée ne doit recevoir AUCUN en-tête Access-Control-*
curl -sI -H "Origin: http://localhost:5180" https://php.lorycarvajol.dev/api/health \
    | grep -i access-control
#   (aucune sortie attendue)

# Le sandbox est bien isolé — voir la section suivante pour le détail
docker compose --env-file .env.docker exec sandbox \
    php -r 'var_dump(@fsockopen("1.1.1.1", 53, $e, $s, 3));'
#   bool(false) attendu

# Le nombre de badges est celui attendu (26), sans doublon
docker compose --env-file .env.docker exec backend php -r '
  require "vendor/autoload.php";
  (Dotenv\Dotenv::createImmutable(__DIR__))->safeLoad();
  $pdo = App\Config\Database::getConnection();
  printf("%d badges, %d noms distincts\n",
    $pdo->query("SELECT COUNT(*) FROM badges")->fetchColumn(),
    $pdo->query("SELECT COUNT(DISTINCT name) FROM badges")->fetchColumn());'

# État des conteneurs
docker compose --env-file .env.docker ps
```

Puis, dans un navigateur :

1. Créer le premier compte, le passer en `admin` :
   `UPDATE users SET role = 'admin' WHERE email = 'ton@email.fr';`
2. Vérifier que l'e-mail de vérification arrive réellement (config `MAIL_*`).
3. Se déconnecter / reconnecter, laisser l'access token expirer (15 min) et confirmer que le
   rafraîchissement automatique fonctionne — c'est le test du cookie httpOnly derrière Traefik.
4. **Résoudre un exercice.** C'est le test de bout en bout de la chaîne
   `/api/exercices/{id}/submit` → conteneur `sandbox` → comparaison à la sortie attendue. Un
   `Le service d'exécution est momentanément indisponible` signale que le backend ne joint pas le
   sandbox (voir Dépannage).
5. Ouvrir la salle des trophées : le compteur doit afficher « n / 26 », sans titre en double.

---

## Le sandbox

**À lire avant d'ouvrir le site au public.** C'est le point de sécurité propre à ce projet, sans
équivalent côté `apprentissage-JS`.

Le code soumis par un apprenant est exécuté par un vrai processus PHP sur le VPS. La première
barrière est applicative et existait déjà : `CodeExecutionService` lance le code dans un
sous-processus avec `disable_functions` (exec, shell_exec, système de fichiers, réseau, `eval`,
`include`…), `open_basedir` restreint à un dossier temporaire jetable, `allow_url_fopen=0`,
`memory_limit=32M` et un timeout de 5 secondes appliqué par une boucle d'attente qui tue le
processus au-delà.

La seconde barrière est le conteneur, et elle suppose que la première soit un jour contournée.
Elle est déclarée dans `docker-compose.yml`, service `sandbox` :

| Mesure | Ce qu'elle empêche |
|---|---|
| réseau `sandbox` en `internal: true` | toute connexion sortante : ni Internet, ni MySQL, ni les autres projets du VPS. Le backend l'appelle ; lui ne peut appeler personne |
| aucun `env_file` | il n'y a ni `JWT_SECRET`, ni `DB_PASS`, ni `MAIL_PASSWORD` à lire dans son environnement |
| image sans `vendor/`, sans code applicatif, sans `pdo_mysql` | rien à exfiltrer, et aucun pilote pour parler à une base même si elle était joignable |
| `read_only: true` + `tmpfs /tmp` (16 Mo) | aucune persistance : le scratch vit en RAM et disparaît au redémarrage |
| `user: nobody`, `cap_drop: ALL`, `no-new-privileges` | pas de root, pas de capacité Linux, pas de remontée de privilèges par binaire setuid |
| `cpus: 0.5`, `mem_limit: 256m`, `pids_limit: 64` | une boucle infinie ou une bombe à fork reste bornée. `pids_limit` est la protection qui manque le plus souvent : un timeout de 5 s ne protège de rien face à un `fork` qui se duplique plus vite qu'on ne le tue |

### Vérifier l'isolement après déploiement

```bash
# 1. Aucune sortie réseau (attendu : bool(false) dans les trois cas)
docker compose --env-file .env.docker exec sandbox \
    php -r 'var_dump(@fsockopen("1.1.1.1", 53, $e, $s, 3));'
docker compose --env-file .env.docker exec sandbox \
    php -r 'var_dump(@fsockopen("mysql-shared-mysql-1", 3306, $e, $s, 3));'

# 2. Aucun secret dans l'environnement (attendu : aucune ligne)
docker compose --env-file .env.docker exec sandbox env | grep -E 'JWT|DB_|MAIL'

# 3. Utilisateur non-root (attendu : nobody)
docker compose --env-file .env.docker exec sandbox whoami

# 4. Racine en lecture seule (attendu : un échec d'écriture)
docker compose --env-file .env.docker exec sandbox sh -c 'touch /test' || echo "OK, lecture seule"

# 5. Quotas effectivement appliqués
docker inspect apprentissage-php-sandbox-1 \
    --format '{{.HostConfig.Memory}} {{.HostConfig.NanoCpus}} {{.HostConfig.PidsLimit}}'
#   268435456 500000000 64
```

### Revérifier `disable_functions` dans le sandbox, séparément

La liste des fonctions désactivées n'est **pas** dans un `php.ini` : elle est passée en ligne de
commande au sous-processus par `CodeExecutionService::runLocally()`. Elle ne s'applique donc ni
au runner du sandbox, ni au conteneur backend — uniquement au code de l'apprenant, ce qui est
l'intention. Pour la vérifier telle qu'elle s'applique réellement, il faut la lire depuis
l'intérieur d'une exécution :

```bash
# Exécute du code d'apprenant à travers le vrai chemin de production et affiche
# les fonctions désactivées vues par CE processus-là.
docker compose --env-file .env.docker exec backend php -r '
  require "vendor/autoload.php";
  $r = App\Services\CodeExecutionService::run("<?php echo ini_get(\"disable_functions\");");
  echo $r["output"], "\n";'
```

La sortie doit contenir `exec`, `shell_exec`, `system`, `proc_open`, `file_get_contents`,
`fopen`, `curl_exec`, `fsockopen`, `eval`, `include`, `require`… Trois contrôles complémentaires,
à passer avec le même mécanisme (ou depuis un exercice dans le navigateur) :

```php
<?php var_dump(function_exists('shell_exec'), @file_get_contents('/etc/passwd'), ini_get('open_basedir'));
```

Attendu : `false`, un échec de lecture, et un `open_basedir` pointant sur un dossier
`/tmp/poo_exec_*`.

> Si `disable_functions` évolue un jour, elle évolue pour les deux modes à la fois :
> `docker/sandbox.Dockerfile` copie `backend/src/Services/CodeExecutionService.php` telle quelle,
> il n'existe pas de seconde définition qui pourrait diverger en silence.

---

## Mise à jour et retour arrière

```bash
git pull
docker compose --env-file .env.docker up -d --build
```

**Un simple `git pull` ne suffit jamais.** Le code vit dans l'image, et `opcache` tourne avec
`validate_timestamps=0` (`docker/php/production.ini`) : PHP ne relit pas les fichiers. Toute mise
à jour passe obligatoirement par une reconstruction d'image et un redémarrage du conteneur.

Retour arrière : les images sont taguées `latest`, donc écrasées à chaque build. Pour pouvoir
revenir en arrière, tague explicitement avant de déployer :

```bash
docker tag apprentissage-php-backend:latest apprentissage-php-backend:$(date +%Y%m%d)
docker tag apprentissage-php-web:latest     apprentissage-php-web:$(date +%Y%m%d)
docker tag apprentissage-php-sandbox:latest apprentissage-php-sandbox:$(date +%Y%m%d)
```

---

## HSTS

Les labels HSTS sont **volontairement absents** du premier déploiement (`docker-compose.yml`,
service `web`), comme cela avait été fait pour `apprentissage-JS` : un `max-age` d'un an est très
difficile à révoquer côté navigateurs si le certificat pose problème.

Une fois le certificat Let's Encrypt confirmé fonctionnel (étape 4), ajouter
`apprentissage-php-hsts@docker` à la ligne `middlewares` du routeur et décommenter les quatre
labels `stsSeconds` / `stsIncludeSubdomains` / `stsPreload` / `forceSTSHeader` qui les suivent,
puis :

```bash
docker compose --env-file .env.docker up -d --force-recreate web
curl -sI https://php.lorycarvajol.dev | grep -i strict-transport-security
```

---

## La CSP

Une `Content-Security-Policy` est active (`docker/nginx/security-headers.conf`). Son rôle ici
n'est pas celui qu'elle joue dans `apprentissage-JS` : le code de l'apprenant ne s'exécutant pas
dans le navigateur, elle ne sert pas de seconde barrière au bac à sable. Elle protège du XSS
classique, ce qui reste utile puisque le contenu des théories est du HTML rédigé dans `/admin`
puis injecté dans la page.

**Elle n'est pas en `'self'` strict, et c'est un compromis assumé.** Deux origines tierces sont
autorisées parce que le frontend en dépend réellement aujourd'hui :

| Origine | Pourquoi | Sans l'exception |
|---|---|---|
| `cdn.jsdelivr.net` | `@monaco-editor/react` charge l'éditeur depuis ce CDN à l'exécution (aucun `loader.config()` local) | éditeur vide dans les exercices et dans `/admin` |
| `fonts.googleapis.com` / `fonts.gstatic.com` | les quatre familles déclarées dans `frontend/index.html` | typographie de repli |

Ce que ces exceptions coûtent : un script tiers avec les pleins droits sur la page — dont l'accès
à l'access token gardé en mémoire —, un éditeur en panne si le CDN tombe, et l'IP de chaque
visiteur transmise à deux tiers, à savoir puisque le site publie une politique de confidentialité.

`apprentissage-JS` a supprimé ces deux dépendances : Monaco y est empaqueté
(`utils/monacoSetup.js`, chargé à la demande pour que la page de connexion n'en paie pas les
~4 Mo) et les polices servies par `@fontsource`. **Reprendre ces deux correctifs ici est le
chantier qui reste** ; il permettrait de repasser la CSP en `'self'` strict et de supprimer les
trois exceptions ci-dessus. Il n'est pas bloquant pour la mise en ligne, mais il ne devrait pas
traîner.

---

## Dépannage

| Symptôme | Cause probable |
|---|---|
| `502 Bad Gateway` sur `/api` | conteneur `backend` arrêté — `docker compose logs backend` |
| `MySQL injoignable après 60s` | `DB_HOST` incorrect, ou `DB_NETWORK` ≠ `mysql-shared` |
| `404 page not found` de Traefik | `APP_DOMAIN` ≠ DNS, ou service absent du réseau `proxy` |
| Erreur de connexion à la base alors que MySQL tourne | `clear_env`/`variables_order` : `docker compose exec backend php -r 'var_dump($_ENV["DB_HOST"]);'` |
| `Access denied for user` à la migration | droits manquants — rejouer l'étape 1 |
| Certificat non émis | `TRAEFIK_CERTRESOLVER` ≠ `myresolver`, ou DNS non propagé au premier démarrage ; corriger puis `docker compose up -d --force-recreate web` |
| `Le service d'exécution est momentanément indisponible` à la soumission | conteneur `sandbox` arrêté, ou `backend` absent du réseau `sandbox` — `docker compose logs sandbox`, puis `docker compose exec backend php -r 'var_dump(@fsockopen("sandbox", 8080, $e, $s, 3));'` |
| Soumissions qui expirent systématiquement | `pids_limit` ou `mem_limit` du sandbox trop bas pour le code d'un exercice légitime — les relever d'un cran, pas les supprimer |
| `⚠ Seed ignoré : contrainte d'unicité absente` dans les logs du backend | des doublons empêchent la pose de la contrainte — jouer `migrate_dedupe_badges.php`, puis redémarrer le conteneur |
| Salle des trophées affichant un total anormal (≠ 26) ou des titres en double | `migrate_dedupe_badges.php` jamais joué sur cette base — voir § 3 bis |
| Éditeur de code vide, page blanche dans `/admin` | Monaco non chargé depuis `cdn.jsdelivr.net` — regarder l'onglet Réseau et les violations CSP en console |
