#!/usr/bin/env bash
set -e

cd /var/www/html

# Configure Apache to listen on Render's dynamic $PORT (default 10000)
PORT="${PORT:-10000}"
sed -ri "s/Listen [0-9]+/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure Laravel writable directories exist
mkdir -p storage/framework/sessions \
         storage/framework/views \
         storage/framework/cache/data \
         storage/logs \
         bootstrap/cache \
         database

# Resolve zero-config production defaults (works on Render Free Web Service with 0 manual env vars)
APP_NAME="${APP_NAME:-PS Rental Hub}"
APP_ENV="${APP_ENV:-production}"
APP_DEBUG="${APP_DEBUG:-false}"
APP_LOCALE="${APP_LOCALE:-id}"
APP_FALLBACK_LOCALE="${APP_FALLBACK_LOCALE:-id}"
LOG_CHANNEL="${LOG_CHANNEL:-stderr}"
DB_CONNECTION="${DB_CONNECTION:-sqlite}"
DB_DATABASE="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
SESSION_DRIVER="${SESSION_DRIVER:-file}"
CACHE_STORE="${CACHE_STORE:-file}"
QUEUE_CONNECTION="${QUEUE_CONNECTION:-sync}"

if [ -z "${APP_KEY}" ] || [[ "${APP_KEY}" != base64:* ]]; then
    APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
fi

PUBLIC_URL="${RENDER_EXTERNAL_URL:-${APP_URL:-}}"
if [ -z "${PUBLIC_URL}" ] && [ -n "${RAILWAY_PUBLIC_DOMAIN}" ]; then
    PUBLIC_URL="https://${RAILWAY_PUBLIC_DOMAIN}"
fi
PUBLIC_URL="${PUBLIC_URL:-http://localhost}"

# Write runtime .env so Apache mod_php and artisan CLI share the exact same config and APP_KEY
cat > /var/www/html/.env <<EOF
APP_NAME="${APP_NAME}"
APP_ENV=${APP_ENV}
APP_KEY=${APP_KEY}
APP_DEBUG=${APP_DEBUG}
APP_URL=${PUBLIC_URL}
APP_LOCALE=${APP_LOCALE}
APP_FALLBACK_LOCALE=${APP_FALLBACK_LOCALE}
LOG_CHANNEL=${LOG_CHANNEL}
DB_CONNECTION=${DB_CONNECTION}
DB_DATABASE=${DB_DATABASE}
SESSION_DRIVER=${SESSION_DRIVER}
SESSION_LIFETIME=120
CACHE_STORE=${CACHE_STORE}
QUEUE_CONNECTION=${QUEUE_CONNECTION}
EOF

# Append optional external DB credentials if provided
if [ -n "${DB_HOST}" ]; then
    cat >> /var/www/html/.env <<EOF
DB_HOST=${DB_HOST}
DB_PORT=${DB_PORT:-3306}
DB_USERNAME=${DB_USERNAME:-root}
DB_PASSWORD=${DB_PASSWORD:-}
EOF
fi

# Prepare SQLite database file when using SQLite connection
if [ "${DB_CONNECTION}" = "sqlite" ]; then
    mkdir -p "$(dirname "${DB_DATABASE}")"
    touch "${DB_DATABASE}"
fi

# Set proper ownership so Apache (www-data) can write sessions, cache, logs, and SQLite
chown -R www-data:www-data storage bootstrap/cache database .env
chmod -R 775 storage bootstrap/cache database

# Run migrations and seed demo data automatically when users table is empty
php artisan config:clear
php artisan migrate --force
USER_COUNT="$(php -r 'require "vendor/autoload.php"; $app = require "bootstrap/app.php"; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo \App\Models\User::count();' 2>/dev/null || echo 0)"
if [ "${USER_COUNT}" = "0" ]; then
    php artisan db:seed --force
fi

# Re-apply ownership after artisan commands (in case SQLite files were touched by root)
chown -R www-data:www-data storage bootstrap/cache database

# Cache config, routes, and Blade views for fast production response
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
