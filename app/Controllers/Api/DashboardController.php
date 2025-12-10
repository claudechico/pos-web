<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\SaleModel;
use App\Models\CustomerModel;
use App\Models\CategoryModel;

class DashboardController extends BaseController
{
    protected $productModel;
    protected $saleModel;
    protected $customerModel;
    protected $categoryModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->productModel = new ProductModel();
        $this->saleModel = new SaleModel();
        $this->customerModel = new CustomerModel();
        $this->categoryModel = new CategoryModel();
    }
    
    public function stats()
    {
        // Today's sales - get all sales and filter by date
        $allSales = $this->saleModel->findAll();
        $todayDate = date('Y-m-d');
        $todaySalesAmount = 0;
        $todayTransactions = 0;
        foreach ($allSales as $sale) {
            $saleDate = date('Y-m-d', strtotime($sale['created_at']));
            if ($saleDate === $todayDate) {
                $todaySalesAmount += (float)$sale['total'];
                $todayTransactions++;
            }
        }
        $todaySales = [
            'total_sales' => $todaySalesAmount,
            'total_transactions' => $todayTransactions
        ];
        
        // Total products
        $totalProducts = $this->productModel->countAllResults();
        
        // Total customers
        $totalCustomers = $this->customerModel->countAllResults();
        
        // Total categories
        $totalCategories = $this->categoryModel->countAllResults();
        
        // Low stock products
        $lowStockCount = count($this->productModel->getLowStockProducts());
        
        // Recent sales (last 5)
        $recentSales = $this->saleModel->getSalesWithDetails();
        $recentSales = array_slice($recentSales, 0, 5);
        
        return $this->response->setJSON([
            'status' => 'success',
            'data' => [
                'today_sales' => floatval($todaySales['total_sales'] ?? 0),
                'today_transactions' => intval($todaySales['total_transactions'] ?? 0),
                'total_products' => $totalProducts,
                'total_customers' => $totalCustomers,
                'total_categories' => $totalCategories,
                'low_stock_count' => $lowStockCount,
                'recent_sales' => $recentSales
            ]
        ]);
    }
}

