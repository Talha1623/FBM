# Live Server Deployment Checklist

## Common Issues and Fixes for HTTP 500 Error

### 1. Generate Application Key
```bash
php artisan key:generate
```

### 2. Clear All Caches
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

### 3. Create Storage Link
```bash
php artisan storage:link
```

### 4. Set Proper Permissions (Linux/Unix)
```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

### 5. Check .env File
Make sure your `.env` file has:
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_KEY` (should be generated)
- Database credentials
- `APP_URL` set to your domain

### 6. Run Migrations
```bash
php artisan migrate --force
```

### 7. Optimize Application
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 8. Check Server Requirements
- PHP >= 8.2
- Required PHP extensions installed
- mod_rewrite enabled (for Apache)
- Proper document root set to `public` folder

### 9. Check Error Logs
Check these files for detailed errors:
- `storage/logs/laravel.log`
- Server error logs (usually in cPanel or server logs)

### 10. Verify File Structure
Make sure all files are uploaded correctly, especially:
- `vendor/` folder
- `storage/` folder with proper permissions
- `bootstrap/cache/` folder

