<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\InventoryTransactionModel;

class Purchases extends BaseController
{
    protected $productModel;
    protected $inventoryModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->productModel = new ProductModel();
        $this->inventoryModel = new InventoryTransactionModel();
    }
    
    public function index()
    {
        // Get all purchase transactions
        $purchases = $this->inventoryModel
            ->select('inventory_transactions.*, products.name as product_name, products.sku, products.price, users.name as user_name')
            ->join('products', 'products.id = inventory_transactions.product_id', 'left')
            ->join('users', 'users.id = inventory_transactions.created_by', 'left')
            ->where('inventory_transactions.transaction_type', 'purchase')
            ->orderBy('inventory_transactions.created_at', 'DESC')
            ->findAll();
        
        $data = [
            'title' => 'Purchases',
            'purchases' => $purchases
        ];
        
        return view('purchases/index', $data);
    }
    
    public function create()
    {
        $products = $this->productModel->where('status', 'active')->findAll();
        
        $data = [
            'title' => 'Add Purchase',
            'products' => $products
        ];
        
        return view('purchases/create', $data);
    }
    
    public function store()
    {
        $productId = $this->request->getPost('product_id');
        $quantity = (int)$this->request->getPost('quantity');
        $cost = $this->request->getPost('cost');
        $notes = $this->request->getPost('notes');
        
        $product = $this->productModel->find($productId);
        if (!$product) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Product not found');
        }
        
        try {
            // Log the purchase transaction
            $transactionData = [
                'product_id' => $productId,
                'transaction_type' => 'purchase',
                'quantity' => $quantity,
                'reference_id' => null,
                'notes' => $notes,
                'created_by' => session()->get('user_id')
            ];
            
            $this->inventoryModel->insert($transactionData);
            
            // Update product stock
            $this->productModel->updateStock($productId, $quantity, 'add');
            
            // Update product cost if provided
            if ($cost && $cost > 0) {
                $this->productModel->update($productId, ['cost' => $cost]);
            }
            
            return redirect()->to('/purchases')
                ->with('success', 'Purchase recorded successfully');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to record purchase: ' . $e->getMessage());
        }
    }
}

