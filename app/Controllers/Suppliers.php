<?php

namespace App\Controllers;

use App\Models\SupplierModel;

class Suppliers extends BaseController
{
    protected $supplierModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->supplierModel = new SupplierModel();
    }
    
    public function index()
    {
        if (!$this->checkPermission('suppliers', 'view')) {
            return redirect()->to('/dashboard')
                ->with('error', 'You do not have permission to view suppliers');
        }
        
        $suppliers = $this->supplierModel->findAll();
        
        $data = [
            'title' => 'Suppliers',
            'suppliers' => $suppliers
        ];
        
        return view('suppliers/index', $data);
    }
    
    public function create()
    {
        if (!$this->checkPermission('suppliers', 'create')) {
            return redirect()->to('/suppliers')
                ->with('error', 'You do not have permission to create suppliers');
        }
        
        $data = [
            'title' => 'Add Supplier'
        ];
        
        return view('suppliers/create', $data);
    }
    
    public function store()
    {
        if (!$this->checkPermission('suppliers', 'create')) {
            return redirect()->to('/suppliers')
                ->with('error', 'You do not have permission to create suppliers');
        }
        
        $data = [
            'name' => $this->request->getPost('name'),
            'contact_person' => $this->request->getPost('contact_person'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'credit_limit' => $this->request->getPost('credit_limit') ?? 0,
            'status' => $this->request->getPost('status') ?? 'active'
        ];
        
        if ($supplierId = $this->supplierModel->insert($data)) {
            $this->logAudit('create', 'suppliers', $supplierId, null, $data);
            return redirect()->to('/suppliers')->with('success', 'Supplier added successfully');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->supplierModel->errors());
        }
    }
    
    public function edit($id)
    {
        if (!$this->checkPermission('suppliers', 'update')) {
            return redirect()->to('/suppliers')
                ->with('error', 'You do not have permission to edit suppliers');
        }
        
        $supplier = $this->supplierModel->find($id);
        if (!$supplier) {
            return redirect()->to('/suppliers')->with('error', 'Supplier not found');
        }
        
        $data = [
            'title' => 'Edit Supplier',
            'supplier' => $supplier
        ];
        
        return view('suppliers/edit', $data);
    }
    
    public function update($id)
    {
        if (!$this->checkPermission('suppliers', 'update')) {
            return redirect()->to('/suppliers')
                ->with('error', 'You do not have permission to update suppliers');
        }
        
        $oldSupplier = $this->supplierModel->find($id);
        if (!$oldSupplier) {
            return redirect()->to('/suppliers')->with('error', 'Supplier not found');
        }
        
        $data = [
            'name' => $this->request->getPost('name'),
            'contact_person' => $this->request->getPost('contact_person'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'credit_limit' => $this->request->getPost('credit_limit') ?? 0,
            'status' => $this->request->getPost('status') ?? 'active'
        ];
        
        if ($this->supplierModel->update($id, $data)) {
            $this->logAudit('update', 'suppliers', $id, $oldSupplier, $data);
            return redirect()->to('/suppliers')->with('success', 'Supplier updated successfully');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->supplierModel->errors());
        }
    }
    
    public function delete($id)
    {
        if (!$this->checkPermission('suppliers', 'delete')) {
            return redirect()->to('/suppliers')
                ->with('error', 'You do not have permission to delete suppliers');
        }
        
        $supplier = $this->supplierModel->find($id);
        if (!$supplier) {
            return redirect()->to('/suppliers')->with('error', 'Supplier not found');
        }
        
        if ($this->supplierModel->delete($id)) {
            $this->logAudit('delete', 'suppliers', $id, $supplier, null);
            return redirect()->to('/suppliers')->with('success', 'Supplier deleted successfully');
        } else {
            return redirect()->to('/suppliers')->with('error', 'Failed to delete supplier');
        }
    }
}

