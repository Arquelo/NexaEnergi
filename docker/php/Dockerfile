# -----------------------------------------------------------------------------
# Orchestrator backend (Laravel) — multi-stage, non-root, imagen liviana
# -----------------------------------------------------------------------------

# --- Stage 1: dependencias Composer ---
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-scripts \
    --no-interaction \
    --prefer-dist \
    --ignore-platform-reqs \
    --optimize-autoloader
COPY . .
RUN composer dump-autoload --optimize --no-dev --no-interaction

# --- Stage 2: runtime PHP-FPM Alpine ---
FROM php:8.2-fpm-alpine AS runtime

RUN apk add --no-cache \
        icu-libs \
        libpng \
        libjpeg-turbo \
        freetype \
        libzip \
        oniguruma \
        curl \
        tini \
    && apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        icu-dev \
        libpng-dev \
        libjpeg-turbo-dev \
        freetype-dev \
        libzip-dev \
        oniguruma-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        mbstring \
        zip \
        intl \
        gd \
        bcmath \
        opcache \
    && apk del .build-deps \
    && rm -rf /tmp/* /var/cache/apk/*

# Usuario non-root (UID 10001 evita choque con www-data del base image)
RUN addgroup -g 10001 -S appgroup \
    && adduser -u 10001 -S appuser -G appgroup

WORKDIR /var/www/html

COPY --from=vendor /app/vendor ./vendor
COPY --chown=appuser:appgroup . .

RUN mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache \
    && chown -R appuser:appgroup storage bootstrap/cache \
    && chmod -R ug+rwx storage bootstrap/cache

COPY docker/php/zz-docker.conf /usr/local/etc/php-fpm.d/zz-docker.conf
COPY docker/php/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh \
    && sed -i 's/\r$//' /usr/local/bin/entrypoint.sh

# PHP-FPM master como non-root (pool alineado a appuser)
USER appuser

EXPOSE 9000

ENTRYPOINT ["/sbin/tini", "--", "/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm", "-F"]
