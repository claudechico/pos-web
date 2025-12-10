<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
        <h3 class="card-title" style="color: white; margin: 0;">
            <i class="fas fa-undo"></i> Returns & Refunds
        </h3>
        <a href="<?= base_url('returns/create') ?>" class="btn" style="background: white; color: var(--primary); border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; text-decoration: none; margin-top: 0.5rem; display: inline-block;">
            <i class="fas fa-plus"></i> New Return
        </a>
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
                <th>Return #</th>
                <th>Sale #</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Created By</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($returns)): ?>
                <tr>
                    <td colspan="8" style="text-align: center; color: var(--gray-500);">No returns found</td>
                </tr>
            <?php else: ?>
                <?php foreach ($returns as $return): ?>
                <tr>
                    <td><?= esc($return['return_number']) ?></td>
                    <td><?= esc($return['sale_number']) ?></td>
                    <td><?= esc($return['customer_name'] ?? 'Walk-in') ?></td>
                    <td><strong><?= currency($return['amount']) ?></strong></td>
                    <td>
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
                    </td>
                    <td><?= esc($return['user_name']) ?></td>
                    <td><?= date('M d, Y H:i', strtotime($return['created_at'])) ?></td>
                    <td>
                        <a href="<?= base_url('returns/view/' . $return['id']) ?>" class="btn btn-primary" style="padding: 0.25rem 0.75rem; font-size: 0.875rem; text-decoration: none;">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <?php if ($return['status'] === 'pending'): ?>
                            <a href="<?= base_url('returns/approve/' . $return['id']) ?>" class="btn btn-success" style="padding: 0.25rem 0.75rem; font-size: 0.875rem; text-decoration: none;">
                                <i class="fas fa-check"></i> Approve
                            </a>
                        <?php elseif ($return['status'] === 'approved'): ?>
                            <a href="<?= base_url('returns/complete/' . $return['id']) ?>" class="btn btn-success" style="padding: 0.25rem 0.75rem; font-size: 0.875rem; text-decoration: none;">
                                <i class="fas fa-check-circle"></i> Complete
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $this->endSection() ?>

