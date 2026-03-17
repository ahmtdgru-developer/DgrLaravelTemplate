#!/bin/sh
set -e

cp .env.example .env
php artisan key:generate --force

until php -r "new PDO('mysql:host=' . getenv('DB_HOST') . ';port=' . getenv('DB_PORT') . ';dbname=' . getenv('DB_DATABASE'), getenv('DB_USERNAME'), getenv('DB_PASSWORD'));"; do
  sleep 2
done

php artisan migrate --force

(
  while true; do
    php artisan app:consume-user-registered || true
    sleep 2
  done
) &

php artisan serve --host=0.0.0.0 --port=8000
