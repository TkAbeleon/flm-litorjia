#!/usr/bin/env bash
set -Eeuo pipefail

# Render fournit PORT=10000 par défaut.
PORT="${PORT:-10000}"
WORDPRESS_DB_NAME="${WORDPRESS_DB_NAME:-fktlm_demo}"
WORDPRESS_DB_USER="${WORDPRESS_DB_USER:-fktlm_demo}"
WORDPRESS_DB_PASSWORD="${WORDPRESS_DB_PASSWORD:-local-demo-only}"
WORDPRESS_DB_HOST="${WORDPRESS_DB_HOST:-127.0.0.1}"

export PORT WORDPRESS_DB_NAME WORDPRESS_DB_USER WORDPRESS_DB_PASSWORD WORDPRESS_DB_HOST

echo "[startup] Configuration d'Apache sur le port ${PORT}..."
sed -ri "s/^Listen [0-9]+$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:([0-9]+)>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

echo "[startup] Initialisation de MariaDB..."
mkdir -p /run/mysqld /var/lib/mysql
chown -R mysql:mysql /run/mysqld /var/lib/mysql

if [ ! -d /var/lib/mysql/mysql ]; then
    mariadb-install-db --user=mysql --datadir=/var/lib/mysql --skip-test-db
fi

mariadbd \
    --user=mysql \
    --datadir=/var/lib/mysql \
    --bind-address=127.0.0.1 \
    --port=3306 \
    --socket=/run/mysqld/mysqld.sock \
    --pid-file=/run/mysqld/mysqld.pid \
    --innodb-buffer-pool-size=48M \
    --max-connections=10 \
    --performance-schema=OFF &

db_ready=false
for attempt in $(seq 1 60); do
    if mariadb-admin --protocol=socket --socket=/run/mysqld/mysqld.sock ping --silent >/dev/null 2>&1; then
        db_ready=true
        break
    fi
    sleep 1
done

if [ "${db_ready}" != "true" ]; then
    echo "[startup] ERREUR: MariaDB n'a pas démarré."
    exit 1
fi

mariadb --protocol=socket --socket=/run/mysqld/mysqld.sock -uroot <<SQL
CREATE DATABASE IF NOT EXISTS ${WORDPRESS_DB_NAME} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '${WORDPRESS_DB_USER}'@'127.0.0.1' IDENTIFIED BY '${WORDPRESS_DB_PASSWORD}';
ALTER USER '${WORDPRESS_DB_USER}'@'127.0.0.1' IDENTIFIED BY '${WORDPRESS_DB_PASSWORD}';
GRANT ALL PRIVILEGES ON ${WORDPRESS_DB_NAME}.* TO '${WORDPRESS_DB_USER}'@'127.0.0.1';
FLUSH PRIVILEGES;
SQL

echo "[startup] Préparation des fichiers WordPress..."
mkdir -p /var/www/html
if [ ! -f /var/www/html/wp-includes/version.php ]; then
    cp -a /usr/src/wordpress/. /var/www/html/
fi
chown -R www-data:www-data /var/www/html
cd /var/www/html

if [ ! -f wp-config.php ]; then
    echo "[wordpress] Création de wp-config.php..."
    wp config create \
        --dbname="${WORDPRESS_DB_NAME}" \
        --dbuser="${WORDPRESS_DB_USER}" \
        --dbpass="${WORDPRESS_DB_PASSWORD}" \
        --dbhost="${WORDPRESS_DB_HOST}" \
        --allow-root \
        --skip-check \
        --extra-php <<'PHP'
if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strpos($_SERVER['HTTP_X_FORWARDED_PROTO'], 'https') !== false) {
    $_SERVER['HTTPS'] = 'on';
}
PHP
fi

SITE_URL="${RENDER_EXTERNAL_URL:-http://localhost:${PORT}}"
ADMIN_USER="${WP_ADMIN_USER:-demo-admin}"
ADMIN_PASSWORD="${WP_ADMIN_PASSWORD:-change-this-demo-password}"
ADMIN_EMAIL="${WP_ADMIN_EMAIL:-demo@example.com}"

if ! wp core is-installed --allow-root >/dev/null 2>&1; then
    echo "[wordpress] Première installation..."
    wp core install \
        --url="${SITE_URL}" \
        --title="FKTLM Litorjia — Démonstration" \
        --admin_user="${ADMIN_USER}" \
        --admin_password="${ADMIN_PASSWORD}" \
        --admin_email="${ADMIN_EMAIL}" \
        --skip-email \
        --allow-root
fi

echo "[wordpress] Activation du plugin..."
wp plugin activate fktlm-litorjia --allow-root

PAGE_ID="$(wp post list --post_type=page --name=litorjia --field=ID --allow-root | head -n 1)"
if [ -z "${PAGE_ID}" ]; then
    PAGE_ID="$(wp post create \
        --post_type=page \
        --post_status=publish \
        --post_title="Litorjia FLM" \
        --post_name=litorjia \
        --post_content="[fktlm_litorjia]" \
        --porcelain \
        --allow-root)"
fi

wp option update show_on_front page --allow-root
wp option update page_on_front "${PAGE_ID}" --allow-root

echo "[wordpress] Démo prête sur ${SITE_URL}"
exec apache2-foreground
