<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Products</h3>
        <a href="<?= base_url('products/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Product
        </a>
    </div>
    
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>SKU</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($products)): ?>
                <tr>
                    <td colspan="8" style="text-align: center; color: var(--gray-500);">No products found</td>
                </tr>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= $product['id'] ?></td>
                    <td><?= esc($product['name']) ?></td>
                    <td><?= esc($product['category_name'] ?? 'N/A') ?></td>
                    <td><?= esc($product['sku'] ?? 'N/A') ?></td>
                    <td><?= currency($product['price']) ?></td>
                    <td>
                        <?php if ($product['stock_quantity'] <= $product['min_stock_level']): ?>
                            <span class="badge badge-danger"><?= $product['stock_quantity'] ?></span>
                        <?php else: ?>
                            <span class="badge badge-success"><?= $product['stock_quantity'] ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="badge <?= $product['status'] == 'active' ? 'badge-success' : 'badge-danger' ?>">
                            <?= ucfirst($product['status']) ?>
                        </span>
                    </td>
                    <td>
                        <a href="<?= base_url('products/edit/' . $product['id']) ?>" class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="<?= base_url('products/delete/' . $product['id']) ?>" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;" onclick="return confirm('Are you sure?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>

