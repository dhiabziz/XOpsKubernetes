FROM php:8.0-apache

COPY apache.conf/ /etc/apache2/sites-available/000-default.conf

RUN a2enmod rewrite

RUN docker-php-ext-install pdo_mysql pdo

COPY ./php/php.ini /usr/local/etc/php/

RUN mkdir -p /var/www/php/src/public
RUN chmod 777 /var/www/php/src/public

WORKDIR /var/www

RUN chown -R www-data:www-data /var/www
RUN chown -R www-data:www-data /var/www/php/src/public
RUN chmod -R 755 /var/www/php/src/public

CMD ["apache2-foreground"]