<?php

namespace App\Models;

class PurchaseOrderModel extends Model
{
    protected $table = 'purchase_orders';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    
    protected $allowedFields = [
        'order_number', 'supplier_id', 'total', 'status',
        'created_by', 'approved_by', 'approved_at', 'received_by'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    public function generateOrderNumber()
    {
        $date = date('Ymd');
        $lastOrder = $this->like('order_number', 'PO-' . $date, 'after')
            ->orderBy('id', 'DESC')
            ->first();
        
        if ($lastOrder) {
            $lastNumber = intval(substr($lastOrder['order_number'], -4));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return 'PO-' . $date . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
    
    public function getOrdersWithDetails($status = null)
    {
        // Use direct query to avoid query builder issues with multiple joins
        $db = $this->db();
        $sql = "
            SELECT 
                purchase_orders.*,
                suppliers.name as supplier_name,
                creator.name as created_by_name,
                approver.name as approved_by_name
            FROM purchase_orders
            LEFT JOIN suppliers ON suppliers.id = purchase_orders.supplier_id
            LEFT JOIN users as creator ON creator.id = purchase_orders.created_by
            LEFT JOIN users as approver ON approver.id = purchase_orders.approved_by
        ";
        
        $params = [];
        if ($status) {
            $sql .= " WHERE purchase_orders.status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY purchase_orders.created_at DESC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function getOrderWithDetails($id)
    {
        // Use direct query to avoid query builder issues with multiple joins
        $db = $this->db();
        $stmt = $db->prepare("
            SELECT 
                purchase_orders.*,
                suppliers.name as supplier_name,
                suppliers.contact_person,
                suppliers.phone,
                suppliers.email,
                creator.name as created_by_name,
                approver.name as approved_by_name,
                receiver.name as received_by_name
            FROM purchase_orders
            LEFT JOIN suppliers ON suppliers.id = purchase_orders.supplier_id
            LEFT JOIN users as creator ON creator.id = purchase_orders.created_by
            LEFT JOIN users as approver ON approver.id = purchase_orders.approved_by
            LEFT JOIN users as receiver ON receiver.id = purchase_orders.received_by
            WHERE purchase_orders.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}

