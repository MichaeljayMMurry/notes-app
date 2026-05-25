FROM php:8.2-cli

# Install system dependencies (IMPORTANT for PostgreSQL)
RUN apt-get update && apt-get install -y \
    unzip \
    git \
    curl \
    libpq-dev \
    sqlite3 \
    libsqlite3-dev

# Install PHP extensions (THIS FIXES YOUR ERROR)
RUN docker-php-ext-install pdo pdo_pgsql pgsql

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY . .

# Install dependencies
RUN composer install

# Fix permissions (optional but safe)
RUN chmod -R 775 storage bootstrap/cache

# Render port
EXPOSE 10000

# Start Laravel
CMD php artisan serve --host=0.0.0.0 --port=10000