<?php

namespace App\Controllers;

use App\Models\PermissionModel;

class Permissions extends BaseController
{
    protected $permissionModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->permissionModel = new PermissionModel();
    }
    
    public function index()
    {
        if (!$this->checkPermission('permissions', 'view')) {
            return redirect()->to('/dashboard')
                ->with('error', 'You do not have permission to view permissions');
        }
        
        $roles = ['admin', 'manager', 'cashier'];
        $modules = [
            'products' => 'Products',
            'sales' => 'Sales',
            'customers' => 'Customers',
            'categories' => 'Categories',
            'purchases' => 'Purchases',
            'purchase-orders' => 'Purchase Orders',
            'expenses' => 'Expenses',
            'returns' => 'Returns',
            'reports' => 'Reports',
            'settings' => 'Settings',
            'users' => 'Users',
            'audit' => 'Audit Trail',
            'cash-drawer' => 'Cash Drawer',
            'permissions' => 'Permissions'
        ];
        $permissionTypes = ['view', 'create', 'update', 'delete', 'export', 'approve', 'receive'];
        
        // Get all permissions for all roles
        $allPermissions = [];
        foreach ($roles as $role) {
            $allPermissions[$role] = $this->permissionModel->getRolePermissions($role);
        }
        
        $data = [
            'title' => 'Permission Management',
            'roles' => $roles,
            'modules' => $modules,
            'permissionTypes' => $permissionTypes,
            'allPermissions' => $allPermissions
        ];
        
        return view('permissions/index', $data);
    }
    
    public function toggle()
    {
        if (!$this->checkPermission('permissions', 'update')) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'You do not have permission to update permissions'
            ])->setStatusCode(403);
        }
        
        $role = $this->request->getPost('role');
        $module = $this->request->getPost('module');
        $permission = $this->request->getPost('permission');
        $enabled = $this->request->getPost('enabled') === 'true' || $this->request->getPost('enabled') === '1';
        
        if (empty($role) || empty($module) || empty($permission)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Missing required parameters'
            ])->setStatusCode(400);
        }
        
        // Prevent modifying admin permissions (admin should always have all permissions)
        if ($role === 'admin') {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Admin permissions cannot be modified'
            ])->setStatusCode(400);
        }
        
        $result = $this->permissionModel->setPermission($role, $module, $permission, $enabled);
        
        if ($result) {
            $this->logAudit($enabled ? 'grant' : 'revoke', 'permissions', null, null, [
                'role' => $role,
                'module' => $module,
                'permission' => $permission
            ]);
            
            return $this->response->setJSON([
                'status' => 'success',
                'message' => $enabled ? 'Permission granted' : 'Permission revoked'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to update permission'
            ])->setStatusCode(500);
        }
    }
    
    public function bulkUpdate()
    {
        if (!$this->checkPermission('permissions', 'update')) {
            return redirect()->to('/permissions')
                ->with('error', 'You do not have permission to update permissions');
        }
        
        $postData = $this->request->getPost();
        $role = $postData['role'] ?? null;
        
        if (!$role || $role === 'admin') {
            return redirect()->to('/permissions')
                ->with('error', 'Invalid role or cannot modify admin permissions');
        }
        
        $updated = 0;
        foreach ($postData as $key => $value) {
            if (strpos($key, 'perm_') === 0) {
                // Format: perm_role_module_permission
                $parts = explode('_', $key);
                if (count($parts) >= 4) {
                    $permRole = $parts[1];
                    $permModule = $parts[2];
                    $permPermission = implode('_', array_slice($parts, 3));
                    
                    if ($permRole === $role) {
                        $enabled = $value === '1' || $value === 'on';
                        $this->permissionModel->setPermission($permRole, $permModule, $permPermission, $enabled);
                        $updated++;
                    }
                }
            }
        }
        
        $this->logAudit('bulk_update', 'permissions', null, null, ['role' => $role, 'updated' => $updated]);
        
        return redirect()->to('/permissions')
            ->with('success', "Updated {$updated} permissions for {$role} role");
    }
}

