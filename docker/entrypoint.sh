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

# Ensure a valid 32-byte Laravel APP_KEY exists without committing secrets to Git
if [ -z "${APP_KEY}" ] || [[ "${APP_KEY}" != base64:* ]]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
fi

# Prepare SQLite database file when using SQLite connection
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    SQLITE_PATH="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    mkdir -p "$(dirname "${SQLITE_PATH}")"
    touch "${SQLITE_PATH}"
fi

# Set proper ownership so Apache (www-data) can write sessions, cache, logs, and SQLite
chown -R www-data:www-data storage bootstrap/cache database
chmod -R 775 storage bootstrap/cache database

# Run migrations and seed demo data automatically when users table is empty
php artisan migrate --force
USER_COUNT="$(php -r 'require "vendor/autoload.php"; $app = require "bootstrap/app.php"; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo \App\Models\User::count();' 2>/dev/null || echo 0)"
if [ "${USER_COUNT}" = "0" ]; then
    php artisan db:seed --force
fi

# Re-apply ownership after artisan commands (in case SQLite journal files were created by root)
chown -R www-data:www-data storage bootstrap/cache database

# Cache routes and Blade views for fast response
php artisan config:clear
php artisan route:cache
php artisan view:cache

exec apache2-foreground
