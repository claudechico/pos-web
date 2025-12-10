<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\ExpenseModel;

class ExpenseController extends BaseController
{
    protected $expenseModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->expenseModel = new ExpenseModel();
    }
    
    public function index()
    {
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        
        $expenses = $this->expenseModel->getExpensesWithUser($startDate, $endDate);
        
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $expenses
        ]);
    }
    
    public function show($id)
    {
        $expense = $this->expenseModel->find($id);
        
        if (!$expense) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Expense not found'
            ])->setStatusCode(404);
        }
        
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $expense
        ]);
    }
    
    public function create()
    {
        $data = $this->request->getJSON(true);
        $data['created_by'] = session()->get('user_id');
        
        $insertId = $this->expenseModel->insert($data);
        if ($insertId) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Expense created successfully',
                'data' => $this->expenseModel->find($insertId)
            ])->setStatusCode(201);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to create expense'
            ])->setStatusCode(400);
        }
    }
    
    public function update($id)
    {
        $data = $this->request->getJSON(true);
        
        if ($this->expenseModel->update($id, $data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Expense updated successfully',
                'data' => $this->expenseModel->find($id)
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to update expense'
            ])->setStatusCode(400);
        }
    }
    
    public function delete($id)
    {
        if ($this->expenseModel->delete($id)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Expense deleted successfully'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to delete expense'
            ])->setStatusCode(400);
        }
    }
}

