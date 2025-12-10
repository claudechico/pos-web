<?php

namespace App\Controllers;

use App\Models\PermissionModel;
use App\Models\AuditTrailModel;

class BaseController
{
    protected $helpers = ['form', 'url'];
    protected $request;
    protected $response;
    protected $permissionModel;
    protected $auditTrailModel;
    
    public function __construct()
    {
        $this->request = new \RequestHelper();
        $this->response = new \ResponseHelper();
        $this->permissionModel = new PermissionModel();
        $this->auditTrailModel = new AuditTrailModel();
    }
    
    protected function checkPermission($module, $permission)
    {
        $userRole = session()->get('user_role');
        if (!$userRole) {
            return false;
        }
        
        // Admin has all permissions
        if ($userRole === 'admin') {
            return true;
        }
        
        return $this->permissionModel->hasPermission($userRole, $module, $permission);
    }
    
    protected function logAudit($action, $module, $recordId = null, $oldValue = null, $newValue = null)
    {
        return $this->auditTrailModel->log($action, $module, $recordId, $oldValue, $newValue);
    }
}
