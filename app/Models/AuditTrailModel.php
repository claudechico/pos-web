<?php

namespace App\Models;

class AuditTrailModel extends Model
{
    protected $table = 'audit_trail';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    
    protected $allowedFields = [
        'user_id', 'action', 'module', 'record_id', 
        'old_value', 'new_value', 'ip_address', 'user_agent'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = null;
    
    public function log($action, $module, $recordId = null, $oldValue = null, $newValue = null)
    {
        $userId = session()->get('user_id');
        
        $data = [
            'user_id' => $userId,
            'action' => $action,
            'module' => $module,
            'record_id' => $recordId,
            'old_value' => $oldValue ? json_encode($oldValue) : null,
            'new_value' => $newValue ? json_encode($newValue) : null,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
        ];
        
        return $this->insert($data);
    }
    
    public function getAuditLogs($module = null, $userId = null, $limit = 100)
    {
        $qb = $this->select('audit_trail.*, users.name as user_name, users.email as user_email')
            ->join('users', 'users.id = audit_trail.user_id', 'left')
            ->orderBy('audit_trail.created_at', 'DESC')
            ->limit($limit);
        
        if ($module) {
            $qb->where('audit_trail.module', $module);
        }
        
        if ($userId) {
            $qb->where('audit_trail.user_id', $userId);
        }
        
        return $qb->findAll();
    }
}

