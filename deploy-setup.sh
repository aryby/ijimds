#!/bin/bash

# Laravel Deployment Setup Script
# Run this script on your hosting server after uploading your Laravel application

echo "Setting up Laravel storage directories..."

# Create necessary storage directories
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p storage/framework/cache
mkdir -p storage/logs
mkdir -p storage/app/public

# Set proper permissions (adjust based on your hosting environment)
chmod -R 755 storage
chmod -R 755 bootstrap/cache

# Create .env file if it doesn't exist (copy from .env.example)
if [ ! -f .env ]; then
    if [ -f .env.example ]; then
        cp .env.example .env
        echo "Created .env file from .env.example"
    else
        echo "Warning: .env.example not found. Please create .env file manually."
    fi
fi

# Generate application key if not set
if ! grep -q "APP_KEY=base64:" .env; then
    php artisan key:generate
    echo "Generated new application key"
fi

# Clear and cache configuration
php artisan config:clear
php artisan config:cache
php artisan route:clear
php artisan route:cache
php artisan view:clear
php artisan view:cache

echo "Laravel setup completed!"
echo "Please ensure your .env file has correct database and mail settings."
