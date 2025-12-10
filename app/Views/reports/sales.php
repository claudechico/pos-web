<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Sales Report</h3>
    </div>
    
    <form method="get" style="margin-bottom: 2rem; display: flex; gap: 1rem; align-items: end;">
        <div class="form-group" style="flex: 1;">
            <label class="form-label">Start Date</label>
            <input type="date" name="start_date" class="form-control" value="<?= $startDate ?>">
        </div>
        <div class="form-group" style="flex: 1;">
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
                    <div class="stat-card-title">Total Sales</div>
                    <div class="stat-card-value"><?= currency($totalSales) ?></div>
                </div>
                <div class="stat-card-icon success">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-card-header">
                <div>
                    <div class="stat-card-title">Total Transactions</div>
                    <div class="stat-card-value"><?= $totalTransactions ?></div>
                </div>
                <div class="stat-card-icon primary">
                    <i class="fas fa-receipt"></i>
                </div>
            </div>
        </div>
    </div>
    
    <table class="table">
        <thead>
            <tr>
                <th>Sale #</th>
                <th>Customer</th>
                <th>Cashier</th>
                <th>Total</th>
                <th>Payment</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($sales)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--gray-500);">No sales found for this period</td>
                </tr>
            <?php else: ?>
                <?php foreach ($sales as $sale): ?>
                <tr>
                    <td><?= esc($sale['sale_number']) ?></td>
                    <td><?= esc($sale['customer_name'] ?? 'Walk-in') ?></td>
                    <td><?= esc($sale['user_name']) ?></td>
                    <td><strong><?= currency($sale['total']) ?></strong></td>
                    <td><?= ucfirst(str_replace('_', ' ', $sale['payment_method'])) ?></td>
                    <td><?= date('M d, Y H:i', strtotime($sale['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>

