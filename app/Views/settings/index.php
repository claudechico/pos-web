<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
        <h3 class="card-title" style="color: white; margin: 0;">
            <i class="fas fa-cog"></i> Business Settings
        </h3>
    </div>
    
    <form method="post" action="<?= base_url('settings/update') ?>">
        <div class="row">
            <div class="col-6">
                <h4 style="margin-bottom: 1rem; color: var(--text); border-bottom: 2px solid var(--gray-200); padding-bottom: 0.5rem;">Business Information</h4>
                
                <div class="form-group">
                    <label class="form-label">Business Name</label>
                    <input type="text" name="setting_business_name" class="form-control" value="<?= esc($settings['business_name'] ?? '') ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Business Address</label>
                    <textarea name="setting_business_address" class="form-control" rows="3" required><?= esc($settings['business_address'] ?? '') ?></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Business Phone</label>
                    <input type="text" name="setting_business_phone" class="form-control" value="<?= esc($settings['business_phone'] ?? '') ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Business Email</label>
                    <input type="email" name="setting_business_email" class="form-control" value="<?= esc($settings['business_email'] ?? '') ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Tax ID / VAT Number</label>
                    <input type="text" name="setting_tax_id" class="form-control" value="<?= esc($settings['tax_id'] ?? '') ?>">
                </div>
            </div>
            
            <div class="col-6">
                <h4 style="margin-bottom: 1rem; color: var(--text); border-bottom: 2px solid var(--gray-200); padding-bottom: 0.5rem;">Receipt Settings</h4>
                
                <div class="form-group">
                    <label class="form-label">Currency</label>
                    <input type="text" name="setting_currency" class="form-control" value="<?= esc($settings['currency'] ?? 'Tsh') ?>" required>
                    <small style="color: var(--gray-500);">Display currency symbol (e.g., Tsh, $, €)</small>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Tax Rate (%)</label>
                    <input type="number" name="setting_tax_rate" class="form-control" value="<?= esc($settings['tax_rate'] ?? 18) ?>" step="0.01" min="0" max="100" required>
                    <small style="color: var(--gray-500);">Default tax rate for sales</small>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Receipt Footer</label>
                    <textarea name="setting_receipt_footer" class="form-control" rows="3"><?= esc($settings['receipt_footer'] ?? 'Thank you for your business!') ?></textarea>
                    <small style="color: var(--gray-500);">Text to display at the bottom of receipts</small>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Logo URL (Optional)</label>
                    <input type="text" name="setting_logo" class="form-control" value="<?= esc($settings['logo'] ?? '') ?>" placeholder="/path/to/logo.png">
                    <small style="color: var(--gray-500);">Path to your business logo for receipts</small>
                </div>
            </div>
        </div>
        
        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 2px solid var(--gray-200);">
            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem; font-size: 1rem; font-weight: 600;">
                <i class="fas fa-save"></i> Save Settings
            </button>
            <a href="<?= base_url('dashboard') ?>" class="btn btn-secondary" style="padding: 0.75rem 2rem; font-size: 1rem; font-weight: 600; text-decoration: none; display: inline-block;">
                Cancel
            </a>
        </div>
    </form>
</div>
<?php $this->endSection() ?>

