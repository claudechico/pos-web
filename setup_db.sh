#!/bin/bash

# POS System Database Setup Script
# This script will create the database and import all tables

echo "=========================================="
echo "POS System Database Setup"
echo "=========================================="
echo ""

# Check if MySQL is installed
if ! command -v mysql &> /dev/null; then
    echo "Error: MySQL client is not installed."
    echo "Please install MySQL first."
    exit 1
fi

# Prompt for MySQL root password
read -sp "Enter MySQL root password: " MYSQL_PASSWORD
echo ""

# Database name
DB_NAME="pos"

echo "Creating database: $DB_NAME"
mysql -u root -p$MYSQL_PASSWORD << EOF
CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EOF

if [ $? -eq 0 ]; then
    echo "✓ Database created successfully"
else
    echo "✗ Failed to create database"
    exit 1
fi

echo ""
echo "Importing database schema..."
mysql -u root -p$MYSQL_PASSWORD $DB_NAME < database.sql

if [ $? -eq 0 ]; then
    echo "✓ Database schema imported successfully"
else
    echo "✗ Failed to import database schema"
    exit 1
fi

echo ""
echo "Verifying tables..."
TABLE_COUNT=$(mysql -u root -p$MYSQL_PASSWORD -e "USE $DB_NAME; SHOW TABLES;" 2>/dev/null | wc -l)
echo "Found $TABLE_COUNT tables"

echo ""
echo "=========================================="
echo "Database setup completed successfully!"
echo "=========================================="
echo ""
echo "Default Admin Login:"
echo "  Email: admin@pos.com"
echo "  Password: admin123"
echo ""
echo "Next steps:"
echo "1. Update app/Config/Database.php with your credentials"
echo "2. Start the web server: php -S localhost:8080 -t public"
echo ""

