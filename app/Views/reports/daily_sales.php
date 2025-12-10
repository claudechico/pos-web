<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
        <h3 class="card-title" style="color: white; margin: 0;">
            <i class="fas fa-calendar-day"></i> Daily Sales Report
        </h3>
        <a href="<?= base_url('reports') ?>" class="btn" style="background: white; color: var(--primary); border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; text-decoration: none; margin-top: 0.5rem; display: inline-block;">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
    
    <form method="get" style="margin-bottom: 2rem; display: flex; gap: 1rem; align-items: end;">
        <div class="form-group" style="flex: 1;">
            <label class="form-label">Date</label>
            <input type="date" name="date" class="form-control" value="<?= $date ?>">
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="<?= base_url('reports/daily-sales?date=' . $date . '&export=csv') ?>" class="btn btn-success">
                <i class="fas fa-file-csv"></i> Export CSV
            </a>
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
                    <i class="fas fa-money-bill-wave"></i>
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
                <th>Subtotal</th>
                <th>Tax</th>
                <th>Discount</th>
                <th>Total</th>
                <th>Payment</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($sales)): ?>
                <tr>
                    <td colspan="9" style="text-align: center; color: var(--gray-500);">No sales found for this date</td>
                </tr>
            <?php else: ?>
                <?php foreach ($sales as $sale): ?>
                <tr>
                    <td><?= esc($sale['sale_number']) ?></td>
                    <td><?= esc($sale['customer_name'] ?? 'Walk-in') ?></td>
                    <td><?= esc($sale['user_name']) ?></td>
                    <td><?= currency($sale['subtotal']) ?></td>
                    <td><?= currency($sale['tax']) ?></td>
                    <td><?= currency($sale['discount']) ?></td>
                    <td><strong><?= currency($sale['total']) ?></strong></td>
                    <td><?= ucfirst(str_replace('_', ' ', $sale['payment_method'])) ?></td>
                    <td><?= date('H:i:s', strtotime($sale['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $this->endSection() ?>

