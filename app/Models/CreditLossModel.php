<?php

namespace App\Models;

class CreditLossModel extends Model
{
    protected $table = 'credits_losses';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    
    protected $allowedFields = [
        'type', 'category', 'description', 'amount', 
        'transaction_date', 'reference_number', 'notes', 'created_by'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    public function getCreditsLossesWithUser($startDate = null, $endDate = null, $type = null)
    {
        $qb = $this->select('credits_losses.*, users.name as user_name')
            ->join('users', 'users.id = credits_losses.created_by', 'left')
            ->orderBy('credits_losses.transaction_date', 'DESC')
            ->orderBy('credits_losses.created_at', 'DESC');
        
        if ($startDate) {
            $qb->where('DATE(credits_losses.transaction_date) >=', $startDate);
        }
        if ($endDate) {
            $qb->where('DATE(credits_losses.transaction_date) <=', $endDate);
        }
        if ($type) {
            $qb->where('credits_losses.type', $type);
        }
        
        return $qb->findAll();
    }
    
    public function getTotalCredits($startDate = null, $endDate = null)
    {
        $qb = $this->selectSum('amount', 'total')
            ->where('type', 'credit');
        
        if ($startDate) {
            $qb->where('DATE(transaction_date) >=', $startDate);
        }
        if ($endDate) {
            $qb->where('DATE(transaction_date) <=', $endDate);
        }
        
        $result = $qb->first();
        return $result['total'] ?? 0;
    }
    
    public function getTotalLosses($startDate = null, $endDate = null)
    {
        $qb = $this->selectSum('amount', 'total')
            ->where('type', 'loss');
        
        if ($startDate) {
            $qb->where('DATE(transaction_date) >=', $startDate);
        }
        if ($endDate) {
            $qb->where('DATE(transaction_date) <=', $endDate);
        }
        
        $result = $qb->first();
        return $result['total'] ?? 0;
    }
}

