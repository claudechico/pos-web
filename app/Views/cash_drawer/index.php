<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
        <h3 class="card-title" style="color: white; margin: 0;">
            <i class="fas fa-cash-register"></i> Cash Drawer Management
        </h3>
        <?php 
        $permissionModel = new \App\Models\PermissionModel();
        $userRole = session()->get('user_role');
        $canCreate = ($userRole === 'admin') || $permissionModel->hasPermission($userRole, 'cash-drawer', 'create');
        ?>
        <?php if ($canCreate): ?>
        <a href="<?= base_url('cash-drawer/open') ?>" class="btn" style="background: white; color: var(--primary); border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; text-decoration: none; margin-top: 0.5rem; display: inline-block;">
            <i class="fas fa-plus"></i> Open Drawer
        </a>
        <?php endif; ?>
    </div>
    
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>
    
    <table class="table">
        <thead>
            <tr>
                <th>Cashier</th>
                <th>Opened At</th>
                <th>Opening Amount</th>
                <th>Closing Amount</th>
                <th>Expected Amount</th>
                <th>Difference</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($drawers)): ?>
                <tr>
                    <td colspan="8" style="text-align: center; color: var(--gray-500);">No cash drawer records found</td>
                </tr>
            <?php else: ?>
                <?php foreach ($drawers as $drawer): ?>
                <tr>
                    <td><?= esc($drawer['user_name']) ?></td>
                    <td><?= date('M d, Y H:i', strtotime($drawer['opened_at'])) ?></td>
                    <td><?= currency($drawer['opening_amount']) ?></td>
                    <td>
                        <?php if ($drawer['status'] === 'closed'): ?>
                            <?= currency($drawer['closing_amount'] ?? 0) ?>
                        <?php else: ?>
                            <span style="color: var(--gray-500);">-</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($drawer['status'] === 'closed'): ?>
                            <?= currency($drawer['expected_amount'] ?? 0) ?>
                        <?php else: ?>
                            <span style="color: var(--gray-500);">-</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($drawer['status'] === 'closed'): ?>
                            <?php 
                            $diff = $drawer['difference'] ?? 0;
                            $diffClass = $diff >= 0 ? 'badge-success' : 'badge-danger';
                            ?>
                            <span class="badge <?= $diffClass ?>"><?= currency($diff) ?></span>
                        <?php else: ?>
                            <span style="color: var(--gray-500);">-</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php
                        $statusClass = $drawer['status'] === 'open' ? 'badge-success' : 'badge-secondary';
                        ?>
                        <span class="badge <?= $statusClass ?>"><?= ucfirst($drawer['status']) ?></span>
                    </td>
                    <td>
                        <a href="<?= base_url('cash-drawer/view/' . $drawer['id']) ?>" class="btn btn-primary" style="padding: 0.25rem 0.75rem; font-size: 0.875rem; text-decoration: none;">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <?php if ($drawer['status'] === 'open'): ?>
                            <?php 
                            $canUpdate = ($userRole === 'admin') || $permissionModel->hasPermission($userRole, 'cash-drawer', 'update');
                            $canClose = $canUpdate && ($drawer['user_id'] == session()->get('user_id') || $userRole === 'admin');
                            ?>
                            <?php if ($canClose): ?>
                            <a href="<?= base_url('cash-drawer/close/' . $drawer['id']) ?>" class="btn btn-danger" style="padding: 0.25rem 0.75rem; font-size: 0.875rem; text-decoration: none;">
                                <i class="fas fa-lock"></i> Close
                            </a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $this->endSection() ?>

