
FROM php:8.4-apache

# Install required dependencies
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    zip \
    libzip-dev \
    libicu-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libpq-dev \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-configure gd \
    --with-freetype \
    --with-jpeg

RUN docker-php-ext-install \
    pdo_mysql \
    pdo_pgsql \
    pgsql \
    mysqli \
    bcmath \
    gd \
    intl \
    zip \
    opcache \
    pcntl

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Enable Apache rewrite
RUN a2enmod rewrite

WORKDIR /var/www/html

# Copy application and Apache virtual host into the image.
COPY ./src /var/www/html
COPY ./apache/000-default.conf /tmp/000-default.conf
COPY ./docker-entrypoint.sh /usr/local/bin/docker-entrypoint

RUN rm -f /etc/apache2/sites-enabled/* /etc/apache2/sites-available/000-default.conf \
    && cp /tmp/000-default.conf /etc/apache2/sites-available/000-default.conf \
    && ln -s ../sites-available/000-default.conf /etc/apache2/sites-enabled/000-default.conf \
    && printf 'ServerName localhost\n' > /etc/apache2/conf-available/servername.conf \
    && ln -sf /etc/apache2/conf-available/servername.conf /etc/apache2/conf-enabled/servername.conf \
    && rm -f /tmp/000-default.conf

# Install PHP dependencies from the copied manifest.
RUN composer install --no-interaction --prefer-dist --optimize-autoloader --no-dev

# Laravel needs write access to generated/cache/session/log files.
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chown -R www-data:www-data /var/www/html/database \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/database \
    && chmod +x /usr/local/bin/docker-entrypoint

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/docker-entrypoint"]
