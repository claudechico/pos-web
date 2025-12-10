<?php

namespace App\Models;

class PurchaseOrderItemModel extends Model
{
    protected $table = 'purchase_order_items';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    
    protected $allowedFields = [
        'purchase_order_id', 'product_id', 'quantity', 'unit_price', 'subtotal'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    public function getItemsWithProductDetails($poId)
    {
        return $this->select('purchase_order_items.*, products.name as product_name, products.sku, products.stock_quantity')
            ->join('products', 'products.id = purchase_order_items.product_id', 'left')
            ->where('purchase_order_items.purchase_order_id', $poId)
            ->findAll();
    }
}

