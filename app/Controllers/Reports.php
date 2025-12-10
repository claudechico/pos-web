<?php

namespace App\Controllers;

use App\Models\SaleModel;
use App\Models\ProductModel;
use App\Models\SaleItemModel;
use App\Models\ExpenseModel;
use App\Models\CreditLossModel;
use App\Models\InventoryTransactionModel;
use App\Models\UserModel;

class Reports extends BaseController
{
    protected $saleModel;
    protected $productModel;
    protected $saleItemModel;
    protected $expenseModel;
    protected $creditLossModel;
    protected $inventoryTransactionModel;
    protected $userModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->saleModel = new SaleModel();
        $this->productModel = new ProductModel();
        $this->saleItemModel = new SaleItemModel();
        $this->expenseModel = new ExpenseModel();
        $this->creditLossModel = new CreditLossModel();
        $this->inventoryTransactionModel = new InventoryTransactionModel();
        $this->userModel = new UserModel();
    }
    
    public function index()
    {
        $data = [
            'title' => 'Reports'
        ];
        
        return view('reports/index', $data);
    }
    
    public function sales()
    {
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-d');
        
        // Get all sales with details first, then filter by date
        $allSales = $this->saleModel->getSalesWithDetails();
        $sales = array_filter($allSales, function($sale) use ($startDate, $endDate) {
            $saleDate = date('Y-m-d', strtotime($sale['created_at']));
            return $saleDate >= $startDate && $saleDate <= $endDate;
        });
        $sales = array_values($sales); // Re-index array
        
        $totalSales = array_sum(array_column($sales, 'total'));
        $totalTransactions = count($sales);
        
        $data = [
            'title' => 'Sales Report',
            'sales' => $sales,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalSales' => $totalSales,
            'totalTransactions' => $totalTransactions
        ];
        
        return view('reports/sales', $data);
    }
    
    public function products()
    {
        $products = $this->productModel->getProductsWithCategory();
        
        // Get sales data for each product
        foreach ($products as &$product) {
            $items = $this->saleItemModel->where('product_id', $product['id'])->findAll();
            $product['total_sold'] = array_sum(array_column($items, 'quantity'));
            $product['total_revenue'] = array_sum(array_column($items, 'subtotal'));
        }
        
        $data = [
            'title' => 'Products Report',
            'products' => $products
        ];
        
        return view('reports/products', $data);
    }
    
    public function expenses()
    {
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-d');
        
        $expenses = $this->expenseModel->getExpensesWithUser($startDate, $endDate);
        $totalExpenses = $this->expenseModel->getTotalExpenses($startDate, $endDate);
        
        $data = [
            'title' => 'Expenses Report',
            'expenses' => $expenses,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalExpenses' => $totalExpenses
        ];
        
        return view('reports/expenses', $data);
    }
    
    public function creditsLosses()
    {
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-d');
        $type = $this->request->getGet('type') ?? null;
        
        $transactions = $this->creditLossModel->getCreditsLossesWithUser($startDate, $endDate, $type);
        $totalCredits = $this->creditLossModel->getTotalCredits($startDate, $endDate);
        $totalLosses = $this->creditLossModel->getTotalLosses($startDate, $endDate);
        
        $data = [
            'title' => 'Credits & Losses Report',
            'transactions' => $transactions,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'type' => $type,
            'totalCredits' => $totalCredits,
            'totalLosses' => $totalLosses
        ];
        
        return view('reports/credits_losses', $data);
    }
    
    public function stockMovement()
    {
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-d');
        $productId = $this->request->getGet('product_id') ?? null;
        
        $qb = $this->inventoryTransactionModel
            ->select('inventory_transactions.*, products.name as product_name, products.sku, users.name as user_name')
            ->join('products', 'products.id = inventory_transactions.product_id', 'left')
            ->join('users', 'users.id = inventory_transactions.created_by', 'left')
            ->orderBy('inventory_transactions.created_at', 'DESC');
        
        if ($startDate) {
            $qb->where('DATE(inventory_transactions.created_at) >=', $startDate);
        }
        if ($endDate) {
            $qb->where('DATE(inventory_transactions.created_at) <=', $endDate);
        }
        if ($productId) {
            $qb->where('inventory_transactions.product_id', $productId);
        }
        
        $transactions = $qb->findAll();
        
        $data = [
            'title' => 'Stock Movement Report',
            'transactions' => $transactions,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'productId' => $productId,
            'products' => $this->productModel->findAll()
        ];
        
        return view('reports/stock_movement', $data);
    }
    
    public function mostSold()
    {
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-d');
        $limit = (int)($this->request->getGet('limit') ?? 20);
        
        // Get all sale items in date range
        $allItems = $this->saleItemModel
            ->select('sale_items.*, sales.created_at as sale_date')
            ->join('sales', 'sales.id = sale_items.sale_id', 'left')
            ->findAll();
        
        // Filter by date and group by product
        $productSales = [];
        foreach ($allItems as $item) {
            $saleDate = date('Y-m-d', strtotime($item['sale_date']));
            if ($saleDate >= $startDate && $saleDate <= $endDate) {
                $productId = $item['product_id'];
                if (!isset($productSales[$productId])) {
                    $productSales[$productId] = [
                        'product_id' => $productId,
                        'total_quantity' => 0,
                        'total_revenue' => 0
                    ];
                }
                $productSales[$productId]['total_quantity'] += $item['quantity'];
                $productSales[$productId]['total_revenue'] += $item['subtotal'];
            }
        }
        
        // Sort by quantity and get top products
        usort($productSales, function($a, $b) {
            return $b['total_quantity'] - $a['total_quantity'];
        });
        $productSales = array_slice($productSales, 0, $limit);
        
        // Get product details
        foreach ($productSales as &$sale) {
            $product = $this->productModel->getProductWithCategory($sale['product_id']);
            $sale['product_name'] = $product['name'] ?? 'Unknown';
            $sale['category_name'] = $product['category_name'] ?? 'N/A';
            $sale['sku'] = $product['sku'] ?? 'N/A';
        }
        
        $data = [
            'title' => 'Most Sold Products',
            'products' => $productSales,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'limit' => $limit
        ];
        
        return view('reports/most_sold', $data);
    }
    
    // Daily Sales Report
    public function dailySales()
    {
        $date = $this->request->getGet('date') ?? date('Y-m-d');
        
        $allSales = $this->saleModel->getSalesWithDetails();
        $sales = array_filter($allSales, function($sale) use ($date) {
            $saleDate = date('Y-m-d', strtotime($sale['created_at']));
            return $saleDate === $date;
        });
        $sales = array_values($sales);
        
        $totalSales = array_sum(array_column($sales, 'total'));
        $totalTransactions = count($sales);
        
        // Export to CSV if requested
        if ($this->request->getGet('export') === 'csv') {
            $this->exportSalesToCSV($sales, 'daily_sales_' . $date);
            return;
        }
        
        $data = [
            'title' => 'Daily Sales Report',
            'sales' => $sales,
            'date' => $date,
            'totalSales' => $totalSales,
            'totalTransactions' => $totalTransactions
        ];
        
        return view('reports/daily_sales', $data);
    }
    
    // Sales by Cashier Report
    public function salesByCashier()
    {
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-d');
        $cashierId = $this->request->getGet('cashier_id') ?? null;
        
        $allSales = $this->saleModel->getSalesWithDetails();
        $sales = array_filter($allSales, function($sale) use ($startDate, $endDate, $cashierId) {
            $saleDate = date('Y-m-d', strtotime($sale['created_at']));
            $dateMatch = $saleDate >= $startDate && $saleDate <= $endDate;
            $cashierMatch = $cashierId ? $sale['user_id'] == $cashierId : true;
            return $dateMatch && $cashierMatch;
        });
        $sales = array_values($sales);
        
        // Group by cashier
        $cashierSales = [];
        foreach ($sales as $sale) {
            $userId = $sale['user_id'];
            if (!isset($cashierSales[$userId])) {
                $cashierSales[$userId] = [
                    'user_id' => $userId,
                    'user_name' => $sale['user_name'] ?? 'Unknown',
                    'total_sales' => 0,
                    'total_transactions' => 0
                ];
            }
            $cashierSales[$userId]['total_sales'] += (float)$sale['total'];
            $cashierSales[$userId]['total_transactions']++;
        }
        
        // Export to CSV if requested
        if ($this->request->getGet('export') === 'csv') {
            $this->exportCashierSalesToCSV($cashierSales, $startDate, $endDate);
            return;
        }
        
        $data = [
            'title' => 'Sales by Cashier',
            'cashierSales' => array_values($cashierSales),
            'startDate' => $startDate,
            'endDate' => $endDate,
            'cashierId' => $cashierId,
            'cashiers' => $this->userModel->where('role', 'cashier')->orWhere('role', 'admin')->findAll(),
            'allSales' => $sales
        ];
        
        return view('reports/sales_by_cashier', $data);
    }
    
    // Profit/Loss Report
    public function profitLoss()
    {
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-d');
        
        // Get sales
        $allSales = $this->saleModel->getSalesWithDetails();
        $sales = array_filter($allSales, function($sale) use ($startDate, $endDate) {
            $saleDate = date('Y-m-d', strtotime($sale['created_at']));
            return $saleDate >= $startDate && $saleDate <= $endDate;
        });
        $sales = array_values($sales);
        
        // Calculate revenue
        $totalRevenue = array_sum(array_column($sales, 'total'));
        
        // Calculate cost of goods sold (COGS) - simplified: use purchase price
        $totalCOGS = 0;
        foreach ($sales as $sale) {
            $items = $this->saleItemModel->where('sale_id', $sale['id'])->findAll();
            foreach ($items as $item) {
                $product = $this->productModel->find($item['product_id']);
                if ($product) {
                    // Assuming purchase_price exists, otherwise use 0
                    $costPrice = $product['purchase_price'] ?? 0;
                    $totalCOGS += $costPrice * $item['quantity'];
                }
            }
        }
        
        // Get expenses
        $expenses = $this->expenseModel->getExpensesWithUser($startDate, $endDate);
        $totalExpenses = $this->expenseModel->getTotalExpenses($startDate, $endDate);
        
        // Calculate profit
        $grossProfit = $totalRevenue - $totalCOGS;
        $netProfit = $grossProfit - $totalExpenses;
        
        // Export to CSV if requested
        if ($this->request->getGet('export') === 'csv') {
            $this->exportProfitLossToCSV($startDate, $endDate, $totalRevenue, $totalCOGS, $totalExpenses, $grossProfit, $netProfit);
            return;
        }
        
        $data = [
            'title' => 'Profit & Loss Report',
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalRevenue' => $totalRevenue,
            'totalCOGS' => $totalCOGS,
            'totalExpenses' => $totalExpenses,
            'grossProfit' => $grossProfit,
            'netProfit' => $netProfit,
            'sales' => $sales,
            'expenses' => $expenses
        ];
        
        return view('reports/profit_loss', $data);
    }
    
    // Export Sales to CSV
    private function exportSalesToCSV($sales, $filename)
    {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // Headers
        fputcsv($output, ['Sale #', 'Customer', 'Cashier', 'Subtotal', 'Tax', 'Discount', 'Total', 'Payment Method', 'Date']);
        
        // Data
        foreach ($sales as $sale) {
            fputcsv($output, [
                $sale['sale_number'],
                $sale['customer_name'] ?? 'Walk-in',
                $sale['user_name'] ?? 'Unknown',
                $sale['subtotal'],
                $sale['tax'],
                $sale['discount'],
                $sale['total'],
                $sale['payment_method'],
                date('Y-m-d H:i:s', strtotime($sale['created_at']))
            ]);
        }
        
        fclose($output);
        exit;
    }
    
    // Export Cashier Sales to CSV
    private function exportCashierSalesToCSV($cashierSales, $startDate, $endDate)
    {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="sales_by_cashier_' . $startDate . '_to_' . $endDate . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // Headers
        fputcsv($output, ['Cashier Name', 'Total Sales', 'Total Transactions', 'Average Sale']);
        
        // Data
        foreach ($cashierSales as $cashier) {
            $avgSale = $cashier['total_transactions'] > 0 ? $cashier['total_sales'] / $cashier['total_transactions'] : 0;
            fputcsv($output, [
                $cashier['user_name'],
                $cashier['total_sales'],
                $cashier['total_transactions'],
                number_format($avgSale, 2)
            ]);
        }
        
        fclose($output);
        exit;
    }
    
    // Export Profit/Loss to CSV
    private function exportProfitLossToCSV($startDate, $endDate, $revenue, $cogs, $expenses, $grossProfit, $netProfit)
    {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="profit_loss_' . $startDate . '_to_' . $endDate . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // Headers
        fputcsv($output, ['Profit & Loss Report']);
        fputcsv($output, ['Period: ' . $startDate . ' to ' . $endDate]);
        fputcsv($output, []);
        fputcsv($output, ['Item', 'Amount']);
        fputcsv($output, ['Total Revenue', $revenue]);
        fputcsv($output, ['Cost of Goods Sold (COGS)', $cogs]);
        fputcsv($output, ['Gross Profit', $grossProfit]);
        fputcsv($output, ['Total Expenses', $expenses]);
        fputcsv($output, ['Net Profit', $netProfit]);
        
        fclose($output);
        exit;
    }
    
    // Export any report to CSV (generic)
    public function exportCSV()
    {
        $reportType = $this->request->getGet('type');
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-d');
        
        switch ($reportType) {
            case 'sales':
                $allSales = $this->saleModel->getSalesWithDetails();
                $sales = array_filter($allSales, function($sale) use ($startDate, $endDate) {
                    $saleDate = date('Y-m-d', strtotime($sale['created_at']));
                    return $saleDate >= $startDate && $saleDate <= $endDate;
                });
                $this->exportSalesToCSV(array_values($sales), 'sales_report_' . $startDate . '_to_' . $endDate);
                break;
                
            case 'products':
                $products = $this->productModel->getProductsWithCategory();
                header('Content-Type: text/csv');
                header('Content-Disposition: attachment; filename="products_report.csv"');
                $output = fopen('php://output', 'w');
                fputcsv($output, ['SKU', 'Product Name', 'Category', 'Price', 'Stock', 'Total Sold', 'Total Revenue']);
                foreach ($products as $product) {
                    $items = $this->saleItemModel->where('product_id', $product['id'])->findAll();
                    $totalSold = array_sum(array_column($items, 'quantity'));
                    $totalRevenue = array_sum(array_column($items, 'subtotal'));
                    fputcsv($output, [
                        $product['sku'],
                        $product['name'],
                        $product['category_name'] ?? 'N/A',
                        $product['price'],
                        $product['stock_quantity'],
                        $totalSold,
                        $totalRevenue
                    ]);
                }
                fclose($output);
                exit;
                break;
                
            default:
                return redirect()->to('/reports')->with('error', 'Invalid report type');
        }
    }
}

