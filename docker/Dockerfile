FROM php:8.2-apache

# Copy the PHP file to the web root
COPY index.php /var/www/html/index.php

# Set permissions
RUN chown -R www-data:www-data /var/www/html/ && \
    chmod 755 /var/www/html/index.php

# Enable Apache rewrite module
RUN a2enmod rewrite