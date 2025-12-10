<?php

namespace App\Controllers;

use App\Models\CashDrawerModel;
use App\Models\UserModel;

class CashDrawer extends BaseController
{
    protected $cashDrawerModel;
    protected $userModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->cashDrawerModel = new CashDrawerModel();
        $this->userModel = new UserModel();
    }
    
    public function index()
    {
        if (!$this->checkPermission('cash-drawer', 'view')) {
            return redirect()->to('/dashboard')
                ->with('error', 'You do not have permission to view cash drawer');
        }
        
        $drawers = $this->cashDrawerModel->getDrawersWithUser();
        
        $data = [
            'title' => 'Cash Drawer Management',
            'drawers' => $drawers
        ];
        
        return view('cash_drawer/index', $data);
    }
    
    public function open()
    {
        if (!$this->checkPermission('cash-drawer', 'create')) {
            return redirect()->to('/cash-drawer')
                ->with('error', 'You do not have permission to open cash drawer');
        }
        
        // Check if user already has an open drawer
        $openDrawer = $this->cashDrawerModel->getOpenDrawer(session()->get('user_id'));
        if ($openDrawer) {
            return redirect()->to('/cash-drawer/view/' . $openDrawer['id'])
                ->with('error', 'You already have an open cash drawer');
        }
        
        return view('cash_drawer/open');
    }
    
    public function storeOpen()
    {
        if (!$this->checkPermission('cash-drawer', 'create')) {
            return redirect()->to('/cash-drawer')
                ->with('error', 'You do not have permission to open cash drawer');
        }
        
        $openingAmount = (float)$this->request->getPost('opening_amount');
        $notes = $this->request->getPost('opening_notes');
        
        if ($openingAmount < 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Opening amount cannot be negative');
        }
        
        $data = [
            'user_id' => session()->get('user_id'),
            'opening_amount' => $openingAmount,
            'opening_notes' => $notes,
            'status' => 'open'
        ];
        
        if ($drawerId = $this->cashDrawerModel->insert($data)) {
            $this->logAudit('open', 'cash-drawer', $drawerId, null, $data);
            return redirect()->to('/cash-drawer/view/' . $drawerId)
                ->with('success', 'Cash drawer opened successfully');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to open cash drawer');
        }
    }
    
    public function view($id)
    {
        if (!$this->checkPermission('cash-drawer', 'view')) {
            return redirect()->to('/cash-drawer')
                ->with('error', 'You do not have permission to view cash drawer');
        }
        
        $drawer = $this->cashDrawerModel->getDrawerWithDetails($id);
        if (!$drawer) {
            return redirect()->to('/cash-drawer')
                ->with('error', 'Cash drawer not found');
        }
        
        // Check if user owns this drawer or is admin
        $userRole = session()->get('user_role');
        if ($userRole !== 'admin' && $drawer['user_id'] != session()->get('user_id')) {
            return redirect()->to('/cash-drawer')
                ->with('error', 'You do not have permission to view this cash drawer');
        }
        
        // Calculate expected amount from sales
        $expectedAmount = $this->cashDrawerModel->calculateExpectedAmount($id);
        
        $data = [
            'title' => 'Cash Drawer Details',
            'drawer' => $drawer,
            'expectedAmount' => $expectedAmount
        ];
        
        return view('cash_drawer/view', $data);
    }
    
    public function close($id)
    {
        if (!$this->checkPermission('cash-drawer', 'update')) {
            return redirect()->to('/cash-drawer')
                ->with('error', 'You do not have permission to close cash drawer');
        }
        
        $drawer = $this->cashDrawerModel->find($id);
        if (!$drawer) {
            return redirect()->to('/cash-drawer')
                ->with('error', 'Cash drawer not found');
        }
        
        if ($drawer['status'] === 'closed') {
            return redirect()->to('/cash-drawer/view/' . $id)
                ->with('error', 'Cash drawer is already closed');
        }
        
        // Check if user owns this drawer or is admin
        $userRole = session()->get('user_role');
        if ($userRole !== 'admin' && $drawer['user_id'] != session()->get('user_id')) {
            return redirect()->to('/cash-drawer')
                ->with('error', 'You can only close your own cash drawer');
        }
        
        // Calculate expected amount
        $expectedAmount = $this->cashDrawerModel->calculateExpectedAmount($id);
        
        return view('cash_drawer/close', [
            'drawer' => $drawer,
            'expectedAmount' => $expectedAmount
        ]);
    }
    
    public function storeClose($id)
    {
        if (!$this->checkPermission('cash-drawer', 'update')) {
            return redirect()->to('/cash-drawer')
                ->with('error', 'You do not have permission to close cash drawer');
        }
        
        $drawer = $this->cashDrawerModel->find($id);
        if (!$drawer) {
            return redirect()->to('/cash-drawer')
                ->with('error', 'Cash drawer not found');
        }
        
        $closingAmount = (float)$this->request->getPost('closing_amount');
        $notes = $this->request->getPost('closing_notes');
        
        // Calculate expected amount
        $expectedAmount = $this->cashDrawerModel->calculateExpectedAmount($id);
        $difference = $closingAmount - $expectedAmount;
        
        $data = [
            'closing_amount' => $closingAmount,
            'expected_amount' => $expectedAmount,
            'difference' => $difference,
            'closing_notes' => $notes,
            'status' => 'closed',
            'closed_at' => date('Y-m-d H:i:s')
        ];
        
        if ($this->cashDrawerModel->update($id, $data)) {
            $this->logAudit('close', 'cash-drawer', $id, $drawer, $data);
            return redirect()->to('/cash-drawer/view/' . $id)
                ->with('success', 'Cash drawer closed successfully');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to close cash drawer');
        }
    }
}

