#!/bin/bash

# Quick Fix Script for HTTP 500 Error
# Run this on your live server via SSH

echo "Starting Laravel Fix Process..."

# Navigate to project directory (adjust path as needed)
cd /path/to/your/fbm || cd ~/public_html/fbm || cd /var/www/html/fbm

# 1. Set permissions
echo "Setting permissions..."
chmod -R 755 storage
chmod -R 755 bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || chown -R apache:apache storage bootstrap/cache 2>/dev/null

# 2. Clear all caches
echo "Clearing caches..."
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# 3. Generate key if missing
echo "Checking APP_KEY..."
if ! grep -q "APP_KEY=base64" .env 2>/dev/null; then
    echo "Generating APP_KEY..."
    php artisan key:generate
fi

# 4. Create storage link
echo "Creating storage link..."
php artisan storage:link

# 5. Run migrations
echo "Running migrations..."
php artisan migrate --force

# 6. Optimize
echo "Optimizing application..."
php artisan config:cache
php artisan route:cache

echo "Fix process completed!"
echo "Check your website now."

