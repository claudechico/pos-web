<?php

namespace App\Models;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    
    protected $allowedFields = [
        'category_id', 'name', 'description', 'sku', 'barcode', 
        'price', 'cost', 'stock_quantity', 'min_stock_level', 
        'image', 'status'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[200]',
        'price' => 'required|decimal',
        'stock_quantity' => 'permit_empty|integer',
    ];
    
    public function getProductsWithCategory()
    {
        return $this->select('products.*, categories.name as category_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->orderBy('products.created_at', 'DESC')
            ->findAll();
    }
    
    public function getProductWithCategory($id)
    {
        return $this->select('products.*, categories.name as category_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.id', $id)
            ->first();
    }
    
    public function updateStock($productId, $quantity, $operation = 'subtract')
    {
        $product = $this->find($productId);
        if (!$product) {
            return false;
        }
        
        if ($operation === 'subtract') {
            $newStock = max(0, $product['stock_quantity'] - $quantity);
        } else {
            $newStock = $product['stock_quantity'] + $quantity;
        }
        
        return $this->update($productId, ['stock_quantity' => $newStock]);
    }
    
    public function getLowStockProducts()
    {
        // Use direct query for column-to-column comparison
        $db = $this->db();
        $stmt = $db->prepare("SELECT * FROM {$this->table} WHERE stock_quantity <= min_stock_level AND status = ?");
        $stmt->execute(['active']);
        return $stmt->fetchAll();
    }
}

