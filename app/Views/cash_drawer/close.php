<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
        <h3 class="card-title" style="color: white; margin: 0;">
            <i class="fas fa-lock"></i> Close Cash Drawer
        </h3>
        <a href="<?= base_url('cash-drawer/view/' . $drawer['id']) ?>" class="btn" style="background: white; color: var(--primary); border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; text-decoration: none; margin-top: 0.5rem; display: inline-block;">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
    
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>
    
    <div class="row" style="margin-bottom: 2rem;">
        <div class="col-6">
            <div style="background: var(--gray-100); padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                <p><strong>Opening Amount:</strong> <?= currency($drawer['opening_amount']) ?></p>
                <p><strong>Expected Amount:</strong> <span style="font-size: 1.25rem; font-weight: 700; color: var(--primary);"><?= currency($expectedAmount ?? 0) ?></span></p>
                <small style="color: var(--gray-500);">Opening amount + cash sales</small>
            </div>
        </div>
    </div>
    
    <form method="post" action="<?= base_url('cash-drawer/store-close/' . $drawer['id']) ?>">
        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Closing Amount *</label>
                    <input type="number" step="0.01" name="closing_amount" class="form-control" value="<?= old('closing_amount') ?>" required min="0">
                    <small style="color: var(--gray-500);">Count the actual cash in the drawer</small>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Closing Notes</label>
                    <textarea name="closing_notes" class="form-control" rows="4" placeholder="Any notes about discrepancies, issues, etc..."><?= old('closing_notes') ?></textarea>
                </div>
            </div>
            
            <div class="col-6">
                <div style="padding: 1.5rem; background: var(--gray-100); border-radius: 8px;">
                    <h4 style="margin-bottom: 1rem;">Instructions</h4>
                    <ul style="color: var(--gray-600); line-height: 1.8;">
                        <li>Count all cash in the drawer carefully</li>
                        <li>Enter the exact amount counted</li>
                        <li>The system will calculate the difference</li>
                        <li>Add notes if there are any discrepancies</li>
                        <li>Once closed, the drawer cannot be reopened</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 2px solid var(--gray-200);">
            <button type="submit" class="btn btn-danger" style="padding: 0.75rem 2rem; font-size: 1rem; font-weight: 600;">
                <i class="fas fa-lock"></i> Close Cash Drawer
            </button>
            <a href="<?= base_url('cash-drawer/view/' . $drawer['id']) ?>" class="btn btn-secondary" style="padding: 0.75rem 2rem; font-size: 1rem; font-weight: 600; text-decoration: none; display: inline-block;">
                Cancel
            </a>
        </div>
    </form>
</div>
<?php $this->endSection() ?>

