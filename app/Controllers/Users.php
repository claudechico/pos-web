<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\PermissionModel;
use App\Models\AuditTrailModel;

class Users extends BaseController
{
    protected $userModel;
    protected $permissionModel;
    protected $auditTrailModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->userModel = new UserModel();
        $this->permissionModel = new PermissionModel();
        $this->auditTrailModel = new AuditTrailModel();
    }
    
    public function index()
    {
        if (!$this->checkPermission('users', 'view')) {
            return redirect()->to('/dashboard')
                ->with('error', 'You do not have permission to view users');
        }
        
        $users = $this->userModel->findAll();
        foreach ($users as &$user) {
            unset($user['password']); // Remove password from display
        }
        
        $data = [
            'title' => 'User Management',
            'users' => $users
        ];
        
        return view('users/index', $data);
    }
    
    public function create()
    {
        if (!$this->checkPermission('users', 'create')) {
            return redirect()->to('/users')
                ->with('error', 'You do not have permission to create users');
        }
        
        $data = [
            'title' => 'Add User'
        ];
        
        return view('users/create', $data);
    }
    
    public function store()
    {
        if (!$this->checkPermission('users', 'create')) {
            return redirect()->to('/users')
                ->with('error', 'You do not have permission to create users');
        }
        
        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'role' => $this->request->getPost('role'),
            'status' => $this->request->getPost('status') ?? 'active'
        ];
        
        if ($this->userModel->insert($data)) {
            $this->logAudit('create', 'users', $this->userModel->getInsertID(), null, $data);
            return redirect()->to('/users')
                ->with('success', 'User created successfully');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create user: ' . implode(', ', $this->userModel->errors()));
        }
    }
    
    public function edit($id)
    {
        if (!$this->checkPermission('users', 'update')) {
            return redirect()->to('/users')
                ->with('error', 'You do not have permission to update users');
        }
        
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/users')->with('error', 'User not found');
        }
        
        unset($user['password']); // Remove password from display
        
        $data = [
            'title' => 'Edit User',
            'user' => $user
        ];
        
        return view('users/edit', $data);
    }
    
    public function update($id)
    {
        if (!$this->checkPermission('users', 'update')) {
            return redirect()->to('/users')
                ->with('error', 'You do not have permission to update users');
        }
        
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/users')->with('error', 'User not found');
        }
        
        $oldData = $user;
        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'role' => $this->request->getPost('role'),
            'status' => $this->request->getPost('status')
        ];
        
        // Update password only if provided
        if ($this->request->getPost('password')) {
            $data['password'] = $this->request->getPost('password');
        }
        
        if ($this->userModel->update($id, $data)) {
            $this->logAudit('update', 'users', $id, $oldData, $data);
            return redirect()->to('/users')
                ->with('success', 'User updated successfully');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update user: ' . implode(', ', $this->userModel->errors()));
        }
    }
    
    public function delete($id)
    {
        if (!$this->checkPermission('users', 'delete')) {
            return redirect()->to('/users')
                ->with('error', 'You do not have permission to delete users');
        }
        
        // Prevent deleting own account
        if ($id == session()->get('user_id')) {
            return redirect()->to('/users')
                ->with('error', 'You cannot delete your own account');
        }
        
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/users')->with('error', 'User not found');
        }
        
        if ($this->userModel->delete($id)) {
            $this->logAudit('delete', 'users', $id, $user, null);
            return redirect()->to('/users')
                ->with('success', 'User deleted successfully');
        } else {
            return redirect()->to('/users')
                ->with('error', 'Failed to delete user');
        }
    }
    
    public function permissions($userId)
    {
        if (!$this->checkPermission('users', 'update')) {
            return redirect()->to('/users')
                ->with('error', 'You do not have permission to manage permissions');
        }
        
        $user = $this->userModel->find($userId);
        if (!$user) {
            return redirect()->to('/users')->with('error', 'User not found');
        }
        
        $rolePermissions = $this->permissionModel->getRolePermissions($user['role']);
        
        $data = [
            'title' => 'Manage Permissions - ' . $user['name'],
            'user' => $user,
            'rolePermissions' => $rolePermissions
        ];
        
        return view('users/permissions', $data);
    }
    
    public function activityLogs($userId)
    {
        if (!$this->checkPermission('audit', 'view')) {
            return redirect()->to('/users')
                ->with('error', 'You do not have permission to view activity logs');
        }
        
        $user = $this->userModel->find($userId);
        if (!$user) {
            return redirect()->to('/users')->with('error', 'User not found');
        }
        
        $logs = $this->auditTrailModel->getAuditLogs(null, $userId, 100);
        
        $data = [
            'title' => 'Activity Logs - ' . $user['name'],
            'user' => $user,
            'logs' => $logs
        ];
        
        return view('users/activity_logs', $data);
    }
}

