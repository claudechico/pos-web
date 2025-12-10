<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Products Report</h3>
    </div>
    
    <table class="table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Total Sold</th>
                <th>Total Revenue</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($products)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--gray-500);">No products found</td>
                </tr>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= esc($product['name']) ?></td>
                    <td><?= esc($product['category_name'] ?? 'N/A') ?></td>
                    <td><?= currency($product['price']) ?></td>
                    <td>
                        <?php if ($product['stock_quantity'] <= $product['min_stock_level']): ?>
                            <span class="badge badge-danger"><?= $product['stock_quantity'] ?></span>
                        <?php else: ?>
                            <span class="badge badge-success"><?= $product['stock_quantity'] ?></span>
                        <?php endif; ?>
                    </td>
                    <td><?= $product['total_sold'] ?? 0 ?></td>
                    <td><strong><?= currency($product['total_revenue'] ?? 0) ?></strong></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>

