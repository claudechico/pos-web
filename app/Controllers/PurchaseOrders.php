<?php

namespace App\Controllers;

use App\Models\PurchaseOrderModel;
use App\Models\PurchaseOrderItemModel;
use App\Models\SupplierModel;
use App\Models\ProductModel;
use App\Models\GoodsReceivedNoteModel;
use App\Models\InventoryTransactionModel;

class PurchaseOrders extends BaseController
{
    protected $poModel;
    protected $poItemModel;
    protected $supplierModel;
    protected $productModel;
    protected $grnModel;
    protected $inventoryModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->poModel = new PurchaseOrderModel();
        $this->poItemModel = new PurchaseOrderItemModel();
        $this->supplierModel = new SupplierModel();
        $this->productModel = new ProductModel();
        $this->grnModel = new GoodsReceivedNoteModel();
        $this->inventoryModel = new InventoryTransactionModel();
    }
    
    public function index()
    {
        if (!$this->checkPermission('purchase-orders', 'view')) {
            return redirect()->to('/dashboard')
                ->with('error', 'You do not have permission to view purchase orders');
        }
        
        $status = $this->request->getGet('status');
        $orders = $this->poModel->getOrdersWithDetails($status);
        
        $data = [
            'title' => 'Purchase Orders',
            'orders' => $orders,
            'status' => $status
        ];
        
        return view('purchase_orders/index', $data);
    }
    
    public function create()
    {
        if (!$this->checkPermission('purchase-orders', 'create')) {
            return redirect()->to('/purchase-orders')
                ->with('error', 'You do not have permission to create purchase orders');
        }
        
        $suppliers = $this->supplierModel->findAll();
        $products = $this->productModel->findAll();
        
        $data = [
            'title' => 'Create Purchase Order',
            'suppliers' => $suppliers,
            'products' => $products
        ];
        
        return view('purchase_orders/create', $data);
    }
    
    public function store()
    {
        if (!$this->checkPermission('purchase-orders', 'create')) {
            return redirect()->to('/purchase-orders')
                ->with('error', 'You do not have permission to create purchase orders');
        }
        
        $supplierId = $this->request->getPost('supplier_id');
        $items = json_decode($this->request->getPost('items'), true);
        
        if (empty($items)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Please add at least one item to the purchase order');
        }
        
        $db = $this->poModel->getDb();
        $db->beginTransaction();
        
        try {
            // Calculate total
            $total = 0;
            foreach ($items as $item) {
                $total += $item['quantity'] * $item['unit_price'];
            }
            
            // Create purchase order
            $poData = [
                'order_number' => $this->poModel->generateOrderNumber(),
                'supplier_id' => $supplierId ?: null,
                'total' => $total,
                'status' => 'draft',
                'created_by' => session()->get('user_id')
            ];
            
            $poId = $this->poModel->insert($poData);
            
            if (!$poId) {
                throw new \Exception('Failed to create purchase order');
            }
            
            // Create purchase order items
            foreach ($items as $item) {
                $this->poItemModel->insert([
                    'purchase_order_id' => $poId,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['quantity'] * $item['unit_price']
                ]);
            }
            
            $this->logAudit('create', 'purchase-orders', $poId, null, $poData);
            
            $db->commit();
            return redirect()->to('/purchase-orders/view/' . $poId)
                ->with('success', 'Purchase order created successfully');
                
        } catch (\Exception $e) {
            $db->rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create purchase order: ' . $e->getMessage());
        }
    }
    
    public function view($id)
    {
        if (!$this->checkPermission('purchase-orders', 'view')) {
            return redirect()->to('/purchase-orders')
                ->with('error', 'You do not have permission to view purchase orders');
        }
        
        $order = $this->poModel->getOrderWithDetails($id);
        if (!$order) {
            return redirect()->to('/purchase-orders')
                ->with('error', 'Purchase order not found');
        }
        
        $items = $this->poItemModel->getItemsWithProductDetails($id);
        $grn = $this->grnModel->where('purchase_order_id', $id)->first();
        
        $data = [
            'title' => 'Purchase Order Details',
            'order' => $order,
            'items' => $items,
            'grn' => $grn
        ];
        
        return view('purchase_orders/view', $data);
    }
    
    public function approve($id)
    {
        if (!$this->checkPermission('purchase-orders', 'approve')) {
            return redirect()->to('/purchase-orders')
                ->with('error', 'You do not have permission to approve purchase orders');
        }
        
        $order = $this->poModel->find($id);
        if (!$order) {
            return redirect()->to('/purchase-orders')
                ->with('error', 'Purchase order not found');
        }
        
        if ($order['status'] !== 'draft' && $order['status'] !== 'pending') {
            return redirect()->to('/purchase-orders/view/' . $id)
                ->with('error', 'Only draft or pending orders can be approved');
        }
        
        $oldStatus = $order['status'];
        if ($this->poModel->update($id, [
            'status' => 'approved',
            'approved_by' => session()->get('user_id'),
            'approved_at' => date('Y-m-d H:i:s')
        ])) {
            $this->logAudit('approve', 'purchase-orders', $id, ['status' => $oldStatus], ['status' => 'approved']);
            return redirect()->to('/purchase-orders/view/' . $id)
                ->with('success', 'Purchase order approved successfully');
        }
        
        return redirect()->back()->with('error', 'Failed to approve purchase order');
    }
    
    public function receive($id)
    {
        if (!$this->checkPermission('purchase-orders', 'receive')) {
            return redirect()->to('/purchase-orders')
                ->with('error', 'You do not have permission to receive purchase orders');
        }
        
        $order = $this->poModel->getOrderWithDetails($id);
        if (!$order) {
            return redirect()->to('/purchase-orders')
                ->with('error', 'Purchase order not found');
        }
        
        if ($order['status'] !== 'approved') {
            return redirect()->to('/purchase-orders/view/' . $id)
                ->with('error', 'Only approved orders can be received');
        }
        
        $items = $this->poItemModel->getItemsWithProductDetails($id);
        
        $data = [
            'title' => 'Receive Goods',
            'order' => $order,
            'items' => $items
        ];
        
        return view('purchase_orders/receive', $data);
    }
    
    public function storeReceive($id)
    {
        if (!$this->checkPermission('purchase-orders', 'receive')) {
            return redirect()->to('/purchase-orders')
                ->with('error', 'You do not have permission to receive purchase orders');
        }
        
        $order = $this->poModel->find($id);
        if (!$order) {
            return redirect()->to('/purchase-orders')
                ->with('error', 'Purchase order not found');
        }
        
        $receivedItems = json_decode($this->request->getPost('items'), true);
        $notes = $this->request->getPost('notes');
        
        if (empty($receivedItems)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Please specify received quantities');
        }
        
        $db = $this->poModel->getDb();
        $db->beginTransaction();
        
        try {
            // Create GRN
            $grnData = [
                'grn_number' => $this->grnModel->generateGRNNumber(),
                'purchase_order_id' => $id,
                'received_date' => date('Y-m-d H:i:s'),
                'received_by' => session()->get('user_id'),
                'notes' => $notes
            ];
            
            $grnId = $this->grnModel->insert($grnData);
            
            // Update stock and create inventory transactions
            foreach ($receivedItems as $item) {
                if ($item['received_quantity'] > 0) {
                    // Update product stock
                    $product = $this->productModel->find($item['product_id']);
                    if ($product) {
                        $newStock = ($product['stock_quantity'] ?? 0) + $item['received_quantity'];
                        $this->productModel->update($item['product_id'], [
                            'stock_quantity' => $newStock
                        ]);
                        
                        // Log inventory transaction
                        $this->inventoryModel->logTransaction([
                            'product_id' => $item['product_id'],
                            'transaction_type' => 'purchase',
                            'quantity' => $item['received_quantity'],
                            'reference_id' => $grnId,
                            'created_by' => session()->get('user_id')
                        ]);
                    }
                }
            }
            
            // Update PO status
            $this->poModel->update($id, [
                'status' => 'received',
                'received_by' => session()->get('user_id')
            ]);
            
            $this->logAudit('receive', 'purchase-orders', $id, ['status' => $order['status']], ['status' => 'received']);
            
            $db->commit();
            return redirect()->to('/purchase-orders/view/' . $id)
                ->with('success', 'Goods received successfully');
                
        } catch (\Exception $e) {
            $db->rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to receive goods: ' . $e->getMessage());
        }
    }
    
    public function cancel($id)
    {
        if (!$this->checkPermission('purchase-orders', 'update')) {
            return redirect()->to('/purchase-orders')
                ->with('error', 'You do not have permission to cancel purchase orders');
        }
        
        $order = $this->poModel->find($id);
        if (!$order) {
            return redirect()->to('/purchase-orders')
                ->with('error', 'Purchase order not found');
        }
        
        if (!in_array($order['status'], ['draft', 'pending'])) {
            return redirect()->to('/purchase-orders/view/' . $id)
                ->with('error', 'Only draft or pending orders can be cancelled');
        }
        
        $oldStatus = $order['status'];
        if ($this->poModel->update($id, ['status' => 'cancelled'])) {
            $this->logAudit('cancel', 'purchase-orders', $id, ['status' => $oldStatus], ['status' => 'cancelled']);
            return redirect()->to('/purchase-orders/view/' . $id)
                ->with('success', 'Purchase order cancelled successfully');
        }
        
        return redirect()->back()->with('error', 'Failed to cancel purchase order');
    }
}

