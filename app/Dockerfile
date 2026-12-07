# Image du site Kactus : WordPress officiel + affichage de la version.
# Construction, depuis la racine du dépôt :
#   docker build --build-arg VERSION=mw-1 -t absyt/kactus-wordpress:mw-1 app/

# Image de base à version fixe. Le 07/12/2026, « latest » pointait sur cette même image.
FROM wordpress:7.1.5-php8.3-apache

# Version de NOTRE image, donnée à la construction. Sans elle, on arrête tout.
ARG VERSION
RUN test -n "$VERSION" || { echo "Il manque --build-arg VERSION=..."; exit 1; }

# La version voyage avec l'image : variable d'environnement et étiquettes.
ENV KACTUS_VERSION=$VERSION
LABEL org.opencontainers.image.title="kactus-wordpress" \
      org.opencontainers.image.version="$VERSION" \
      org.opencontainers.image.source="https://github.com/thekingofpayne/kactus-iac"

# Extension « must-use » : WordPress la charge toujours, impossible de la désactiver
# depuis l'administration. Le script de démarrage de l'image officielle recopie
# /usr/src/wordpress dans /var/www/html quand WordPress n'y est pas encore.
COPY kactus-version.php /usr/src/wordpress/wp-content/mu-plugins/kactus-version.php
