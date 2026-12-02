#!/bin/sh
set -eu

APP_URL="${APP_URL:-${RENDER_EXTERNAL_URL:-http://localhost}}"
export APP_URL

php artisan migrate --force --seed
php artisan optimize

exec /usr/bin/supervisord -c /etc/supervisord.conf
