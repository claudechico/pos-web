<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
        <h3 class="card-title" style="color: white; margin: 0;">
            <i class="fas fa-cash-register"></i> Open Cash Drawer
        </h3>
        <a href="<?= base_url('cash-drawer') ?>" class="btn" style="background: white; color: var(--primary); border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; text-decoration: none; margin-top: 0.5rem; display: inline-block;">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
    
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>
    
    <form method="post" action="<?= base_url('cash-drawer/store-open') ?>">
        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Opening Amount *</label>
                    <input type="number" step="0.01" name="opening_amount" class="form-control" value="<?= old('opening_amount') ?>" required min="0">
                    <small style="color: var(--gray-500);">Enter the starting cash amount in the drawer</small>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Opening Notes</label>
                    <textarea name="opening_notes" class="form-control" rows="4" placeholder="Any notes about the opening..."><?= old('opening_notes') ?></textarea>
                </div>
            </div>
            
            <div class="col-6">
                <div style="padding: 1.5rem; background: var(--gray-100); border-radius: 8px;">
                    <h4 style="margin-bottom: 1rem;">Instructions</h4>
                    <ul style="color: var(--gray-600); line-height: 1.8;">
                        <li>Count the cash in the drawer before opening</li>
                        <li>Enter the exact amount as the opening amount</li>
                        <li>Add any relevant notes about the shift</li>
                        <li>You can only have one open drawer at a time</li>
                        <li>Remember to close the drawer at the end of your shift</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 2px solid var(--gray-200);">
            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem; font-size: 1rem; font-weight: 600;">
                <i class="fas fa-unlock"></i> Open Cash Drawer
            </button>
            <a href="<?= base_url('cash-drawer') ?>" class="btn btn-secondary" style="padding: 0.75rem 2rem; font-size: 1rem; font-weight: 600; text-decoration: none; display: inline-block;">
                Cancel
            </a>
        </div>
    </form>
</div>
<?php $this->endSection() ?>

