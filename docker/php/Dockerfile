FROM php:8.4-apache

# PHP Extensions
RUN docker-php-ext-install pdo pdo_mysql
RUN pecl install xdebug && docker-php-ext-enable xdebug

# Apache Module
RUN a2enmod rewrite

# Copy our custom Apache config
COPY 000-default.conf /etc/apache2/sites-available/000-default.conf

# PHP config
COPY php.ini /usr/local/etc/php/

WORKDIR /var/www/html
