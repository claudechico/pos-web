<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\CustomerModel;

class CustomerController extends BaseController
{
    protected $customerModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->customerModel = new CustomerModel();
    }
    
    public function index()
    {
        $customers = $this->customerModel->orderBy('name', 'ASC')->findAll();
        
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $customers
        ]);
    }
    
    public function show($id)
    {
        $customer = $this->customerModel->find($id);
        
        if (!$customer) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Customer not found'
            ])->setStatusCode(404);
        }
        
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $customer
        ]);
    }
    
    public function create()
    {
        $data = $this->request->getJSON(true);
        
        $insertId = $this->customerModel->insert($data);
        if ($insertId) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Customer created successfully',
                'data' => $this->customerModel->find($insertId)
            ])->setStatusCode(201);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to create customer',
                'errors' => $this->customerModel->errors()
            ])->setStatusCode(400);
        }
    }
    
    public function update($id)
    {
        $data = $this->request->getJSON(true);
        
        if ($this->customerModel->update($id, $data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Customer updated successfully',
                'data' => $this->customerModel->find($id)
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to update customer',
                'errors' => $this->customerModel->errors()
            ])->setStatusCode(400);
        }
    }
    
    public function delete($id)
    {
        if ($this->customerModel->delete($id)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Customer deleted successfully'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to delete customer'
            ])->setStatusCode(400);
        }
    }
}

