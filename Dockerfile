FROM php:8.2.12-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libfreetype6-dev \
        libjpeg62-turbo-dev \
        libpng-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" mysqli pdo_mysql gd \
    && a2enmod headers rewrite \
    && rm -rf /var/lib/apt/lists/*

COPY docker/php.ini /usr/local/etc/php/conf.d/99-simampar.ini
COPY --chown=www-data:www-data project/ /var/www/html/

RUN mkdir -p /var/www/html/img /var/www/html/dokumen \
    && chown -R www-data:www-data /var/www/html/img /var/www/html/dokumen

WORKDIR /var/www/html

EXPOSE 80
