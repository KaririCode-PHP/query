ARG PHP_VERSION=8.3

FROM php:${PHP_VERSION}-alpine

# Install system dependencies and PHP extensions
RUN apk update && apk add --no-cache \
    $PHPIZE_DEPS \
    linux-headers \
    zlib-dev \
    libmemcached-dev \
    cyrus-sasl-dev \
    mariadb-client \
    postgresql-dev \
    sqlite-dev

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql pdo_pgsql pdo_sqlite \
    && pecl install xdebug redis memcached \
    && docker-php-ext-enable xdebug redis memcached

# Copy custom PHP configuration
COPY .docker/php/kariricode-php.ini /usr/local/etc/php/conf.d/

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Clean up to reduce image size
RUN apk del --purge $PHPIZE_DEPS && rm -rf /var/cache/apk/*

# Keep the container active without executing a specific command
CMD tail -f /dev/null
