FROM node:20-bookworm-slim AS frontend
WORKDIR /app/client
COPY client/package.json client/package-lock.json ./
RUN npm ci
COPY client/ ./
RUN npm run build

FROM composer:2 AS dependencies
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --prefer-dist --optimize-autoloader

FROM php:8.2-apache
RUN apt-get update \
    && apt-get install -y --no-install-recommends ca-certificates libcurl4-openssl-dev \
    && docker-php-ext-install curl pdo_mysql \
    && a2enmod headers rewrite \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html
COPY docker/apache-portfolio.conf /etc/apache2/conf-available/portfolio.conf
COPY docker/php-upload.ini /usr/local/etc/php/conf.d/portfolio-upload.ini
RUN a2enconf portfolio

COPY --from=dependencies /app/vendor ./vendor
COPY . ./
COPY --from=frontend /app/client/dist ./client/dist
COPY docker-entrypoint.sh /usr/local/bin/render-entrypoint
RUN chmod +x /usr/local/bin/render-entrypoint

CMD ["/usr/local/bin/render-entrypoint"]
