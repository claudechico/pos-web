<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Most Sold Products</h3>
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
        <div class="form-group" style="flex: 1; min-width: 150px;">
            <label class="form-label">Limit</label>
            <select name="limit" class="form-control">
                <option value="10" <?= $limit == 10 ? 'selected' : '' ?>>Top 10</option>
                <option value="20" <?= $limit == 20 ? 'selected' : '' ?>>Top 20</option>
                <option value="50" <?= $limit == 50 ? 'selected' : '' ?>>Top 50</option>
            </select>
        </div>
        <div>
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
    </form>
    
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>SKU</th>
                    <th>Total Sold</th>
                    <th>Total Revenue</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--gray-500); padding: 2rem;">No sales found for this period</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $index => $product): ?>
                    <tr>
                        <td>
                            <span class="badge <?php
                                echo match($index + 1) {
                                    1 => 'badge-success',
                                    2 => 'badge-primary',
                                    3 => 'badge-secondary',
                                    default => 'badge-light'
                                };
                            ?>" style="font-size: 1rem; padding: 0.5rem 0.75rem;">
                                #<?= $index + 1 ?>
                            </span>
                        </td>
                        <td><strong><?= esc($product['product_name']) ?></strong></td>
                        <td><?= esc($product['category_name'] ?? 'N/A') ?></td>
                        <td><?= esc($product['sku'] ?? 'N/A') ?></td>
                        <td>
                            <span class="badge badge-primary" style="font-size: 0.875rem; padding: 0.5rem;">
                                <?= number_format($product['total_quantity']) ?> units
                            </span>
                        </td>
                        <td><strong style="color: var(--success);"><?= currency($product['total_revenue']) ?></strong></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

