<?php

namespace App\Controllers;

use App\Models\ExpenseModel;

class Expenses extends BaseController
{
    protected $expenseModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->expenseModel = new ExpenseModel();
    }
    
    public function index()
    {
        $expenses = $this->expenseModel->getExpensesWithUser();
        
        $data = [
            'title' => 'Expenses',
            'expenses' => $expenses
        ];
        
        return view('expenses/index', $data);
    }
    
    public function create()
    {
        $data = [
            'title' => 'Add Expense'
        ];
        
        return view('expenses/create', $data);
    }
    
    public function store()
    {
        $data = [
            'category' => $this->request->getPost('category'),
            'description' => $this->request->getPost('description'),
            'amount' => $this->request->getPost('amount'),
            'expense_date' => $this->request->getPost('expense_date') ?: date('Y-m-d'),
            'payment_method' => $this->request->getPost('payment_method') ?? 'cash',
            'receipt_number' => $this->request->getPost('receipt_number'),
            'created_by' => session()->get('user_id')
        ];
        
        if ($this->expenseModel->insert($data)) {
            return redirect()->to('/expenses')
                ->with('success', 'Expense added successfully');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to add expense');
        }
    }
    
    public function edit($id)
    {
        $expense = $this->expenseModel->find($id);
        
        if (!$expense) {
            return redirect()->to('/expenses')
                ->with('error', 'Expense not found');
        }
        
        $data = [
            'title' => 'Edit Expense',
            'expense' => $expense
        ];
        
        return view('expenses/edit', $data);
    }
    
    public function update($id)
    {
        $data = [
            'category' => $this->request->getPost('category'),
            'description' => $this->request->getPost('description'),
            'amount' => $this->request->getPost('amount'),
            'expense_date' => $this->request->getPost('expense_date'),
            'payment_method' => $this->request->getPost('payment_method'),
            'receipt_number' => $this->request->getPost('receipt_number')
        ];
        
        if ($this->expenseModel->update($id, $data)) {
            return redirect()->to('/expenses')
                ->with('success', 'Expense updated successfully');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update expense');
        }
    }
    
    public function delete($id)
    {
        if ($this->expenseModel->delete($id)) {
            return redirect()->to('/expenses')
                ->with('success', 'Expense deleted successfully');
        } else {
            return redirect()->to('/expenses')
                ->with('error', 'Failed to delete expense');
        }
    }
}

