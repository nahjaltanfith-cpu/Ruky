#!/usr/bin/env bash
# Runs on the Hostinger server after every deploy (called by GitHub Actions).
set -euo pipefail

APP_DIR="$HOME/ruky-app"
PUBLIC_DIR="$HOME/domains/${DEPLOY_DOMAIN:?}/public_html"

cd "$APP_DIR"

if [ ! -f .env ]; then
    echo "::error::$APP_DIR/.env is missing on the server" >&2
    exit 1
fi

php artisan migrate --force
php artisan db:seed --class='Database\Seeders\RolesAndPermissionsSeeder' --force
php artisan db:seed --class='Database\Seeders\SettingsSeeder' --force
# Creates missing site sections only; content edited in the CMS is kept.
php artisan db:seed --class='Database\Seeders\SiteSectionsSeeder' --force

# API only (no Blade views): cache config, routes and events.
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan event:cache

# Public uploads: public_html/storage -> ~/ruky-app/storage/app/public
ln -sfn "$APP_DIR/storage/app/public" "$PUBLIC_DIR/storage"

echo "Deployed $(cat "$APP_DIR/REVISION" 2>/dev/null || echo unknown)"
