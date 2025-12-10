<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
        <h3 class="card-title" style="color: white; margin: 0;">
            <i class="fas fa-chart-pie"></i> Profit & Loss Report
        </h3>
        <a href="<?= base_url('reports') ?>" class="btn" style="background: white; color: var(--primary); border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; text-decoration: none; margin-top: 0.5rem; display: inline-block;">
            <i class="fas fa-arrow-left"></i> Back
        </a>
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
        <div style="display: flex; gap: 0.5rem;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="<?= base_url('reports/profit-loss?start_date=' . $startDate . '&end_date=' . $endDate . '&export=csv') ?>" class="btn btn-success">
                <i class="fas fa-file-csv"></i> Export CSV
            </a>
        </div>
    </form>
    
    <div class="stats-grid" style="margin-bottom: 2rem;">
        <div class="stat-card">
            <div class="stat-card-header">
                <div>
                    <div class="stat-card-title">Total Revenue</div>
                    <div class="stat-card-value" style="color: var(--success);"><?= currency($totalRevenue) ?></div>
                </div>
                <div class="stat-card-icon success">
                    <i class="fas fa-arrow-up"></i>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-card-header">
                <div>
                    <div class="stat-card-title">Cost of Goods Sold</div>
                    <div class="stat-card-value" style="color: var(--danger);"><?= currency($totalCOGS) ?></div>
                </div>
                <div class="stat-card-icon danger">
                    <i class="fas fa-arrow-down"></i>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-card-header">
                <div>
                    <div class="stat-card-title">Gross Profit</div>
                    <div class="stat-card-value" style="color: <?= $grossProfit >= 0 ? 'var(--success)' : 'var(--danger)' ?>;">
                        <?= currency($grossProfit) ?>
                    </div>
                    <div style="font-size: 0.875rem; color: var(--gray-500); margin-top: 0.5rem;">
                        Margin: <?= $totalRevenue > 0 ? number_format(($grossProfit / $totalRevenue) * 100, 2) : 0 ?>%
                    </div>
                </div>
                <div class="stat-card-icon" style="background: <?= $grossProfit >= 0 ? 'var(--success)' : 'var(--danger)' ?>;">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-card-header">
                <div>
                    <div class="stat-card-title">Total Expenses</div>
                    <div class="stat-card-value" style="color: var(--danger);"><?= currency($totalExpenses) ?></div>
                </div>
                <div class="stat-card-icon danger">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
        </div>
        <div class="stat-card" style="grid-column: span 2;">
            <div class="stat-card-header">
                <div>
                    <div class="stat-card-title">Net Profit</div>
                    <div class="stat-card-value" style="font-size: 2rem; color: <?= $netProfit >= 0 ? 'var(--success)' : 'var(--danger)' ?>;">
                        <?= currency($netProfit) ?>
                    </div>
                    <div style="font-size: 0.875rem; color: var(--gray-500); margin-top: 0.5rem;">
                        Net Margin: <?= $totalRevenue > 0 ? number_format(($netProfit / $totalRevenue) * 100, 2) : 0 ?>%
                    </div>
                </div>
                <div class="stat-card-icon" style="background: <?= $netProfit >= 0 ? 'var(--success)' : 'var(--danger)' ?>; width: 60px; height: 60px;">
                    <i class="fas fa-coins" style="font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row" style="margin-top: 2rem;">
        <div class="col-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Revenue Breakdown</h3>
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Sale #</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($sales)): ?>
                            <tr>
                                <td colspan="4" style="text-align: center; color: var(--gray-500);">No sales found</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach (array_slice($sales, 0, 10) as $sale): ?>
                            <tr>
                                <td><?= esc($sale['sale_number']) ?></td>
                                <td><?= esc($sale['customer_name'] ?? 'Walk-in') ?></td>
                                <td><?= currency($sale['total']) ?></td>
                                <td><?= date('M d, Y', strtotime($sale['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Expenses Breakdown</h3>
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($expenses)): ?>
                            <tr>
                                <td colspan="3" style="text-align: center; color: var(--gray-500);">No expenses found</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach (array_slice($expenses, 0, 10) as $expense): ?>
                            <tr>
                                <td><?= esc($expense['description']) ?></td>
                                <td><?= currency($expense['amount']) ?></td>
                                <td><?= date('M d, Y', strtotime($expense['expense_date'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $this->endSection() ?>

