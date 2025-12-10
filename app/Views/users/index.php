<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
        <h3 class="card-title" style="color: white; margin: 0;">
            <i class="fas fa-users"></i> User Management
        </h3>
        <?php 
        $permissionModel = new \App\Models\PermissionModel();
        $userRole = session()->get('user_role');
        $canCreate = ($userRole === 'admin') || $permissionModel->hasPermission($userRole, 'users', 'create');
        ?>
        <?php if ($canCreate): ?>
        <a href="<?= base_url('users/create') ?>" class="btn" style="background: white; color: var(--primary); border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; text-decoration: none; margin-top: 0.5rem; display: inline-block;">
            <i class="fas fa-plus"></i> Add User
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
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--gray-500);">No users found</td>
                </tr>
            <?php else: ?>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= esc($user['name']) ?></td>
                    <td><?= esc($user['email']) ?></td>
                    <td>
                        <?php
                        $roleColors = [
                            'admin' => 'badge-danger',
                            'manager' => 'badge-warning',
                            'cashier' => 'badge-info'
                        ];
                        $roleClass = $roleColors[$user['role']] ?? 'badge-secondary';
                        ?>
                        <span class="badge <?= $roleClass ?>"><?= ucfirst($user['role']) ?></span>
                    </td>
                    <td>
                        <?php
                        $statusClass = ($user['status'] ?? 'active') === 'active' ? 'badge-success' : 'badge-danger';
                        ?>
                        <span class="badge <?= $statusClass ?>"><?= ucfirst($user['status'] ?? 'active') ?></span>
                    </td>
                    <td><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
                    <td>
                        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                            <?php 
                            $currentUserRole = session()->get('user_role');
                            $permissionModel = new \App\Models\PermissionModel();
                            $canUpdate = ($currentUserRole === 'admin') || $permissionModel->hasPermission($currentUserRole, 'users', 'update');
                            $canDelete = ($currentUserRole === 'admin') || $permissionModel->hasPermission($currentUserRole, 'users', 'delete');
                            $canViewAudit = ($currentUserRole === 'admin') || $permissionModel->hasPermission($currentUserRole, 'audit', 'view');
                            ?>
                            <?php if ($canViewAudit): ?>
                            <a href="<?= base_url('users/activity-logs/' . $user['id']) ?>" class="btn btn-sm" style="padding: 0.25rem 0.75rem; font-size: 0.875rem; text-decoration: none; background: var(--gray-200); color: var(--text);">
                                <i class="fas fa-history"></i> Logs
                            </a>
                            <?php endif; ?>
                            <?php if ($canUpdate): ?>
                            <a href="<?= base_url('users/edit/' . $user['id']) ?>" class="btn btn-primary" style="padding: 0.25rem 0.75rem; font-size: 0.875rem; text-decoration: none;">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <?php endif; ?>
                            <?php if ($canUpdate): ?>
                            <a href="<?= base_url('users/permissions/' . $user['id']) ?>" class="btn btn-sm" style="padding: 0.25rem 0.75rem; font-size: 0.875rem; text-decoration: none; background: var(--secondary); color: white;">
                                <i class="fas fa-key"></i> Permissions
                            </a>
                            <?php endif; ?>
                            <?php if ($canDelete && $user['id'] != session()->get('user_id')): ?>
                            <a href="<?= base_url('users/delete/' . $user['id']) ?>" class="btn btn-danger" style="padding: 0.25rem 0.75rem; font-size: 0.875rem; text-decoration: none;" onclick="return confirm('Are you sure you want to delete this user?')">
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

