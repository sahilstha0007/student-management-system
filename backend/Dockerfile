# PHP-FPM Container
FROM php:8.2-fpm-alpine

# Install system dependencies
# We install extensions AND Redis here while build tools (autoconf, make) are present
RUN apk update && apk add --no-cache \
    git \
    curl \
    libpng-dev \
    libzip-dev \
    oniguruma-dev \
    libxml2-dev \
    zip \
    unzip \
    openssl \
    gnupg \
    autoconf \
    g++ \
    make \
    linux-headers \
    supervisor \
    nginx \
    mysql-client \
    && docker-php-ext-install \
    pdo_mysql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    zip \
    sockets \
    # Install Redis extension while build tools are still present
    && pecl install redis \
    && docker-php-ext-enable redis \
    # Now it is safe to remove build tools
    && apk del --purge autoconf g++ make \
    && rm -rf /var/cache/apk/*

# Install Composer via COPY (Faster & Reliable)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Configure PHP
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY ./docker/php/php.ini "$PHP_INI_DIR/conf.d/custom.ini"
COPY ./docker/php/www.conf /usr/local/etc/php-fpm.d/www.conf

# Configure supervisord
RUN mkdir -p /etc/supervisor.d
COPY ./docker/supervisord.conf /etc/supervisor.d/supervisord.ini

# Create application directory
RUN mkdir -p /var/www/html
WORKDIR /var/www/html

# Create non-root user
RUN addgroup -g 1000 -S www && \
    adduser -u 1000 -S www -G www

# Copy application files
COPY . /var/www/html

# Set permissions
RUN chown -R www:www /var/www/html && \
    chmod -R 755 /var/www/html

# Switch to non-root user
USER www

# Expose port
EXPOSE 9000

# Health check
HEALTHCHECK --interval=30s --timeout=3s --start-period=5s --retries=3 \
    CMD curl -f http://localhost:9000/status || exit 1

# Start PHP-FPM
CMD ["php-fpm"]
