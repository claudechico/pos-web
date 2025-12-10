<?php

namespace App\Models;

class ReturnItemModel extends Model
{
    protected $table = 'return_items';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    
    protected $allowedFields = [
        'return_id', 'sale_item_id', 'product_id', 
        'quantity', 'amount', 'reason'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = null;
    
    public function getReturnItems($returnId)
    {
        return $this->select('return_items.*, products.name as product_name, products.sku')
            ->join('products', 'products.id = return_items.product_id', 'left')
            ->where('return_items.return_id', $returnId)
            ->findAll();
    }
}

