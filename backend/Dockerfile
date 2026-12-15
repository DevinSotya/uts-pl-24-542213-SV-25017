# Base image: FrankenPHP (Caddy + PHP 8.2, Alpine). Versi dikunci, bukan latest.
FROM dunglas/frankenphp:1.13.6-php8.2-alpine

# Ekstensi MySQL (installer disediakan image FrankenPHP) + unzip untuk composer
RUN apk upgrade --no-cache \
    && apk add --no-cache unzip \
    && install-php-extensions pdo_mysql

# Composer dari image resmi, versi dikunci
COPY --from=composer:2.8 /usr/bin/composer /usr/bin/composer

# Pengguna non-root dengan id tetap
RUN addgroup -g 10001 -S app && adduser -u 10001 -S -G app app

WORKDIR /app

# 1) composer.json + composer.lock dulu supaya layer dependency ter-cache.
COPY --chown=app:app composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

# 2) Baru kode aplikasi.
COPY --chown=app:app . .

# 3) Autoloader + package discovery; folder runtime dan data Caddy harus bisa ditulis user app.
RUN composer dump-autoload --optimize --no-dev \
    && mkdir -p storage/logs storage/framework/cache/data storage/framework/sessions storage/framework/views bootstrap/cache /data/caddy /config/caddy \
    && chown -R app:app storage bootstrap/cache /data/caddy /config/caddy

# Konfigurasi FrankenPHP (Caddy): melayani /app/public di port 8000.
COPY Caddyfile /etc/frankenphp/Caddyfile

# Entrypoint: migrate + seed, lalu jalankan FrankenPHP. Tidak ada nilai rahasia di sini.
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/docker-entrypoint.sh \
    && chmod +x /usr/local/bin/docker-entrypoint.sh

USER app

EXPOSE 8000
ENTRYPOINT ["docker-entrypoint.sh"]