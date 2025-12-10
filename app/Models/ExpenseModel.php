<?php

namespace App\Models;

class ExpenseModel extends Model
{
    protected $table = 'expenses';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    
    protected $allowedFields = [
        'category', 'description', 'amount', 'expense_date', 
        'payment_method', 'receipt_number', 'created_by'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    public function getExpensesWithUser($startDate = null, $endDate = null)
    {
        $qb = $this->select('expenses.*, users.name as user_name')
            ->join('users', 'users.id = expenses.created_by', 'left');
        
        if ($startDate) {
            $qb->where('DATE(expenses.expense_date) >=', $startDate);
        }
        if ($endDate) {
            $qb->where('DATE(expenses.expense_date) <=', $endDate);
        }
        
        $qb->orderBy('expenses.expense_date', 'DESC');
        $qb->orderBy('expenses.created_at', 'DESC');
        
        return $qb->findAll();
    }
    
    public function getTotalExpenses($startDate = null, $endDate = null)
    {
        $qb = $this->selectSum('amount', 'total');
        
        if ($startDate) {
            $qb->where('DATE(expense_date) >=', $startDate);
        }
        if ($endDate) {
            $qb->where('DATE(expense_date) <=', $endDate);
        }
        
        $result = $qb->first();
        return $result['total'] ?? 0;
    }
}

