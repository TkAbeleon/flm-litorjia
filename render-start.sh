#!/usr/bin/env bash
set -Eeuo pipefail

# Render fournit PORT=10000 par défaut.
PORT="${PORT:-10000}"
WORDPRESS_DB_NAME="${WORDPRESS_DB_NAME:-fktlm_demo}"
WORDPRESS_DB_USER="${WORDPRESS_DB_USER:-fktlm_demo}"
WORDPRESS_DB_PASSWORD="${WORDPRESS_DB_PASSWORD:-fktlm_demo_internal_only}"

export PORT WORDPRESS_DB_NAME WORDPRESS_DB_USER WORDPRESS_DB_PASSWORD
export WORDPRESS_DB_HOST="${WORDPRESS_DB_HOST:-127.0.0.1}"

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
    --max-connections=20 \
    --performance-schema=OFF &
DB_PID=$!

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
CREATE DATABASE IF NOT EXISTS \`${WORDPRESS_DB_NAME}\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '${WORDPRESS_DB_USER}'@'127.0.0.1' IDENTIFIED BY '${WORDPRESS_DB_PASSWORD}';
ALTER USER '${WORDPRESS_DB_USER}'@'127.0.0.1' IDENTIFIED BY '${WORDPRESS_DB_PASSWORD}';
GRANT ALL PRIVILEGES ON \`${WORDPRESS_DB_NAME}\`.* TO '${WORDPRESS_DB_USER}'@'127.0.0.1';
FLUSH PRIVILEGES;
SQL

# Render termine TLS en amont du conteneur : WordPress doit reconnaître HTTPS.
export WORDPRESS_CONFIG_EXTRA='if (isset($_SERVER["HTTP_X_FORWARDED_PROTO"]) && $_SERVER["HTTP_X_FORWARDED_PROTO"] === "https") { $_SERVER["HTTPS"] = "on"; }'

echo "[startup] Préparation de WordPress et activation du plugin..."

# L'entrypoint officiel copie WordPress dans /var/www/html et génère wp-config.php.
# Le script lancé ensuite installe WordPress une seule fois pour le conteneur,
# active le plugin et place son shortcode sur la page d'accueil.
exec /usr/local/bin/docker-entrypoint.sh bash -ec '
    cd /var/www/html

    SITE_URL="${RENDER_EXTERNAL_URL:-http://localhost:${PORT:-10000}}"
    ADMIN_USER="${WP_ADMIN_USER:-demo-admin}"
    ADMIN_PASSWORD="${WP_ADMIN_PASSWORD:-change-this-demo-password}"
    ADMIN_EMAIL="${WP_ADMIN_EMAIL:-demo@example.com}"

    if ! wp core is-installed --allow-root >/dev/null 2>&1; then
        echo "[wordpress] Première installation..."
        wp core install \
            --url="$SITE_URL" \
            --title="FKTLM Litorjia — Démonstration" \
            --admin_user="$ADMIN_USER" \
            --admin_password="$ADMIN_PASSWORD" \
            --admin_email="$ADMIN_EMAIL" \
            --skip-email \
            --allow-root
    fi

    wp plugin activate fktlm-litorjia --allow-root

    PAGE_ID="$(wp post list --post_type=page --name=litorjia --field=ID --allow-root | head -n 1)"
    if [ -z "$PAGE_ID" ]; then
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
    wp option update page_on_front "$PAGE_ID" --allow-root

    echo "[wordpress] Démo prête sur $SITE_URL"
    exec apache2-foreground
'
