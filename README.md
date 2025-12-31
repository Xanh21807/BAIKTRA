# Restaurant Management System

**Student ID:** 2251172238  
**Project:** RESTful API + Flutter Client App for Restaurant Management

---

## 📁 Project Structure

```
📦 Webapi/
├── 📂 web_api_2251172238/          # Laravel API Backend
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/        # API Controllers
│   │   │   └── Middleware/         # Admin Authorization
│   │   └── Models/                 # Eloquent Models
│   ├── database/
│   │   ├── migrations/             # Database Schema
│   │   └── seeders/                # Sample Data
│   ├── routes/
│   │   └── api.php                 # API Routes
│   ├── API_DOCUMENTATION.md        # Complete API Docs
│   └── SETUP_GUIDE.md              # Setup Instructions
│
└── 📂 flutter_app_2251172238/      # Flutter Client App
    ├── lib/
    │   ├── config/                 # API Configuration
    │   ├── models/                 # Data Models
    │   ├── services/               # API Services
    │   └── screens/                # UI Screens
    └── README.md
```

---

## 🎯 Features Implemented

### ✅ Backend API (Laravel 11)

#### Database (10 điểm)
- 5 tables: customers, menu_items, tables, reservations, reservation_items
- Complete relationships with foreign keys
- Seeders with realistic Vietnamese restaurant data

#### Authentication & Authorization (20 điểm)
- Register/Login with Laravel Sanctum
- **Student ID (2251172238)** returned in login response ✨
- JWT token-based authentication
- Admin role authorization middleware

#### Customer Management (5 điểm)
- List all customers (admin only)
- Get customer profile
- Update customer info
- Get customer reservations with filters

#### Menu Management (12 điểm)
- Public menu listing with advanced filters:
  - Search by name/description
  - Filter by category (Appetizer, Soup, Main Course, Dessert, Beverage)
  - Filter vegetarian/spicy/available items
  - Pagination support
- CRUD operations (admin only)
- Prevent deletion of items in active reservations

#### Reservation Management (25 điểm)
- Create reservation (auto-generate reservation number)
- Add/update items in reservation
- Confirm reservation with table assignment (admin)
- Process payment with:
  - Loyalty points redemption (1 point = 1000đ)
  - Automatic service charge calculation (10%)
  - Earn points (1% of total)
  - Transaction support
- Cancel reservation with table release
- Complete reservation workflow: pending → confirmed → seated → completed

#### Table Management (5 điểm)
- List available tables
- CRUD operations (admin only)
- Capacity validation
- Prevent deletion of occupied tables

#### Error Handling & Validation (3 điểm)
- Global error handling
- Input validation with detailed error messages
- Database transactions for payment processing

### ✅ Flutter Client App (20 điểm)

#### Login Screen (5 điểm)
- Beautiful modern UI
- Form validation
- Error handling
- Demo credentials displayed

#### Menu List Screen (10 điểm)
- Grid/List view of menu items
- Category chip filters
- Vegetarian/Spicy toggle filters
- Pull-to-refresh
- Loading states
- Vietnamese labels and pricing

#### Menu Detail Screen (5 điểm)
- Full item information
- Image display with fallback
- Preparation time
- Rating display
- Category badges
- Vegetarian/Spicy indicators

---

## 🚀 Quick Start

### Prerequisites
- PHP 8.1+, Composer, MySQL
- Flutter SDK 3.0+
- Android Studio / Xcode

### 1. Setup Laravel API

```bash
cd web_api_2251172238
composer install
cp .env.example .env
# Configure database in .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

API runs at: `http://localhost:8000`

### 2. Setup Flutter App

```bash
cd flutter_app_2251172238
flutter pub get
# Update API URL in lib/config/api_config.dart
flutter run
```

---

## 🔐 Demo Credentials

### Admin Account
```
Email: admin@restaurant.com
Password: admin123
```

### Customer Accounts
```
Email: nguyen.vana@email.com
Password: password123
Loyalty Points: 1500
```

---

## 📚 Documentation

- **[API_DOCUMENTATION.md](web_api_2251172238/API_DOCUMENTATION.md)** - Complete API reference
- **[SETUP_GUIDE.md](web_api_2251172238/SETUP_GUIDE.md)** - Detailed setup instructions
- **[Flutter README](flutter_app_2251172238/README.md)** - Flutter app guide

---

## 🗄️ Database Schema

### customers
- Authentication and profile info
- Loyalty points system
- Admin flag

### menu_items
- 20 sample Vietnamese dishes
- Categories, pricing, dietary info
- Ratings and preparation time

### tables
- 8 tables with varying capacities (2-8 people)
- Availability tracking

### reservations
- Complete booking lifecycle
- Auto-generated reservation numbers (RES-YYYYMMDD-XXX)
- Payment and loyalty points integration

### reservation_items
- Many-to-many relationship
- Price snapshot at order time

---

## 🎨 Sample Data

- **5 Customers** (1 admin, 4 regular)
- **20 Menu Items** across all categories:
  - 3 Appetizers (Gỏi Cuốn, Chả Giò, Gỏi Ngó Sen)
  - 3 Soups (Phở Bò, Phở Gà, Bún Riêu)
  - 6 Main Courses (Cơm Tấm, Bún Bò Huế, etc.)
  - 3 Desserts (Chè Ba Màu, Bánh Flan, Chè Thái)
  - 5 Beverages (Cà Phê, Trà, Nước Chanh, etc.)
- **8 Restaurant Tables** (T01-T08)
- **10 Sample Reservations** with various statuses

---

## 💡 Key Technical Highlights

1. **Auto-generated Reservation Numbers:** Format RES-YYYYMMDD-XXX
2. **Loyalty Points System:** Earn 1%, redeem at 1 point = 1000đ
3. **Service Charge:** Auto-calculated at 10% of subtotal
4. **Transaction Safety:** Database transactions for payment processing
5. **Smart Filtering:** Multi-parameter search for menu items
6. **Role-based Access:** Admin vs Customer permissions
7. **Responsive Flutter UI:** Material Design 3 with Vietnamese localization

---

## 📱 API Endpoints Summary

### Public
- `POST /api/auth/register`
- `POST /api/auth/login` ⭐ Returns student_id: "2251172238"
- `GET /api/menu-items`

### Authenticated
- `GET /api/auth/me`
- `POST /api/reservations`
- `POST /api/reservations/{id}/items`
- `GET /api/customers/{id}/reservations`

### Admin Only
- `POST /api/menu-items`
- `PUT /api/reservations/{id}/confirm`
- `POST /api/reservations/{id}/pay`
- Table & Customer management

See [API_DOCUMENTATION.md](web_api_2251172238/API_DOCUMENTATION.md) for complete details.

---

## ✅ Requirements Checklist

- [x] Database với 5 bảng và relationships
- [x] Migrations và Seeders
- [x] Authentication (Register, Login với student_id)
- [x] Authorization (Admin middleware)
- [x] Customer Management API
- [x] Menu Management API với filters
- [x] Reservation Management API đầy đủ
- [x] Table Management API
- [x] Loyalty Points System
- [x] Payment Processing với transactions
- [x] Error Handling & Validation
- [x] Flutter Login Screen
- [x] Flutter Menu List với filters
- [x] Flutter Menu Detail
- [x] API Documentation
- [x] Setup Guide

---

## 📞 Testing

### Test API with cURL:

```bash
# Login
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"nguyen.vana@email.com","password":"password123"}'

# Get Menu
curl http://localhost:8000/api/menu-items?category=Main+Course&vegetarian_only=false
```

### Test Flutter App:
1. Start API server
2. Run Flutter app
3. Login with demo account
4. Browse and filter menu items
5. View item details

---

## 🏆 Project Highlights

- ✨ Complete RESTful API with proper HTTP methods
- ✨ Comprehensive error handling and validation
- ✨ Real Vietnamese restaurant data and pricing
- ✨ Beautiful, responsive Flutter UI
- ✨ Production-ready code structure
- ✨ Detailed documentation

---

**Developed for:** Web API Course  
**Technology Stack:** Laravel 11, Flutter 3, MySQL, Laravel Sanctum  
**Student ID:** 2251172238
