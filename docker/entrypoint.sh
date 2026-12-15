
#!/bin/sh

set -e

# Use Render's assigned port, defaulting to 10000 locally
PORT="${PORT:-10000}"

sed -i "s/Listen 10000/Listen ${PORT}/" /etc/apache2/ports.conf

sed -i "s/<VirtualHost \*:10000>/<VirtualHost *:${PORT}>/" \
    /etc/apache2/sites-available/000-default.conf

# Ensure Laravel writable directories exist
mkdir -p \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

# Generate Laravel package manifest
php artisan package:discover --ansi

# Cache configuration using runtime environment variables
php artisan config:cache

# Give Apache the required permissions
chown -R www-data:www-data storage bootstrap/cache

chmod -R ug+rwX storage bootstrap/cache

# Start Apache
exec "$@"
