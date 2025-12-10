<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->userModel = new UserModel();
    }
    
    public function login()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/dashboard');
        }
        
        return view('auth/login');
    }
    
    public function processLogin()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        
        // Debug: Check if we're getting the data
        if (empty($email) || empty($password)) {
            session()->setFlashdata('error', 'Email and password are required');
            return redirect()->to('/login');
        }
        
        $user = $this->userModel->authenticate($email, $password);
        
        if ($user) {
            session()->set([
                'user_id' => $user['id'],
                'user_name' => $user['name'],
                'user_email' => $user['email'],
                'user_role' => $user['role']
            ]);
            
            // Log login activity
            $this->logAudit('login', 'auth', $user['id'], null, ['email' => $email]);
            
            return redirect()->to('/dashboard');
        } else {
            session()->setFlashdata('error', 'Invalid email or password');
            return redirect()->to('/login');
        }
    }
    
    public function register()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/dashboard');
        }
        
        return view('auth/register');
    }
    
    public function processRegister()
    {
        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'role' => 'cashier',
            'status' => 'active'
        ];
        
        if ($this->userModel->insert($data)) {
            $this->logAudit('register', 'auth', $this->userModel->getInsertID(), null, ['email' => $data['email']]);
            return redirect()->to('/login')
                ->with('success', 'Registration successful. Please login.');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->userModel->errors());
        }
    }
    
    public function logout()
    {
        $userId = session()->get('user_id');
        if ($userId) {
            $this->logAudit('logout', 'auth', $userId, null, null);
        }
        
        session()->destroy();
        return redirect()->to('/login');
    }
    
    public function forgotPassword()
    {
        return view('auth/forgot_password');
    }
    
    public function processForgotPassword()
    {
        $email = $this->request->getPost('email');
        
        if (empty($email)) {
            session()->setFlashdata('error', 'Email is required');
            return redirect()->back();
        }
        
        $user = $this->userModel->where('email', $email)->first();
        
        if ($user) {
            // Generate reset token (simple implementation - in production use secure tokens)
            $resetToken = bin2hex(random_bytes(32));
            $resetExpiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Store reset token (you can add reset_token and reset_expiry columns to users table)
            // For now, we'll just log the request
            $this->logAudit('password_reset_request', 'auth', $user['id'], null, ['email' => $email]);
            
            // In production, send email with reset link
            // For now, show success message
            session()->setFlashdata('success', 'If the email exists, a password reset link has been sent.');
        } else {
            // Don't reveal if email exists for security
            session()->setFlashdata('success', 'If the email exists, a password reset link has been sent.');
        }
        
        return redirect()->to('/login');
    }
    
    public function resetPassword($token = null)
    {
        // In production, verify token and expiry
        // For now, show reset form
        $data = [
            'title' => 'Reset Password',
            'token' => $token
        ];
        
        return view('auth/reset_password', $data);
    }
    
    public function processResetPassword()
    {
        $token = $this->request->getPost('token');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('confirm_password');
        
        if ($password !== $confirmPassword) {
            session()->setFlashdata('error', 'Passwords do not match');
            return redirect()->back();
        }
        
        if (strlen($password) < 6) {
            session()->setFlashdata('error', 'Password must be at least 6 characters');
            return redirect()->back();
        }
        
        $user = $this->userModel->where('email', $email)->first();
        
        if ($user) {
            // In production, verify token here
            if ($this->userModel->update($user['id'], ['password' => $password])) {
                $this->logAudit('password_reset', 'auth', $user['id'], null, ['email' => $email]);
                session()->setFlashdata('success', 'Password reset successfully. Please login.');
                return redirect()->to('/login');
            }
        }
        
        session()->setFlashdata('error', 'Invalid reset token or email');
        return redirect()->back();
    }
}
