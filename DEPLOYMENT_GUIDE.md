# Laravel Deployment Guide for Hosting Server

## Problem
The error you encountered:
```
ErrorException
file_put_contents(/home/ijimrnzo/public_html/ijimds/storage/framework/sessions/uazpktZ1YaE8buMspapJIOr2LMzKWnUcV86l6ko9): Failed to open stream: No such file or directory
```

This happens because Laravel needs certain storage directories to exist for sessions, views, and cache files.

## Solution

### Step 1: Create Required Storage Directories
Run these commands on your hosting server via SSH or cPanel Terminal:

```bash
# Navigate to your Laravel project directory
cd /home/ijimrnzo/public_html/ijimds

# Create necessary storage directories
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p storage/framework/cache
mkdir -p storage/logs
mkdir -p storage/app/public

# Set proper permissions (adjust based on your hosting environment)
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

### Step 2: Update .gitignore (if using Git)
Make sure your `storage/framework/.gitignore` file allows these directories:

```gitignore
compiled.php
config.php
down
events.scanned.php
maintenance.php
routes.php
routes.scanned.php
schedule-*
services.json

# Allow these directories to exist (needed for Laravel to function)
!sessions/
!views/
!cache/
```

### Step 3: Environment Configuration
Ensure your `.env` file exists and has correct settings:

```bash
# Copy from example if .env doesn't exist
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 4: Clear and Cache Configuration
```bash
php artisan config:clear
php artisan config:cache
php artisan route:clear
php artisan route:cache
php artisan view:clear
php artisan view:cache
```

### Step 5: Create Storage Symbolic Link
```bash
php artisan storage:link
```

## Alternative: Use the Deployment Script

If you have SSH access, you can use the provided `deploy-setup.sh` script:

```bash
# Make it executable
chmod +x deploy-setup.sh

# Run the script
./deploy-setup.sh
```

## Common Hosting Issues and Solutions

### 1. Permission Issues
If you get permission errors:
```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
chown -R www-data:www-data storage  # Replace www-data with your web server user
```

### 2. Directory Not Found
Ensure all parent directories exist:
```bash
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p storage/framework/cache
```

### 3. Symbolic Link Issues
Some shared hosting providers don't allow symbolic links. In that case:
```bash
# Remove the symbolic link
rm public/storage

# Copy the storage directory instead
cp -r storage/app/public public/storage
```

## Verification

After completing the setup, verify that:

1. All directories exist:
   ```bash
   ls -la storage/framework/
   ```

2. Permissions are correct:
   ```bash
   ls -la storage/
   ```

3. Application works without errors:
   - Visit your website
   - Check for any error logs in `storage/logs/laravel.log`

## Troubleshooting

### Check Error Logs
```bash
tail -f storage/logs/laravel.log
```

### Test Laravel Commands
```bash
php artisan --version
php artisan route:list
```

### Verify PHP Extensions
Ensure these PHP extensions are enabled:
- fileinfo
- openssl
- pdo
- mbstring
- tokenizer
- xml
- ctype
- json

## Support

If you continue to have issues:
1. Check your hosting provider's Laravel requirements
2. Verify PHP version compatibility (Laravel 10+ requires PHP 8.1+)
3. Check hosting provider's error logs
4. Ensure all required directories have proper write permissions
