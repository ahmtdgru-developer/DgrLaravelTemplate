FROM composer:2 AS composer
WORKDIR /app
COPY api-gateway/composer.json api-gateway/composer.lock ./
RUN composer install --no-interaction --prefer-dist --no-scripts

FROM php:8.2-cli-alpine
WORKDIR /var/www/html
RUN apk add --no-cache icu-dev oniguruma-dev libzip-dev linux-headers \
    && docker-php-ext-install pdo_mysql bcmath pcntl sockets \
    && rm -rf /var/cache/apk/*
COPY --from=composer /app/vendor ./vendor
COPY api-gateway ./
COPY docker/api-gateway/start.sh /usr/local/bin/start-service
RUN chmod +x /usr/local/bin/start-service
EXPOSE 8000
CMD ["/usr/local/bin/start-service"]
