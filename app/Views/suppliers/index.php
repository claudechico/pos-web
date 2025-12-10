<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
        <h3 class="card-title" style="color: white; margin: 0;">
            <i class="fas fa-truck"></i> Suppliers
        </h3>
        <?php 
        $permissionModel = new \App\Models\PermissionModel();
        $userRole = session()->get('user_role');
        $canCreate = ($userRole === 'admin') || $permissionModel->hasPermission($userRole, 'suppliers', 'create');
        ?>
        <?php if ($canCreate): ?>
        <a href="<?= base_url('suppliers/create') ?>" class="btn" style="background: white; color: var(--primary); border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; text-decoration: none; margin-top: 0.5rem; display: inline-block;">
            <i class="fas fa-plus"></i> Add Supplier
        </a>
        <?php endif; ?>
    </div>
    
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>
    
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Contact Person</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Credit Limit</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($suppliers)): ?>
                <tr>
                    <td colspan="7" style="text-align: center; color: var(--gray-500); padding: 2rem;">No suppliers found</td>
                </tr>
            <?php else: ?>
                <?php foreach ($suppliers as $supplier): ?>
                <tr>
                    <td><strong><?= esc($supplier['name']) ?></strong></td>
                    <td><?= esc($supplier['contact_person'] ?? 'N/A') ?></td>
                    <td><?= esc($supplier['email'] ?? 'N/A') ?></td>
                    <td><?= esc($supplier['phone'] ?? 'N/A') ?></td>
                    <td><?= currency($supplier['credit_limit'] ?? 0) ?></td>
                    <td>
                        <span class="badge <?= ($supplier['status'] ?? 'active') === 'active' ? 'badge-success' : 'badge-secondary' ?>">
                            <?= ucfirst($supplier['status'] ?? 'active') ?>
                        </span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <?php 
                            $canUpdate = ($userRole === 'admin') || $permissionModel->hasPermission($userRole, 'suppliers', 'update');
                            $canDelete = ($userRole === 'admin') || $permissionModel->hasPermission($userRole, 'suppliers', 'delete');
                            ?>
                            <?php if ($canUpdate): ?>
                            <a href="<?= base_url('suppliers/edit/' . $supplier['id']) ?>" class="btn btn-primary" style="padding: 0.25rem 0.75rem; font-size: 0.875rem; text-decoration: none;">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <?php endif; ?>
                            <?php if ($canDelete): ?>
                            <a href="<?= base_url('suppliers/delete/' . $supplier['id']) ?>" class="btn btn-danger" style="padding: 0.25rem 0.75rem; font-size: 0.875rem; text-decoration: none;" onclick="return confirm('Are you sure you want to delete this supplier?')">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $this->endSection() ?>

