FROM php:8.5-fpm

RUN apt-get update && apt-get install -y \
    libpq-dev \
    libicu-dev \
    libzip-dev \
    git \
    unzip \
    zip \
    && docker-php-ext-configure zip \
    && docker-php-ext-install -j$(nproc) \
        intl \
        pdo \
        pdo_pgsql \
        zip

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
RUN pecl install redis \
    && docker-php-ext-enable redis
WORKDIR /var/www
