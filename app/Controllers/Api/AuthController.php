<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    protected $userModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->userModel = new UserModel();
    }
    
    public function login()
    {
        // Get JSON data or form data
        $jsonData = $this->request->getJSON(true);
        $email = $jsonData['email'] ?? $this->request->getPost('email') ?? null;
        $password = $jsonData['password'] ?? $this->request->getPost('password') ?? null;
        
        if (empty($email) || empty($password)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Email and password are required'
            ])->setStatusCode(400);
        }
        
        $user = $this->userModel->authenticate($email, $password);
        
        if ($user) {
            session()->set([
                'user_id' => $user['id'],
                'user_name' => $user['name'],
                'user_email' => $user['email'],
                'user_role' => $user['role']
            ]);
            
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Login successful',
                'data' => [
                    'user' => [
                        'id' => $user['id'],
                        'name' => $user['name'],
                        'email' => $user['email'],
                        'role' => $user['role']
                    ],
                    'token' => session_id() // In production, use JWT tokens
                ]
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid email or password'
            ])->setStatusCode(401);
        }
    }
    
    public function register()
    {
        $data = $this->request->getJSON(true);
        
        $userData = [
            'name' => $data['name'] ?? '',
            'email' => $data['email'] ?? '',
            'password' => $data['password'] ?? '',
            'role' => 'cashier'
        ];
        
        if ($this->userModel->insert($userData)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Registration successful'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Registration failed',
                'errors' => $this->userModel->errors()
            ])->setStatusCode(400);
        }
    }
    
    public function logout()
    {
        session()->destroy();
        
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Logout successful'
        ]);
    }
    
    public function me()
    {
        $userId = session()->get('user_id');
        
        if (!$userId) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Not authenticated'
            ])->setStatusCode(401);
        }
        
        $user = $this->userModel->find($userId);
        unset($user['password']);
        
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $user
        ]);
    }
}

