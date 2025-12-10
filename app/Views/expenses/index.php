<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Expenses</h3>
        <a href="<?= base_url('expenses/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Expense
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
                <th>Date</th>
                <th>Category</th>
                <th>Description</th>
                <th>Amount</th>
                <th>Payment Method</th>
                <th>Receipt #</th>
                <th>Recorded By</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($expenses)): ?>
                <tr>
                    <td colspan="8" style="text-align: center; color: var(--gray-500); padding: 2rem;">No expenses found</td>
                </tr>
            <?php else: ?>
                <?php foreach ($expenses as $expense): ?>
                <tr>
                    <td><?= date('M d, Y', strtotime($expense['expense_date'])) ?></td>
                    <td><span class="badge badge-primary"><?= esc($expense['category']) ?></span></td>
                    <td><?= esc($expense['description'] ?? 'N/A') ?></td>
                    <td><strong style="color: var(--danger);"><?= currency($expense['amount']) ?></strong></td>
                    <td><?= ucfirst(str_replace('_', ' ', $expense['payment_method'])) ?></td>
                    <td><?= esc($expense['receipt_number'] ?? 'N/A') ?></td>
                    <td><?= esc($expense['user_name'] ?? 'N/A') ?></td>
                    <td>
                        <a href="<?= base_url('expenses/edit/' . $expense['id']) ?>" class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="<?= base_url('expenses/delete/' . $expense['id']) ?>" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;" onclick="return confirm('Are you sure?')">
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

