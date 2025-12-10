<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
        <h3 class="card-title" style="color: white; margin: 0;">
            <i class="fas fa-truck"></i> Edit Supplier
        </h3>
        <a href="<?= base_url('suppliers') ?>" class="btn" style="background: white; color: var(--primary); border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; text-decoration: none; margin-top: 0.5rem; display: inline-block;">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
    
    <form action="<?= base_url('suppliers/update/' . $supplier['id']) ?>" method="post">
        <div class="form-group">
            <label class="form-label">Supplier Name *</label>
            <input type="text" name="name" class="form-control" required value="<?= esc($supplier['name']) ?>">
        </div>
        
        <div class="form-group">
            <label class="form-label">Contact Person</label>
            <input type="text" name="contact_person" class="form-control" value="<?= esc($supplier['contact_person'] ?? '') ?>">
        </div>
        
        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= esc($supplier['email'] ?? '') ?>">
        </div>
        
        <div class="form-group">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" value="<?= esc($supplier['phone'] ?? '') ?>">
        </div>
        
        <div class="form-group">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control" rows="3"><?= esc($supplier['address'] ?? '') ?></textarea>
        </div>
        
        <div class="form-group">
            <label class="form-label">Credit Limit</label>
            <input type="number" name="credit_limit" class="form-control" step="0.01" value="<?= esc($supplier['credit_limit'] ?? 0) ?>">
        </div>
        
        <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="active" <?= ($supplier['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= ($supplier['status'] ?? 'active') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
            </select>
        </div>
        
        <button type="submit" class="btn btn-success">
            <i class="fas fa-save"></i> Update Supplier
        </button>
    </form>
</div>
<?php $this->endSection() ?>

