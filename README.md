# Point of Sale (POS) System

A full-featured Point of Sale system built with CodeIgniter 4, featuring both web interface and REST API for mobile applications (Flutter).

## Features

- **Product Management**: Add, edit, delete products with categories, SKU, barcode, pricing, and inventory tracking
- **Category Management**: Organize products into categories
- **Sales Processing**: Complete POS functionality with cart, checkout, and receipt generation
- **Customer Management**: Track customer information
- **Inventory Management**: Automatic stock updates, low stock alerts
- **Reports**: Sales reports and product performance analytics
- **User Authentication**: Secure login and registration system
- **REST API**: Complete API endpoints for Flutter mobile app integration
- **Beautiful UI**: Modern, responsive design with Inter font and custom color scheme

## Color Scheme

- **Primary**: #2563EB
- **Secondary**: #60A5FA
- **Background**: #F3F4F6
- **Text**: #1F2937
- **Success**: #16A34A
- **Danger**: #DC2626

## Installation

1. **Clone or extract the project**
   ```bash
   cd pos-web
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Database Setup**
   - Create a MySQL database named `pos_system`
   - Import the database schema:
   ```bash
   mysql -u root -p pos_system < database.sql
   ```
   Or manually run the SQL commands in `database.sql`

4. **Configure Environment**
   - Update `.env` file with your database credentials
   - Set `app.baseURL` to your domain

5. **Set Permissions**
   ```bash
   chmod -R 755 writable/
   ```

6. **Run the Application**
   - Using PHP built-in server:
   ```bash
   php -S localhost:8080 -t public
   ```
   - Or configure Apache/Nginx to point to the `public` directory

## Default Login

- **Email**: admin@pos.com
- **Password**: admin123

## API Endpoints for Flutter

All API endpoints are prefixed with `/api`

### Authentication
- `POST /api/auth/login` - Login
- `POST /api/auth/register` - Register
- `POST /api/auth/logout` - Logout
- `GET /api/auth/me` - Get current user

### Products
- `GET /api/products` - List all products
- `GET /api/products/{id}` - Get product details
- `POST /api/products` - Create product
- `PUT /api/products/{id}` - Update product
- `DELETE /api/products/{id}` - Delete product
- `GET /api/products/search/{query}` - Search products

### Categories
- `GET /api/categories` - List all categories
- `GET /api/categories/{id}` - Get category details
- `POST /api/categories` - Create category
- `PUT /api/categories/{id}` - Update category
- `DELETE /api/categories/{id}` - Delete category

### Sales
- `GET /api/sales` - List all sales
- `GET /api/sales/{id}` - Get sale details
- `POST /api/sales` - Create new sale
- `GET /api/sales/today` - Get today's sales

### Customers
- `GET /api/customers` - List all customers
- `GET /api/customers/{id}` - Get customer details
- `POST /api/customers` - Create customer
- `PUT /api/customers/{id}` - Update customer
- `DELETE /api/customers/{id}` - Delete customer

### Dashboard
- `GET /api/dashboard/stats` - Get dashboard statistics

## API Authentication

For protected endpoints, include the session token in the Authorization header:
```
Authorization: Bearer {session_id}
```

Or use session cookies for web-based authentication.

## Project Structure

```
pos-web/
├── app/
│   ├── Config/          # Configuration files
│   ├── Controllers/     # Web controllers
│   │   └── Api/         # API controllers for mobile
│   ├── Filters/         # Request filters
│   ├── Models/          # Database models
│   └── Views/           # View templates
├── public/              # Public assets
│   └── css/            # Stylesheets
├── database.sql         # Database schema
└── composer.json       # PHP dependencies
```

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Composer
- Apache/Nginx or PHP built-in server

## License

This project is open source and available for use.

