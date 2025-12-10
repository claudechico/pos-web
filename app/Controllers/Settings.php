<?php

namespace App\Controllers;

use App\Models\SettingsModel;

class Settings extends BaseController
{
    protected $settingsModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->settingsModel = new SettingsModel();
    }
    
    public function index()
    {
        if (!$this->checkPermission('settings', 'view')) {
            return redirect()->to('/dashboard')
                ->with('error', 'You do not have permission to view settings');
        }
        
        $settings = $this->settingsModel->getAllSettings();
        
        $data = [
            'title' => 'Business Settings',
            'settings' => $settings
        ];
        
        return view('settings/index', $data);
    }
    
    public function update()
    {
        if (!$this->checkPermission('settings', 'update')) {
            return redirect()->to('/settings')
                ->with('error', 'You do not have permission to update settings');
        }
        
        $oldSettings = $this->settingsModel->getAllSettings();
        $postData = $this->request->getPost();
        
        foreach ($postData as $key => $value) {
            if (strpos($key, 'setting_') === 0) {
                $settingKey = str_replace('setting_', '', $key);
                $oldValue = $oldSettings[$settingKey] ?? null;
                $this->settingsModel->setSetting($settingKey, $value);
                $this->logAudit('update', 'settings', null, [$settingKey => $oldValue], [$settingKey => $value]);
            }
        }
        
        return redirect()->to('/settings')
            ->with('success', 'Settings updated successfully');
    }
}

