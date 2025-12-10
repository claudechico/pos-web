<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'POS System' ?></title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php 
    $isLoggedIn = session()->get('user_id');
    ?>
    <?php if ($isLoggedIn): ?>
    <div class="sidebar">
        <div style="padding: 1.5rem; border-bottom: 1px solid #E5E7EB;">
            <div class="logo">POS System</div>
        </div>
        <ul class="sidebar-menu">
            <li><a href="<?= base_url('dashboard') ?>" class="<?= uri_string() == 'dashboard' ? 'active' : '' ?>">
                <i class="fas fa-home"></i> Dashboard
            </a></li>
            <li><a href="<?= base_url('products') ?>" class="<?= strpos(uri_string(), 'products') !== false ? 'active' : '' ?>">
                <i class="fas fa-box"></i> Products
            </a></li>
            <li><a href="<?= base_url('categories') ?>" class="<?= strpos(uri_string(), 'categories') !== false ? 'active' : '' ?>">
                <i class="fas fa-tags"></i> Categories
            </a></li>
            <li><a href="<?= base_url('sales') ?>" class="<?= strpos(uri_string(), 'sales') !== false ? 'active' : '' ?>">
                <i class="fas fa-shopping-cart"></i> Sales
            </a></li>
                    <li><a href="<?= base_url('customers') ?>" class="<?= strpos(uri_string(), 'customers') !== false ? 'active' : '' ?>">
                        <i class="fas fa-users"></i> Customers
                    </a></li>
                    <li><a href="<?= base_url('suppliers') ?>" class="<?= strpos(uri_string(), 'suppliers') !== false ? 'active' : '' ?>">
                        <i class="fas fa-truck"></i> Suppliers
                    </a></li>
                    <li><a href="<?= base_url('purchases') ?>" class="<?= strpos(uri_string(), 'purchases') !== false ? 'active' : '' ?>">
                        <i class="fas fa-shopping-bag"></i> Purchases
                    </a></li>
            <li><a href="<?= base_url('purchase-orders') ?>" class="<?= strpos(uri_string(), 'purchase-orders') !== false ? 'active' : '' ?>">
                <i class="fas fa-file-invoice"></i> Purchase Orders
            </a></li>
            <li><a href="<?= base_url('expenses') ?>" class="<?= strpos(uri_string(), 'expenses') !== false ? 'active' : '' ?>">
                <i class="fas fa-money-bill-wave"></i> Expenses
            </a></li>
            <li><a href="<?= base_url('stock-movement') ?>" class="<?= strpos(uri_string(), 'stock-movement') !== false ? 'active' : '' ?>">
                <i class="fas fa-warehouse"></i> Stock Movement
            </a></li>
            <li><a href="<?= base_url('cash-drawer') ?>" class="<?= strpos(uri_string(), 'cash-drawer') !== false ? 'active' : '' ?>">
                <i class="fas fa-cash-register"></i> Cash Drawer
            </a></li>
            <li><a href="<?= base_url('reports') ?>" class="<?= strpos(uri_string(), 'reports') !== false ? 'active' : '' ?>">
                <i class="fas fa-chart-bar"></i> Reports
            </a></li>
            <li><a href="<?= base_url('settings') ?>" class="<?= strpos(uri_string(), 'settings') !== false ? 'active' : '' ?>">
                <i class="fas fa-cog"></i> Settings
            </a></li>
            <?php if (session()->get('user_role') === 'admin'): ?>
            <li><a href="<?= base_url('users') ?>" class="<?= strpos(uri_string(), 'users') !== false ? 'active' : '' ?>">
                <i class="fas fa-users"></i> Users
            </a></li>
            <li><a href="<?= base_url('permissions') ?>" class="<?= strpos(uri_string(), 'permissions') !== false ? 'active' : '' ?>">
                <i class="fas fa-key"></i> Permissions
            </a></li>
            <li><a href="<?= base_url('audit-trail') ?>" class="<?= strpos(uri_string(), 'audit-trail') !== false ? 'active' : '' ?>">
                <i class="fas fa-history"></i> Audit Trail
            </a></li>
            <?php endif; ?>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="header">
            <div class="header-content">
                <h1 style="font-size: 1.5rem; font-weight: 600; color: var(--text);"><?= $title ?? 'Dashboard' ?></h1>
                <div class="user-info">
                    <span class="user-name"><?= session()->get('user_name') ?></span>
                    <a href="<?= base_url('logout') ?>" class="btn-logout">Logout</a>
                </div>
            </div>
        </div>
        
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>
        
        <?php 
        if (isset($GLOBALS['_view_content'])) {
            echo $GLOBALS['_view_content'];
            unset($GLOBALS['_view_content']);
        }
        ?>
    </div>
    <?php else: ?>
        <?php 
        // For login/register pages, show content without sidebar
        if (isset($GLOBALS['_view_content'])) {
            echo $GLOBALS['_view_content'];
            unset($GLOBALS['_view_content']);
        }
        ?>
    <?php endif; ?>
</body>
</html>

