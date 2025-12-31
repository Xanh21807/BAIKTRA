#!/bin/bash

echo "========================================"
echo "Restaurant Management System Setup"
echo "Student ID: 2251172238"
echo "========================================"
echo ""

echo "[1/7] Installing Laravel dependencies..."
cd web_api_2251172238
composer install
if [ $? -ne 0 ]; then
    echo "Error: Composer install failed"
    exit 1
fi

echo ""
echo "[2/7] Copying environment file..."
if [ ! -f .env ]; then
    cp .env.example .env
fi

echo ""
echo "[3/7] Generating application key..."
php artisan key:generate

echo ""
echo "[4/7] Running migrations..."
php artisan migrate --force
if [ $? -ne 0 ]; then
    echo "Error: Migration failed. Please check your database configuration in .env"
    exit 1
fi

echo ""
echo "[5/7] Seeding database..."
php artisan db:seed --force

echo ""
echo "[6/7] Publishing Sanctum configuration..."
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider" --force

echo ""
echo "[7/7] Clearing cache..."
php artisan config:clear
php artisan cache:clear
php artisan route:clear

echo ""
echo "========================================"
echo "Setup completed successfully!"
echo "========================================"
echo ""
echo "Demo Credentials:"
echo "  Admin: admin@restaurant.com / admin123"
echo "  Customer: nguyen.vana@email.com / password123"
echo ""
echo "To start the API server, run:"
echo "  php artisan serve"
echo ""
echo "API will be available at: http://localhost:8000"
echo ""
