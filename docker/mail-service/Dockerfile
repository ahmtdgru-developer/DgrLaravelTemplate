FROM composer:2 AS composer
WORKDIR /app
COPY mail-service/composer.json mail-service/composer.lock ./
RUN composer install --no-interaction --prefer-dist --no-scripts --ignore-platform-req=ext-sockets

FROM php:8.2-cli-alpine
WORKDIR /var/www/html
RUN apk add --no-cache icu-dev oniguruma-dev libzip-dev linux-headers \
    && docker-php-ext-install pdo_mysql bcmath pcntl sockets \
    && rm -rf /var/cache/apk/*
COPY --from=composer /app/vendor ./vendor
COPY mail-service ./
COPY docker/mail-service/start.sh /usr/local/bin/start-service
RUN chmod +x /usr/local/bin/start-service
EXPOSE 8000
CMD ["/usr/local/bin/start-service"]
