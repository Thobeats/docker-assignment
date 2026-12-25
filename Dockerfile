# Start with php 8.3 and Apache
FROM php:8.3-apache

# Set the working directory
WORKDIR /var/www/html

# Install SQLite extensions
RUN apt-get update && apt-get install -y \
    libsqlite3-dev \
    && docker-php-ext-install pdo_sqlite \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Copy application files into the container
COPY src/ /var/www/html/

# Set the directory permissions
RUN mkdir -p /var/www/html/database \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 775 /var/www/html \
    && chmod -R 775 /var/www/html/database

# Expose the Apache port
EXPOSE 80

# Start Apache
CMD ["apache2-foreground"]
