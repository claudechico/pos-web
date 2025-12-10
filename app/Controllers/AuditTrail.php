<?php

namespace App\Controllers;

use App\Models\AuditTrailModel;

class AuditTrail extends BaseController
{
    protected $auditTrailModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->auditTrailModel = new AuditTrailModel();
    }
    
    public function index()
    {
        // Check permission
        if (!$this->checkPermission('audit', 'view')) {
            return redirect()->to('/dashboard')
                ->with('error', 'You do not have permission to view audit trail');
        }
        
        $module = $this->request->getGet('module');
        $userId = $this->request->getGet('user_id');
        $limit = (int)($this->request->getGet('limit') ?? 100);
        
        $logs = $this->auditTrailModel->getAuditLogs($module, $userId, $limit);
        
        $data = [
            'title' => 'Audit Trail',
            'logs' => $logs,
            'module' => $module,
            'userId' => $userId
        ];
        
        return view('audit_trail/index', $data);
    }
}

