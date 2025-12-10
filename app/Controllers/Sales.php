<?php

namespace App\Controllers;

use App\Models\SaleModel;
use App\Models\SaleItemModel;
use App\Models\ProductModel;
use App\Models\CustomerModel;
use App\Models\InventoryTransactionModel;

class Sales extends BaseController
{
    protected $saleModel;
    protected $saleItemModel;
    protected $productModel;
    protected $customerModel;
    protected $inventoryModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->saleModel = new SaleModel();
        $this->saleItemModel = new SaleItemModel();
        $this->productModel = new ProductModel();
        $this->customerModel = new CustomerModel();
        $this->inventoryModel = new InventoryTransactionModel();
    }
    
    public function index()
    {
        if (!$this->checkPermission('sales', 'view')) {
            return redirect()->to('/dashboard')
                ->with('error', 'You do not have permission to view sales');
        }
        
        $sales = $this->saleModel->getSalesWithDetails();
        
        $data = [
            'title' => 'Sales',
            'sales' => $sales
        ];
        
        return view('sales/index', $data);
    }
    
    public function create()
    {
        if (!$this->checkPermission('sales', 'create')) {
            return redirect()->to('/sales')
                ->with('error', 'You do not have permission to create sales');
        }
        
        $products = $this->productModel->where('status', 'active')->findAll();
        $customers = $this->customerModel->getActiveCustomers();
        
        $data = [
            'title' => 'New Sale',
            'products' => $products,
            'customers' => $customers
        ];
        
        return view('sales/create', $data);
    }
    
    public function store()
    {
        $items = json_decode($this->request->getPost('items'), true);
        $customerId = $this->request->getPost('customer_id') ?: null;
        $subtotal = $this->request->getPost('subtotal');
        $tax = $this->request->getPost('tax') ?? 0;
        $discount = $this->request->getPost('discount') ?? 0;
        $total = $this->request->getPost('total');
        $paymentMethod = $this->request->getPost('payment_method') ?? 'cash';
        
        $saleData = [
            'sale_number' => $this->saleModel->generateSaleNumber(),
            'customer_id' => $customerId,
            'user_id' => session()->get('user_id'),
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discount' => $discount,
            'total' => $total,
            'payment_method' => $paymentMethod,
            'payment_status' => 'paid',
            'notes' => $this->request->getPost('notes')
        ];
        
        // Get PDO connection from Model
        $db = $this->saleModel->getDb();
        $db->beginTransaction();
        
        try {
            $saleId = $this->saleModel->insert($saleData);
            
            foreach ($items as $item) {
                $itemData = [
                    'sale_id' => $saleId,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'discount' => $item['discount'] ?? 0,
                    'subtotal' => $item['subtotal']
                ];
                
                $this->saleItemModel->insert($itemData);
                
                // Update stock
                $this->productModel->updateStock($item['product_id'], $item['quantity'], 'subtract');
                
                // Log inventory transaction
                $this->inventoryModel->logTransaction([
                    'product_id' => $item['product_id'],
                    'transaction_type' => 'sale',
                    'quantity' => $item['quantity'],
                    'reference_id' => $saleId,
                    'created_by' => session()->get('user_id')
                ]);
            }
            
            $db->commit();
            
            return redirect()->to('/sales/view/' . $saleId)
                ->with('success', 'Sale completed successfully');
        } catch (\Exception $e) {
            $db->rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to process sale: ' . $e->getMessage());
        }
    }
    
    public function view($id)
    {
        $sale = $this->saleModel->getSaleWithDetails($id);
        $items = $this->saleItemModel->getItemsBySale($id);
        
        if (!$sale) {
            return redirect()->to('/sales')->with('error', 'Sale not found');
        }
        
        $data = [
            'title' => 'Sale Details',
            'sale' => $sale,
            'items' => $items
        ];
        
        return view('sales/view', $data);
    }
}

