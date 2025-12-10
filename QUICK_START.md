# Quick Start Guide - Database Migration

## Fastest Way to Setup Database

### Option 1: Using Setup Script (Linux/Mac)

```bash
chmod +x setup_db.sh
./setup_db.sh
```

### Option 2: Using Setup Script (Windows)

Double-click `setup_db.bat` or run:
```cmd
setup_db.bat
```

### Option 3: Manual MySQL Import

```bash
mysql -u root -p < database.sql
```

Or in MySQL:
```sql
source /full/path/to/database.sql;
```

---

## Step-by-Step Manual Setup

### 1. Open MySQL

```bash
mysql -u root -p
```

### 2. Create and Import Database

```sql
CREATE DATABASE IF NOT EXISTS pos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pos;
SOURCE /path/to/your/project/database.sql;
```

Or import from command line:
```bash
mysql -u root -p pos_system < database.sql
```

### 3. Verify Tables

```sql
USE pos;
SHOW TABLES;
```

You should see 7 tables:
- users
- categories
- products
- customers
- sales
- sale_items
- inventory_transactions

### 4. Check Default Admin

```sql
SELECT email, role FROM users;
```

Should show:
- Email: `admin@pos.com`
- Role: `admin`

### 5. Update Database Config

Edit `app/Config/Database.php`:

```php
'database' => 'pos',  // Make sure this matches
'username' => 'root',        // Your MySQL username
'password' => 'your_password', // Your MySQL password
```

---

## Verify Installation

### Test Database Connection

Create a test file `test_db.php` in project root:

```php
<?php
require 'vendor/autoload.php';

$db = \Config\Database::connect();

if ($db->connect()) {
    echo "✓ Database connected successfully!\n";
    echo "Database: " . $db->database . "\n";
} else {
    echo "✗ Database connection failed!\n";
}
```

Run: `php test_db.php`

---

## Default Login Credentials

After database setup, you can login with:

- **Email**: `admin@pos.com`
- **Password**: `admin123`

---

## Common Issues

### Issue: "Access denied for user"

**Fix**: Update `app/Config/Database.php` with correct username and password.

### Issue: "Unknown database 'pos_system'"

**Fix**: Make sure you ran the SQL import. Check:
```sql
SHOW DATABASES LIKE 'pos';
```

### Issue: "Table doesn't exist"

**Fix**: Re-import the database.sql file.

---

## Next Steps

1. ✓ Database setup complete
2. Start web server: `php -S localhost:8080 -t public`
3. Open browser: `http://localhost:8080`
4. Login with admin credentials
5. Start using the POS system!

