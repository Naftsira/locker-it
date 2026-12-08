FROM dunglas/frankenphp:1-php8.5

RUN install-php-extensions pdo_pgsql opcache zip pcntl

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER=1

WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

COPY . .

RUN rm -f bootstrap/cache/*.php \
    && composer dump-autoload --optimize --no-dev --no-scripts

COPY deploy/php.ini /usr/local/etc/php/conf.d/zz-lockerit.ini
COPY deploy/start.sh /usr/local/bin/start
RUN sed -i 's/\r$//' /usr/local/bin/start && chmod +x /usr/local/bin/start

ENV SERVER_NAME=:80

CMD ["start"]
