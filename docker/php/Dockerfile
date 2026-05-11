ARG PHP_VERSION=8.3
FROM php:${PHP_VERSION}-fpm-alpine

WORKDIR /var/www/html

# Install system dependencies
RUN apk add --no-cache \
    bash \
    curl \
    freetype-dev \
    git \
    icu-dev \
    libjpeg-turbo-dev \
    libpng-dev \
    libwebp-dev \
    libzip-dev \
    oniguruma-dev \
    openssl-dev \
    postgresql-dev \
    shadow \
    supervisor \
    unzip \
    zip

# Install PHP extensions
RUN docker-php-ext-configure gd \
        --with-freetype \
        --with-jpeg \
        --with-webp \
    && docker-php-ext-install -j$(nproc) \
        bcmath \
        exif \
        gd \
        intl \
        mbstring \
        opcache \
        pcntl \
        pdo \
        pdo_pgsql \
        pgsql \
        zip

# Install Redis extension
RUN apk add --no-cache --virtual .redis-deps \
        autoconf \
        gcc \
        make \
        musl-dev \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apk del .redis-deps

# Install Composer
COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

# Create www-data user matching typical host UID
RUN usermod -u 1000 www-data && groupmod -g 1000 www-data

USER www-data

EXPOSE 9000

CMD ["php-fpm"]
