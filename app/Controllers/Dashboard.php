<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\SaleModel;
use App\Models\CustomerModel;
use App\Models\CategoryModel;

class Dashboard extends BaseController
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
    
    public function index()
    {
        // Today's sales - get all sales and filter by date
        $allSales = $this->saleModel->findAll();
        $todayDate = date('Y-m-d');
        $todaySales = 0;
        foreach ($allSales as $sale) {
            $saleDate = date('Y-m-d', strtotime($sale['created_at']));
            if ($saleDate === $todayDate) {
                $todaySales += (float)$sale['total'];
            }
        }
        
        // Total products
        $totalProducts = $this->productModel->countAllResults();
        
        // Low stock products
        $lowStockProducts = $this->productModel->getLowStockProducts();
        
        // Recent sales
        $recentSales = $this->saleModel->getSalesWithDetails();
        $recentSales = array_slice($recentSales, 0, 10);
        
        // Total customers
        $totalCustomers = $this->customerModel->countAllResults();
        
        // Total categories
        $totalCategories = $this->categoryModel->countAllResults();
        
        // Sales data for charts - Last 7 days
        $last7DaysSales = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $dayName = date('D', strtotime("-$i days"));
            $daySales = 0;
            foreach ($allSales as $sale) {
                $saleDate = date('Y-m-d', strtotime($sale['created_at']));
                if ($saleDate === $date) {
                    $daySales += (float)$sale['total'];
                }
            }
            $last7DaysSales[] = [
                'date' => $date,
                'day' => $dayName,
                'sales' => $daySales
            ];
        }
        
        // Sales data for charts - Last 6 months
        $last6MonthsSales = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-$i months"));
            $monthName = date('M Y', strtotime("-$i months"));
            $monthSales = 0;
            foreach ($allSales as $sale) {
                $saleMonth = date('Y-m', strtotime($sale['created_at']));
                if ($saleMonth === $month) {
                    $monthSales += (float)$sale['total'];
                }
            }
            $last6MonthsSales[] = [
                'month' => $month,
                'monthName' => $monthName,
                'sales' => $monthSales
            ];
        }
        
        // This week vs last week
        $thisWeekStart = date('Y-m-d', strtotime('monday this week'));
        $thisWeekEnd = date('Y-m-d', strtotime('sunday this week'));
        $lastWeekStart = date('Y-m-d', strtotime('monday last week'));
        $lastWeekEnd = date('Y-m-d', strtotime('sunday last week'));
        
        $thisWeekSales = 0;
        $lastWeekSales = 0;
        foreach ($allSales as $sale) {
            $saleDate = date('Y-m-d', strtotime($sale['created_at']));
            if ($saleDate >= $thisWeekStart && $saleDate <= $thisWeekEnd) {
                $thisWeekSales += (float)$sale['total'];
            }
            if ($saleDate >= $lastWeekStart && $saleDate <= $lastWeekEnd) {
                $lastWeekSales += (float)$sale['total'];
            }
        }
        
        $data = [
            'title' => 'Dashboard',
            'todaySales' => $todaySales,
            'totalProducts' => $totalProducts,
            'totalCustomers' => $totalCustomers,
            'totalCategories' => $totalCategories,
            'lowStockProducts' => $lowStockProducts,
            'recentSales' => $recentSales,
            'last7DaysSales' => $last7DaysSales,
            'last6MonthsSales' => $last6MonthsSales,
            'thisWeekSales' => $thisWeekSales,
            'lastWeekSales' => $lastWeekSales
        ];
        
        return view('dashboard/index', $data);
    }
}

