# --------------------------------------------------
# Stage 1: Build frontend assets
# --------------------------------------------------
FROM node:22-bookworm-slim AS frontend

WORKDIR /app

COPY package.json package-lock.json ./

# Install dependencies, including platform-specific optional packages
RUN npm ci --include=optional

COPY . .

# Rebuild Lightning CSS native dependencies
RUN npm rebuild lightningcss

RUN npm run build


# --------------------------------------------------
# Stage 2: Laravel application
# --------------------------------------------------
FROM php:8.5-apache AS application

WORKDIR /var/www/html

# Install system dependencies and PHP extensions
RUN apt-get update && apt-get install -y --no-install-recommends \
    libcurl4-openssl-dev \
    libicu-dev \
    libonig-dev \
    libpq-dev \
    libzip-dev \
    libxml2-dev \
    unzip \
    && docker-php-ext-install \
        bcmath \
        curl \
        intl \
        mbstring \
        pcntl \
        pdo_pgsql \
        xml \
        zip \
    && rm -rf /var/lib/apt/lists/*

# Copy Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Install production PHP dependencies
COPY composer.json composer.lock ./

RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts

# Copy application source
COPY . .

# --------------------------------------------------
# Verify PWA icons
# --------------------------------------------------
RUN echo "========== PWA ICON CHECK ==========" \
    && pwd \
    && ls -lah public/pwa-icons/ \
    && test -f public/pwa-icons/icon.svg \
    && test -f public/pwa-icons/icon-192.png \
    && test -f public/pwa-icons/icon-512.png \
    && echo "========== ALL ICONS FOUND =========="

# Remove stale local Laravel package caches
RUN rm -f bootstrap/cache/*.php

# Copy production frontend assets
COPY --from=frontend /app/public/build ./public/build

# Generate optimized autoloader
RUN composer dump-autoload \
    --no-dev \
    --optimize \
    --no-scripts

# Configure Apache for Laravel
COPY docker/000-default.conf /etc/apache2/sites-available/000-default.conf

RUN sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf \
    && a2enmod rewrite headers expires \
    && chown -R www-data:www-data storage bootstrap/cache database \
    && chmod -R ug+rwX storage bootstrap/cache database

# Add startup script
COPY docker/entrypoint.sh /usr/local/bin/entrypoint

RUN chmod +x /usr/local/bin/entrypoint

EXPOSE 10000

ENTRYPOINT ["entrypoint"]

CMD ["apache2-foreground"]
