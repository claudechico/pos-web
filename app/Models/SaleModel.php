<?php

namespace App\Models;

class SaleModel extends Model
{
    protected $table = 'sales';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    
    protected $allowedFields = [
        'sale_number', 'customer_id', 'user_id', 'subtotal', 
        'tax', 'discount', 'total', 'payment_method', 
        'payment_status', 'notes'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    public function generateSaleNumber()
    {
        $date = date('Ymd');
        $lastSale = $this->like('sale_number', $date, 'after')
            ->orderBy('id', 'DESC')
            ->first();
        
        if ($lastSale) {
            $lastNumber = intval(substr($lastSale['sale_number'], -4));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return $date . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
    
    public function getSalesWithDetails()
    {
        return $this->select('sales.*, users.name as user_name, customers.name as customer_name')
            ->join('users', 'users.id = sales.user_id', 'left')
            ->join('customers', 'customers.id = sales.customer_id', 'left')
            ->orderBy('sales.created_at', 'DESC')
            ->findAll();
    }
    
    public function getSaleWithDetails($id)
    {
        return $this->select('sales.*, users.name as user_name, customers.name as customer_name, customers.email as customer_email, customers.phone as customer_phone')
            ->join('users', 'users.id = sales.user_id', 'left')
            ->join('customers', 'customers.id = sales.customer_id', 'left')
            ->where('sales.id', $id)
            ->first();
    }
    
    public function getTodaySales()
    {
        return $this->where('DATE(created_at)', date('Y-m-d'))
            ->selectSum('total', 'total_sales')
            ->selectCount('id', 'total_transactions')
            ->first();
    }
}

