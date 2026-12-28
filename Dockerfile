FROM php:8.1-fpm

# Install system dependencies first
RUN apt-get update --fix-missing && \
    apt-get install -y nginx supervisor libzip-dev unzip zip git libpng-dev \
    libjpeg-dev libfreetype6-dev libonig-dev libxml2-dev build-essential pkg-config \
    libicu-dev ca-certificates && \
    update-ca-certificates && \
    apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions (configure gd first)
RUN docker-php-ext-configure gd --with-freetype --with-jpeg && \
    docker-php-ext-install gd zip mysqli pdo pdo_mysql mbstring xml fileinfo ctype intl bcmath

# Install Redis via PECL
RUN pecl install -o -f redis && \
    docker-php-ext-enable redis

# Copy Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy app code
COPY . /var/www/html
WORKDIR /var/www/html

# Install PHP dependencies
RUN COMPOSER_MEMORY_LIMIT=-1 composer install --no-dev --optimize-autoloader --no-interaction

# Copy nginx config and remove apt's default site to avoid conflicting server blocks
COPY nginx/default.conf /etc/nginx/conf.d/default.conf
RUN rm -f /etc/nginx/sites-enabled/default /etc/nginx/sites-available/default

# Supervisor config to run php-fpm + nginx
RUN mkdir -p /etc/supervisor/conf.d
COPY supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# PHP upload limits (printf interprets \n correctly; echo does not in /bin/sh)
RUN printf "upload_max_filesize = 50M\npost_max_size = 50M\n" > /usr/local/etc/php/conf.d/upload.ini

# Permissions
RUN chown -R www-data:www-data /var/www/html

# Enable PHP error logging
RUN printf "log_errors = On\ndisplay_errors = Off\nerror_reporting = E_ALL\nerror_log = /proc/self/fd/2\n" \
    > /usr/local/etc/php/conf.d/error-logging.ini

# Forward PHP-FPM worker errors to container logs
RUN printf "[www]\ncatch_workers_output = yes\ndecorate_workers_output = no\n" \
    > /usr/local/etc/php-fpm.d/zz-error-logging.conf

# Expose port 10000 for Render
EXPOSE 10000

# Start supervisor (manages both php-fpm and nginx)
CMD ["/usr/bin/supervisord", "-n", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
