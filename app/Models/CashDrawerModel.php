<?php

namespace App\Models;

use App\Models\SaleModel;

class CashDrawerModel extends Model
{
    protected $table = 'cash_drawer_logs';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    
    protected $allowedFields = [
        'user_id', 'opening_amount', 'closing_amount', 'expected_amount',
        'difference', 'status', 'opening_notes', 'closing_notes', 'closed_at'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'opened_at';
    protected $updatedField = null;
    
    public function getDrawersWithUser()
    {
        return $this->select('cash_drawer_logs.*, users.name as user_name, users.email as user_email')
            ->join('users', 'users.id = cash_drawer_logs.user_id', 'left')
            ->orderBy('cash_drawer_logs.opened_at', 'DESC')
            ->findAll();
    }
    
    public function getDrawerWithDetails($id)
    {
        return $this->select('cash_drawer_logs.*, users.name as user_name, users.email as user_email')
            ->join('users', 'users.id = cash_drawer_logs.user_id', 'left')
            ->where('cash_drawer_logs.id', $id)
            ->first();
    }
    
    public function getOpenDrawer($userId)
    {
        return $this->where('user_id', $userId)
            ->where('status', 'open')
            ->orderBy('opened_at', 'DESC')
            ->first();
    }
    
    public function calculateExpectedAmount($drawerId)
    {
        $drawer = $this->find($drawerId);
        if (!$drawer) {
            return 0;
        }
        
        // Get all cash sales since drawer was opened
        $saleModel = new SaleModel();
        $sales = $saleModel->where('user_id', $drawer['user_id'])
            ->where('payment_method', 'cash')
            ->where('DATE(created_at) >=', date('Y-m-d', strtotime($drawer['opened_at'])))
            ->findAll();
        
        $totalCash = $drawer['opening_amount'];
        foreach ($sales as $sale) {
            // Only count sales after drawer was opened
            if (strtotime($sale['created_at']) >= strtotime($drawer['opened_at'])) {
                $totalCash += (float)$sale['total'];
            }
        }
        
        return $totalCash;
    }
}

