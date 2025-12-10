<?php

namespace App\Controllers;

use App\Models\CustomerModel;

class Customers extends BaseController
{
    protected $customerModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->customerModel = new CustomerModel();
    }
    
    public function index()
    {
        if (!$this->checkPermission('customers', 'view')) {
            return redirect()->to('/dashboard')
                ->with('error', 'You do not have permission to view customers');
        }
        
        $customers = $this->customerModel->orderBy('name', 'ASC')->findAll();
        
        $data = [
            'title' => 'Customers',
            'customers' => $customers
        ];
        
        return view('customers/index', $data);
    }
    
    public function store()
    {
        if (!$this->checkPermission('customers', 'create')) {
            return redirect()->to('/customers')
                ->with('error', 'You do not have permission to create customers');
        }
        
        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'status' => $this->request->getPost('status') ?? 'active'
        ];
        
        if ($this->customerModel->insert($data)) {
            return redirect()->to('/customers')->with('success', 'Customer added successfully');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->customerModel->errors());
        }
    }
    
    public function update($id)
    {
        if (!$this->checkPermission('customers', 'update')) {
            return redirect()->to('/customers')
                ->with('error', 'You do not have permission to update customers');
        }
        
        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'status' => $this->request->getPost('status')
        ];
        
        if ($this->customerModel->update($id, $data)) {
            return redirect()->to('/customers')->with('success', 'Customer updated successfully');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->customerModel->errors());
        }
    }
    
    public function delete($id)
    {
        if (!$this->checkPermission('customers', 'delete')) {
            return redirect()->to('/customers')
                ->with('error', 'You do not have permission to delete customers');
        }
        
        if ($this->customerModel->delete($id)) {
            return redirect()->to('/customers')->with('success', 'Customer deleted successfully');
        } else {
            return redirect()->to('/customers')->with('error', 'Failed to delete customer');
        }
    }
}

