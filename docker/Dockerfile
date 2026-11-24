# Builds a complete Laravel 12 app around the files in this repo,
# so you don't need PHP, Composer or Laravel installed on your machine.
FROM php:8.3-cli-alpine

# pdo_sqlite, mbstring, openssl and curl ship with this image.
# git and unzip let Composer download packages.
RUN apk add --no-cache git unzip
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# README steps 1-4: fresh Laravel project, Sanctum (install:api) and Scramble.
# These layers are cached, so rebuilding after a code change is fast.
RUN composer create-project laravel/laravel:^12.0 . --no-interaction --prefer-dist \
 && php artisan install:api --no-interaction \
 && composer require dedoc/scramble:^0.13 --no-interaction \
 && printf '\nAPP_URL=http://127.0.0.1:8000\nAPI_DOCS_EMAILS=admin@library.test\n' >> .env

# README step 7: Scramble config with the three edits already applied.
COPY docker/scramble.php config/scramble.php

# README step 6: copy this repo's files over the fresh project.
COPY app/ app/
COPY bootstrap/app.php bootstrap/app.php
COPY config/library.php config/library.php
COPY database/factories/ database/factories/
COPY database/migrations/ database/migrations/
COPY database/seeders/ database/seeders/
COPY routes/ routes/
COPY tests/ tests/
COPY phpunit.xml phpunit.xml

RUN composer dump-autoload --optimize

EXPOSE 8000

# README step 8: fresh database with sample data, then start the server.
CMD ["sh", "-c", "php artisan migrate:fresh --seed --force && php artisan serve --host=0.0.0.0 --port=8000"]
