# Restaurant Management System API Documentation

**Student ID:** 2251172238

## Base URL
```
http://localhost:8000/api
```

## Table of Contents
1. [Authentication](#authentication)
2. [Customer Management](#customer-management)
3. [Menu Management](#menu-management)
4. [Reservation Management](#reservation-management)
5. [Table Management](#table-management)

---

## Authentication

### 1. Register Customer
**Endpoint:** `POST /auth/register`

**Request Body:**
```json
{
  "email": "customer@example.com",
  "password": "password123",
  "full_name": "Nguyễn Văn A",
  "phone_number": "0123456789",
  "address": "123 Đường ABC"
}
```

**Response (201):**
```json
{
  "success": true,
  "message": "Registration successful",
  "data": {
    "customer": {
      "id": 1,
      "email": "customer@example.com",
      "full_name": "Nguyễn Văn A",
      "phone_number": "0123456789",
      "address": "123 Đường ABC",
      "loyalty_points": 0,
      "is_active": true,
      "is_admin": false,
      "created_at": "2024-01-01T00:00:00.000000Z",
      "updated_at": "2024-01-01T00:00:00.000000Z"
    },
    "token": "1|abcdef..."
  }
}
```

### 2. Login
**Endpoint:** `POST /auth/login`

**Request Body:**
```json
{
  "email": "nguyen.vana@email.com",
  "password": "password123"
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "customer": {
      "id": 2,
      "email": "nguyen.vana@email.com",
      "full_name": "Nguyễn Văn A",
      "phone_number": "0912345678",
      "address": "45 Nguyễn Huệ, Q1, HCMC",
      "loyalty_points": 1500,
      "is_active": true,
      "is_admin": false
    },
    "token": "2|xyz123...",
    "student_id": "2251172238"
  }
}
```

### 3. Logout
**Endpoint:** `POST /auth/logout`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Logged out successfully"
}
```

### 4. Get Current User
**Endpoint:** `GET /auth/me`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 2,
    "email": "nguyen.vana@email.com",
    "full_name": "Nguyễn Văn A",
    "phone_number": "0912345678",
    "address": "45 Nguyễn Huệ, Q1, HCMC",
    "loyalty_points": 1500,
    "is_active": true,
    "is_admin": false
  }
}
```

---

## Customer Management

### 1. Get All Customers (Admin Only)
**Endpoint:** `GET /customers`

**Headers:**
```
Authorization: Bearer {admin_token}
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "email": "admin@restaurant.com",
        "full_name": "Admin User",
        "phone_number": "0901234567",
        "address": "123 Admin Street, HCMC",
        "loyalty_points": 0,
        "is_active": true,
        "is_admin": true
      }
    ],
    "per_page": 15,
    "total": 5
  }
}
```

### 2. Get Customer by ID
**Endpoint:** `GET /customers/{id}`

**Headers:**
```
Authorization: Bearer {token}
```

**Notes:** Admin can view any customer. Regular customers can only view their own profile.

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 2,
    "email": "nguyen.vana@email.com",
    "full_name": "Nguyễn Văn A",
    "phone_number": "0912345678",
    "address": "45 Nguyễn Huệ, Q1, HCMC",
    "loyalty_points": 1500,
    "is_active": true,
    "is_admin": false
  }
}
```

### 3. Update Customer
**Endpoint:** `PUT /customers/{id}`

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "full_name": "Nguyễn Văn A Updated",
  "phone_number": "0987654321",
  "address": "New Address"
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Customer updated successfully",
  "data": {
    "id": 2,
    "email": "nguyen.vana@email.com",
    "full_name": "Nguyễn Văn A Updated",
    "phone_number": "0987654321",
    "address": "New Address",
    "loyalty_points": 1500,
    "is_active": true,
    "is_admin": false
  }
}
```

### 4. Get Customer Reservations
**Endpoint:** `GET /customers/{id}/reservations`

**Headers:**
```
Authorization: Bearer {token}
```

**Query Parameters:**
- `status` (optional): Filter by reservation status (pending, confirmed, seated, completed, cancelled, no_show)
- `page` (optional): Page number for pagination
- `limit` (optional): Items per page

**Response (200):**
```json
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "customer_id": 2,
        "reservation_number": "RES-20240101-001",
        "reservation_date": "2024-01-15T19:00:00.000000Z",
        "number_of_guests": 2,
        "table_number": "T05",
        "status": "confirmed",
        "special_requests": "Bàn gần cửa sổ",
        "subtotal": "210000.00",
        "service_charge": "21000.00",
        "discount": "0.00",
        "total": "231000.00",
        "payment_method": null,
        "payment_status": "pending",
        "reservation_items": [
          {
            "id": 1,
            "reservation_id": 1,
            "menu_item_id": 4,
            "quantity": 2,
            "price": "80000.00",
            "menu_item": {
              "id": 4,
              "name": "Phở Bò",
              "description": "Traditional Vietnamese beef noodle soup",
              "category": "Soup",
              "price": "80000.00"
            }
          }
        ]
      }
    ],
    "per_page": 15,
    "total": 3
  }
}
```

---

## Menu Management

### 1. Get All Menu Items (Public)
**Endpoint:** `GET /menu-items`

**Query Parameters:**
- `page` (optional): Page number
- `limit` (optional): Items per page
- `search` (optional): Search in name and description
- `category` (optional): Filter by category (Appetizer, Main Course, Dessert, Beverage, Soup)
- `vegetarian_only` (optional): true/false
- `spicy_only` (optional): true/false
- `available_only` (optional): true/false

**Example:** `GET /menu-items?category=Main Course&vegetarian_only=true&page=1&limit=10`

**Response (200):**
```json
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 4,
        "name": "Phở Bò",
        "description": "Traditional Vietnamese beef noodle soup",
        "category": "Soup",
        "price": "80000.00",
        "image_url": "https://example.com/pho-bo.jpg",
        "preparation_time": 15,
        "is_vegetarian": false,
        "is_spicy": false,
        "is_available": true,
        "rating": "4.90",
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z"
      }
    ],
    "per_page": 15,
    "total": 20
  }
}
```

### 2. Get Menu Item by ID (Public)
**Endpoint:** `GET /menu-items/{id}`

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 4,
    "name": "Phở Bò",
    "description": "Traditional Vietnamese beef noodle soup",
    "category": "Soup",
    "price": "80000.00",
    "image_url": "https://example.com/pho-bo.jpg",
    "preparation_time": 15,
    "is_vegetarian": false,
    "is_spicy": false,
    "is_available": true,
    "rating": "4.90"
  }
}
```

### 3. Search Menu Items (Public)
**Endpoint:** `GET /menu-items/search`

Same as GET /menu-items with query parameters.

### 4. Create Menu Item (Admin Only)
**Endpoint:** `POST /menu-items`

**Headers:**
```
Authorization: Bearer {admin_token}
```

**Request Body:**
```json
{
  "name": "Phở Bò",
  "description": "Phở bò truyền thống",
  "category": "Main Course",
  "price": 80000,
  "preparation_time": 15,
  "is_vegetarian": false,
  "is_spicy": false,
  "image_url": "https://example.com/pho.jpg"
}
```

**Response (201):**
```json
{
  "success": true,
  "message": "Menu item created successfully",
  "data": {
    "id": 21,
    "name": "Phở Bò",
    "description": "Phở bò truyền thống",
    "category": "Main Course",
    "price": "80000.00",
    "image_url": "https://example.com/pho.jpg",
    "preparation_time": 15,
    "is_vegetarian": false,
    "is_spicy": false,
    "is_available": true,
    "rating": "0.00"
  }
}
```

### 5. Update Menu Item (Admin Only)
**Endpoint:** `PUT /menu-items/{id}`

**Headers:**
```
Authorization: Bearer {admin_token}
```

**Request Body:**
```json
{
  "name": "Phở Bò Đặc Biệt",
  "price": 90000,
  "is_available": true
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Menu item updated successfully",
  "data": {
    "id": 4,
    "name": "Phở Bò Đặc Biệt",
    "price": "90000.00",
    "is_available": true
  }
}
```

### 6. Delete Menu Item (Admin Only)
**Endpoint:** `DELETE /menu-items/{id}`

**Headers:**
```
Authorization: Bearer {admin_token}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Menu item deleted successfully"
}
```

**Error (400):**
```json
{
  "success": false,
  "message": "Cannot delete menu item: it is part of active reservations"
}
```

---

## Reservation Management

### 1. Create Reservation
**Endpoint:** `POST /reservations`

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "reservation_date": "2024-01-15T19:00:00Z",
  "number_of_guests": 4,
  "special_requests": "Bàn gần cửa sổ"
}
```

**Response (201):**
```json
{
  "success": true,
  "message": "Reservation created successfully",
  "data": {
    "id": 11,
    "customer_id": 2,
    "reservation_number": "RES-20240101-011",
    "reservation_date": "2024-01-15T19:00:00.000000Z",
    "number_of_guests": 4,
    "table_number": null,
    "status": "pending",
    "special_requests": "Bàn gần cửa sổ",
    "subtotal": "0.00",
    "service_charge": "0.00",
    "discount": "0.00",
    "total": "0.00",
    "payment_method": null,
    "payment_status": "pending"
  }
}
```

### 2. Get Reservation by ID
**Endpoint:** `GET /reservations/{id}`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "customer_id": 2,
    "reservation_number": "RES-20240101-001",
    "reservation_date": "2024-01-15T19:00:00.000000Z",
    "number_of_guests": 2,
    "table_number": "T05",
    "status": "confirmed",
    "subtotal": "210000.00",
    "service_charge": "21000.00",
    "total": "231000.00",
    "customer": {
      "id": 2,
      "full_name": "Nguyễn Văn A",
      "email": "nguyen.vana@email.com"
    },
    "reservation_items": [
      {
        "id": 1,
        "quantity": 2,
        "price": "80000.00",
        "menu_item": {
          "id": 4,
          "name": "Phở Bò",
          "price": "80000.00"
        }
      }
    ]
  }
}
```

### 3. Add Items to Reservation
**Endpoint:** `POST /reservations/{id}/items`

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "menu_item_id": 1,
  "quantity": 2
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Item added to reservation",
  "data": {
    "reservation_item": {
      "id": 10,
      "reservation_id": 11,
      "menu_item_id": 1,
      "quantity": 2,
      "price": "45000.00",
      "menu_item": {
        "id": 1,
        "name": "Gỏi Cuốn",
        "price": "45000.00"
      }
    },
    "reservation": {
      "id": 11,
      "subtotal": "90000.00",
      "service_charge": "9000.00",
      "total": "99000.00"
    }
  }
}
```

### 4. Confirm Reservation (Admin Only)
**Endpoint:** `PUT /reservations/{id}/confirm`

**Headers:**
```
Authorization: Bearer {admin_token}
```

**Request Body:**
```json
{
  "table_number": "T01"
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Reservation confirmed",
  "data": {
    "id": 11,
    "status": "confirmed",
    "table_number": "T01"
  }
}
```

**Error (400):**
```json
{
  "success": false,
  "message": "Table is not available"
}
```

### 5. Process Payment (Admin Only)
**Endpoint:** `POST /reservations/{id}/pay`

**Headers:**
```
Authorization: Bearer {admin_token}
```

**Request Body:**
```json
{
  "payment_method": "card",
  "use_loyalty_points": true,
  "loyalty_points_to_use": 500
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Payment processed successfully",
  "data": {
    "reservation": {
      "id": 1,
      "status": "completed",
      "payment_status": "paid",
      "payment_method": "card",
      "subtotal": "210000.00",
      "service_charge": "21000.00",
      "discount": "50000.00",
      "total": "181000.00"
    },
    "earned_points": 1810,
    "remaining_points": 2810
  }
}
```

**Notes:**
- 1 loyalty point = 1000đ discount
- Maximum discount: 50% of total
- Earn 1% of final total as loyalty points
- Reservation status must be "seated" before payment
- Table is automatically freed after payment

### 6. Cancel Reservation
**Endpoint:** `DELETE /reservations/{id}`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Reservation cancelled successfully"
}
```

**Notes:**
- Customers can cancel reservations with status "pending" or "confirmed"
- Admins can cancel any reservation
- If table was assigned, it will be freed

---

## Table Management

### 1. Get All Tables
**Endpoint:** `GET /tables`

**Headers:**
```
Authorization: Bearer {token}
```

**Query Parameters:**
- `available_only` (optional): true/false

**Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "table_number": "T01",
      "capacity": 2,
      "is_available": true,
      "created_at": "2024-01-01T00:00:00.000000Z",
      "updated_at": "2024-01-01T00:00:00.000000Z"
    },
    {
      "id": 2,
      "table_number": "T02",
      "capacity": 2,
      "is_available": true
    }
  ]
}
```

### 2. Create Table (Admin Only)
**Endpoint:** `POST /tables`

**Headers:**
```
Authorization: Bearer {admin_token}
```

**Request Body:**
```json
{
  "table_number": "T09",
  "capacity": 4
}
```

**Response (201):**
```json
{
  "success": true,
  "message": "Table created successfully",
  "data": {
    "id": 9,
    "table_number": "T09",
    "capacity": 4,
    "is_available": true
  }
}
```

### 3. Update Table (Admin Only)
**Endpoint:** `PUT /tables/{id}`

**Headers:**
```
Authorization: Bearer {admin_token}
```

**Request Body:**
```json
{
  "capacity": 6,
  "is_available": true
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Table updated successfully",
  "data": {
    "id": 1,
    "table_number": "T01",
    "capacity": 6,
    "is_available": true
  }
}
```

### 4. Delete Table (Admin Only)
**Endpoint:** `DELETE /tables/{id}`

**Headers:**
```
Authorization: Bearer {admin_token}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Table deleted successfully"
}
```

**Error (400):**
```json
{
  "success": false,
  "message": "Cannot delete table: it is currently in use"
}
```

---

## Error Responses

### 400 Bad Request
```json
{
  "success": false,
  "message": "Validation error",
  "errors": {
    "email": ["The email field is required."],
    "password": ["The password must be at least 6 characters."]
  }
}
```

### 401 Unauthorized
```json
{
  "success": false,
  "message": "Unauthenticated"
}
```

### 403 Forbidden
```json
{
  "success": false,
  "message": "Unauthorized. Admin access required."
}
```

### 404 Not Found
```json
{
  "success": false,
  "message": "Resource not found"
}
```

### 500 Internal Server Error
```json
{
  "success": false,
  "message": "Internal server error"
}
```

---

## Demo Credentials

### Admin Account
- Email: admin@restaurant.com
- Password: admin123

### Customer Accounts
- Email: nguyen.vana@email.com
- Password: password123

- Email: tran.thib@email.com
- Password: password123

---

## Business Rules

1. **Loyalty Points:**
   - Earn 1% of total as loyalty points after payment
   - 1 point = 1000đ discount
   - Maximum discount: 50% of total

2. **Service Charge:**
   - 10% of subtotal

3. **Reservation Number:**
   - Auto-generated: RES-YYYYMMDD-XXX

4. **Reservation Status Flow:**
   - pending → confirmed → seated → completed
   - Can be cancelled at pending or confirmed stage

5. **Table Assignment:**
   - Table capacity must be >= number of guests
   - Table becomes unavailable when assigned to confirmed reservation
   - Table freed when reservation is completed or cancelled

6. **Menu Item Deletion:**
   - Cannot delete if item is in active (non-completed) reservations

7. **Table Deletion:**
   - Cannot delete if table is currently in use
