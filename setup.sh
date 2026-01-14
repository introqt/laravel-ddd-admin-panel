#!/bin/bash

echo "🚀 Laravel DDD Admin Panel Setup Script"
echo "========================================"
echo ""

# Navigate to project directory
cd ~/admin-demo

echo "📦 Step 1: Installing Composer packages..."
docker run --rm -v ~/admin-demo:/opt -w /opt laravelsail/php83-composer:latest composer require filament/filament:"^4.0" --no-interaction

echo ""
echo "🎨 Step 2: Installing Filament admin panel..."
docker run --rm -v ~/admin-demo:/opt -w /opt laravelsail/php83-composer:latest php artisan filament:install --panels

echo ""
echo "🔧 Step 3: Setting up environment..."
if [ ! -f .env ]; then
    cp .env.example .env
    docker run --rm -v ~/admin-demo:/opt -w /opt laravelsail/php83-composer:latest php artisan key:generate
fi

echo ""
echo "🐳 Step 4: Starting Docker containers..."
docker compose up -d

echo ""
echo "⏳ Waiting for MySQL to be ready..."
sleep 10

echo ""
echo "🗄️  Step 5: Running database migrations..."
./vendor/bin/sail artisan migrate

echo ""
echo "👤 Step 6: Creating admin user..."
echo "Please enter admin user details:"
./vendor/bin/sail artisan make:filament-user

echo ""
echo "✅ Setup complete!"
echo ""
echo "🌐 Access your admin panel at: http://localhost/admin"
echo ""
echo "📚 Documentation: See DDD-ARCHITECTURE.md for details"
echo ""
