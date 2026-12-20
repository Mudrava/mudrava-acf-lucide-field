#!/usr/bin/env bash
# Create or repair the isolated Docker WordPress test site.
set -euo pipefail

TESTS_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
REPO="$(cd "$TESTS_DIR/.." && pwd)"
COMPOSE_FILE="$TESTS_DIR/docker-compose.stand.yml"
STAND_DIR="${STAND_DIR:-$TESTS_DIR/.stand}"
WP_SITE_DIR="${WP_SITE_DIR:-$STAND_DIR/wp}"
REPO_DIR="${REPO_DIR:-$REPO}"
WP_VERSION="${WP_VERSION:-6.8}"
WP_PORT="${WP_PORT:-8888}"
DB_PORT="${DB_PORT:-13307}"
DB_NAME="${DB_NAME:-wp}"
DB_USER="${DB_USER:-wp}"
DB_PASS="${DB_PASS:-wp}"
DB_ROOT_PASS="${DB_ROOT_PASS:-root}"
ADMIN_USER="${ADMIN_USER:-admin}"
ADMIN_PASS="${ADMIN_PASS:-adminpass123}"
SITE_URL="http://127.0.0.1:$WP_PORT"

export WP_SITE_DIR REPO_DIR WP_PORT DB_PORT DB_NAME DB_USER DB_PASS DB_ROOT_PASS
export COMPOSE_PROJECT_NAME="${COMPOSE_PROJECT_NAME:-mudrava-acf-lucide-field-stand}"
COMPOSE=(docker compose -f "$COMPOSE_FILE")

mkdir -p "$WP_SITE_DIR/wp-content/mu-plugins"

wp_cli() {
    "${COMPOSE[@]}" run --rm --no-deps cli "$@"
}

"${COMPOSE[@]}" up -d --wait db wp

current_version="$(wp_cli core version --path=/var/www/html 2>/dev/null || true)"

if [[ ! -f "$WP_SITE_DIR/wp-settings.php" || "$current_version" != "$WP_VERSION" ]]; then
    wp_cli core download --version="$WP_VERSION" --force --path=/var/www/html
fi

if [[ ! -f "$WP_SITE_DIR/wp-config.php" ]]; then
    wp_cli config create \
        --dbname="$DB_NAME" \
        --dbuser="$DB_USER" \
        --dbpass="$DB_PASS" \
        --dbhost=db:3306 \
        --dbprefix=wp_ \
        --path=/var/www/html
fi

if ! wp_cli core is-installed --path=/var/www/html >/dev/null 2>&1; then
    wp_cli core install \
        --url="$SITE_URL" \
        --title="Mudrava Docker E2E" \
        --admin_user="$ADMIN_USER" \
        --admin_password="$ADMIN_PASS" \
        --admin_email=admin@example.com \
        --skip-email \
        --path=/var/www/html
fi

wp_cli core update-db --path=/var/www/html

wp_cli config set WP_DEBUG true --raw --path=/var/www/html
wp_cli config set WP_DEBUG_LOG true --raw --path=/var/www/html
wp_cli config set WP_DEBUG_DISPLAY false --raw --path=/var/www/html
wp_cli config set AUTOMATIC_UPDATER_DISABLED true --raw --path=/var/www/html
wp_cli option update permalink_structure '/%postname%/' --path=/var/www/html
wp_cli rewrite structure '/%postname%/' --path=/var/www/html

if ! wp_cli plugin is-installed advanced-custom-fields --path=/var/www/html >/dev/null 2>&1; then
    wp_cli plugin install advanced-custom-fields --activate --path=/var/www/html
elif ! wp_cli plugin is-active advanced-custom-fields --path=/var/www/html >/dev/null 2>&1; then
    wp_cli plugin activate advanced-custom-fields --path=/var/www/html
fi

if ! wp_cli plugin is-installed mudrava-acf-lucide-field --path=/var/www/html >/dev/null 2>&1; then
    echo "The plugin mount is not visible to WP-CLI" >&2
    exit 1
fi

if ! wp_cli plugin is-active mudrava-acf-lucide-field --path=/var/www/html >/dev/null 2>&1; then
    wp_cli plugin activate mudrava-acf-lucide-field --path=/var/www/html
fi

# The CLI runs as root in this disposable stand. Let Apache write uploads and
# debug logs without changing permissions on the repository itself.
chmod -R a+rwX "$WP_SITE_DIR"

ready=0
for _ in $(seq 1 60); do
    if curl -fsS "$SITE_URL/" >/dev/null 2>&1; then
        ready=1
        break
    fi
    sleep 1
done

if [[ "$ready" -ne 1 ]]; then
    echo "Docker WordPress did not become ready at $SITE_URL" >&2
    "${COMPOSE[@]}" logs --tail=100 wp >&2 || true
    exit 1
fi

cat <<EOF
Docker stand ready at $SITE_URL
Admin user: $ADMIN_USER
Admin password: $ADMIN_PASS
WP site path: $WP_SITE_DIR

Run the complete suite with one worker:
WP_BASE_URL=$SITE_URL \\
WP_SITE_PATH=$WP_SITE_DIR \\
WP_BIN=$REPO/tests/stand/wp-cli.sh \\
WP_ADMIN_USER=$ADMIN_USER \\
WP_ADMIN_PASS=$ADMIN_PASS \\
npx playwright test
EOF
