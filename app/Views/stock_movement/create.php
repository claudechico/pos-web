<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Add Stock Movement</h3>
    </div>
    
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    
    <form method="POST" action="<?= base_url('stock-movement/store') ?>">
        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Product *</label>
                    <select name="product_id" class="form-control" required>
                        <option value="">Select Product</option>
                        <?php foreach ($products as $product): ?>
                            <option value="<?= $product['id'] ?>" <?= old('product_id') == $product['id'] ? 'selected' : '' ?>>
                                <?= esc($product['name']) ?> (Stock: <?= $product['stock_quantity'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Transaction Type *</label>
                    <select name="transaction_type" class="form-control" required>
                        <option value="purchase" <?= old('transaction_type') === 'purchase' ? 'selected' : '' ?>>Purchase (Add Stock)</option>
                        <option value="sale" <?= old('transaction_type') === 'sale' ? 'selected' : '' ?>>Sale (Remove Stock)</option>
                        <option value="adjustment" <?= old('transaction_type') === 'adjustment' ? 'selected' : '' ?>>Adjustment (Remove Stock)</option>
                        <option value="return" <?= old('transaction_type') === 'return' ? 'selected' : '' ?>>Return (Add Stock)</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Quantity *</label>
                    <input type="number" name="quantity" class="form-control" value="<?= old('quantity') ?>" min="1" required>
                </div>
            </div>
        </div>
        
        <div class="form-group">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control" rows="3"><?= old('notes') ?></textarea>
        </div>
        
        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">Record Movement</button>
            <a href="<?= base_url('stock-movement') ?>" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

