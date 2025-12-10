<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;

class Products extends BaseController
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
        if (!$this->checkPermission('products', 'view')) {
            return redirect()->to('/dashboard')
                ->with('error', 'You do not have permission to view products');
        }
        
        $products = $this->productModel->getProductsWithCategory();
        
        $data = [
            'title' => 'Products',
            'products' => $products
        ];
        
        return view('products/index', $data);
    }
    
    public function create()
    {
        if (!$this->checkPermission('products', 'create')) {
            return redirect()->to('/products')
                ->with('error', 'You do not have permission to create products');
        }
        
        $categories = $this->categoryModel->getActiveCategories();
        
        $data = [
            'title' => 'Add Product',
            'categories' => $categories
        ];
        
        return view('products/create', $data);
    }
    
    public function store()
    {
        if (!$this->checkPermission('products', 'create')) {
            return redirect()->to('/products')
                ->with('error', 'You do not have permission to create products');
        }
        
        $data = [
            'category_id' => $this->request->getPost('category_id'),
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'sku' => $this->request->getPost('sku'),
            'barcode' => $this->request->getPost('barcode'),
            'price' => $this->request->getPost('price'),
            'cost' => $this->request->getPost('cost'),
            'stock_quantity' => $this->request->getPost('stock_quantity'),
            'min_stock_level' => $this->request->getPost('min_stock_level'),
            'status' => $this->request->getPost('status') ?? 'active'
        ];
        
        if ($this->productModel->insert($data)) {
            $this->logAudit('create', 'products', $this->productModel->getInsertID(), null, $data);
            return redirect()->to('/products')->with('success', 'Product added successfully');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->productModel->errors());
        }
    }
    
    public function edit($id)
    {
        $product = $this->productModel->find($id);
        $categories = $this->categoryModel->getActiveCategories();
        
        if (!$product) {
            return redirect()->to('/products')->with('error', 'Product not found');
        }
        
        $data = [
            'title' => 'Edit Product',
            'product' => $product,
            'categories' => $categories
        ];
        
        return view('products/edit', $data);
    }
    
    public function update($id)
    {
        if (!$this->checkPermission('products', 'update')) {
            return redirect()->to('/products')
                ->with('error', 'You do not have permission to update products');
        }
        
        $product = $this->productModel->find($id);
        if (!$product) {
            return redirect()->to('/products')->with('error', 'Product not found');
        }
        
        $oldData = $product;
        $data = [
            'category_id' => $this->request->getPost('category_id'),
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'sku' => $this->request->getPost('sku'),
            'barcode' => $this->request->getPost('barcode'),
            'price' => $this->request->getPost('price'),
            'cost' => $this->request->getPost('cost'),
            'stock_quantity' => $this->request->getPost('stock_quantity'),
            'min_stock_level' => $this->request->getPost('min_stock_level'),
            'status' => $this->request->getPost('status')
        ];
        
        if ($this->productModel->update($id, $data)) {
            $this->logAudit('update', 'products', $id, $oldData, $data);
            return redirect()->to('/products')->with('success', 'Product updated successfully');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->productModel->errors());
        }
    }
    
    public function delete($id)
    {
        if (!$this->checkPermission('products', 'delete')) {
            return redirect()->to('/products')
                ->with('error', 'You do not have permission to delete products');
        }
        
        $product = $this->productModel->find($id);
        if (!$product) {
            return redirect()->to('/products')->with('error', 'Product not found');
        }
        
        if ($this->productModel->delete($id)) {
            $this->logAudit('delete', 'products', $id, $product, null);
            return redirect()->to('/products')->with('success', 'Product deleted successfully');
        } else {
            return redirect()->to('/products')->with('error', 'Failed to delete product');
        }
    }
}

