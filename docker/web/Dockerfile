FROM php:8.3-apache

# Установка расширений PHP и Composer
RUN apt-get update && \
    apt-get install -y libpng-dev libjpeg-dev libwebp-dev libfreetype6-dev libzip-dev zip unzip git mariadb-client && \
    docker-php-ext-install pdo pdo_mysql gd zip && \
    curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Копируем php.ini
COPY php.ini /usr/local/etc/php/php.ini

# Настройка Apache
RUN a2enmod rewrite

# Меняем DocumentRoot на /var/www/html/web
RUN sed -i 's|DocumentRoot /var/www/html|DocumentRoot /var/www/html/web|g' /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html

EXPOSE 80
