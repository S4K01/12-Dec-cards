FROM php:8.3-apache

RUN a2enmod rewrite headers

ENV TZ=Africa/Cairo

COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/99-custom.ini

WORKDIR /var/www/html
COPY . /var/www/html

RUN mkdir -p /var/www/html/data \
    && chown -R www-data:www-data /var/www/html/data /var/www/html/studentsEmails.php /var/www/html/studentsPhones.php

EXPOSE 80
