FROM php:8.2-apache

# 1. Set working directory
WORKDIR /var/www/html

# 2. Copy Apache configuration
COPY ./.docker/php-apache/000-default.conf /etc/apache2/sites-available/000-default.conf

# 3. Install system dependencies
# Added 'cmake' because it is sometimes required to compile the zip extension if system libs fail
RUN apt-get update && apt-get -y --no-install-recommends install \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    zlib1g-dev \
    libjpeg-dev \
    cmake \
    && rm -rf /var/lib/apt/lists/*

# 4. Install PHP extensions
# We separate the RUN command slightly for clarity, though chaining is fine.
RUN docker-php-ext-configure gd --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        zip \
        mbstring \
        xml \
        dom \
        gd

# 5. Enable Apache Mod Rewrite
RUN a2enmod rewrite

# 6. Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# 7. Copy application source code (Do this last to optimize caching)
COPY . /var/www/html

# 8. Fix permissions (Optional, depending on your setup)
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html/storage