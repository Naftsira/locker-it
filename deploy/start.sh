#!/bin/sh
set -e

mkdir -p storage/app/private storage/app/public storage/framework/cache \
         storage/framework/sessions storage/framework/views storage/logs

php artisan package:discover --ansi
php artisan config:cache
php artisan view:cache

exec frankenphp run --config /etc/frankenphp/Caddyfile --adapter caddyfile
