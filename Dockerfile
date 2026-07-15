# Stage 1: Build frontend assets (Vite + Tailwind CSS v4)
FROM node:20-alpine AS node-builder
WORKDIR /app
COPY package*.json ./
RUN npm install
COPY . .
RUN npm run build

# Stage 2: Production PHP/Apache environment
FROM php:8.4-apache

# Set production environment variables
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
ENV COMPOSER_ALLOW_SUPERUSER 1
ENV LOG_CHANNEL=stderr

# Install essential system utilities
RUN apt-get update && apt-get install -y \
    zip \
    unzip \
    git \
    curl \
    && rm -rf /var/lib/apt/lists/*

# Install and configure PHP extensions required by Laravel
# We use the docker-php-extension-installer helper to make this process clean and fast
ADD https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/
RUN chmod +x /usr/local/bin/install-php-extensions && \
    install-php-extensions gd pdo_mysql pdo_pgsql bcmath zip opcache

# Enable Apache mod_rewrite (crucial for Laravel routing)
RUN a2enmod rewrite

# Update Apache configuration to point to Laravel's /public directory
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Set working directory inside the container
WORKDIR /var/www/html

# Copy the application files
COPY . .

# Copy compiled frontend assets from Stage 1 (node-builder)
COPY --from=node-builder /app/public/build ./public/build

# Install Composer dependencies for production
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
RUN composer install --no-interaction --optimize-autoloader --no-dev --prefer-dist

# Create necessary Laravel storage subdirectories and set correct ownership & permissions
RUN mkdir -p storage/framework/cache/data \
             storage/framework/app/cache \
             storage/framework/sessions \
             storage/framework/views \
             storage/logs && \
    mkdir -p public/uploads/items && \
    chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database && \
    chown -R www-data:www-data /var/www/html/public/uploads && \
    chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database /var/www/html/public/uploads

RUN chmod +x /var/www/html/docker-entrypoint.sh

# Expose port 80
EXPOSE 80

ENTRYPOINT ["/var/www/html/docker-entrypoint.sh"]
CMD ["apache2-foreground"]
