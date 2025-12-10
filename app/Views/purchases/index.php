<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Purchases</h3>
        <a href="<?= base_url('purchases/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Purchase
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
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Total Value</th>
                <th>Notes</th>
                <th>Recorded By</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($purchases)): ?>
                <tr>
                    <td colspan="8" style="text-align: center; color: var(--gray-500); padding: 2rem;">No purchases found</td>
                </tr>
            <?php else: ?>
                <?php foreach ($purchases as $purchase): ?>
                <tr>
                    <td><?= date('M d, Y H:i', strtotime($purchase['created_at'])) ?></td>
                    <td><?= esc($purchase['product_name'] ?? 'N/A') ?></td>
                    <td><?= esc($purchase['sku'] ?? 'N/A') ?></td>
                    <td><span class="badge badge-success">+<?= $purchase['quantity'] ?></span></td>
                    <td><?= currency($purchase['price']) ?></td>
                    <td><strong><?= currency($purchase['price'] * $purchase['quantity']) ?></strong></td>
                    <td><?= esc($purchase['notes'] ?? 'N/A') ?></td>
                    <td><?= esc($purchase['user_name'] ?? 'N/A') ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>

