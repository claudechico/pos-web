<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
        <h3 class="card-title" style="color: white; margin: 0;">
            <i class="fas fa-key"></i> Permissions - <?= esc($user['name']) ?>
        </h3>
        <a href="<?= base_url('users') ?>" class="btn" style="background: white; color: var(--primary); border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; text-decoration: none; margin-top: 0.5rem; display: inline-block;">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
    
    <div style="margin-bottom: 1.5rem; padding: 1rem; background: var(--gray-100); border-radius: 8px;">
        <p><strong>User:</strong> <?= esc($user['name']) ?> (<?= esc($user['email']) ?>)</p>
        <p><strong>Role:</strong> <span class="badge badge-primary"><?= ucfirst($user['role']) ?></span></p>
        <p style="color: var(--gray-500); font-size: 0.875rem; margin-top: 0.5rem;">
            Permissions are managed by role. To change permissions, you need to modify the role permissions in the database.
            Admin users have full access to all modules.
        </p>
    </div>
    
    <?php
    $modules = [
        'products' => 'Products',
        'sales' => 'Sales',
        'customers' => 'Customers',
        'categories' => 'Categories',
        'purchases' => 'Purchases',
        'expenses' => 'Expenses',
        'returns' => 'Returns',
        'reports' => 'Reports',
        'settings' => 'Settings',
        'users' => 'Users',
        'audit' => 'Audit Trail'
    ];
    
    $permissionTypes = ['view', 'create', 'update', 'delete', 'export'];
    ?>
    
    <table class="table">
        <thead>
            <tr>
                <th>Module</th>
                <?php foreach ($permissionTypes as $perm): ?>
                    <th style="text-align: center;"><?= ucfirst($perm) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($modules as $moduleKey => $moduleName): ?>
            <tr>
                <td><strong><?= $moduleName ?></strong></td>
                <?php foreach ($permissionTypes as $perm): ?>
                    <td style="text-align: center;">
                        <?php
                        $hasPermission = isset($rolePermissions[$moduleKey]) && in_array($perm, $rolePermissions[$moduleKey]);
                        if ($user['role'] === 'admin') {
                            $hasPermission = true; // Admin has all permissions
                        }
                        ?>
                        <?php if ($hasPermission): ?>
                            <span class="badge badge-success"><i class="fas fa-check"></i></span>
                        <?php else: ?>
                            <span class="badge badge-danger"><i class="fas fa-times"></i></span>
                        <?php endif; ?>
                    </td>
                <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <div style="margin-top: 2rem; padding: 1rem; background: var(--gray-100); border-radius: 8px;">
        <h4 style="margin-bottom: 0.5rem;">Permission Levels:</h4>
        <ul style="margin: 0; padding-left: 1.5rem; color: var(--gray-600);">
            <li><strong>View:</strong> Can see/list items</li>
            <li><strong>Create:</strong> Can add new items</li>
            <li><strong>Update:</strong> Can edit existing items</li>
            <li><strong>Delete:</strong> Can remove items</li>
            <li><strong>Export:</strong> Can export data (CSV, reports)</li>
        </ul>
    </div>
</div>
<?php $this->endSection() ?>

