<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\InventoryTransactionModel;

class PurchaseController extends BaseController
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
        $purchases = $this->inventoryModel
            ->select('inventory_transactions.*, products.name as product_name, products.sku, users.name as user_name')
            ->join('products', 'products.id = inventory_transactions.product_id', 'left')
            ->join('users', 'users.id = inventory_transactions.created_by', 'left')
            ->where('inventory_transactions.transaction_type', 'purchase')
            ->orderBy('inventory_transactions.created_at', 'DESC')
            ->findAll();
        
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $purchases
        ]);
    }
    
    public function create()
    {
        $data = $this->request->getJSON(true);
        
        $product = $this->productModel->find($data['product_id']);
        if (!$product) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Product not found'
            ])->setStatusCode(404);
        }
        
        $transactionData = [
            'product_id' => $data['product_id'],
            'transaction_type' => 'purchase',
            'quantity' => $data['quantity'],
            'reference_id' => null,
            'notes' => $data['notes'] ?? '',
            'created_by' => session()->get('user_id')
        ];
        
        $this->inventoryModel->insert($transactionData);
        $this->productModel->updateStock($data['product_id'], $data['quantity'], 'add');
        
        if (isset($data['cost']) && $data['cost'] > 0) {
            $this->productModel->update($data['product_id'], ['cost' => $data['cost']]);
        }
        
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Purchase recorded successfully'
        ])->setStatusCode(201);
    }
}

