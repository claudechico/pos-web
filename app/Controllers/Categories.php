<?php

namespace App\Controllers;

use App\Models\CategoryModel;

class Categories extends BaseController
{
    protected $categoryModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->categoryModel = new CategoryModel();
    }
    
    public function index()
    {
        $categories = $this->categoryModel->orderBy('name', 'ASC')->findAll();
        
        $data = [
            'title' => 'Categories',
            'categories' => $categories
        ];
        
        return view('categories/index', $data);
    }
    
    public function store()
    {
        $data = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'status' => $this->request->getPost('status') ?? 'active'
        ];
        
        if ($this->categoryModel->insert($data)) {
            return redirect()->to('/categories')->with('success', 'Category added successfully');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->categoryModel->errors());
        }
    }
    
    public function update($id)
    {
        $data = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'status' => $this->request->getPost('status')
        ];
        
        if ($this->categoryModel->update($id, $data)) {
            return redirect()->to('/categories')->with('success', 'Category updated successfully');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->categoryModel->errors());
        }
    }
    
    public function delete($id)
    {
        if ($this->categoryModel->delete($id)) {
            return redirect()->to('/categories')->with('success', 'Category deleted successfully');
        } else {
            return redirect()->to('/categories')->with('error', 'Failed to delete category');
        }
    }
}

