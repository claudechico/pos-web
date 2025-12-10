<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\CategoryModel;

class ProductController extends BaseController
{
    protected $productModel;
    protected $categoryModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }
    
    public function index()
    {
        $products = $this->productModel->getProductsWithCategory();
        
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $products
        ]);
    }
    
    public function show($id)
    {
        $product = $this->productModel->getProductWithCategory($id);
        
        if (!$product) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Product not found'
            ])->setStatusCode(404);
        }
        
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $product
        ]);
    }
    
    public function create()
    {
        $data = $this->request->getJSON(true);
        
        $insertId = $this->productModel->insert($data);
        if ($insertId) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Product created successfully',
                'data' => $this->productModel->getProductWithCategory($insertId)
            ])->setStatusCode(201);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to create product',
                'errors' => $this->productModel->errors()
            ])->setStatusCode(400);
        }
    }
    
    public function update($id)
    {
        $data = $this->request->getJSON(true);
        
        if ($this->productModel->update($id, $data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Product updated successfully',
                'data' => $this->productModel->getProductWithCategory($id)
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to update product',
                'errors' => $this->productModel->errors()
            ])->setStatusCode(400);
        }
    }
    
    public function delete($id)
    {
        if ($this->productModel->delete($id)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Product deleted successfully'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to delete product'
            ])->setStatusCode(400);
        }
    }
    
    public function search($query)
    {
        $products = $this->productModel->like('name', $query)
            ->orLike('sku', $query)
            ->orLike('barcode', $query)
            ->getProductsWithCategory();
        
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $products
        ]);
    }
}

