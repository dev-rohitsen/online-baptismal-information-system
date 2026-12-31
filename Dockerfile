FROM php:8.2-apache

# Install system dependencies for GD (image uploads) and cURL (Cloudflare D1 API)
RUN apt-get update && apt-get install -y --no-install-recommends \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libcurl4-openssl-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd curl \
    && rm -rf /var/lib/apt/lists/*

# Enable Apache modules required by .htaccess
RUN a2enmod rewrite headers

# Allow .htaccess overrides in /var/www/html
RUN sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

# Copy application files into Apache document root
COPY bims/ /var/www/html/

# Ensure uploads and editable HTML files are writable by Apache
RUN chown -R www-data:www-data /var/www/html/uploads /var/www/html/about_us.html /var/www/html/welcome.html \
    && chmod -R 755 /var/www/html/uploads

# Render injects PORT (default 10000). Configure Apache to listen on $PORT at runtime.
EXPOSE 10000
CMD ["sh", "-c", "PORT=${PORT:-10000}; sed -i \"s/Listen 80/Listen ${PORT}/g\" /etc/apache2/ports.conf; sed -i \"s/:80>/:${PORT}>/g\" /etc/apache2/sites-available/000-default.conf; apache2-foreground"]
