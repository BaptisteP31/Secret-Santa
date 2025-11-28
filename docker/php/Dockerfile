
FROM php:8.1-apache

# Install system deps and PHP extensions
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    && docker-php-ext-install pdo pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

# Enable apache rewrite
RUN a2enmod rewrite

# Set DocumentRoot to public/ so our front controller is served
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
 RUN sed -ri "s!DocumentRoot /var/www/html!DocumentRoot ${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/sites-available/000-default.conf \
 && sed -ri "s!<Directory /var/www/>!<Directory ${APACHE_DOCUMENT_ROOT}>!g" /etc/apache2/apache2.conf

# Add a small conf to allow .htaccess (AllowOverride All) for our DocumentRoot
RUN printf "<Directory %s>\n    Options Indexes FollowSymLinks\n    AllowOverride All\n    Require all granted\n</Directory>\n" "${APACHE_DOCUMENT_ROOT}" > /etc/apache2/conf-available/secretsanta.conf \
 && a2enconf secretsanta

# Install composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Ensure www-data can read the project files (mounted from host may have different perms)
RUN chown -R www-data:www-data /var/www/html || true

EXPOSE 80
