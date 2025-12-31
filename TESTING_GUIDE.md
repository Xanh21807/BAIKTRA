# API Testing Checklist

**Student ID:** 2251172238

## ✅ Authentication Tests

### Register
```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "email": "test@example.com",
    "password": "password123",
    "full_name": "Test User",
    "phone_number": "0123456789",
    "address": "Test Address"
  }'
```
**Expected:** 201 Created, returns customer and token

### Login (Customer)
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "nguyen.vana@email.com",
    "password": "password123"
  }'
```
**Expected:** 200 OK, returns customer, token, and **student_id: "2251172238"** ⭐

### Login (Admin)
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@restaurant.com",
    "password": "admin123"
  }'
```
**Expected:** 200 OK, returns admin user with is_admin: true

### Get Current User
```bash
curl -X GET http://localhost:8000/api/auth/me \
  -H "Authorization: Bearer YOUR_TOKEN"
```
**Expected:** 200 OK, returns current user info

---

## ✅ Menu Tests

### Get All Menu Items (Public)
```bash
curl http://localhost:8000/api/menu-items
```
**Expected:** 200 OK, paginated list of 20 menu items

### Filter by Category
```bash
curl "http://localhost:8000/api/menu-items?category=Main%20Course"
```
**Expected:** 200 OK, only Main Course items

### Filter Vegetarian
```bash
curl "http://localhost:8000/api/menu-items?vegetarian_only=true"
```
**Expected:** 200 OK, only vegetarian items

### Search Menu
```bash
curl "http://localhost:8000/api/menu-items?search=pho"
```
**Expected:** 200 OK, items with "pho" in name or description

### Get Menu Item by ID
```bash
curl http://localhost:8000/api/menu-items/4
```
**Expected:** 200 OK, Phở Bò details

### Create Menu Item (Admin Only)
```bash
curl -X POST http://localhost:8000/api/menu-items \
  -H "Authorization: Bearer ADMIN_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Bún Chả",
    "description": "Grilled pork with vermicelli",
    "category": "Main Course",
    "price": 65000,
    "preparation_time": 20,
    "is_vegetarian": false,
    "is_spicy": false
  }'
```
**Expected:** 201 Created, new menu item

### Update Menu Item (Admin Only)
```bash
curl -X PUT http://localhost:8000/api/menu-items/4 \
  -H "Authorization: Bearer ADMIN_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "price": 85000
  }'
```
**Expected:** 200 OK, updated item

### Delete Menu Item (Admin Only)
```bash
curl -X DELETE http://localhost:8000/api/menu-items/21 \
  -H "Authorization: Bearer ADMIN_TOKEN"
```
**Expected:** 200 OK if no active reservations, 400 if in use

---

## ✅ Customer Tests

### Get All Customers (Admin Only)
```bash
curl http://localhost:8000/api/customers \
  -H "Authorization: Bearer ADMIN_TOKEN"
```
**Expected:** 200 OK, paginated list of customers

### Get Customer by ID
```bash
curl http://localhost:8000/api/customers/2 \
  -H "Authorization: Bearer YOUR_TOKEN"
```
**Expected:** 200 OK for admin or self, 403 for others

### Update Customer
```bash
curl -X PUT http://localhost:8000/api/customers/2 \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "full_name": "Updated Name",
    "phone_number": "0987654321"
  }'
```
**Expected:** 200 OK for admin or self

### Get Customer Reservations
```bash
curl http://localhost:8000/api/customers/2/reservations \
  -H "Authorization: Bearer YOUR_TOKEN"
```
**Expected:** 200 OK, list of customer's reservations with items

---

## ✅ Reservation Tests

### Create Reservation
```bash
curl -X POST http://localhost:8000/api/reservations \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "reservation_date": "2024-12-31T19:00:00Z",
    "number_of_guests": 4,
    "special_requests": "Window seat"
  }'
```
**Expected:** 201 Created, reservation with auto-generated number

### Add Items to Reservation
```bash
curl -X POST http://localhost:8000/api/reservations/11/items \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "menu_item_id": 4,
    "quantity": 2
  }'
```
**Expected:** 200 OK, updated totals (subtotal, service_charge, total)

### Get Reservation Details
```bash
curl http://localhost:8000/api/reservations/1 \
  -H "Authorization: Bearer YOUR_TOKEN"
```
**Expected:** 200 OK, reservation with items and customer info

### Confirm Reservation (Admin Only)
```bash
curl -X PUT http://localhost:8000/api/reservations/11/confirm \
  -H "Authorization: Bearer ADMIN_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "table_number": "T01"
  }'
```
**Expected:** 200 OK, status changed to "confirmed", table marked unavailable

### Process Payment (Admin Only)
Note: Reservation must be in "seated" status first

```bash
curl -X POST http://localhost:8000/api/reservations/1/pay \
  -H "Authorization: Bearer ADMIN_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "payment_method": "card",
    "use_loyalty_points": true,
    "loyalty_points_to_use": 500
  }'
```
**Expected:** 200 OK, payment processed, loyalty points updated, table freed

### Cancel Reservation
```bash
curl -X DELETE http://localhost:8000/api/reservations/11 \
  -H "Authorization: Bearer YOUR_TOKEN"
```
**Expected:** 200 OK, status changed to "cancelled", table freed if assigned

---

## ✅ Table Tests

### Get All Tables
```bash
curl http://localhost:8000/api/tables \
  -H "Authorization: Bearer YOUR_TOKEN"
```
**Expected:** 200 OK, list of all tables

### Get Available Tables Only
```bash
curl "http://localhost:8000/api/tables?available_only=true" \
  -H "Authorization: Bearer YOUR_TOKEN"
```
**Expected:** 200 OK, only available tables

### Create Table (Admin Only)
```bash
curl -X POST http://localhost:8000/api/tables \
  -H "Authorization: Bearer ADMIN_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "table_number": "T09",
    "capacity": 4
  }'
```
**Expected:** 201 Created, new table

### Update Table (Admin Only)
```bash
curl -X PUT http://localhost:8000/api/tables/1 \
  -H "Authorization: Bearer ADMIN_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "capacity": 6
  }'
```
**Expected:** 200 OK, updated table

### Delete Table (Admin Only)
```bash
curl -X DELETE http://localhost:8000/api/tables/9 \
  -H "Authorization: Bearer ADMIN_TOKEN"
```
**Expected:** 200 OK if available, 400 if in use

---

## ✅ Error Handling Tests

### Invalid Email Format
```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "email": "invalid-email",
    "password": "password123",
    "full_name": "Test"
  }'
```
**Expected:** 422 Unprocessable Entity, validation errors

### Wrong Password
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "nguyen.vana@email.com",
    "password": "wrongpassword"
  }'
```
**Expected:** 422 Unprocessable Entity, credentials error

### Unauthorized Access
```bash
curl http://localhost:8000/api/customers \
  -H "Authorization: Bearer invalid_token"
```
**Expected:** 401 Unauthorized

### Admin Only Endpoint (as Customer)
```bash
curl http://localhost:8000/api/customers \
  -H "Authorization: Bearer CUSTOMER_TOKEN"
```
**Expected:** 403 Forbidden

### Non-existent Resource
```bash
curl http://localhost:8000/api/menu-items/9999
```
**Expected:** 404 Not Found

---

## ✅ Business Logic Tests

### Loyalty Points Calculation
1. Create reservation with items totaling 100,000đ
2. Service charge = 10,000đ (10%)
3. Total = 110,000đ
4. After payment: Earn 1,100 points (1% of 110,000)

### Loyalty Points Redemption
1. Customer has 5,000 points
2. Reservation total = 200,000đ
3. Use 5,000 points = 50,000đ discount (max 50% = 100,000đ)
4. Final total = 150,000đ

### Table Assignment
1. Confirm reservation with 4 guests
2. Assign table with capacity >= 4
3. Table becomes unavailable
4. After payment/cancellation, table becomes available again

### Reservation Number Generation
1. Create reservation on 2024-12-31
2. Expected format: RES-20241231-001
3. Next reservation same day: RES-20241231-002

---

## ✅ Flutter App Tests

### Manual Testing Steps

1. **Launch App**
   - App starts on Login screen
   - Demo credentials shown

2. **Login**
   - Enter: nguyen.vana@email.com / password123
   - Click Login button
   - Should navigate to Menu List screen

3. **Browse Menu**
   - See list of 20 menu items
   - Items show: name, price, image, vegetarian/spicy badges

4. **Filter by Category**
   - Tap "Main Course" chip
   - See only main course items

5. **Filter Vegetarian**
   - Open filter dialog
   - Enable "Vegetarian Only"
   - See only vegetarian items

6. **View Item Details**
   - Tap on any menu item
   - See full details: description, prep time, rating

7. **Pull to Refresh**
   - Pull down on menu list
   - List refreshes with latest data

---

## ✅ Database Verification

### Check Seeded Data
```sql
-- Count tables
SELECT COUNT(*) FROM customers;      -- Should be 5
SELECT COUNT(*) FROM menu_items;     -- Should be 20
SELECT COUNT(*) FROM tables;         -- Should be 8
SELECT COUNT(*) FROM reservations;   -- Should be 10

-- Check admin account
SELECT * FROM customers WHERE is_admin = 1;

-- Check menu categories
SELECT category, COUNT(*) FROM menu_items GROUP BY category;

-- Check reservations with items
SELECT r.*, COUNT(ri.id) as item_count
FROM reservations r
LEFT JOIN reservation_items ri ON r.id = ri.reservation_id
GROUP BY r.id;
```

---

## ✅ Complete Workflow Test

### Scenario: New Customer Makes a Reservation and Pays

1. **Register**
   ```
   POST /api/auth/register
   Email: newcustomer@test.com
   ```

2. **Login**
   ```
   POST /api/auth/login
   Save token
   ```

3. **Browse Menu**
   ```
   GET /api/menu-items?category=Main Course
   ```

4. **Create Reservation**
   ```
   POST /api/reservations
   Date: Tomorrow 19:00
   Guests: 4
   ```

5. **Add Items**
   ```
   POST /api/reservations/{id}/items
   Item 1: Phở Bò x 2
   Item 2: Cơm Tấm x 2
   ```

6. **Admin Confirms** (Login as admin first)
   ```
   PUT /api/reservations/{id}/confirm
   Table: T03
   ```

7. **Customer Arrives** (Admin updates status to "seated")

8. **Process Payment**
   ```
   POST /api/reservations/{id}/pay
   Method: card
   Use loyalty points: 0
   ```

9. **Verify Results**
   - Reservation status: completed
   - Payment status: paid
   - Table T03: available again
   - Customer earned loyalty points

---

## 📊 Testing Summary

- [ ] Authentication (4 endpoints)
- [ ] Menu Management (6 endpoints)
- [ ] Customer Management (4 endpoints)
- [ ] Reservation Management (6 endpoints)
- [ ] Table Management (4 endpoints)
- [ ] Error Handling (5 scenarios)
- [ ] Business Logic (4 features)
- [ ] Flutter App (7 features)
- [ ] Database (4 verifications)
- [ ] Complete Workflow (1 scenario)

**Total Tests:** 45+

---

**Note:** Replace `YOUR_TOKEN` and `ADMIN_TOKEN` with actual tokens from login responses.
