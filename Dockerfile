FROM php:8.2-apache

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql

# Enable Apache modules
RUN a2enmod rewrite

# Copy application files
COPY . /var/www/html/

# Set permissions (make img/ and uploads/ writable)
RUN chown -R www-data:www-data /var/www/html && \
    chmod -R 755 /var/www/html && \
    mkdir -p /var/www/html/img /var/www/html/uploads && \
    chmod -R 775 /var/www/html/img /var/www/html/uploads

# Use custom Apache configuration
COPY apache.conf /etc/apache2/sites-available/000-default.conf

# Copy startup script
COPY docker-start.sh /usr/local/bin/docker-start.sh
RUN chmod +x /usr/local/bin/docker-start.sh

EXPOSE 8080
CMD ["/usr/local/bin/docker-start.sh"]