<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Stock Movement Report</h3>
    </div>
    
    <form method="get" style="margin-bottom: 2rem; display: flex; gap: 1rem; align-items: end; flex-wrap: wrap;">
        <div class="form-group" style="flex: 1; min-width: 200px;">
            <label class="form-label">Start Date</label>
            <input type="date" name="start_date" class="form-control" value="<?= $startDate ?>">
        </div>
        <div class="form-group" style="flex: 1; min-width: 200px;">
            <label class="form-label">End Date</label>
            <input type="date" name="end_date" class="form-control" value="<?= $endDate ?>">
        </div>
        <div class="form-group" style="flex: 1; min-width: 200px;">
            <label class="form-label">Product</label>
            <select name="product_id" class="form-control">
                <option value="">All Products</option>
                <?php foreach ($products as $product): ?>
                    <option value="<?= $product['id'] ?>" <?= $productId == $product['id'] ? 'selected' : '' ?>>
                        <?= esc($product['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
    </form>
    
    <table class="table">
        <thead>
            <tr>
                <th>Date & Time</th>
                <th>Product</th>
                <th>SKU</th>
                <th>Type</th>
                <th>Quantity</th>
                <th>Reference ID</th>
                <th>Notes</th>
                <th>Recorded By</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($transactions)): ?>
                <tr>
                    <td colspan="8" style="text-align: center; color: var(--gray-500); padding: 2rem;">No stock movements found for this period</td>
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
                    <td><?= $transaction['reference_id'] ?? 'N/A' ?></td>
                    <td><?= esc($transaction['notes'] ?? 'N/A') ?></td>
                    <td><?= esc($transaction['user_name'] ?? 'N/A') ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>

