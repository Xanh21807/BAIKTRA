# Restaurant Management System - Setup Guide

**Student ID:** 2251172238

## Project Structure

```
web_api_2251172238/          # Laravel API Backend
flutter_app_2251172238/      # Flutter Client App
```

---

## Part 1: Laravel API Backend Setup

### Prerequisites
- PHP >= 8.1
- Composer
- MySQL/MariaDB
- Laravel 11

### Installation Steps

1. **Navigate to API directory:**
   ```bash
   cd web_api_2251172238
   ```

2. **Install dependencies:**
   ```bash
   composer install
   ```

3. **Configure environment:**
   - Copy `.env.example` to `.env`
   - Update database credentials in `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=restaurant_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate application key:**
   ```bash
   php artisan key:generate
   ```

5. **Run migrations:**
   ```bash
   php artisan migrate
   ```

6. **Seed database:**
   ```bash
   php artisan db:seed
   ```

7. **Install Laravel Sanctum (if not installed):**
   ```bash
   php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
   ```

8. **Start development server:**
   ```bash
   php artisan serve
   ```

   API will be available at: `http://localhost:8000`

### Test the API

1. **Login as customer:**
   ```bash
   curl -X POST http://localhost:8000/api/auth/login \
     -H "Content-Type: application/json" \
     -d '{
       "email": "nguyen.vana@email.com",
       "password": "password123"
     }'
   ```

2. **Get menu items:**
   ```bash
   curl http://localhost:8000/api/menu-items
   ```

---

## Part 2: Flutter Client App Setup

### Prerequisites
- Flutter SDK >= 3.0.0
- Dart SDK >= 3.0.0
- Android Studio / VS Code with Flutter extensions
- Android Emulator / iOS Simulator / Physical Device

### Installation Steps

1. **Navigate to Flutter app directory:**
   ```bash
   cd flutter_app_2251172238
   ```

2. **Install dependencies:**
   ```bash
   flutter pub get
   ```

3. **Configure API endpoint:**
   
   Open `lib/config/api_config.dart` and update the base URL:
   
   - For **Android Emulator:**
     ```dart
     static const String baseUrl = 'http://10.0.2.2:8000/api';
     ```
   
   - For **iOS Simulator:**
     ```dart
     static const String baseUrl = 'http://localhost:8000/api';
     ```
   
   - For **Physical Device:**
     ```dart
     static const String baseUrl = 'http://YOUR_COMPUTER_IP:8000/api';
     ```
     
     Find your IP:
     - Windows: `ipconfig`
     - Mac/Linux: `ifconfig` or `ip addr`

4. **Run the app:**
   ```bash
   flutter run
   ```

5. **Login with demo credentials:**
   - Email: `nguyen.vana@email.com`
   - Password: `password123`

---

## Database Schema

### Tables Created:
1. **customers** - Customer accounts with authentication
2. **menu_items** - Restaurant menu with 20 sample items
3. **tables** - 8 restaurant tables with various capacities
4. **reservations** - 10 sample reservations
5. **reservation_items** - Items ordered in each reservation

### Seeded Data:
- **5 Customers** (1 admin, 4 regular customers)
- **20 Menu Items** (across all categories)
- **8 Tables** (capacities from 2 to 8)
- **10 Reservations** (with various statuses and items)

---

## Demo Accounts

### Admin Account
- Email: `admin@restaurant.com`
- Password: `admin123`
- Access: Full API access, can manage menu, tables, confirm reservations

### Customer Accounts
1. Email: `nguyen.vana@email.com` | Password: `password123` | Points: 1500
2. Email: `tran.thib@email.com` | Password: `password123` | Points: 2000
3. Email: `le.vanc@email.com` | Password: `password123` | Points: 500
4. Email: `pham.thid@email.com` | Password: `password123` | Points: 3000

---

## API Endpoints Summary

### Public Endpoints (No Auth Required)
- `POST /api/auth/register` - Register new customer
- `POST /api/auth/login` - Login
- `GET /api/menu-items` - List menu items
- `GET /api/menu-items/{id}` - Get menu item details

### Authenticated Endpoints (Requires Bearer Token)
- `POST /api/auth/logout` - Logout
- `GET /api/auth/me` - Get current user
- `GET /api/customers/{id}` - Get customer profile
- `PUT /api/customers/{id}` - Update customer profile
- `GET /api/customers/{id}/reservations` - Get customer reservations
- `POST /api/reservations` - Create reservation
- `POST /api/reservations/{id}/items` - Add items to reservation
- `DELETE /api/reservations/{id}` - Cancel reservation
- `GET /api/tables` - List tables

### Admin Only Endpoints
- `GET /api/customers` - List all customers
- `POST /api/menu-items` - Create menu item
- `PUT /api/menu-items/{id}` - Update menu item
- `DELETE /api/menu-items/{id}` - Delete menu item
- `PUT /api/reservations/{id}/confirm` - Confirm reservation
- `POST /api/reservations/{id}/pay` - Process payment
- `POST /api/tables` - Create table
- `PUT /api/tables/{id}` - Update table
- `DELETE /api/tables/{id}` - Delete table

---

## Flutter App Features

### 1. Login Screen
- Email and password authentication
- Form validation
- Error handling
- Demo credentials displayed

### 2. Menu List Screen
- Display all available menu items
- Category filtering (Appetizer, Soup, Main Course, Dessert, Beverage)
- Filter by vegetarian/spicy
- Pull to refresh
- Tap to view details

### 3. Menu Detail Screen
- Full item information
- Image display (with placeholder)
- Category, price, rating
- Preparation time
- Vegetarian/spicy indicators
- Description

---

## Testing the System

### 1. Test Authentication
```bash
# Register new customer
POST /api/auth/register

# Login
POST /api/auth/login
```

### 2. Test Menu Management (as Admin)
```bash
# Create menu item
POST /api/menu-items

# Update menu item
PUT /api/menu-items/1

# Delete menu item
DELETE /api/menu-items/1
```

### 3. Test Reservation Flow
```bash
# 1. Create reservation
POST /api/reservations

# 2. Add items
POST /api/reservations/1/items

# 3. Confirm reservation (admin)
PUT /api/reservations/1/confirm

# 4. Process payment (admin)
POST /api/reservations/1/pay
```

### 4. Test Flutter App
1. Launch app
2. Login with demo credentials
3. Browse menu items
4. Filter by category/vegetarian/spicy
5. View item details

---

## Project Features Checklist

### Database (10 points)
- ✅ 5 tables with proper relationships
- ✅ Foreign key constraints
- ✅ Seeders with sample data

### Authentication (20 points)
- ✅ Register endpoint
- ✅ Login endpoint (with student_id in response)
- ✅ Authentication middleware
- ✅ Admin authorization middleware

### Customer API (5 points)
- ✅ List customers (admin)
- ✅ Get customer by ID
- ✅ Update customer
- ✅ Get current user
- ✅ Get customer reservations

### Menu API (12 points)
- ✅ List menu items with filters
- ✅ Get menu item by ID
- ✅ Create menu item (admin)
- ✅ Update menu item (admin)
- ✅ Delete menu item (admin)
- ✅ Search menu items

### Reservation API (25 points)
- ✅ Create reservation
- ✅ Add items to reservation
- ✅ Confirm reservation (admin)
- ✅ Get reservation by ID
- ✅ Get customer reservations
- ✅ Process payment with loyalty points
- ✅ Cancel reservation

### Table API (5 points)
- ✅ List tables
- ✅ Create table (admin)
- ✅ Update table (admin)
- ✅ Delete table (admin)

### Error Handling (3 points)
- ✅ Global error handling
- ✅ Input validation
- ✅ Database transactions

### Flutter App (20 points)
- ✅ Login screen
- ✅ Menu list screen with filters
- ✅ Menu detail screen

---

## Troubleshooting

### Laravel Issues

**Migration errors:**
```bash
php artisan migrate:fresh --seed
```

**Permission errors:**
```bash
chmod -R 775 storage bootstrap/cache
```

**Clear cache:**
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

### Flutter Issues

**Package errors:**
```bash
flutter clean
flutter pub get
```

**Connection refused:**
- Check API is running
- Verify API URL in `api_config.dart`
- For Android emulator, use `10.0.2.2` instead of `localhost`

**CORS errors:**
- Add CORS middleware if needed (already handled in Laravel)

---

## Additional Notes

1. **Student ID:** 2251172238 is hardcoded in the login response as required
2. **Loyalty Points:** 1 point = 1000đ, earn 1% of total after payment
3. **Service Charge:** Automatically calculated as 10% of subtotal
4. **Reservation Number:** Auto-generated in format RES-YYYYMMDD-XXX
5. **API Documentation:** See `API_DOCUMENTATION.md` for detailed endpoint information

---

## Support

For issues or questions, refer to:
- Laravel Documentation: https://laravel.com/docs
- Flutter Documentation: https://flutter.dev/docs
- API Documentation: `API_DOCUMENTATION.md`
