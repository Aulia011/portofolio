#!/usr/bin/env bash
# Deploy manual ke Railway (Linux / macOS / Git Bash)
# Prasyarat: npm install -g @railway/cli
#
# export RAILWAY_TOKEN="..."
# export RAILWAY_SERVICE_ID="..."
# ./scripts/deploy-railway.sh
# ./scripts/deploy-railway.sh --skip-tests

set -euo pipefail

SKIP_TESTS=false
if [ "${1:-}" = "--skip-tests" ]; then
    SKIP_TESTS=true
fi

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT"

if ! command -v railway >/dev/null 2>&1; then
    echo "Install CLI: npm install -g @railway/cli"
    exit 1
fi

if [ -z "${RAILWAY_TOKEN:-}" ]; then
    echo "Set RAILWAY_TOKEN (Project Token dari Railway)"
    exit 1
fi

if [ -z "${RAILWAY_SERVICE_ID:-}" ]; then
    echo "Set RAILWAY_SERVICE_ID"
    exit 1
fi

if [ "$SKIP_TESTS" = false ]; then
    echo "==> Menjalankan test..."
    if [ -f "vendor/bin/pest" ]; then
        php vendor/bin/pest --compact
    else
        echo ""
        echo "Pest belum terpasang. Jalankan: composer install"
        echo "Atau: ./scripts/deploy-railway.sh --skip-tests"
        echo ""
        exit 1
    fi
else
    echo "==> Test dilewati (--skip-tests)"
fi

echo "==> Deploy ke Railway..."
railway up --service="${RAILWAY_SERVICE_ID}" --detach

echo "==> Selesai. Cek Railway Dashboard."
