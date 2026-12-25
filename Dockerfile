# Portal Universitas Jarak Jauh Nusantara — FrankenPHP (PHP 8.4)
# Build multi-stage: vendor (Composer) -> assets (Node/Vite) -> runtime (FrankenPHP).
# Kredensial TIDAK dimasukkan ke image: isilah lewat .env / environment saat runtime.
# Container tidak menjalankan migrasi saat menyala.

FROM dunglas/frankenphp:1-php8.4-bookworm AS base
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions intl zip pdo_pgsql
WORKDIR /app

# --- Stage vendor: dependensi PHP -------------------------------------------------
FROM base AS vendor
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY . .
RUN mkdir -p storage/framework/cache storage/framework/sessions \
        storage/framework/views bootstrap/cache \
    && composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

# --- Stage assets: build frontend (Tailwind/Alpine via Vite) ----------------------
FROM node:22-bookworm-slim AS assets
WORKDIR /app
COPY --from=vendor /app /app
RUN npm ci && npm run build

# --- Stage runtime: FrankenPHP + Caddy --------------------------------------------
FROM base
COPY --from=vendor /app /app
COPY --from=assets /app/public/build /app/public/build
COPY Caddyfile /etc/frankenphp/Caddyfile
RUN chown -R www-data:www-data storage bootstrap/cache /config/caddy /data/caddy \
    && setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp
USER www-data
EXPOSE 80
CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]
