<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Expense</h3>
    </div>
    
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    
    <form method="POST" action="<?= base_url('expenses/update/' . $expense['id']) ?>">
        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Category *</label>
                    <input type="text" name="category" class="form-control" value="<?= old('category') ?: $expense['category'] ?>" required>
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Amount *</label>
                    <input type="number" name="amount" step="0.01" class="form-control" value="<?= old('amount') ?: $expense['amount'] ?>" required>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Expense Date *</label>
                    <input type="date" name="expense_date" class="form-control" value="<?= old('expense_date') ?: $expense['expense_date'] ?>" required>
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Payment Method</label>
                    <select name="payment_method" class="form-control">
                        <option value="cash" <?= (old('payment_method') ?: $expense['payment_method']) === 'cash' ? 'selected' : '' ?>>Cash</option>
                        <option value="card" <?= (old('payment_method') ?: $expense['payment_method']) === 'card' ? 'selected' : '' ?>>Card</option>
                        <option value="bank_transfer" <?= (old('payment_method') ?: $expense['payment_method']) === 'bank_transfer' ? 'selected' : '' ?>>Bank Transfer</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3"><?= old('description') ?: $expense['description'] ?></textarea>
        </div>
        
        <div class="form-group">
            <label class="form-label">Receipt Number</label>
            <input type="text" name="receipt_number" class="form-control" value="<?= old('receipt_number') ?: $expense['receipt_number'] ?>">
        </div>
        
        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">Update Expense</button>
            <a href="<?= base_url('expenses') ?>" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

