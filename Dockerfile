# ── Stage 1: Node — build frontend assets ────────────────────────────────────
FROM node:20-bookworm-slim AS node-builder

WORKDIR /app

COPY package*.json ./
RUN npm ci

COPY vite.config.js ./
COPY resources/ ./resources/
COPY public/ ./public/

RUN npm run build


# ── Stage 2: PHP + Nginx — production image ───────────────────────────────────
FROM php:8.2-fpm-bookworm

# ── System packages ───────────────────────────────────────────────────────────
RUN apt-get update && apt-get install -y --no-install-recommends \
        nginx \
        curl \
        git \
        unzip \
        gettext-base \
        libzip-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
        libonig-dev \
        libxml2-dev \
        libexif-dev \
        libicu-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
        opcache \
        intl \
        fileinfo \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# ── OPcache tuning for production ─────────────────────────────────────────────
RUN { \
        echo "opcache.enable=1"; \
        echo "opcache.memory_consumption=256"; \
        echo "opcache.interned_strings_buffer=16"; \
        echo "opcache.max_accelerated_files=20000"; \
        echo "opcache.validate_timestamps=0"; \
        echo "opcache.save_comments=1"; \
        echo "opcache.fast_shutdown=1"; \
    } > /usr/local/etc/php/conf.d/opcache.ini

# ── PHP-FPM: listen on TCP so nginx can reach it ─────────────────────────────
RUN sed -i 's|listen = /run/php/php-fpm.sock|listen = 127.0.0.1:9000|' \
        /usr/local/etc/php-fpm.d/www.conf

# ── Composer ──────────────────────────────────────────────────────────────────
COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

# ── Application ───────────────────────────────────────────────────────────────
WORKDIR /var/www/html

COPY . .

# Pull compiled assets from node stage
COPY --from=node-builder /app/public/build ./public/build

# Install PHP dependencies (production, optimised autoloader)
RUN composer install \
        --no-dev \
        --optimize-autoloader \
        --no-interaction \
        --prefer-dist

# Ensure storage & cache directories exist and are writable
RUN mkdir -p \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/testing \
        storage/framework/views \
        storage/logs \
        storage/app/public \
        bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Copy nginx template (PORT is substituted at container start)
COPY nginx.conf /etc/nginx/nginx.conf.template

# ── Startup script ────────────────────────────────────────────────────────────
RUN cat > /start.sh <<'STARTSCRIPT'
#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

# Create a minimal .env from environment variables if none exists
if [ ! -f .env ]; then
    cp .env.example .env 2>/dev/null || touch .env
fi

# Generate app key only when not already supplied
if [ -z "${APP_KEY:-}" ]; then
    php artisan key:generate --force --no-interaction
fi

# Ensure public/storage directory exists (no symlink required)
mkdir -p /var/www/html/public/storage

# Artisan bootstrap
php artisan config:cache  --no-interaction
php artisan route:cache   --no-interaction
php artisan view:cache    --no-interaction

# Substitute $PORT into nginx config (Render sets this dynamically)
export PORT="${PORT:-8080}"
envsubst '${PORT}' < /etc/nginx/nginx.conf.template > /etc/nginx/nginx.conf

# Start PHP-FPM in the background
php-fpm --daemonize

echo "WS2Order AI starting on port ${PORT} ..."

# Start nginx in the foreground (keeps container alive)
exec nginx -g 'daemon off;'
STARTSCRIPT

RUN chmod +x /start.sh

EXPOSE 8080

CMD ["/start.sh"]
