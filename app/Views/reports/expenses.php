<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Expenses Report</h3>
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
        <div>
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
    </form>
    
    <div class="stats-grid" style="margin-bottom: 2rem;">
        <div class="stat-card">
            <div class="stat-card-header">
                <div>
                    <div class="stat-card-title">Total Expenses</div>
                    <div class="stat-card-value"><?= currency($totalExpenses) ?></div>
                </div>
                <div class="stat-card-icon" style="background: var(--danger); opacity: 0.1; color: var(--danger);">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
        </div>
    </div>
    
    <table class="table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Category</th>
                <th>Description</th>
                <th>Amount</th>
                <th>Payment Method</th>
                <th>Recorded By</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($expenses)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--gray-500); padding: 2rem;">No expenses found for this period</td>
                </tr>
            <?php else: ?>
                <?php foreach ($expenses as $expense): ?>
                <tr>
                    <td><?= date('M d, Y', strtotime($expense['expense_date'])) ?></td>
                    <td><span class="badge badge-primary"><?= esc($expense['category']) ?></span></td>
                    <td><?= esc($expense['description'] ?? 'N/A') ?></td>
                    <td><strong style="color: var(--danger);"><?= currency($expense['amount']) ?></strong></td>
                    <td><?= ucfirst(str_replace('_', ' ', $expense['payment_method'])) ?></td>
                    <td><?= esc($expense['user_name'] ?? 'N/A') ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>

