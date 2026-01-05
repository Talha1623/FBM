# Fix: Missing vendor/autoload.php Error

## Problem:
```
PHP Fatal error: Failed opening required '/home/swfluhzc/fbm.swfl-addiction.com/vendor/autoload.php'
```

## Solution:

### Option 1: Install Composer Dependencies on Server (RECOMMENDED)

1. **SSH into your server** via cPanel Terminal or SSH client

2. **Navigate to your project folder:**
   ```bash
   cd /home/swfluhzc/fbm.swfl-addiction.com
   ```

3. **Check if Composer is installed:**
   ```bash
   composer --version
   ```
   
   If not installed, install it:
   ```bash
   curl -sS https://getcomposer.org/installer | php
   mv composer.phar /usr/local/bin/composer
   chmod +x /usr/local/bin/composer
   ```

4. **Install dependencies:**
   ```bash
   composer install --no-dev --optimize-autoloader
   ```

5. **After installation, run:**
   ```bash
   php artisan key:generate
   php artisan config:clear
   php artisan cache:clear
   php artisan storage:link
   php artisan migrate --force
   php artisan config:cache
   ```

### Option 2: Upload vendor folder (NOT RECOMMENDED - Very Large)

If you can't use Composer on server:

1. **On your local machine**, make sure vendor folder exists:
   ```bash
   cd D:\FBM\fbm
   composer install --no-dev --optimize-autoloader
   ```

2. **Upload the entire `vendor` folder** to server at:
   `/home/swfluhzc/fbm.swfl-addiction.com/vendor/`

3. **Set permissions:**
   ```bash
   chmod -R 755 vendor
   ```

### Option 3: Use cPanel File Manager

1. Go to cPanel → File Manager
2. Navigate to `/home/swfluhzc/fbm.swfl-addiction.com/`
3. Check if `vendor` folder exists
4. If missing, you need to either:
   - Upload it from local
   - Or use SSH to run `composer install`

## Important Notes:

- **Never upload vendor folder via FTP** - it's too large and slow
- **Always use `composer install` on server** if possible
- Make sure `composer.json` and `composer.lock` files are uploaded
- After installing vendor, run all Laravel setup commands

## Quick Check Commands:

```bash
# Check if vendor exists
ls -la /home/swfluhzc/fbm.swfl-addiction.com/vendor

# Check if composer.json exists
ls -la /home/swfluhzc/fbm.swfl-addiction.com/composer.json

# If both exist, just run:
cd /home/swfluhzc/fbm.swfl-addiction.com
composer install --no-dev --optimize-autoloader
```

