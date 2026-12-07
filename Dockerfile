# Déploiement de démonstration WordPress pour Render Free.
# Le code du plugin est copié sans modification dans wp-content/plugins.

FROM wordpress:6.8.3-php8.3-apache

RUN apt-get update \
    && DEBIAN_FRONTEND=noninteractive apt-get install -y --no-install-recommends \
       mariadb-server curl ca-certificates \
    && rm -rf /var/lib/apt/lists/* \
    && mkdir -p /run/mysqld \
    && chown -R mysql:mysql /run/mysqld /var/lib/mysql

# WP-CLI sert uniquement à initialiser WordPress et activer le plugin au démarrage.
RUN curl -fsSL https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar \
      -o /usr/local/bin/wp \
    && chmod +x /usr/local/bin/wp

# Installation du plugin tel qu'il existe dans ce dépôt.
RUN mkdir -p /usr/src/wordpress/wp-content/plugins/fktlm-litorjia
COPY fktlm-litorjia.php /usr/src/wordpress/wp-content/plugins/fktlm-litorjia/
COPY readme.txt /usr/src/wordpress/wp-content/plugins/fktlm-litorjia/
COPY includes/ /usr/src/wordpress/wp-content/plugins/fktlm-litorjia/includes/
COPY assets/ /usr/src/wordpress/wp-content/plugins/fktlm-litorjia/assets/

COPY render-start.sh /usr/local/bin/render-start.sh
RUN chmod +x /usr/local/bin/render-start.sh

ENV WORDPRESS_DB_HOST=127.0.0.1 \
    WORDPRESS_DB_NAME=fktlm_demo \
    WORDPRESS_DB_USER=fktlm_demo \
    WORDPRESS_DB_PASSWORD=fktlm_demo_internal_only

EXPOSE 10000

CMD ["/usr/local/bin/render-start.sh"]
