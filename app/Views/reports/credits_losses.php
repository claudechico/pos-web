<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Credits & Losses Report</h3>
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
            <label class="form-label">Type</label>
            <select name="type" class="form-control">
                <option value="">All</option>
                <option value="credit" <?= $type === 'credit' ? 'selected' : '' ?>>Credits</option>
                <option value="loss" <?= $type === 'loss' ? 'selected' : '' ?>>Losses</option>
            </select>
        </div>
        <div>
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
    </form>
    
    <div class="stats-grid" style="margin-bottom: 2rem;">
        <div class="stat-card">
            <div class="stat-card-header">
                <div>
                    <div class="stat-card-title">Total Credits</div>
                    <div class="stat-card-value" style="color: var(--success);"><?= currency($totalCredits) ?></div>
                </div>
                <div class="stat-card-icon" style="background: var(--success); opacity: 0.1; color: var(--success);">
                    <i class="fas fa-arrow-up"></i>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-card-header">
                <div>
                    <div class="stat-card-title">Total Losses</div>
                    <div class="stat-card-value" style="color: var(--danger);"><?= currency($totalLosses) ?></div>
                </div>
                <div class="stat-card-icon" style="background: var(--danger); opacity: 0.1; color: var(--danger);">
                    <i class="fas fa-arrow-down"></i>
                </div>
            </div>
        </div>
    </div>
    
    <table class="table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Type</th>
                <th>Category</th>
                <th>Description</th>
                <th>Amount</th>
                <th>Reference</th>
                <th>Recorded By</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($transactions)): ?>
                <tr>
                    <td colspan="7" style="text-align: center; color: var(--gray-500); padding: 2rem;">No transactions found for this period</td>
                </tr>
            <?php else: ?>
                <?php foreach ($transactions as $transaction): ?>
                <tr>
                    <td><?= date('M d, Y', strtotime($transaction['transaction_date'])) ?></td>
                    <td>
                        <span class="badge <?= $transaction['type'] === 'credit' ? 'badge-success' : 'badge-danger' ?>">
                            <?= ucfirst($transaction['type']) ?>
                        </span>
                    </td>
                    <td><?= esc($transaction['category']) ?></td>
                    <td><?= esc($transaction['description'] ?? 'N/A') ?></td>
                    <td>
                        <strong style="color: <?= $transaction['type'] === 'credit' ? 'var(--success)' : 'var(--danger)' ?>;">
                            <?= $transaction['type'] === 'credit' ? '+' : '-' ?><?= currency($transaction['amount']) ?>
                        </strong>
                    </td>
                    <td><?= esc($transaction['reference_number'] ?? 'N/A') ?></td>
                    <td><?= esc($transaction['user_name'] ?? 'N/A') ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>

