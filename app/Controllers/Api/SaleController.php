<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\SaleModel;
use App\Models\SaleItemModel;
use App\Models\ProductModel;
use App\Models\InventoryTransactionModel;

class SaleController extends BaseController
{
    protected $saleModel;
    protected $saleItemModel;
    protected $productModel;
    protected $inventoryModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->saleModel = new SaleModel();
        $this->saleItemModel = new SaleItemModel();
        $this->productModel = new ProductModel();
        $this->inventoryModel = new InventoryTransactionModel();
    }
    
    public function index()
    {
        $sales = $this->saleModel->getSalesWithDetails();
        
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $sales
        ]);
    }
    
    public function show($id)
    {
        $sale = $this->saleModel->getSaleWithDetails($id);
        $items = $this->saleItemModel->getItemsBySale($id);
        
        if (!$sale) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Sale not found'
            ])->setStatusCode(404);
        }
        
        $sale['items'] = $items;
        
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $sale
        ]);
    }
    
    public function create()
    {
        $data = $this->request->getJSON(true);
        
        $saleData = [
            'sale_number' => $this->saleModel->generateSaleNumber(),
            'customer_id' => $data['customer_id'] ?? null,
            'user_id' => session()->get('user_id'),
            'subtotal' => $data['subtotal'],
            'tax' => $data['tax'] ?? 0,
            'discount' => $data['discount'] ?? 0,
            'total' => $data['total'],
            'payment_method' => $data['payment_method'] ?? 'cash',
            'payment_status' => 'paid',
            'notes' => $data['notes'] ?? ''
        ];
        
        // Get PDO connection from Model
        $db = $this->saleModel->getDb();
        $db->beginTransaction();
        
        try {
            $saleId = $this->saleModel->insert($saleData);
            
            foreach ($data['items'] as $item) {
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
            
            $sale = $this->saleModel->getSaleWithDetails($saleId);
            $sale['items'] = $this->saleItemModel->getItemsBySale($saleId);
            
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Sale completed successfully',
                'data' => $sale
            ])->setStatusCode(201);
        } catch (\Exception $e) {
            $db->rollBack();
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to process sale: ' . $e->getMessage()
            ])->setStatusCode(400);
        }
    }
    
    public function today()
    {
        $sales = $this->saleModel->where('DATE(created_at)', date('Y-m-d'))
            ->getSalesWithDetails();
        
        $stats = $this->saleModel->where('DATE(created_at)', date('Y-m-d'))
            ->selectSum('total', 'total_sales')
            ->selectCount('id', 'total_transactions')
            ->first();
        
        return $this->response->setJSON([
            'status' => 'success',
            'data' => [
                'sales' => $sales,
                'stats' => $stats
            ]
        ]);
    }
}

