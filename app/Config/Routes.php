<?php

namespace Config;

$routes = \Config\Services::routes();

// Web Routes
$routes->get('/', 'Home::index');
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::processLogin');
$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::processRegister');
$routes->get('/logout', 'Auth::logout');
$routes->get('/auth/forgot-password', 'Auth::forgotPassword');
$routes->post('/auth/forgot-password', 'Auth::processForgotPassword');
$routes->get('/auth/reset-password/(:any)', 'Auth::resetPassword/$1');
$routes->post('/auth/reset-password', 'Auth::processResetPassword');

// Dashboard
$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('/dashboard', 'Dashboard::index');
    
    // Products
    $routes->get('/products', 'Products::index');
    $routes->get('/products/create', 'Products::create');
    $routes->post('/products/store', 'Products::store');
    $routes->get('/products/edit/(:num)', 'Products::edit/$1');
    $routes->post('/products/update/(:num)', 'Products::update/$1');
    $routes->get('/products/delete/(:num)', 'Products::delete/$1');
    
    // Categories
    $routes->get('/categories', 'Categories::index');
    $routes->post('/categories/store', 'Categories::store');
    $routes->post('/categories/update/(:num)', 'Categories::update/$1');
    $routes->get('/categories/delete/(:num)', 'Categories::delete/$1');
    
    // Sales
    $routes->get('/sales', 'Sales::index');
    $routes->get('/sales/create', 'Sales::create');
    $routes->post('/sales/store', 'Sales::store');
    $routes->get('/sales/view/(:num)', 'Sales::view/$1');
    
    // Customers
    $routes->get('/customers', 'Customers::index');
    $routes->post('/customers/store', 'Customers::store');
    $routes->post('/customers/update/(:num)', 'Customers::update/$1');
    $routes->get('/customers/delete/(:num)', 'Customers::delete/$1');
    
    // Suppliers
    $routes->get('/suppliers', 'Suppliers::index');
    $routes->get('/suppliers/create', 'Suppliers::create');
    $routes->post('/suppliers/store', 'Suppliers::store');
    $routes->get('/suppliers/edit/(:num)', 'Suppliers::edit/$1');
    $routes->post('/suppliers/update/(:num)', 'Suppliers::update/$1');
    $routes->get('/suppliers/delete/(:num)', 'Suppliers::delete/$1');
    
    // Reports
    $routes->get('/reports', 'Reports::index');
    $routes->get('/reports/sales', 'Reports::sales');
    $routes->get('/reports/daily-sales', 'Reports::dailySales');
    $routes->get('/reports/sales-by-cashier', 'Reports::salesByCashier');
    $routes->get('/reports/profit-loss', 'Reports::profitLoss');
    $routes->get('/reports/products', 'Reports::products');
    $routes->get('/reports/export-csv', 'Reports::exportCSV');
    
    // Receipt
    $routes->get('/receipt/print/(:num)', 'Receipt::print/$1');
    
    // Settings
    $routes->get('/settings', 'Settings::index');
    $routes->post('/settings/update', 'Settings::update');
    
    // Returns & Refunds
    $routes->get('/returns', 'Returns::index');
    $routes->get('/returns/create', 'Returns::create');
    $routes->post('/returns/store', 'Returns::store');
    $routes->get('/returns/view/(:num)', 'Returns::view/$1');
    $routes->get('/returns/approve/(:num)', 'Returns::approve/$1');
    $routes->get('/returns/complete/(:num)', 'Returns::complete/$1');
    
    // Audit Trail
    $routes->get('/audit-trail', 'AuditTrail::index');
    
    // User Management
    $routes->get('/users', 'Users::index');
    $routes->get('/users/create', 'Users::create');
    $routes->post('/users/store', 'Users::store');
    $routes->get('/users/edit/(:num)', 'Users::edit/$1');
    $routes->post('/users/update/(:num)', 'Users::update/$1');
    $routes->get('/users/delete/(:num)', 'Users::delete/$1');
    $routes->get('/users/permissions/(:num)', 'Users::permissions/$1');
    $routes->get('/users/activity-logs/(:num)', 'Users::activityLogs/$1');
    
    // Permission Management
    $routes->get('/permissions', 'Permissions::index');
    $routes->post('/permissions/toggle', 'Permissions::toggle');
    $routes->post('/permissions/bulk-update', 'Permissions::bulkUpdate');
    
    // Cash Drawer Management
    $routes->get('/cash-drawer', 'CashDrawer::index');
    $routes->get('/cash-drawer/open', 'CashDrawer::open');
    $routes->post('/cash-drawer/store-open', 'CashDrawer::storeOpen');
    $routes->get('/cash-drawer/view/(:num)', 'CashDrawer::view/$1');
    $routes->get('/cash-drawer/close/(:num)', 'CashDrawer::close/$1');
    $routes->post('/cash-drawer/store-close/(:num)', 'CashDrawer::storeClose/$1');
    
    // Purchase Orders
    $routes->get('/purchase-orders', 'PurchaseOrders::index');
    $routes->get('/purchase-orders/create', 'PurchaseOrders::create');
    $routes->post('/purchase-orders/store', 'PurchaseOrders::store');
    $routes->get('/purchase-orders/view/(:num)', 'PurchaseOrders::view/$1');
    $routes->get('/purchase-orders/approve/(:num)', 'PurchaseOrders::approve/$1');
    $routes->get('/purchase-orders/receive/(:num)', 'PurchaseOrders::receive/$1');
    $routes->post('/purchase-orders/store-receive/(:num)', 'PurchaseOrders::storeReceive/$1');
    $routes->get('/purchase-orders/cancel/(:num)', 'PurchaseOrders::cancel/$1');
});

// API Routes for Mobile (Flutter)
$routes->group('api', ['namespace' => 'App\Controllers\Api'], function($routes) {
    // Authentication
    $routes->post('/auth/login', 'AuthController::login');
    $routes->post('/auth/register', 'AuthController::register');
    $routes->post('/auth/logout', 'AuthController::logout');
    $routes->get('/auth/me', 'AuthController::me');
    
    // Products
    $routes->get('/products', 'ProductController::index');
    $routes->get('/products/(:num)', 'ProductController::show/$1');
    $routes->post('/products', 'ProductController::create');
    $routes->put('/products/(:num)', 'ProductController::update/$1');
    $routes->delete('/products/(:num)', 'ProductController::delete/$1');
    $routes->get('/products/search/(:any)', 'ProductController::search/$1');
    
    // Categories
    $routes->get('/categories', 'CategoryController::index');
    $routes->get('/categories/(:num)', 'CategoryController::show/$1');
    $routes->post('/categories', 'CategoryController::create');
    $routes->put('/categories/(:num)', 'CategoryController::update/$1');
    $routes->delete('/categories/(:num)', 'CategoryController::delete/$1');
    
    // Sales
    $routes->get('/sales', 'SaleController::index');
    $routes->get('/sales/(:num)', 'SaleController::show/$1');
    $routes->post('/sales', 'SaleController::create');
    $routes->get('/sales/today', 'SaleController::today');
    
            // Customers
            $routes->get('/customers', 'CustomerController::index');
            $routes->get('/customers/(:num)', 'CustomerController::show/$1');
            $routes->post('/customers', 'CustomerController::create');
            $routes->put('/customers/(:num)', 'CustomerController::update/$1');
            $routes->delete('/customers/(:num)', 'CustomerController::delete/$1');
            
            // Suppliers
            $routes->get('/suppliers', 'SupplierController::index');
            $routes->get('/suppliers/(:num)', 'SupplierController::show/$1');
            $routes->post('/suppliers', 'SupplierController::create');
            $routes->put('/suppliers/(:num)', 'SupplierController::update/$1');
            $routes->delete('/suppliers/(:num)', 'SupplierController::delete/$1');
    
    // Dashboard Stats
    $routes->get('/dashboard/stats', 'DashboardController::stats');
});

