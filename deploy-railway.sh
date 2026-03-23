#!/bin/bash

# Railway Deployment Script for ZenithaLMS

echo "🚀 Starting ZenithaLMS Railway Deployment..."

# Install dependencies
echo "📦 Installing PHP dependencies..."
composer install --no-dev --optimize-autoloader

echo "📦 Installing Node dependencies..."
npm install

# Build assets
echo "🔨 Building frontend assets..."
npm run build

# Clear caches
echo "🧹 Clearing caches..."
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Run migrations
echo "🗄️ Running database migrations..."
php artisan migrate --force

# Clear and cache config
echo "⚙️ Optimizing configuration..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Create storage links
echo "🔗 Creating storage links..."
php artisan storage:link

echo "✅ Deployment complete!"
echo "🌐 Your app should be available at: $RAILWAY_PUBLIC_DOMAIN"
