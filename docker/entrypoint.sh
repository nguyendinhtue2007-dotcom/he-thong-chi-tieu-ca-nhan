#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"

# Update Apache to listen on Render's dynamic PORT
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Cache config, routes, and views for fast production responses
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run database migrations automatically on startup
php artisan migrate --force

# Optionally seed the demo account once when SEED_DEMO=true and demo user does not exist yet
if [ "${SEED_DEMO:-false}" = "true" ]; then
    php artisan tinker --execute='if (!App\Models\User::where("email", "demo@chitieu.vn")->exists()) { (new Database\Seeders\DatabaseSeeder())->run(); }'
fi

exec apache2-foreground
