# API Endpoints for Flutter Mobile App

## Base URL
```
http://localhost:8080/api
```

For different environments:
- **Android Emulator**: `http://10.0.2.2:8080/api`
- **iOS Simulator**: `http://localhost:8080/api`
- **Physical Device**: `http://YOUR_COMPUTER_IP:8080/api`

## Where API Endpoints are Defined

### 1. Routes Configuration
**File**: `app/Config/Routes.php` (Lines 53-91)

All API routes are grouped under `/api` prefix and use controllers in `App\Controllers\Api` namespace.

### 2. API Controllers Location
**Directory**: `app/Controllers/Api/`

All API controllers are located here:
- `AuthController.php` - Authentication endpoints
- `ProductController.php` - Product endpoints
- `CategoryController.php` - Category endpoints
- `SaleController.php` - Sales endpoints
- `CustomerController.php` - Customer endpoints
- `DashboardController.php` - Dashboard statistics
- `ExpenseController.php` - Expenses endpoints
- `PurchaseController.php` - Purchases endpoints

### 3. Flutter API Service
**File**: `flutter_pos/lib/services/api_service.dart`

This is where the Flutter app makes API calls to the backend.

---

## Complete API Endpoints List

### Authentication Endpoints

#### 1. Login
- **Endpoint**: `POST /api/auth/login`
- **Controller**: `AuthController::login`
- **Request Body**:
  ```json
  {
    "email": "user@example.com",
    "password": "password123"
  }
  ```
- **Response**:
  ```json
  {
    "status": "success",
    "message": "Login successful",
    "data": {
      "user": {
        "id": 1,
        "name": "User Name",
        "email": "user@example.com",
        "role": "cashier"
      },
      "token": "session_token_here"
    }
  }
  ```

#### 2. Register
- **Endpoint**: `POST /api/auth/register`
- **Controller**: `AuthController::register`
- **Request Body**:
  ```json
  {
    "name": "User Name",
    "email": "user@example.com",
    "password": "password123"
  }
  ```

#### 3. Logout
- **Endpoint**: `POST /api/auth/logout`
- **Controller**: `AuthController::logout`

#### 4. Get Current User
- **Endpoint**: `GET /api/auth/me`
- **Controller**: `AuthController::me`
- **Headers**: `Authorization: Bearer {token}`

---

### Dashboard Endpoints

#### 1. Get Dashboard Statistics
- **Endpoint**: `GET /api/dashboard/stats`
- **Controller**: `DashboardController::stats`
- **Response**:
  ```json
  {
    "status": "success",
    "data": {
      "today_sales": 1250.50,
      "today_transactions": 15,
      "total_products": 100,
      "total_customers": 50,
      "total_categories": 10,
      "low_stock_count": 5,
      "recent_sales": [...]
    }
  }
  ```

---

### Products Endpoints

#### 1. Get All Products
- **Endpoint**: `GET /api/products`
- **Controller**: `ProductController::index`
- **Response**: Array of products

#### 2. Get Single Product
- **Endpoint**: `GET /api/products/{id}`
- **Controller**: `ProductController::show`
- **Example**: `GET /api/products/1`

#### 3. Create Product
- **Endpoint**: `POST /api/products`
- **Controller**: `ProductController::create`
- **Request Body**:
  ```json
  {
    "name": "Product Name",
    "category_id": 1,
    "price": 29.99,
    "stock_quantity": 100,
    "sku": "SKU123",
    "status": "active"
  }
  ```

#### 4. Update Product
- **Endpoint**: `PUT /api/products/{id}`
- **Controller**: `ProductController::update`

#### 5. Delete Product
- **Endpoint**: `DELETE /api/products/{id}`
- **Controller**: `ProductController::delete`

#### 6. Search Products
- **Endpoint**: `GET /api/products/search/{query}`
- **Controller**: `ProductController::search`
- **Example**: `GET /api/products/search/laptop`

---

### Categories Endpoints

#### 1. Get All Categories
- **Endpoint**: `GET /api/categories`
- **Controller**: `CategoryController::index`

#### 2. Get Single Category
- **Endpoint**: `GET /api/categories/{id}`
- **Controller**: `CategoryController::show`

#### 3. Create Category
- **Endpoint**: `POST /api/categories`
- **Controller**: `CategoryController::create`

#### 4. Update Category
- **Endpoint**: `PUT /api/categories/{id}`
- **Controller**: `CategoryController::update`

#### 5. Delete Category
- **Endpoint**: `DELETE /api/categories/{id}`
- **Controller**: `CategoryController::delete`

---

### Sales Endpoints

#### 1. Get All Sales
- **Endpoint**: `GET /api/sales`
- **Controller**: `SaleController::index`
- **Response**: Array of sales with details

#### 2. Get Single Sale
- **Endpoint**: `GET /api/sales/{id}`
- **Controller**: `SaleController::show`
- **Response**: Sale with items array

#### 3. Create Sale
- **Endpoint**: `POST /api/sales`
- **Controller**: `SaleController::create`
- **Request Body**:
  ```json
  {
    "customer_id": 1,
    "subtotal": 100.00,
    "tax": 10.00,
    "discount": 5.00,
    "total": 105.00,
    "payment_method": "cash",
    "items": [
      {
        "product_id": 1,
        "quantity": 2,
        "price": 50.00,
        "subtotal": 100.00
      }
    ]
  }
  ```

#### 4. Get Today's Sales
- **Endpoint**: `GET /api/sales/today`
- **Controller**: `SaleController::today`
- **Response**: Today's sales with statistics

---

### Customers Endpoints

#### 1. Get All Customers
- **Endpoint**: `GET /api/customers`
- **Controller**: `CustomerController::index`

#### 2. Get Single Customer
- **Endpoint**: `GET /api/customers/{id}`
- **Controller**: `CustomerController::show`

#### 3. Create Customer
- **Endpoint**: `POST /api/customers`
- **Controller**: `CustomerController::create`
- **Request Body**:
  ```json
  {
    "name": "Customer Name",
    "email": "customer@example.com",
    "phone": "1234567890",
    "address": "Address here",
    "status": "active"
  }
  ```

#### 4. Update Customer
- **Endpoint**: `PUT /api/customers/{id}`
- **Controller**: `CustomerController::update`

#### 5. Delete Customer
- **Endpoint**: `DELETE /api/customers/{id}`
- **Controller**: `CustomerController::delete`

---

## Authentication

Most endpoints require authentication. Include the session token in the request header:

```
Authorization: Bearer {session_token}
```

The token is obtained from the login endpoint and stored in Flutter's SharedPreferences.

---

## Response Format

All API responses follow this format:

**Success Response**:
```json
{
  "status": "success",
  "message": "Optional message",
  "data": { ... }
}
```

**Error Response**:
```json
{
  "status": "error",
  "message": "Error message",
  "errors": { ... }
}
```

---

## File Locations Summary

1. **Routes**: `app/Config/Routes.php` (lines 53-91)
2. **Controllers**: `app/Controllers/Api/`
3. **Flutter Service**: `flutter_pos/lib/services/api_service.dart`
4. **Flutter Services**:
   - `flutter_pos/lib/services/auth_service.dart`
   - `flutter_pos/lib/services/dashboard_service.dart`
   - `flutter_pos/lib/services/product_service.dart`
   - `flutter_pos/lib/services/customer_service.dart`
   - `flutter_pos/lib/services/sale_service.dart`

---

## Testing Endpoints

You can test the endpoints using:
- Postman
- cURL
- Flutter app
- Browser (for GET requests)

Example cURL:
```bash
curl -X POST http://localhost:8080/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@pos.com","password":"admin123"}'
```

