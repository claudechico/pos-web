<?php

namespace App\Models;

class SaleItemModel extends Model
{
    protected $table = 'sale_items';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    
    protected $allowedFields = [
        'sale_id', 'product_id', 'quantity', 'unit_price', 
        'discount', 'subtotal'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = null;
    
    public function getItemsBySale($saleId)
    {
        return $this->select('sale_items.*, products.name as product_name, products.sku')
            ->join('products', 'products.id = sale_items.product_id')
            ->where('sale_items.sale_id', $saleId)
            ->findAll();
    }
}

