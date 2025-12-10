<?php

namespace App\Models;

class PermissionModel extends Model
{
    protected $table = 'permissions';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    
    protected $allowedFields = ['role', 'module', 'permission'];
    
    protected $useTimestamps = false;
    
    public function hasPermission($role, $module, $permission)
    {
        // Use direct query to ensure it works correctly
        $db = $this->db();
        $stmt = $db->prepare("SELECT * FROM {$this->table} WHERE role = ? AND module = ? AND permission = ? LIMIT 1");
        $stmt->execute([$role, $module, $permission]);
        $result = $stmt->fetch();
        
        return $result !== false;
    }
    
    public function getRolePermissions($role)
    {
        // Use direct query for reliability
        $db = $this->db();
        $stmt = $db->prepare("SELECT * FROM {$this->table} WHERE role = ?");
        $stmt->execute([$role]);
        $permissions = $stmt->fetchAll();
        
        $result = [];
        foreach ($permissions as $perm) {
            if (!isset($result[$perm['module']])) {
                $result[$perm['module']] = [];
            }
            $result[$perm['module']][] = $perm['permission'];
        }
        return $result;
    }
    
    public function setPermission($role, $module, $permission, $grant = true)
    {
        $db = $this->db();
        
        // Check if exists
        $stmt = $db->prepare("SELECT * FROM {$this->table} WHERE role = ? AND module = ? AND permission = ? LIMIT 1");
        $stmt->execute([$role, $module, $permission]);
        $existing = $stmt->fetch();
        
        if ($grant) {
            if (!$existing) {
                // Insert new permission
                $insertStmt = $db->prepare("INSERT INTO {$this->table} (role, module, permission) VALUES (?, ?, ?)");
                return $insertStmt->execute([$role, $module, $permission]);
            }
        } else {
            if ($existing) {
                // Delete permission
                $deleteStmt = $db->prepare("DELETE FROM {$this->table} WHERE id = ?");
                return $deleteStmt->execute([$existing['id']]);
            }
        }
        return true;
    }
}

