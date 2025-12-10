<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Add Product</h3>
        <a href="<?= base_url('products') ?>" class="btn btn-outline">Back</a>
    </div>
    
    <form action="<?= base_url('products/store') ?>" method="post">
        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Product Name *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select">
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>"><?= esc($category['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
        </div>
        
        <div class="row">
            <div class="col-4">
                <div class="form-group">
                    <label class="form-label">SKU</label>
                    <input type="text" name="sku" class="form-control">
                </div>
            </div>
            <div class="col-4">
                <div class="form-group">
                    <label class="form-label">Barcode</label>
                    <input type="text" name="barcode" class="form-control">
                </div>
            </div>
            <div class="col-4">
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-4">
                <div class="form-group">
                    <label class="form-label">Price *</label>
                    <input type="number" name="price" step="0.01" class="form-control" required>
                </div>
            </div>
            <div class="col-4">
                <div class="form-group">
                    <label class="form-label">Cost</label>
                    <input type="number" name="cost" step="0.01" class="form-control">
                </div>
            </div>
            <div class="col-4">
                <div class="form-group">
                    <label class="form-label">Stock Quantity</label>
                    <input type="number" name="stock_quantity" class="form-control" value="0">
                </div>
            </div>
        </div>
        
        <div class="form-group">
            <label class="form-label">Min Stock Level</label>
            <input type="number" name="min_stock_level" class="form-control" value="5">
        </div>
        
        <button type="submit" class="btn btn-primary">Save Product</button>
    </form>
</div>
<?= $this->endSection() ?>

