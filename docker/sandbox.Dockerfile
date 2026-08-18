# Conteneur d'exécution du code des apprenants.
#
# C'est LA différence de risque avec le projet jumeau apprentissage-JS : là-bas
# le code de l'apprenant tourne dans le navigateur (Web Worker), ici il tourne
# sur le serveur. Un échappement du bac à sable PHP (open_basedir,
# disable_functions) donnerait donc la main sur un processus du VPS — sauf si ce
# processus vit dans un conteneur qui ne contient rien et ne peut joindre
# personne. C'est le rôle de cette image.
#
# Ce qui n'est PAS dans cette image, volontairement :
#   - le code de l'application (contrôleurs, modèles, services) ;
#   - les dépendances Composer (`vendor/`) ;
#   - la moindre configuration de base de données ou de JWT.
# Seule la classe qui exécute le code est copiée, avec son runner HTTP. Le reste
# de l'isolement (réseau `internal`, quotas, utilisateur non-root, système de
# fichiers en lecture seule) est déclaré dans docker-compose.yml — les deux
# fichiers se lisent ensemble.

FROM php:8.2-cli-alpine

# Aucune extension n'est installée : le code des apprenants n'a besoin que du
# cœur du langage. Pas de pdo_mysql en particulier — même si un échappement
# survenait, il n'y aurait aucun pilote pour parler à une base.

WORKDIR /opt/sandbox

# La classe d'exécution est copiée depuis le backend : une seule définition du
# durcissement PHP pour les deux modes (local en développement, conteneur en
# production). Si `disable_functions` change dans le backend, le sandbox suit
# à la reconstruction de l'image — il ne peut pas diverger silencieusement.
COPY backend/src/Services/CodeExecutionService.php /opt/sandbox/CodeExecutionService.php
COPY docker/sandbox/runner.php /opt/sandbox/runner.php
COPY docker/sandbox/sandbox.ini /usr/local/etc/php/conf.d/zz-sandbox.ini

# Le processus tourne en `nobody`. Le compose refait la même déclaration
# (`user:`) : la redondance est voulue, l'image doit rester sûre même lancée
# hors de ce compose.
USER nobody

EXPOSE 8080

# Vérifie que le serveur HTTP accepte les connexions. `php -r` plutôt que wget :
# une dépendance de moins dans une image dont tout l'intérêt est d'être vide.
HEALTHCHECK --interval=30s --timeout=5s --start-period=10s --retries=3 \
    CMD php -r 'exit(@fsockopen("127.0.0.1", 8080, $e, $s, 3) ? 0 : 1);'

# Serveur HTTP intégré en mode routeur : runner.php répond à toutes les URL.
# Il ne sert aucun fichier statique et n'est pas exposé hors du réseau Docker
# interne — c'est un endpoint privé entre deux conteneurs, pas un serveur web.
CMD ["php", "-S", "0.0.0.0:8080", "/opt/sandbox/runner.php"]
