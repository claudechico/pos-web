<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\SupplierModel;

class SupplierController extends BaseController
{
    protected $supplierModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->supplierModel = new SupplierModel();
    }
    
    public function index()
    {
        $suppliers = $this->supplierModel->where('status', 'active')->findAll();
        
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $suppliers
        ]);
    }
    
    public function show($id)
    {
        $supplier = $this->supplierModel->find($id);
        
        if (!$supplier) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Supplier not found'
            ])->setStatusCode(404);
        }
        
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $supplier
        ]);
    }
    
    public function create()
    {
        $jsonData = $this->request->getJSON(true);
        
        $data = [
            'name' => $jsonData['name'] ?? $this->request->getPost('name'),
            'contact_person' => $jsonData['contact_person'] ?? $this->request->getPost('contact_person'),
            'email' => $jsonData['email'] ?? $this->request->getPost('email'),
            'phone' => $jsonData['phone'] ?? $this->request->getPost('phone'),
            'address' => $jsonData['address'] ?? $this->request->getPost('address'),
            'credit_limit' => $jsonData['credit_limit'] ?? $this->request->getPost('credit_limit') ?? 0,
            'status' => $jsonData['status'] ?? $this->request->getPost('status') ?? 'active'
        ];
        
        if (empty($data['name'])) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Supplier name is required'
            ])->setStatusCode(400);
        }
        
        if ($supplierId = $this->supplierModel->insert($data)) {
            $supplier = $this->supplierModel->find($supplierId);
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Supplier created successfully',
                'data' => $supplier
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to create supplier',
                'errors' => $this->supplierModel->errors()
            ])->setStatusCode(400);
        }
    }
    
    public function update($id)
    {
        $supplier = $this->supplierModel->find($id);
        
        if (!$supplier) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Supplier not found'
            ])->setStatusCode(404);
        }
        
        $jsonData = $this->request->getJSON(true);
        
        $data = [];
        if (isset($jsonData['name']) || $this->request->getPost('name')) {
            $data['name'] = $jsonData['name'] ?? $this->request->getPost('name');
        }
        if (isset($jsonData['contact_person']) || $this->request->getPost('contact_person')) {
            $data['contact_person'] = $jsonData['contact_person'] ?? $this->request->getPost('contact_person');
        }
        if (isset($jsonData['email']) || $this->request->getPost('email')) {
            $data['email'] = $jsonData['email'] ?? $this->request->getPost('email');
        }
        if (isset($jsonData['phone']) || $this->request->getPost('phone')) {
            $data['phone'] = $jsonData['phone'] ?? $this->request->getPost('phone');
        }
        if (isset($jsonData['address']) || $this->request->getPost('address')) {
            $data['address'] = $jsonData['address'] ?? $this->request->getPost('address');
        }
        if (isset($jsonData['credit_limit']) || $this->request->getPost('credit_limit')) {
            $data['credit_limit'] = $jsonData['credit_limit'] ?? $this->request->getPost('credit_limit');
        }
        if (isset($jsonData['status']) || $this->request->getPost('status')) {
            $data['status'] = $jsonData['status'] ?? $this->request->getPost('status');
        }
        
        if (empty($data)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'No data provided for update'
            ])->setStatusCode(400);
        }
        
        if ($this->supplierModel->update($id, $data)) {
            $updatedSupplier = $this->supplierModel->find($id);
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Supplier updated successfully',
                'data' => $updatedSupplier
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to update supplier',
                'errors' => $this->supplierModel->errors()
            ])->setStatusCode(400);
        }
    }
    
    public function delete($id)
    {
        $supplier = $this->supplierModel->find($id);
        
        if (!$supplier) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Supplier not found'
            ])->setStatusCode(404);
        }
        
        if ($this->supplierModel->delete($id)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Supplier deleted successfully'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to delete supplier'
            ])->setStatusCode(500);
        }
    }
}

