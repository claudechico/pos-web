<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
        <h3 class="card-title" style="color: white; margin: 0;">
            <i class="fas fa-undo"></i> Return Details - <?= esc($return['return_number']) ?>
        </h3>
        <a href="<?= base_url('returns') ?>" class="btn" style="background: white; color: var(--primary); border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; text-decoration: none; margin-top: 0.5rem; display: inline-block;">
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
            <h4 style="margin-bottom: 1rem;">Return Information</h4>
            <p><strong>Return #:</strong> <?= esc($return['return_number']) ?></p>
            <p><strong>Sale #:</strong> <a href="<?= base_url('sales/view/' . $return['sale_id']) ?>"><?= esc($return['sale_number']) ?></a></p>
            <p><strong>Customer:</strong> <?= esc($return['customer_name'] ?? 'Walk-in') ?></p>
            <p><strong>Status:</strong> 
                <?php
                $statusColors = [
                    'pending' => 'badge-warning',
                    'approved' => 'badge-info',
                    'rejected' => 'badge-danger',
                    'completed' => 'badge-success'
                ];
                $statusClass = $statusColors[$return['status']] ?? 'badge-secondary';
                ?>
                <span class="badge <?= $statusClass ?>"><?= ucfirst($return['status']) ?></span>
            </p>
        </div>
        <div class="col-6">
            <h4 style="margin-bottom: 1rem;">Details</h4>
            <p><strong>Date:</strong> <?= date('F d, Y H:i:s', strtotime($return['created_at'])) ?></p>
            <p><strong>Created By:</strong> <?= esc($return['user_name']) ?></p>
            <p><strong>Original Sale Total:</strong> <?= currency($return['sale_total']) ?></p>
            <p><strong>Return Amount:</strong> <span style="font-size: 1.25rem; font-weight: 700; color: var(--danger);"><?= currency($return['amount']) ?></span></p>
        </div>
    </div>
    
    <?php if ($return['reason']): ?>
    <div style="margin-bottom: 2rem; padding: 1rem; background: var(--gray-100); border-radius: 8px;">
        <h4 style="margin-bottom: 0.5rem;">Return Reason</h4>
        <p><?= esc($return['reason']) ?></p>
    </div>
    <?php endif; ?>
    
    <table class="table">
        <thead>
            <tr>
                <th>Product</th>
                <th>SKU</th>
                <th>Quantity Returned</th>
                <th>Unit Price</th>
                <th>Amount</th>
                <th>Reason</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
                <td><?= esc($item['product_name']) ?></td>
                <td><?= esc($item['sku'] ?? 'N/A') ?></td>
                <td><?= $item['quantity'] ?></td>
                <td><?= currency($item['amount'] / $item['quantity']) ?></td>
                <td><strong><?= currency($item['amount']) ?></strong></td>
                <td><?= esc($item['reason'] ?? '-') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white;">
                <td colspan="4" style="text-align: right; font-weight: 700; font-size: 1.25rem; padding: 1rem;">Total Return:</td>
                <td style="font-weight: 700; font-size: 1.25rem; padding: 1rem; color: white;"><?= currency($return['amount']) ?></td>
                <td></td>
            </tr>
        </tfoot>
    </table>
    
    <?php if ($return['status'] === 'pending'): ?>
    <div style="margin-top: 2rem; text-align: center;">
        <a href="<?= base_url('returns/approve/' . $return['id']) ?>" class="btn btn-success" style="padding: 1rem 2rem; font-size: 1.1rem; font-weight: 600; border-radius: 10px; text-decoration: none; display: inline-block; margin-right: 1rem;">
            <i class="fas fa-check"></i> Approve Return
        </a>
    </div>
    <?php elseif ($return['status'] === 'approved'): ?>
    <div style="margin-top: 2rem; text-align: center;">
        <a href="<?= base_url('returns/complete/' . $return['id']) ?>" class="btn btn-success" style="padding: 1rem 2rem; font-size: 1.1rem; font-weight: 600; border-radius: 10px; text-decoration: none; display: inline-block;">
            <i class="fas fa-check-circle"></i> Mark as Completed
        </a>
    </div>
    <?php endif; ?>
</div>
<?php $this->endSection() ?>

