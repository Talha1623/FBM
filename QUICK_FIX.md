# Quick Fix for HTTP 500 Error

## Step 1: Check .env File
Make sure your `.env` file exists and has these settings:

```env
APP_NAME="FBM System"
APP_ENV=production
APP_KEY=base64:YOUR_KEY_HERE
APP_DEBUG=false
APP_URL=https://fbm.swfl-addiction.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

## Step 2: Run These Commands (via SSH or cPanel Terminal)

```bash
# Navigate to your project folder
cd /path/to/fbm

# Generate application key (if missing)
php artisan key:generate

# Clear all caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Set permissions (Linux)
chmod -R 755 storage
chmod -R 755 bootstrap/cache

# Create storage link
php artisan storage:link

# Run migrations
php artisan migrate --force

# Cache configuration
php artisan config:cache
php artisan route:cache
```

## Step 3: Check File Permissions

Make sure these folders are writable:
- `storage/` - should be 755
- `bootstrap/cache/` - should be 755

## Step 4: Verify Document Root

Your web server's document root should point to the `public` folder:
- Correct: `/path/to/fbm/public`
- Wrong: `/path/to/fbm`

## Step 5: Check PHP Version

Laravel 12 requires PHP 8.2 or higher. Check with:
```bash
php -v
```

## Step 6: Check Error Logs

View detailed error:
```bash
tail -n 50 storage/logs/laravel.log
```

## Common Issues:

1. **Missing APP_KEY**: Run `php artisan key:generate`
2. **Wrong permissions**: Set storage and bootstrap/cache to 755
3. **Missing vendor folder**: Run `composer install --no-dev --optimize-autoloader`
4. **Database connection**: Check .env database credentials
5. **Document root wrong**: Should point to `public` folder, not root

## If Still Not Working:

1. Enable debug temporarily (change in .env):
   ```
   APP_DEBUG=true
   ```
   This will show the actual error message.

2. Check server error logs (usually in cPanel or server logs)

3. Verify all files uploaded correctly, especially:
   - `vendor/` folder
   - `.env` file
   - `storage/` folder

