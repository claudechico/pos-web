<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
        <h3 class="card-title" style="color: white; margin: 0;">
            <i class="fas fa-user-edit"></i> Edit User
        </h3>
        <a href="<?= base_url('users') ?>" class="btn" style="background: white; color: var(--primary); border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; text-decoration: none; margin-top: 0.5rem; display: inline-block;">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
    
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>
    
    <form method="post" action="<?= base_url('users/update/' . $user['id']) ?>">
        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="name" class="form-control" value="<?= esc($user['name']) ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" value="<?= esc($user['email']) ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" class="form-control" minlength="6">
                    <small style="color: var(--gray-500);">Leave blank to keep current password. Minimum 6 characters if changing.</small>
                </div>
            </div>
            
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Role *</label>
                    <select name="role" class="form-control" required>
                        <option value="cashier" <?= $user['role'] === 'cashier' ? 'selected' : '' ?>>Cashier</option>
                        <option value="manager" <?= $user['role'] === 'manager' ? 'selected' : '' ?>>Manager</option>
                        <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-control" required>
                        <option value="active" <?= ($user['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= ($user['status'] ?? 'active') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 2px solid var(--gray-200);">
            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem; font-size: 1rem; font-weight: 600;">
                <i class="fas fa-save"></i> Update User
            </button>
            <a href="<?= base_url('users') ?>" class="btn btn-secondary" style="padding: 0.75rem 2rem; font-size: 1rem; font-weight: 600; text-decoration: none; display: inline-block;">
                Cancel
            </a>
        </div>
    </form>
</div>
<?php $this->endSection() ?>

