# Database Setup Guide

## Method 1: Using SQL File (Recommended for Quick Setup)

### Step 1: Create Database

1. **Login to MySQL**:
   ```bash
   mysql -u root -p
   ```

2. **Or use phpMyAdmin** (if available)

### Step 2: Import SQL File

**Option A: Using MySQL Command Line**
```bash
mysql -u root -p < database.sql
```

**Option B: Using MySQL Client**
```bash
mysql -u root -p
source /path/to/database.sql
```

**Option C: Using phpMyAdmin**
1. Open phpMyAdmin
2. Click "Import" tab
3. Choose `database.sql` file
4. Click "Go"

### Step 3: Update Database Configuration

Edit `app/Config/Database.php` and update:
- `database` => `'pos'` (or your database name)
- `username` => `'root'` (or your MySQL username)
- `password` => `'your_password'` (or your MySQL password)
- `hostname` => `'localhost'` (or your MySQL host)

---

## Method 2: Manual Database Creation

### Step 1: Create Database

```sql
CREATE DATABASE pos_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pos_system;
```

### Step 2: Run SQL Commands

Copy and paste the SQL commands from `database.sql` file into your MySQL client.

---

## Method 3: Using CodeIgniter Migrations (Advanced)

### Step 1: Create Migration Files

Create migration files in `app/Database/Migrations/` directory.

### Step 2: Run Migrations

```bash
php spark migrate
```

---

## Verification

After setup, verify the database:

```sql
USE pos;
SHOW TABLES;
```

You should see:
- users
- categories
- products
- customers
- sales
- sale_items
- inventory_transactions

### Check Default Admin User

```sql
SELECT * FROM users WHERE email = 'admin@pos.com';
```

**Default Login Credentials:**
- Email: `admin@pos.com`
- Password: `admin123`

---

## Troubleshooting

### Issue: Database connection error

**Solution:**
1. Check MySQL is running: `sudo service mysql start` (Linux) or check MySQL service
2. Verify credentials in `app/Config/Database.php`
3. Check database exists: `SHOW DATABASES;`
4. Check user permissions

### Issue: Table already exists

**Solution:**
```sql
DROP DATABASE IF EXISTS pos;
CREATE DATABASE pos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pos;
-- Then import database.sql again
```

### Issue: Foreign key constraint errors

**Solution:**
Make sure tables are created in this order:
1. users
2. categories
3. products (depends on categories)
4. customers
5. sales (depends on users and customers)
6. sale_items (depends on sales and products)
7. inventory_transactions (depends on products and users)

---

## Quick Setup Script

Create a file `setup_db.sh`:

```bash
#!/bin/bash
echo "Setting up POS Database..."
mysql -u root -p << EOF
CREATE DATABASE IF NOT EXISTS pos_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pos_system;
SOURCE database.sql;
EOF
echo "Database setup complete!"
```

Make it executable:
```bash
chmod +x setup_db.sh
./setup_db.sh
```

