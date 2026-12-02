#!/bin/sh
set -eu

APP_URL="${APP_URL:-${RENDER_EXTERNAL_URL:-http://localhost}}"
export APP_URL

# Render generates a raw base64 256-bit secret. Laravel expects its prefix.
if [ -n "${APP_KEY:-}" ] && [ "${APP_KEY#base64:}" = "$APP_KEY" ] && [ "${#APP_KEY}" -eq 44 ]; then
    APP_KEY="base64:$APP_KEY"
    export APP_KEY
fi

php artisan migrate --force --seed
php artisan optimize

exec /usr/bin/supervisord -c /etc/supervisord.conf
