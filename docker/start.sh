#!/bin/sh
set -eu

# Use Render's public URL for Laravel-generated absolute links.
APP_URL="${RENDER_EXTERNAL_URL:-${APP_URL:-http://localhost}}"
ASSET_URL="${RENDER_EXTERNAL_URL:-${ASSET_URL:-$APP_URL}}"
export APP_URL ASSET_URL

# Render generates a raw base64 256-bit secret. Laravel expects its prefix.
if [ -n "${APP_KEY:-}" ] && [ "${APP_KEY#base64:}" = "$APP_KEY" ] && [ "${#APP_KEY}" -eq 44 ]; then
    APP_KEY="base64:$APP_KEY"
    export APP_KEY
fi

php artisan migrate --force --seed
php artisan optimize

exec /usr/bin/supervisord -c /etc/supervisord.conf
