<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Add Purchase</h3>
    </div>
    
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    
    <form method="POST" action="<?= base_url('purchases/store') ?>">
        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Product *</label>
                    <select name="product_id" id="product_id" class="form-control" required>
                        <option value="">Select Product</option>
                        <?php foreach ($products as $product): ?>
                            <option value="<?= $product['id'] ?>" data-price="<?= $product['price'] ?>" data-cost="<?= $product['cost'] ?>" <?= old('product_id') == $product['id'] ? 'selected' : '' ?>>
                                <?= esc($product['name']) ?> (Stock: <?= $product['stock_quantity'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Quantity *</label>
                    <input type="number" name="quantity" id="quantity" class="form-control" value="<?= old('quantity') ?>" min="1" required>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Cost per Unit</label>
                    <input type="number" name="cost" step="0.01" class="form-control" value="<?= old('cost') ?>" placeholder="Leave empty to keep current cost">
                    <small style="color: var(--gray-500);">If provided, will update product cost</small>
                </div>
            </div>
        </div>
        
        <div class="form-group">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control" rows="3"><?= old('notes') ?></textarea>
        </div>
        
        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">Record Purchase</button>
            <a href="<?= base_url('purchases') ?>" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

