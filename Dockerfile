FROM php:8.4-apache

# Установка зависимостей для mbstring
RUN apt-get update && apt-get install -y libonig-dev

# Установка нужных PHP-расширений
RUN docker-php-ext-install pdo_mysql mbstring

# Включаем mod_rewrite
RUN a2enmod rewrite

# Копируем конфиг виртуального хоста
COPY ./gr.site.conf /etc/apache2/sites-available/gr.site.conf

# Активируем наш сайт и отключаем дефолтный
RUN a2ensite gr.site.conf && a2dissite 000-default.conf

# Копируем сайт внутрь контейнера
COPY ./gr.site /var/www/gr.site

RUN chown -R www-data:www-data /var/www/gr.site && \
    chmod g+s /var/www/gr.site && \
    find /var/www/gr.site -type d -exec chmod 775 {} \; && \
    find /var/www/gr.site -type f -exec chmod 664 {} \;

WORKDIR /var/www/gr.site

EXPOSE 80