# Laravel Routing Troubleshooting Guide

## Problem: 404 Errors on Navigation

If you're getting "Not Found" errors when navigating between pages on your hosted Laravel site, follow these steps:

## 1. Check Your Web Server Configuration

### For Apache (Most Common)
- **Document Root**: Must point to the `public/` directory, NOT the project root
- **mod_rewrite**: Must be enabled
- **AllowOverride**: Must be set to All

### For Nginx
- Use the provided `nginx.conf` file
- Update the `root` path to your actual project path

## 2. Verify .htaccess File

### Option A: Use the Enhanced .htaccess (Recommended)
The current `public/.htaccess` file should work for most hosting providers.

### Option B: Use Simple .htaccess (If Option A fails)
If you're still having issues, replace `public/.htaccess` with the contents of `public/.htaccess.simple`:

```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-d
RewriteCond %{REQUEST_FILENAME} !-f
RewriteRule ^ index.php [L]
```

## 3. Check File Permissions

### Linux/Unix Servers
```bash
chmod -R 755 storage bootstrap/cache
chmod -R 755 public
chmod 644 public/.htaccess
```

### Windows Servers
Ensure the web server has read access to all project files.

## 4. Test Your Routes

Add this temporary route to `routes/web.php` to test if routing is working:

```php
Route::get('/test', function() {
    return 'Routing is working!';
});
```

Then visit `https://ijimds.org/test` - if you see "Routing is working!", the issue is with specific routes.

## 5. Check Laravel Configuration

### Environment Variables
Ensure your `.env` file has:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://ijimds.org
```

### Clear Caches
```bash
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
```

## 6. Common Hosting Issues

### Shared Hosting
- **cPanel**: Set document root to `public_html/public/`
- **Plesk**: Set document root to `httpdocs/public/`
- **DirectAdmin**: Set document root to `public_html/public/`

### VPS/Dedicated Servers
- **Apache**: Update `DocumentRoot` in virtual host configuration
- **Nginx**: Use the provided `nginx.conf` file

## 7. Debug Steps

### Step 1: Check if index.php is accessible
Visit `https://ijimds.org/index.php` - you should see your Laravel app.

### Step 2: Check if .htaccess is working
Visit `https://ijimds.org/nonexistent-page` - you should get a Laravel 404, not a server 404.

### Step 3: Check server error logs
Look for errors in:
- Apache: `/var/log/apache2/error.log`
- Nginx: `/var/log/nginx/error.log`
- cPanel: Error logs in hosting control panel

## 8. Alternative Solutions

### If .htaccess doesn't work:
1. Contact your hosting provider to enable `mod_rewrite`
2. Ask them to set `AllowOverride All` for your directory
3. Consider switching to a Laravel-friendly hosting provider

### If you can't modify server config:
Use URL rewriting at the application level (not recommended for production).

## 9. Quick Fixes to Try

### Fix 1: Clear all caches
```bash
php artisan optimize:clear
```

### Fix 2: Regenerate autoload files
```bash
composer dump-autoload
```

### Fix 3: Check for route conflicts
Run this command to see all registered routes:
```bash
php artisan route:list
```

## 10. Contact Your Hosting Provider

If none of the above works, contact your hosting provider with this information:

1. "I'm using Laravel framework and need URL rewriting enabled"
2. "The document root should point to the `public/` directory"
3. "mod_rewrite module needs to be enabled"
4. "AllowOverride should be set to All"

## Success Indicators

You'll know it's working when:
- ✅ `https://ijimds.org/about` loads the about page
- ✅ `https://ijimds.org/aims-scope` loads the aims & scope page
- ✅ All navigation links work without 404 errors
- ✅ You get Laravel's 404 page for non-existent routes (not server 404) 