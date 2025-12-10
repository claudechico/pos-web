<?php

namespace App\Models;

class GoodsReceivedNoteModel extends Model
{
    protected $table = 'goods_received_notes';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    
    protected $allowedFields = [
        'grn_number', 'purchase_order_id', 'received_date', 'received_by', 'notes'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    public function generateGRNNumber()
    {
        $date = date('Ymd');
        $lastGRN = $this->like('grn_number', 'GRN-' . $date, 'after')
            ->orderBy('id', 'DESC')
            ->first();
        
        if ($lastGRN) {
            $lastNumber = intval(substr($lastGRN['grn_number'], -4));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return 'GRN-' . $date . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
    
    public function getGRNWithDetails($id)
    {
        return $this->select('goods_received_notes.*, purchase_orders.order_number, users.name as received_by_name')
            ->join('purchase_orders', 'purchase_orders.id = goods_received_notes.purchase_order_id', 'left')
            ->join('users', 'users.id = goods_received_notes.received_by', 'left')
            ->where('goods_received_notes.id', $id)
            ->first();
    }
}

