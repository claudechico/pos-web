<?php

namespace App\Models;

class SaleReturnModel extends Model
{
    protected $table = 'sale_returns';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    
    protected $allowedFields = [
        'sale_id', 'return_number', 'reason', 'amount', 
        'status', 'created_by'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    public function generateReturnNumber()
    {
        $date = date('Ymd');
        $lastReturn = $this->like('return_number', $date, 'after')
            ->orderBy('id', 'DESC')
            ->first();
        
        if ($lastReturn) {
            $lastNumber = intval(substr($lastReturn['return_number'], -4));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return 'RET' . $date . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
    
    public function getReturnsWithDetails()
    {
        return $this->select('sale_returns.*, sales.sale_number, users.name as user_name, customers.name as customer_name')
            ->join('sales', 'sales.id = sale_returns.sale_id', 'left')
            ->join('users', 'users.id = sale_returns.created_by', 'left')
            ->join('customers', 'customers.id = sales.customer_id', 'left')
            ->orderBy('sale_returns.created_at', 'DESC')
            ->findAll();
    }
    
    public function getReturnWithDetails($id)
    {
        return $this->select('sale_returns.*, sales.sale_number, sales.total as sale_total, users.name as user_name, customers.name as customer_name')
            ->join('sales', 'sales.id = sale_returns.sale_id', 'left')
            ->join('users', 'users.id = sale_returns.created_by', 'left')
            ->join('customers', 'customers.id = sales.customer_id', 'left')
            ->where('sale_returns.id', $id)
            ->first();
    }
}

