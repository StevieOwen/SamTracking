#!/bin/sh
set -e

PORT="${PORT:-10000}"

# Configure Apache to use Render's assigned port
sed -i "s/Listen 10000/Listen ${PORT}/" /etc/apache2/ports.conf

sed -i "s/<VirtualHost \*:10000>/<VirtualHost *:${PORT}>/" \
    /etc/apache2/sites-available/000-default.conf

# Prepare Laravel directories
mkdir -p storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

# Remove stale local Laravel package caches
rm -f bootstrap/cache/*.php

# Discover installed Laravel packages
php artisan package:discover --ansi

# Cache Laravel configuration
php artisan config:cache

# Set permissions
chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache

# Start Apache
exec "$@"
