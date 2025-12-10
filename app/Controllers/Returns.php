<?php

namespace App\Controllers;

use App\Models\SaleReturnModel;
use App\Models\ReturnItemModel;
use App\Models\SaleModel;
use App\Models\SaleItemModel;
use App\Models\ProductModel;
use App\Models\InventoryTransactionModel;

class Returns extends BaseController
{
    protected $returnModel;
    protected $returnItemModel;
    protected $saleModel;
    protected $saleItemModel;
    protected $productModel;
    protected $inventoryModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->returnModel = new SaleReturnModel();
        $this->returnItemModel = new ReturnItemModel();
        $this->saleModel = new SaleModel();
        $this->saleItemModel = new SaleItemModel();
        $this->productModel = new ProductModel();
        $this->inventoryModel = new InventoryTransactionModel();
    }
    
    public function index()
    {
        $returns = $this->returnModel->getReturnsWithDetails();
        
        $data = [
            'title' => 'Returns & Refunds',
            'returns' => $returns
        ];
        
        return view('returns/index', $data);
    }
    
    public function create()
    {
        $saleId = $this->request->getGet('sale_id');
        $sale = null;
        $items = [];
        
        if ($saleId) {
            $sale = $this->saleModel->getSaleWithDetails($saleId);
            if ($sale) {
                $items = $this->saleItemModel
                    ->select('sale_items.*, products.name as product_name, products.sku')
                    ->join('products', 'products.id = sale_items.product_id', 'left')
                    ->where('sale_items.sale_id', $saleId)
                    ->findAll();
            }
        }
        
        $data = [
            'title' => 'Create Return',
            'sale' => $sale,
            'items' => $items,
            'sales' => $this->saleModel->getSalesWithDetails()
        ];
        
        return view('returns/create', $data);
    }
    
    public function store()
    {
        $saleId = $this->request->getPost('sale_id');
        $reason = $this->request->getPost('reason');
        $items = json_decode($this->request->getPost('items'), true);
        
        if (empty($items)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Please select at least one item to return');
        }
        
        $sale = $this->saleModel->find($saleId);
        if (!$sale) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Sale not found');
        }
        
        // Calculate total return amount
        $totalAmount = 0;
        foreach ($items as $item) {
            $totalAmount += (float)$item['amount'];
        }
        
        $db = $this->returnModel->getDb();
        $db->beginTransaction();
        
        try {
            // Create return record
            $returnData = [
                'sale_id' => $saleId,
                'return_number' => $this->returnModel->generateReturnNumber(),
                'reason' => $reason,
                'amount' => $totalAmount,
                'status' => 'pending',
                'created_by' => session()->get('user_id')
            ];
            
            $returnId = $this->returnModel->insert($returnData);
            
            // Log audit
            $this->logAudit('create', 'returns', $returnId, null, $returnData);
            
            // Create return items and update stock
            foreach ($items as $item) {
                $this->returnItemModel->insert([
                    'return_id' => $returnId,
                    'sale_item_id' => $item['sale_item_id'],
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'amount' => $item['amount'],
                    'reason' => $item['item_reason'] ?? ''
                ]);
                
                // Restore stock
                $this->productModel->updateStock($item['product_id'], $item['quantity'], 'add');
                
                // Log inventory transaction
                $this->inventoryModel->logTransaction([
                    'product_id' => $item['product_id'],
                    'transaction_type' => 'return',
                    'quantity' => $item['quantity'],
                    'reference_id' => $returnId,
                    'created_by' => session()->get('user_id')
                ]);
            }
            
            $db->commit();
            
            return redirect()->to('/returns')
                ->with('success', 'Return created successfully');
        } catch (\Exception $e) {
            $db->rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create return: ' . $e->getMessage());
        }
    }
    
    public function view($id)
    {
        $return = $this->returnModel->getReturnWithDetails($id);
        if (!$return) {
            return redirect()->to('/returns')->with('error', 'Return not found');
        }
        
        $items = $this->returnItemModel->getReturnItems($id);
        
        $data = [
            'title' => 'Return Details - ' . $return['return_number'],
            'return' => $return,
            'items' => $items
        ];
        
        return view('returns/view', $data);
    }
    
    public function approve($id)
    {
        $return = $this->returnModel->find($id);
        if (!$return) {
            return redirect()->to('/returns')->with('error', 'Return not found');
        }
        
        $oldStatus = $return['status'];
        if ($this->returnModel->update($id, ['status' => 'approved'])) {
            $this->logAudit('approve', 'returns', $id, ['status' => $oldStatus], ['status' => 'approved']);
            return redirect()->to('/returns/view/' . $id)
                ->with('success', 'Return approved successfully');
        }
        
        return redirect()->back()->with('error', 'Failed to approve return');
    }
    
    public function complete($id)
    {
        $return = $this->returnModel->find($id);
        if (!$return) {
            return redirect()->to('/returns')->with('error', 'Return not found');
        }
        
        $oldStatus = $return['status'];
        if ($this->returnModel->update($id, ['status' => 'completed'])) {
            $this->logAudit('complete', 'returns', $id, ['status' => $oldStatus], ['status' => 'completed']);
            return redirect()->to('/returns/view/' . $id)
                ->with('success', 'Return completed successfully');
        }
        
        return redirect()->back()->with('error', 'Failed to complete return');
    }
}

