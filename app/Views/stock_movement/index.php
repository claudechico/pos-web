<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Stock Movement</h3>
        <a href="<?= base_url('stock-movement/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Movement
        </a>
    </div>
    
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    
    <table class="table">
        <thead>
            <tr>
                <th>Date & Time</th>
                <th>Product</th>
                <th>SKU</th>
                <th>Type</th>
                <th>Quantity</th>
                <th>Notes</th>
                <th>Recorded By</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($transactions)): ?>
                <tr>
                    <td colspan="7" style="text-align: center; color: var(--gray-500); padding: 2rem;">No stock movements found</td>
                </tr>
            <?php else: ?>
                <?php foreach ($transactions as $transaction): ?>
                <tr>
                    <td><?= date('M d, Y H:i', strtotime($transaction['created_at'])) ?></td>
                    <td><?= esc($transaction['product_name'] ?? 'N/A') ?></td>
                    <td><?= esc($transaction['sku'] ?? 'N/A') ?></td>
                    <td>
                        <span class="badge <?php
                            echo match($transaction['transaction_type']) {
                                'sale' => 'badge-danger',
                                'purchase' => 'badge-success',
                                'adjustment' => 'badge-warning',
                                'return' => 'badge-info',
                                default => 'badge-secondary'
                            };
                        ?>">
                            <?= ucfirst($transaction['transaction_type']) ?>
                        </span>
                    </td>
                    <td>
                        <strong style="color: <?= in_array($transaction['transaction_type'], ['sale', 'adjustment']) ? 'var(--danger)' : 'var(--success)' ?>;">
                            <?= in_array($transaction['transaction_type'], ['sale', 'adjustment']) ? '-' : '+' ?><?= $transaction['quantity'] ?>
                        </strong>
                    </td>
                    <td><?= esc($transaction['notes'] ?? 'N/A') ?></td>
                    <td><?= esc($transaction['user_name'] ?? 'N/A') ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>

