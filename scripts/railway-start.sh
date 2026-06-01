#!/usr/bin/env bash
# Skrip start production di Railway (dipanggil dari railway.toml)
set -euo pipefail

if [ -z "${APP_KEY:-}" ]; then
    echo "ERROR: Set variabel APP_KEY di Railway → Variables"
    exit 1
fi

# Port wajib disediakan Railway
export PORT="${PORT:-8000}"

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec php artisan serve --host=0.0.0.0 --port="${PORT}"
