#!/bin/sh
set -e

# Dibuat saat container menyala karena environment variable baru tersedia di sini.
php artisan config:cache

if [ "${AUTO_MIGRATE:-false}" = "true" ]; then
    php artisan app:prepare-database
fi

exec frankenphp run --config /etc/caddy/Caddyfile
