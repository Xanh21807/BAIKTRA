@echo off
echo ========================================
echo Restaurant Management System Setup
echo Student ID: 2251172238
echo ========================================
echo.

echo [1/7] Installing Laravel dependencies...
cd web_api_2251172238
call composer install
if %errorlevel% neq 0 (
    echo Error: Composer install failed
    pause
    exit /b 1
)

echo.
echo [2/7] Copying environment file...
if not exist .env (
    copy .env.example .env
)

echo.
echo [3/7] Generating application key...
call php artisan key:generate

echo.
echo [4/7] Running migrations...
call php artisan migrate --force
if %errorlevel% neq 0 (
    echo Error: Migration failed. Please check your database configuration in .env
    pause
    exit /b 1
)

echo.
echo [5/7] Seeding database...
call php artisan db:seed --force

echo.
echo [6/7] Publishing Sanctum configuration...
call php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider" --force

echo.
echo [7/7] Clearing cache...
call php artisan config:clear
call php artisan cache:clear
call php artisan route:clear

echo.
echo ========================================
echo Setup completed successfully!
echo ========================================
echo.
echo Demo Credentials:
echo   Admin: admin@restaurant.com / admin123
echo   Customer: nguyen.vana@email.com / password123
echo.
echo To start the API server, run:
echo   php artisan serve
echo.
echo API will be available at: http://localhost:8000
echo.
pause
