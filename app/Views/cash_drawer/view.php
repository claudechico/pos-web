<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
        <h3 class="card-title" style="color: white; margin: 0;">
            <i class="fas fa-cash-register"></i> Cash Drawer Details
        </h3>
        <a href="<?= base_url('cash-drawer') ?>" class="btn" style="background: white; color: var(--primary); border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; text-decoration: none; margin-top: 0.5rem; display: inline-block;">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
    
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    
    <div class="row" style="margin-bottom: 2rem;">
        <div class="col-6">
            <h4 style="margin-bottom: 1rem;">Drawer Information</h4>
            <p><strong>Cashier:</strong> <?= esc($drawer['user_name']) ?></p>
            <p><strong>Opened At:</strong> <?= date('F d, Y H:i:s', strtotime($drawer['opened_at'])) ?></p>
            <?php if ($drawer['status'] === 'closed'): ?>
                <p><strong>Closed At:</strong> <?= date('F d, Y H:i:s', strtotime($drawer['closed_at'])) ?></p>
            <?php endif; ?>
            <p><strong>Status:</strong> 
                <span class="badge <?= $drawer['status'] === 'open' ? 'badge-success' : 'badge-secondary' ?>">
                    <?= ucfirst($drawer['status']) ?>
                </span>
            </p>
        </div>
        
        <div class="col-6">
            <h4 style="margin-bottom: 1rem;">Cash Summary</h4>
            <div style="background: var(--gray-100); padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                <p><strong>Opening Amount:</strong> <span style="font-size: 1.25rem; font-weight: 700; color: var(--primary);"><?= currency($drawer['opening_amount']) ?></span></p>
            </div>
            
            <?php if ($drawer['status'] === 'closed'): ?>
                <div style="background: var(--gray-100); padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                    <p><strong>Expected Amount:</strong> <?= currency($drawer['expected_amount'] ?? 0) ?></p>
                    <p><strong>Closing Amount:</strong> <?= currency($drawer['closing_amount'] ?? 0) ?></p>
                    <p><strong>Difference:</strong> 
                        <?php 
                        $diff = $drawer['difference'] ?? 0;
                        $diffClass = $diff >= 0 ? 'badge-success' : 'badge-danger';
                        ?>
                        <span class="badge <?= $diffClass ?>" style="font-size: 1rem;"><?= currency($diff) ?></span>
                    </p>
                </div>
            <?php else: ?>
                <div style="background: linear-gradient(135deg, var(--success) 0%, #34D399 100%); color: white; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                    <p><strong>Expected Amount:</strong> <span style="font-size: 1.25rem; font-weight: 700;"><?= currency($expectedAmount) ?></span></p>
                    <small>Based on opening amount + cash sales</small>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php if ($drawer['opening_notes']): ?>
    <div style="margin-bottom: 2rem; padding: 1rem; background: var(--gray-100); border-radius: 8px;">
        <h4 style="margin-bottom: 0.5rem;">Opening Notes</h4>
        <p><?= esc($drawer['opening_notes']) ?></p>
    </div>
    <?php endif; ?>
    
    <?php if ($drawer['status'] === 'closed' && $drawer['closing_notes']): ?>
    <div style="margin-bottom: 2rem; padding: 1rem; background: var(--gray-100); border-radius: 8px;">
        <h4 style="margin-bottom: 0.5rem;">Closing Notes</h4>
        <p><?= esc($drawer['closing_notes']) ?></p>
    </div>
    <?php endif; ?>
    
    <?php if ($drawer['status'] === 'open'): ?>
    <div style="margin-top: 2rem; text-align: center;">
        <?php 
        $userRole = session()->get('user_role');
        $permissionModel = new \App\Models\PermissionModel();
        $canUpdate = ($userRole === 'admin') || $permissionModel->hasPermission($userRole, 'cash-drawer', 'update');
        $canClose = $canUpdate && ($drawer['user_id'] == session()->get('user_id') || $userRole === 'admin');
        ?>
        <?php if ($canClose): ?>
        <a href="<?= base_url('cash-drawer/close/' . $drawer['id']) ?>" class="btn btn-danger" style="padding: 1rem 2rem; font-size: 1.1rem; font-weight: 600; border-radius: 10px; text-decoration: none; display: inline-block;">
            <i class="fas fa-lock"></i> Close Cash Drawer
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>
<?php $this->endSection() ?>

