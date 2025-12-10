@echo off
REM POS System Database Setup Script for Windows
REM This script will create the database and import all tables

echo ==========================================
echo POS System Database Setup
echo ==========================================
echo.

REM Check if MySQL is in PATH
where mysql >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo Error: MySQL client is not found in PATH.
    echo Please add MySQL bin directory to your PATH.
    pause
    exit /b 1
)

REM Prompt for MySQL root password
set /p MYSQL_PASSWORD="Enter MySQL root password: "

REM Database name
set DB_NAME=pos

echo.
echo Creating database: %DB_NAME%
mysql -u root -p%MYSQL_PASSWORD% -e "CREATE DATABASE IF NOT EXISTS %DB_NAME% CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

if %ERRORLEVEL% EQU 0 (
    echo [OK] Database created successfully
) else (
    echo [ERROR] Failed to create database
    pause
    exit /b 1
)

echo.
echo Importing database schema...
mysql -u root -p%MYSQL_PASSWORD% %DB_NAME% < database.sql

if %ERRORLEVEL% EQU 0 (
    echo [OK] Database schema imported successfully
) else (
    echo [ERROR] Failed to import database schema
    pause
    exit /b 1
)

echo.
echo ==========================================
echo Database setup completed successfully!
echo ==========================================
echo.
echo Default Admin Login:
echo   Email: admin@pos.com
echo   Password: admin123
echo.
echo Next steps:
echo 1. Update app/Config/Database.php with your credentials
echo 2. Start the web server: php -S localhost:8080 -t public
echo.
pause

