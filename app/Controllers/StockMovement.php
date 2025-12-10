<?php

namespace App\Controllers;

use App\Models\InventoryTransactionModel;
use App\Models\ProductModel;

class StockMovement extends BaseController
{
    protected $inventoryModel;
    protected $productModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->inventoryModel = new InventoryTransactionModel();
        $this->productModel = new ProductModel();
    }
    
    public function index()
    {
        $transactions = $this->inventoryModel
            ->select('inventory_transactions.*, products.name as product_name, products.sku, users.name as user_name')
            ->join('products', 'products.id = inventory_transactions.product_id', 'left')
            ->join('users', 'users.id = inventory_transactions.created_by', 'left')
            ->orderBy('inventory_transactions.created_at', 'DESC')
            ->findAll();
        
        $data = [
            'title' => 'Stock Movement',
            'transactions' => $transactions
        ];
        
        return view('stock_movement/index', $data);
    }
    
    public function create()
    {
        $products = $this->productModel->where('status', 'active')->findAll();
        
        $data = [
            'title' => 'Add Stock Movement',
            'products' => $products
        ];
        
        return view('stock_movement/create', $data);
    }
    
    public function store()
    {
        $productId = $this->request->getPost('product_id');
        $transactionType = $this->request->getPost('transaction_type');
        $quantity = (int)$this->request->getPost('quantity');
        $notes = $this->request->getPost('notes');
        
        $product = $this->productModel->find($productId);
        if (!$product) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Product not found');
        }
        
        $data = [
            'product_id' => $productId,
            'transaction_type' => $transactionType,
            'quantity' => $quantity,
            'reference_id' => null,
            'notes' => $notes,
            'created_by' => session()->get('user_id')
        ];
        
        // Start transaction
        try {
            // Log the transaction
            $this->inventoryModel->insert($data);
            
            // Update product stock based on transaction type
            if ($transactionType === 'purchase' || $transactionType === 'return') {
                // Add stock
                $this->productModel->updateStock($productId, $quantity, 'add');
            } elseif ($transactionType === 'sale' || $transactionType === 'adjustment') {
                // Subtract stock
                $this->productModel->updateStock($productId, $quantity, 'subtract');
            }
            
            return redirect()->to('/stock-movement')
                ->with('success', 'Stock movement recorded successfully');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to record stock movement: ' . $e->getMessage());
        }
    }
}

