@echo off
REM Laravel Deployment Setup Script for Windows
REM Run this script on your local machine or Windows server

echo Setting up Laravel storage directories...

REM Create necessary storage directories
if not exist "storage\framework\sessions" mkdir "storage\framework\sessions"
if not exist "storage\framework\views" mkdir "storage\framework\views"
if not exist "storage\framework\cache" mkdir "storage\framework\cache"
if not exist "storage\logs" mkdir "storage\logs"
if not exist "storage\app\public" mkdir "storage\app\public"

REM Create .env file if it doesn't exist (copy from .env.example)
if not exist ".env" (
    if exist ".env.example" (
        copy ".env.example" ".env"
        echo Created .env file from .env.example
    ) else (
        echo Warning: .env.example not found. Please create .env file manually.
    )
)

REM Generate application key if not set
php artisan key:generate

REM Clear and cache configuration
php artisan config:clear
php artisan config:cache
php artisan route:clear
php artisan route:cache
php artisan view:clear
php artisan view:cache

echo Laravel setup completed!
echo Please ensure your .env file has correct database and mail settings.
pause
