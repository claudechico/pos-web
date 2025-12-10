<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
        <h3 class="card-title" style="color: white; margin: 0;">
            <i class="fas fa-user-tie"></i> Sales by Cashier
        </h3>
        <a href="<?= base_url('reports') ?>" class="btn" style="background: white; color: var(--primary); border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; text-decoration: none; margin-top: 0.5rem; display: inline-block;">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
    
    <form method="get" style="margin-bottom: 2rem; display: flex; gap: 1rem; align-items: end; flex-wrap: wrap;">
        <div class="form-group" style="flex: 1; min-width: 150px;">
            <label class="form-label">Start Date</label>
            <input type="date" name="start_date" class="form-control" value="<?= $startDate ?>">
        </div>
        <div class="form-group" style="flex: 1; min-width: 150px;">
            <label class="form-label">End Date</label>
            <input type="date" name="end_date" class="form-control" value="<?= $endDate ?>">
        </div>
        <div class="form-group" style="flex: 1; min-width: 150px;">
            <label class="form-label">Cashier</label>
            <select name="cashier_id" class="form-control">
                <option value="">All Cashiers</option>
                <?php foreach ($cashiers as $cashier): ?>
                    <option value="<?= $cashier['id'] ?>" <?= $cashierId == $cashier['id'] ? 'selected' : '' ?>>
                        <?= esc($cashier['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="<?= base_url('reports/sales-by-cashier?start_date=' . $startDate . '&end_date=' . $endDate . '&export=csv') ?>" class="btn btn-success">
                <i class="fas fa-file-csv"></i> Export CSV
            </a>
        </div>
    </form>
    
    <div class="stats-grid" style="margin-bottom: 2rem;">
        <?php foreach ($cashierSales as $cashier): ?>
        <div class="stat-card">
            <div class="stat-card-header">
                <div>
                    <div class="stat-card-title"><?= esc($cashier['user_name']) ?></div>
                    <div class="stat-card-value"><?= currency($cashier['total_sales']) ?></div>
                    <div style="font-size: 0.875rem; color: var(--gray-500); margin-top: 0.5rem;">
                        <?= $cashier['total_transactions'] ?> transactions
                        <?php if ($cashier['total_transactions'] > 0): ?>
                            | Avg: <?= currency($cashier['total_sales'] / $cashier['total_transactions']) ?>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="stat-card-icon primary">
                    <i class="fas fa-user"></i>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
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
            <?php if (empty($allSales)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--gray-500);">No sales found</td>
                </tr>
            <?php else: ?>
                <?php foreach ($allSales as $sale): ?>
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
<?php $this->endSection() ?>

