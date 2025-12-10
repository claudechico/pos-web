<?php

namespace App\Controllers;

use App\Models\SaleModel;
use App\Models\SaleItemModel;
use App\Models\SettingsModel;

class Receipt extends BaseController
{
    protected $saleModel;
    protected $saleItemModel;
    protected $settingsModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->saleModel = new SaleModel();
        $this->saleItemModel = new SaleItemModel();
        $this->settingsModel = new SettingsModel();
    }
    
    public function print($saleId)
    {
        $sale = $this->saleModel->getSaleWithDetails($saleId);
        if (!$sale) {
            return redirect()->to('/sales')->with('error', 'Sale not found');
        }
        
        $items = $this->saleItemModel
            ->select('sale_items.*, products.name as product_name, products.sku')
            ->join('products', 'products.id = sale_items.product_id', 'left')
            ->where('sale_items.sale_id', $saleId)
            ->findAll();
        
        // Get business settings (defaults if not set)
        $settings = $this->getBusinessSettings();
        
        $data = [
            'title' => 'Receipt - ' . $sale['sale_number'],
            'sale' => $sale,
            'items' => $items,
            'settings' => $settings
        ];
        
        return view('receipt/print', $data);
    }
    
    private function getBusinessSettings()
    {
        $settings = $this->settingsModel->getAllSettings();
        
        return [
            'business_name' => $settings['business_name'] ?? 'POS System Store',
            'business_address' => $settings['business_address'] ?? '123 Main Street, City, Country',
            'business_phone' => $settings['business_phone'] ?? '+255 123 456 789',
            'business_email' => $settings['business_email'] ?? 'info@posstore.com',
            'tax_id' => $settings['tax_id'] ?? 'TAX-123456',
            'currency' => $settings['currency'] ?? 'Tsh',
            'tax_rate' => (float)($settings['tax_rate'] ?? 18),
            'receipt_footer' => $settings['receipt_footer'] ?? 'Thank you for your business!',
            'logo' => $settings['logo'] ?? null
        ];
    }
}

