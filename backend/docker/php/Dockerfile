# Imagen base: PHP 8.3 con FPM (FastCGI Process Manager)
FROM php:8.3-fpm
COPY php.ini /usr/local/etc/php/conf.d/php.ini


# Instalar dependencias del sistema necesarias para Laravel y PostgreSQL
RUN apt-get update && apt-get install -y \
    git \
    zip \
    unzip \
    curl \
    libpq-dev \
    libzip-dev \
    libicu-dev \
    libonig-dev \
    && docker-php-ext-install pdo pdo_pgsql mbstring zip intl

# Instalar Composer dentro del contenedor
RUN curl -sS https://getcomposer.org/installer | php -- \
    --install-dir=/usr/local/bin --filename=composer

# Configurar un directorio de trabajo
WORKDIR /var/www

# Crear usuario no-root por seguridad
RUN useradd -G www-data,root -u 1000 -d /home/laravel laravel && \
    mkdir -p /home/laravel/.composer && \
    chown -R laravel:laravel /home/laravel

# USER laravel

# El código del proyecto se montará con volumes en docker-compose