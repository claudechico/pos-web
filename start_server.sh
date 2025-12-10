#!/bin/bash

echo "=========================================="
echo "Starting POS System Web Server"
echo "=========================================="
echo ""
echo "Server will start at: http://localhost:8080"
echo "Press Ctrl+C to stop the server"
echo ""
echo "=========================================="
echo ""

cd "$(dirname "$0")"
php -S localhost:8080 -t public

