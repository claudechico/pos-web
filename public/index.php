<?php

// Define paths
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);
define('ROOTPATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);
define('APPPATH', ROOTPATH . 'app' . DIRECTORY_SEPARATOR);
define('BASEPATH', ROOTPATH);

// Set environment
define('ENVIRONMENT', 'development');

// Error reporting
if (ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load Services first (needed by Routes)
require APPPATH . 'Config/Services.php';

// Simple autoloader
spl_autoload_register(function ($class) {
    // Handle Config namespace
    if (strpos($class, 'Config\\') === 0) {
        $relativeClass = substr($class, 7); // Remove 'Config\'
        $file = APPPATH . 'Config/' . str_replace('\\', '/', $relativeClass) . '.php';
        if (file_exists($file)) {
            require $file;
            return;
        }
    }
    
    // Handle App namespace
    $prefix = 'App\\';
    $baseDir = APPPATH;
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Helper function
if (!function_exists('base_url')) {
    function base_url($uri = '') {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8080';
        // For PHP built-in server, we're already in public directory
        // So just return the URI directly
        $uri = ltrim($uri, '/');
        return $protocol . '://' . $host . '/' . $uri;
    }
}

if (!function_exists('currency')) {
    function currency($amount) {
        return 'Tsh ' . number_format($amount, 2);
    }
}

if (!function_exists('old')) {
    function old($key, $default = '') {
        return $_POST[$key] ?? $default;
    }
}

if (!function_exists('esc')) {
    function esc($string) {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('session')) {
    function session() {
        return new SessionHelper();
    }
}

if (!function_exists('redirect')) {
    function redirect() {
        return new RedirectHelper();
    }
}

// Session Helper Class
class SessionHelper
{
    public function get($key, $default = null)
    {
        return $_SESSION[$key] ?? $default;
    }
    
    public function set($key, $value = null)
    {
        if (is_array($key)) {
            foreach ($key as $k => $v) {
                $_SESSION[$k] = $v;
            }
        } else {
            $_SESSION[$key] = $value;
        }
        return $this;
    }
    
    public function has($key)
    {
        return isset($_SESSION[$key]);
    }
    
    public function remove($key)
    {
        unset($_SESSION[$key]);
        return $this;
    }
    
    public function destroy()
    {
        session_destroy();
        $_SESSION = [];
    }
    
    public function getFlashdata($key)
    {
        $value = $_SESSION['_flash'][$key] ?? null;
        if ($value !== null) {
            unset($_SESSION['_flash'][$key]);
        }
        return $value;
    }
    
    public function setFlashdata($key, $value)
    {
        if (!isset($_SESSION['_flash'])) {
            $_SESSION['_flash'] = [];
        }
        $_SESSION['_flash'][$key] = $value;
        return $this;
    }
}

// Redirect Helper Class
class RedirectHelper
{
    public function to($url)
    {
        header('Location: ' . base_url($url));
        exit;
    }
    
    public function back()
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? base_url();
        header('Location: ' . $referer);
        exit;
    }
    
    public function with($key, $value)
    {
        if (!isset($_SESSION['_flash'])) {
            $_SESSION['_flash'] = [];
        }
        $_SESSION['_flash'][$key] = $value;
        return $this;
    }
    
    public function withInput()
    {
        $_SESSION['_old_input'] = $_POST;
        return $this;
    }
}

if (!function_exists('view')) {
    function view($view, $data = []) {
        // Extract data to make variables available
        extract($data);
        
        $viewFile = APPPATH . 'Views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            die("View not found: $view");
        }
        
        // Create a ViewRenderer instance
        $renderer = new ViewRenderer();
        $renderer->setData($data);
        
        // Read view content
        $viewContent = file_get_contents($viewFile);
        
        // Check if view uses extend syntax
        if (preg_match("/\\\$this->extend\('([^']+)'\)/", $viewContent, $layoutMatches)) {
            $layoutName = $layoutMatches[1];
            $layoutFile = APPPATH . 'Views/' . $layoutName . '.php';
            
            if (file_exists($layoutFile)) {
                // Process sections
                $renderer->processView($viewFile, $data);
                
                // Store content in global for layout
                $GLOBALS['_view_content'] = $renderer->getContent();
                
                // Include layout with all data extracted
                extract($data);
                include $layoutFile;
            } else {
                // Layout not found, just render view
                $renderer->processView($viewFile, $data);
                echo $renderer->getContent();
            }
        } else {
            // Simple view without layout - just include it
            include $viewFile;
        }
    }
}

// View Renderer Class
class ViewRenderer
{
    private $layout = null;
    private $sections = [];
    private $currentSection = null;
    private $viewFile;
    private $data = [];
    
    public function setData($data)
    {
        $this->data = $data;
    }
    
    public function extend($layout)
    {
        $this->layout = $layout;
    }
    
    public function section($name)
    {
        $this->currentSection = $name;
        ob_start();
    }
    
    public function endSection()
    {
        if ($this->currentSection) {
            $this->sections[$this->currentSection] = ob_get_clean();
            $this->currentSection = null;
        }
    }
    
    public function renderSection($name)
    {
        echo $this->sections[$name] ?? '';
    }
    
    public function processView($viewFile, $data = [])
    {
        $this->render($viewFile, $data);
    }
    
    public function render($viewFile, $data = [])
    {
        $this->viewFile = $viewFile;
        
        // Merge all data
        $allData = array_merge($this->data, $data);
        
        // Extract variables for the view
        extract($allData);
        
        // Read view content
        $content = file_get_contents($viewFile);
        
        // Replace $this-> calls with method calls on $renderer
        $content = preg_replace('/\$this->extend\(([^)]+)\)/', '$renderer->extend($1)', $content);
        $content = preg_replace('/\$this->section\(([^)]+)\)/', '$renderer->section($1)', $content);
        $content = preg_replace('/\$this->endSection\(\)/', '$renderer->endSection()', $content);
        $content = preg_replace('/\$this->renderSection\(([^)]+)\)/', '$renderer->renderSection($1)', $content);
        
        // Execute the view with $renderer and all extracted variables in scope
        $renderer = $this;
        eval('?>' . $content);
    }
    
    public function getLayout()
    {
        return $this->layout;
    }
    
    public function getContent()
    {
        return $this->sections['content'] ?? '';
    }
}

if (!function_exists('uri_string')) {
    function uri_string() {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $uri = strtok($uri, '?');
        return trim($uri, '/');
    }
}

// Request Helper Class
class RequestHelper
{
    public function getPost($key = null, $default = null)
    {
        if ($key === null) {
            return $_POST;
        }
        return $_POST[$key] ?? $default;
    }
    
    public function getGet($key = null, $default = null)
    {
        if ($key === null) {
            return $_GET;
        }
        return $_GET[$key] ?? $default;
    }
    
    public function getJSON($assoc = false)
    {
        $json = file_get_contents('php://input');
        return json_decode($json, $assoc);
    }
    
    public function getHeaderLine($name)
    {
        $name = strtoupper(str_replace('-', '_', $name));
        $headerName = 'HTTP_' . $name;
        return $_SERVER[$headerName] ?? '';
    }
}

// Response Helper Class
class ResponseHelper
{
    private $statusCode = 200;
    private $headers = [];
    
    public function setJSON($data)
    {
        $this->headers['Content-Type'] = 'application/json';
        
        // Add CORS headers for API responses
        if (strpos($_SERVER['REQUEST_URI'] ?? '', '/api/') !== false) {
            $this->headers['Access-Control-Allow-Origin'] = '*';
            $this->headers['Access-Control-Allow-Methods'] = 'GET, POST, PUT, DELETE, OPTIONS';
            $this->headers['Access-Control-Allow-Headers'] = 'Content-Type, Authorization, X-HTTP-Method-Override, Accept';
        }
        
        http_response_code($this->statusCode);
        
        foreach ($this->headers as $name => $value) {
            header("$name: $value");
        }
        
        echo json_encode($data);
        exit;
    }
    
    public function setStatusCode($code)
    {
        $this->statusCode = $code;
        return $this;
    }
    
    public function setHeader($name, $value)
    {
        $this->headers[$name] = $value;
        return $this;
    }
}

// Simple router
$uri = $_SERVER['REQUEST_URI'] ?? '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Handle method override for PUT/PATCH/DELETE
if ($method === 'POST' && isset($_POST['_method'])) {
    $method = strtoupper($_POST['_method']);
} elseif ($method === 'POST' && isset($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'])) {
    $method = strtoupper($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE']);
}

// Remove query string
$uri = strtok($uri, '?');
$uri = trim($uri, '/');

// Handle static files (CSS, JS, images, etc.)
if (preg_match('/\.(css|js|jpg|jpeg|png|gif|ico|svg|woff|woff2|ttf|eot)$/i', $uri)) {
    $staticFile = FCPATH . $uri;
    if (file_exists($staticFile)) {
        $mimeTypes = [
            'css' => 'text/css',
            'js' => 'application/javascript',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'ico' => 'image/x-icon',
            'svg' => 'image/svg+xml',
        ];
        $ext = strtolower(pathinfo($uri, PATHINFO_EXTENSION));
        $mimeType = $mimeTypes[$ext] ?? 'application/octet-stream';
        header('Content-Type: ' . $mimeType);
        readfile($staticFile);
        exit;
    }
}

// Load routes
require APPPATH . 'Config/Routes.php';

// Simple route matching
$routes = \Config\Services::routes();
$matched = false;

// Check API routes first
if (strpos($uri, 'api/') === 0) {
    // Set CORS headers for all API requests
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-HTTP-Method-Override, Accept');
    header('Access-Control-Max-Age: 3600');
    
    // Handle preflight OPTIONS request
    if ($method === 'OPTIONS') {
        http_response_code(200);
        exit;
    }
    
    $apiUri = substr($uri, 4); // Remove 'api/'
    
    // API routes - support both /api/login and /api/auth/login
    if (($apiUri === 'login' || $apiUri === 'auth/login') && $method === 'POST') {
        $controller = new \App\Controllers\Api\AuthController();
        $controller->login();
        $matched = true;
    } elseif ($apiUri === 'auth/register' && $method === 'POST') {
        $controller = new \App\Controllers\Api\AuthController();
        $controller->register();
        $matched = true;
    } elseif ($apiUri === 'auth/logout' && $method === 'POST') {
        $controller = new \App\Controllers\Api\AuthController();
        $controller->logout();
        $matched = true;
    } elseif ($apiUri === 'auth/me' && $method === 'GET') {
        $controller = new \App\Controllers\Api\AuthController();
        $controller->me();
        $matched = true;
    } elseif ($apiUri === 'dashboard/stats' && $method === 'GET') {
        $controller = new \App\Controllers\Api\DashboardController();
        $controller->stats();
        $matched = true;
    } elseif ($apiUri === 'products' && $method === 'GET') {
        $controller = new \App\Controllers\Api\ProductController();
        $controller->index();
        $matched = true;
    } elseif ($apiUri === 'products' && $method === 'POST') {
        $controller = new \App\Controllers\Api\ProductController();
        $controller->create();
        $matched = true;
    } elseif (preg_match('#^products/(\d+)$#', $apiUri, $matches)) {
        $controller = new \App\Controllers\Api\ProductController();
        if ($method === 'GET') {
            $controller->show($matches[1]);
        } elseif ($method === 'PUT' || $method === 'PATCH') {
            $controller->update($matches[1]);
        } elseif ($method === 'DELETE') {
            $controller->delete($matches[1]);
        }
        $matched = true;
    } elseif (preg_match('#^products/search/(.+)$#', $apiUri, $matches)) {
        $controller = new \App\Controllers\Api\ProductController();
        $controller->search(urldecode($matches[1]));
        $matched = true;
    } elseif ($apiUri === 'categories' && $method === 'GET') {
        $controller = new \App\Controllers\Api\CategoryController();
        $controller->index();
        $matched = true;
    } elseif ($apiUri === 'categories' && $method === 'POST') {
        $controller = new \App\Controllers\Api\CategoryController();
        $controller->create();
        $matched = true;
    } elseif (preg_match('#^categories/(\d+)$#', $apiUri, $matches)) {
        $controller = new \App\Controllers\Api\CategoryController();
        if ($method === 'GET') {
            $controller->show($matches[1]);
        } elseif ($method === 'PUT' || $method === 'PATCH') {
            $controller->update($matches[1]);
        } elseif ($method === 'DELETE') {
            $controller->delete($matches[1]);
        }
        $matched = true;
    } elseif ($apiUri === 'customers' && $method === 'GET') {
        $controller = new \App\Controllers\Api\CustomerController();
        $controller->index();
        $matched = true;
    } elseif ($apiUri === 'customers' && $method === 'POST') {
        $controller = new \App\Controllers\Api\CustomerController();
        $controller->create();
        $matched = true;
    } elseif (preg_match('#^customers/(\d+)$#', $apiUri, $matches)) {
        $controller = new \App\Controllers\Api\CustomerController();
        if ($method === 'GET') {
            $controller->show($matches[1]);
        } elseif ($method === 'PUT' || $method === 'PATCH') {
            $controller->update($matches[1]);
        } elseif ($method === 'DELETE') {
            $controller->delete($matches[1]);
        }
        $matched = true;
    } elseif ($apiUri === 'suppliers' && $method === 'GET') {
        $controller = new \App\Controllers\Api\SupplierController();
        $controller->index();
        $matched = true;
    } elseif ($apiUri === 'suppliers' && $method === 'POST') {
        $controller = new \App\Controllers\Api\SupplierController();
        $controller->create();
        $matched = true;
    } elseif (preg_match('#^suppliers/(\d+)$#', $apiUri, $matches)) {
        $controller = new \App\Controllers\Api\SupplierController();
        if ($method === 'GET') {
            $controller->show($matches[1]);
        } elseif ($method === 'PUT' || $method === 'PATCH') {
            $controller->update($matches[1]);
        } elseif ($method === 'DELETE') {
            $controller->delete($matches[1]);
        }
        $matched = true;
    } elseif ($apiUri === 'sales' && $method === 'GET') {
        $controller = new \App\Controllers\Api\SaleController();
        $controller->index();
        $matched = true;
    } elseif ($apiUri === 'sales' && $method === 'POST') {
        $controller = new \App\Controllers\Api\SaleController();
        $controller->create();
        $matched = true;
    } elseif ($apiUri === 'sales/today' && $method === 'GET') {
        $controller = new \App\Controllers\Api\SaleController();
        $controller->today();
        $matched = true;
    } elseif (preg_match('#^sales/(\d+)$#', $apiUri, $matches)) {
        $controller = new \App\Controllers\Api\SaleController();
        $controller->show($matches[1]);
        $matched = true;
    } elseif ($apiUri === 'expenses' && $method === 'GET') {
        $controller = new \App\Controllers\Api\ExpenseController();
        $controller->index();
        $matched = true;
    } elseif ($apiUri === 'expenses' && $method === 'POST') {
        $controller = new \App\Controllers\Api\ExpenseController();
        $controller->create();
        $matched = true;
    } elseif (preg_match('#^expenses/(\d+)$#', $apiUri, $matches)) {
        $controller = new \App\Controllers\Api\ExpenseController();
        if ($method === 'GET') {
            $controller->show($matches[1]);
        } elseif ($method === 'PUT' || $method === 'PATCH') {
            $controller->update($matches[1]);
        } elseif ($method === 'DELETE') {
            $controller->delete($matches[1]);
        }
        $matched = true;
    } elseif ($apiUri === 'purchases' && $method === 'GET') {
        $controller = new \App\Controllers\Api\PurchaseController();
        $controller->index();
        $matched = true;
    } elseif ($apiUri === 'purchases' && $method === 'POST') {
        $controller = new \App\Controllers\Api\PurchaseController();
        $controller->create();
        $matched = true;
    }
}

// Web routes
if (!$matched) {
    if ($uri === '' || $uri === '/') {
        $controller = new \App\Controllers\Home();
        $controller->index();
        $matched = true;
    } elseif ($uri === 'login') {
        $controller = new \App\Controllers\Auth();
        if ($method === 'POST') {
            $controller->processLogin();
        } else {
            $controller->login();
        }
        $matched = true;
    } elseif ($uri === 'register') {
        $controller = new \App\Controllers\Auth();
        if ($method === 'POST') {
            $controller->processRegister();
        } else {
            $controller->register();
        }
        $matched = true;
    } elseif ($uri === 'logout') {
        $controller = new \App\Controllers\Auth();
        $controller->logout();
        $matched = true;
    } elseif ($uri === 'auth/forgot-password') {
        $controller = new \App\Controllers\Auth();
        if ($method === 'POST') {
            $controller->processForgotPassword();
        } else {
            $controller->forgotPassword();
        }
        $matched = true;
    } elseif (preg_match('#^auth/reset-password/(.+)$#', $uri, $matches)) {
        $controller = new \App\Controllers\Auth();
        $controller->resetPassword($matches[1]);
        $matched = true;
    } elseif ($uri === 'auth/reset-password' && $method === 'POST') {
        $controller = new \App\Controllers\Auth();
        $controller->processResetPassword();
        $matched = true;
    } elseif ($uri === 'users') {
        $controller = new \App\Controllers\Users();
        $controller->index();
        $matched = true;
    } elseif ($uri === 'users/create') {
        $controller = new \App\Controllers\Users();
        $controller->create();
        $matched = true;
    } elseif ($uri === 'users/store' && $method === 'POST') {
        $controller = new \App\Controllers\Users();
        $controller->store();
        $matched = true;
    } elseif (preg_match('#^users/edit/(\d+)$#', $uri, $matches)) {
        $controller = new \App\Controllers\Users();
        $controller->edit($matches[1]);
        $matched = true;
    } elseif (preg_match('#^users/update/(\d+)$#', $uri, $matches) && $method === 'POST') {
        $controller = new \App\Controllers\Users();
        $controller->update($matches[1]);
        $matched = true;
    } elseif (preg_match('#^users/delete/(\d+)$#', $uri, $matches)) {
        $controller = new \App\Controllers\Users();
        $controller->delete($matches[1]);
        $matched = true;
    } elseif (preg_match('#^users/permissions/(\d+)$#', $uri, $matches)) {
        $controller = new \App\Controllers\Users();
        $controller->permissions($matches[1]);
        $matched = true;
    } elseif (preg_match('#^users/activity-logs/(\d+)$#', $uri, $matches)) {
        $controller = new \App\Controllers\Users();
        $controller->activityLogs($matches[1]);
        $matched = true;
    } elseif ($uri === 'permissions') {
        $controller = new \App\Controllers\Permissions();
        $controller->index();
        $matched = true;
    } elseif ($uri === 'permissions/toggle' && $method === 'POST') {
        $controller = new \App\Controllers\Permissions();
        $controller->toggle();
        $matched = true;
    } elseif ($uri === 'permissions/bulk-update' && $method === 'POST') {
        $controller = new \App\Controllers\Permissions();
        $controller->bulkUpdate();
        $matched = true;
    } elseif ($uri === 'cash-drawer') {
        $controller = new \App\Controllers\CashDrawer();
        $controller->index();
        $matched = true;
    } elseif ($uri === 'cash-drawer/open') {
        $controller = new \App\Controllers\CashDrawer();
        if ($method === 'POST') {
            $controller->storeOpen();
        } else {
            $controller->open();
        }
        $matched = true;
    } elseif ($uri === 'cash-drawer/store-open' && $method === 'POST') {
        $controller = new \App\Controllers\CashDrawer();
        $controller->storeOpen();
        $matched = true;
    } elseif (preg_match('#^cash-drawer/view/(\d+)$#', $uri, $matches)) {
        $controller = new \App\Controllers\CashDrawer();
        $controller->view($matches[1]);
        $matched = true;
    } elseif (preg_match('#^cash-drawer/close/(\d+)$#', $uri, $matches)) {
        $controller = new \App\Controllers\CashDrawer();
        if ($method === 'POST') {
            $controller->storeClose($matches[1]);
        } else {
            $controller->close($matches[1]);
        }
        $matched = true;
    } elseif (preg_match('#^cash-drawer/store-close/(\d+)$#', $uri, $matches) && $method === 'POST') {
        $controller = new \App\Controllers\CashDrawer();
        $controller->storeClose($matches[1]);
        $matched = true;
    } elseif ($uri === 'purchase-orders') {
        $controller = new \App\Controllers\PurchaseOrders();
        $controller->index();
        $matched = true;
    } elseif ($uri === 'purchase-orders/create') {
        $controller = new \App\Controllers\PurchaseOrders();
        $controller->create();
        $matched = true;
    } elseif ($uri === 'purchase-orders/store' && $method === 'POST') {
        $controller = new \App\Controllers\PurchaseOrders();
        $controller->store();
        $matched = true;
    } elseif (preg_match('#^purchase-orders/view/(\d+)$#', $uri, $matches)) {
        $controller = new \App\Controllers\PurchaseOrders();
        $controller->view($matches[1]);
        $matched = true;
    } elseif (preg_match('#^purchase-orders/approve/(\d+)$#', $uri, $matches)) {
        $controller = new \App\Controllers\PurchaseOrders();
        $controller->approve($matches[1]);
        $matched = true;
    } elseif (preg_match('#^purchase-orders/receive/(\d+)$#', $uri, $matches)) {
        $controller = new \App\Controllers\PurchaseOrders();
        if ($method === 'POST') {
            $controller->storeReceive($matches[1]);
        } else {
            $controller->receive($matches[1]);
        }
        $matched = true;
    } elseif (preg_match('#^purchase-orders/store-receive/(\d+)$#', $uri, $matches) && $method === 'POST') {
        $controller = new \App\Controllers\PurchaseOrders();
        $controller->storeReceive($matches[1]);
        $matched = true;
    } elseif (preg_match('#^purchase-orders/cancel/(\d+)$#', $uri, $matches)) {
        $controller = new \App\Controllers\PurchaseOrders();
        $controller->cancel($matches[1]);
        $matched = true;
    } elseif ($uri === 'dashboard') {
        $controller = new \App\Controllers\Dashboard();
        $controller->index();
        $matched = true;
    } elseif ($uri === 'products') {
        $controller = new \App\Controllers\Products();
        $controller->index();
        $matched = true;
    } elseif ($uri === 'products/create') {
        $controller = new \App\Controllers\Products();
        if ($method === 'POST') {
            $controller->store();
        } else {
            $controller->create();
        }
        $matched = true;
    } elseif ($uri === 'products/store' && $method === 'POST') {
        $controller = new \App\Controllers\Products();
        $controller->store();
        $matched = true;
    } elseif (preg_match('#^products/edit/(\d+)$#', $uri, $matches)) {
        $controller = new \App\Controllers\Products();
        $controller->edit($matches[1]);
        $matched = true;
    } elseif (preg_match('#^products/update/(\d+)$#', $uri, $matches) && $method === 'POST') {
        $controller = new \App\Controllers\Products();
        $controller->update($matches[1]);
        $matched = true;
    } elseif (preg_match('#^products/delete/(\d+)$#', $uri, $matches)) {
        $controller = new \App\Controllers\Products();
        $controller->delete($matches[1]);
        $matched = true;
    } elseif ($uri === 'categories') {
        $controller = new \App\Controllers\Categories();
        $controller->index();
        $matched = true;
    } elseif ($uri === 'categories/store' && $method === 'POST') {
        $controller = new \App\Controllers\Categories();
        $controller->store();
        $matched = true;
    } elseif (preg_match('#^categories/update/(\d+)$#', $uri, $matches) && $method === 'POST') {
        $controller = new \App\Controllers\Categories();
        $controller->update($matches[1]);
        $matched = true;
    } elseif (preg_match('#^categories/delete/(\d+)$#', $uri, $matches)) {
        $controller = new \App\Controllers\Categories();
        $controller->delete($matches[1]);
        $matched = true;
    } elseif ($uri === 'customers') {
        $controller = new \App\Controllers\Customers();
        $controller->index();
        $matched = true;
    } elseif ($uri === 'customers/store' && $method === 'POST') {
        $controller = new \App\Controllers\Customers();
        $controller->store();
        $matched = true;
    } elseif (preg_match('#^customers/update/(\d+)$#', $uri, $matches) && $method === 'POST') {
        $controller = new \App\Controllers\Customers();
        $controller->update($matches[1]);
        $matched = true;
    } elseif (preg_match('#^customers/delete/(\d+)$#', $uri, $matches)) {
        $controller = new \App\Controllers\Customers();
        $controller->delete($matches[1]);
        $matched = true;
    } elseif ($uri === 'suppliers') {
        $controller = new \App\Controllers\Suppliers();
        $controller->index();
        $matched = true;
    } elseif ($uri === 'suppliers/create') {
        $controller = new \App\Controllers\Suppliers();
        if ($method === 'POST') {
            $controller->store();
        } else {
            $controller->create();
        }
        $matched = true;
    } elseif ($uri === 'suppliers/store' && $method === 'POST') {
        $controller = new \App\Controllers\Suppliers();
        $controller->store();
        $matched = true;
    } elseif (preg_match('#^suppliers/edit/(\d+)$#', $uri, $matches)) {
        $controller = new \App\Controllers\Suppliers();
        $controller->edit($matches[1]);
        $matched = true;
    } elseif (preg_match('#^suppliers/update/(\d+)$#', $uri, $matches) && $method === 'POST') {
        $controller = new \App\Controllers\Suppliers();
        $controller->update($matches[1]);
        $matched = true;
    } elseif (preg_match('#^suppliers/delete/(\d+)$#', $uri, $matches)) {
        $controller = new \App\Controllers\Suppliers();
        $controller->delete($matches[1]);
        $matched = true;
    } elseif ($uri === 'sales') {
        $controller = new \App\Controllers\Sales();
        $controller->index();
        $matched = true;
    } elseif ($uri === 'sales/create') {
        $controller = new \App\Controllers\Sales();
        if ($method === 'POST') {
            $controller->store();
        } else {
            $controller->create();
        }
        $matched = true;
    } elseif ($uri === 'sales/store' && $method === 'POST') {
        $controller = new \App\Controllers\Sales();
        $controller->store();
        $matched = true;
    } elseif (preg_match('#^sales/view/(\d+)$#', $uri, $matches)) {
        $controller = new \App\Controllers\Sales();
        $controller->view($matches[1]);
        $matched = true;
    } elseif (preg_match('#^receipt/print/(\d+)$#', $uri, $matches)) {
        $controller = new \App\Controllers\Receipt();
        $controller->print($matches[1]);
        $matched = true;
    } elseif ($uri === 'settings') {
        $controller = new \App\Controllers\Settings();
        $controller->index();
        $matched = true;
    } elseif ($uri === 'settings/update' && $method === 'POST') {
        $controller = new \App\Controllers\Settings();
        $controller->update();
        $matched = true;
    } elseif ($uri === 'returns') {
        $controller = new \App\Controllers\Returns();
        $controller->index();
        $matched = true;
    } elseif ($uri === 'returns/create') {
        $controller = new \App\Controllers\Returns();
        $controller->create();
        $matched = true;
    } elseif ($uri === 'returns/store' && $method === 'POST') {
        $controller = new \App\Controllers\Returns();
        $controller->store();
        $matched = true;
    } elseif (preg_match('#^returns/view/(\d+)$#', $uri, $matches)) {
        $controller = new \App\Controllers\Returns();
        $controller->view($matches[1]);
        $matched = true;
    } elseif (preg_match('#^returns/approve/(\d+)$#', $uri, $matches)) {
        $controller = new \App\Controllers\Returns();
        $controller->approve($matches[1]);
        $matched = true;
    } elseif (preg_match('#^returns/complete/(\d+)$#', $uri, $matches)) {
        $controller = new \App\Controllers\Returns();
        $controller->complete($matches[1]);
        $matched = true;
    } elseif ($uri === 'audit-trail') {
        $controller = new \App\Controllers\AuditTrail();
        $controller->index();
        $matched = true;
    } elseif ($uri === 'reports') {
        $controller = new \App\Controllers\Reports();
        $controller->index();
        $matched = true;
    } elseif ($uri === 'reports/sales') {
        $controller = new \App\Controllers\Reports();
        $controller->sales();
        $matched = true;
    } elseif ($uri === 'reports/products') {
        $controller = new \App\Controllers\Reports();
        $controller->products();
        $matched = true;
    } elseif ($uri === 'reports/expenses') {
        $controller = new \App\Controllers\Reports();
        $controller->expenses();
        $matched = true;
    } elseif ($uri === 'reports/credits-losses') {
        $controller = new \App\Controllers\Reports();
        $controller->creditsLosses();
        $matched = true;
    } elseif ($uri === 'reports/stock-movement') {
        $controller = new \App\Controllers\Reports();
        $controller->stockMovement();
        $matched = true;
    } elseif ($uri === 'reports/most-sold') {
        $controller = new \App\Controllers\Reports();
        $controller->mostSold();
        $matched = true;
    } elseif ($uri === 'reports/daily-sales') {
        $controller = new \App\Controllers\Reports();
        $controller->dailySales();
        $matched = true;
    } elseif ($uri === 'reports/sales-by-cashier') {
        $controller = new \App\Controllers\Reports();
        $controller->salesByCashier();
        $matched = true;
    } elseif ($uri === 'reports/profit-loss') {
        $controller = new \App\Controllers\Reports();
        $controller->profitLoss();
        $matched = true;
    } elseif ($uri === 'reports/export-csv') {
        $controller = new \App\Controllers\Reports();
        $controller->exportCSV();
        $matched = true;
    } elseif ($uri === 'expenses') {
        $controller = new \App\Controllers\Expenses();
        $controller->index();
        $matched = true;
    } elseif ($uri === 'expenses/create') {
        $controller = new \App\Controllers\Expenses();
        if ($method === 'POST') {
            $controller->store();
        } else {
            $controller->create();
        }
        $matched = true;
    } elseif ($uri === 'expenses/store' && $method === 'POST') {
        $controller = new \App\Controllers\Expenses();
        $controller->store();
        $matched = true;
    } elseif (preg_match('#^expenses/edit/(\d+)$#', $uri, $matches)) {
        $controller = new \App\Controllers\Expenses();
        if ($method === 'POST') {
            $controller->update($matches[1]);
        } else {
            $controller->edit($matches[1]);
        }
        $matched = true;
    } elseif (preg_match('#^expenses/update/(\d+)$#', $uri, $matches) && $method === 'POST') {
        $controller = new \App\Controllers\Expenses();
        $controller->update($matches[1]);
        $matched = true;
    } elseif (preg_match('#^expenses/delete/(\d+)$#', $uri, $matches)) {
        $controller = new \App\Controllers\Expenses();
        $controller->delete($matches[1]);
        $matched = true;
    } elseif ($uri === 'stock-movement') {
        $controller = new \App\Controllers\StockMovement();
        $controller->index();
        $matched = true;
    } elseif ($uri === 'stock-movement/create') {
        $controller = new \App\Controllers\StockMovement();
        if ($method === 'POST') {
            $controller->store();
        } else {
            $controller->create();
        }
        $matched = true;
    } elseif ($uri === 'stock-movement/store' && $method === 'POST') {
        $controller = new \App\Controllers\StockMovement();
        $controller->store();
        $matched = true;
    } elseif ($uri === 'purchases') {
        $controller = new \App\Controllers\Purchases();
        $controller->index();
        $matched = true;
    } elseif ($uri === 'purchases/create') {
        $controller = new \App\Controllers\Purchases();
        if ($method === 'POST') {
            $controller->store();
        } else {
            $controller->create();
        }
        $matched = true;
    } elseif ($uri === 'purchases/store' && $method === 'POST') {
        $controller = new \App\Controllers\Purchases();
        $controller->store();
        $matched = true;
    }
}

if (!$matched) {
    http_response_code(404);
    echo "404 - Page not found: /$uri";
}
