<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    protected $categoryModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->categoryModel = new CategoryModel();
    }
    
    public function index()
    {
        $categories = $this->categoryModel->getActiveCategories();
        
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $categories
        ]);
    }
    
    public function show($id)
    {
        $category = $this->categoryModel->find($id);
        
        if (!$category) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Category not found'
            ])->setStatusCode(404);
        }
        
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $category
        ]);
    }
    
    public function create()
    {
        $data = $this->request->getJSON(true);
        
        $insertId = $this->categoryModel->insert($data);
        if ($insertId) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Category created successfully',
                'data' => $this->categoryModel->find($insertId)
            ])->setStatusCode(201);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to create category',
                'errors' => $this->categoryModel->errors()
            ])->setStatusCode(400);
        }
    }
    
    public function update($id)
    {
        $data = $this->request->getJSON(true);
        
        if ($this->categoryModel->update($id, $data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Category updated successfully',
                'data' => $this->categoryModel->find($id)
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to update category',
                'errors' => $this->categoryModel->errors()
            ])->setStatusCode(400);
        }
    }
    
    public function delete($id)
    {
        if ($this->categoryModel->delete($id)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Category deleted successfully'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to delete category'
            ])->setStatusCode(400);
        }
    }
}

