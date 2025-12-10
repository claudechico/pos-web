<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title">Today's Sales</div>
                <div class="stat-card-value"><?= currency($todaySales ?? 0) ?></div>
            </div>
            <div class="stat-card-icon success">
                <i class="fas fa-money-bill-wave"></i>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title">Total Products</div>
                <div class="stat-card-value"><?= $totalProducts ?? 0 ?></div>
            </div>
            <div class="stat-card-icon primary">
                <i class="fas fa-box"></i>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title">Total Customers</div>
                <div class="stat-card-value"><?= $totalCustomers ?? 0 ?></div>
            </div>
            <div class="stat-card-icon secondary">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title">Categories</div>
                <div class="stat-card-value"><?= $totalCategories ?? 0 ?></div>
            </div>
            <div class="stat-card-icon primary">
                <i class="fas fa-tags"></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Low Stock Products</h3>
            </div>
            <?php if (empty($lowStockProducts)): ?>
                <p style="color: var(--gray-500);">No low stock products</p>
            <?php else: ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Stock</th>
                            <th>Min Level</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lowStockProducts as $product): ?>
                        <tr>
                            <td><?= esc($product['name']) ?></td>
                            <td><span class="badge badge-danger"><?= $product['stock_quantity'] ?></span></td>
                            <td><?= $product['min_stock_level'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="col-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Recent Sales</h3>
            </div>
            <?php if (empty($recentSales)): ?>
                <p style="color: var(--gray-500);">No recent sales</p>
            <?php else: ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Sale #</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentSales as $sale): ?>
                        <tr>
                            <td><?= esc($sale['sale_number']) ?></td>
                            <td><?= esc($sale['customer_name'] ?? 'Walk-in') ?></td>
                            <td><?= currency($sale['total']) ?></td>
                            <td><?= date('M d, Y', strtotime($sale['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Sales Analytics Charts -->
<div class="row" style="margin-top: 2rem; width: 100%;">
    <div class="col-12" style="width: 100%;">
        <div class="card" style="width: 100%;">
            <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
                <h3 class="card-title" style="color: white; margin: 0;">
                    <i class="fas fa-chart-line"></i> Sales Analytics
                </h3>
            </div>
            <div style="padding: 1.5rem; width: 100%;">
                <div class="row">
                    <div class="col-6">
                        <div style="background: var(--white); border-radius: 8px; padding: 1rem; margin-bottom: 1rem; border: 1px solid var(--gray-200);">
                            <div style="color: var(--gray-500); font-size: 0.875rem; margin-bottom: 0.5rem;">This Week</div>
                            <div style="font-size: 1.5rem; font-weight: 700; color: var(--primary);"><?= currency($thisWeekSales ?? 0) ?></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="background: var(--white); border-radius: 8px; padding: 1rem; margin-bottom: 1rem; border: 1px solid var(--gray-200);">
                            <div style="color: var(--gray-500); font-size: 0.875rem; margin-bottom: 0.5rem;">Last Week</div>
                            <div style="font-size: 1.5rem; font-weight: 700; color: var(--gray-600);"><?= currency($lastWeekSales ?? 0) ?></div>
                            <?php if ($lastWeekSales > 0): ?>
                                <?php 
                                $change = (($thisWeekSales - $lastWeekSales) / $lastWeekSales) * 100;
                                $isPositive = $change >= 0;
                                ?>
                                <div style="font-size: 0.875rem; color: <?= $isPositive ? 'var(--success)' : 'var(--danger)' ?>; margin-top: 0.25rem;">
                                    <i class="fas fa-arrow-<?= $isPositive ? 'up' : 'down' ?>"></i> <?= number_format(abs($change), 1) ?>%
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div style="margin-top: 2rem; width: 100%;">
                    <h4 style="margin-bottom: 1rem; color: var(--text);">Daily Sales - Last 7 Days</h4>
                    <div style="width: 100%; height: 400px; position: relative;">
                        <canvas id="dailySalesChart" style="width: 100% !important; height: 100% !important;"></canvas>
                    </div>
                </div>
                
                <div style="margin-top: 2rem; width: 100%;">
                    <h4 style="margin-bottom: 1rem; color: var(--text);">Monthly Sales - Last 6 Months</h4>
                    <div style="width: 100%; height: 400px; position: relative;">
                        <canvas id="monthlySalesChart" style="width: 100% !important; height: 100% !important;"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Daily Sales Chart - Last 7 Days
    const dailySalesCtx = document.getElementById('dailySalesChart');
    const dailySalesData = {
        labels: <?= json_encode(array_column($last7DaysSales ?? [], 'day')) ?>,
        datasets: [{
            label: 'Daily Sales (Tsh)',
            data: <?= json_encode(array_column($last7DaysSales ?? [], 'sales')) ?>,
            borderColor: 'rgb(37, 99, 235)',
            backgroundColor: 'rgba(37, 99, 235, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointRadius: 5,
            pointHoverRadius: 7,
            pointBackgroundColor: 'rgb(37, 99, 235)',
            pointBorderColor: '#fff',
            pointBorderWidth: 2
        }]
    };
    
    new Chart(dailySalesCtx, {
        type: 'line',
        data: dailySalesData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Sales: Tsh ' + context.parsed.y.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Tsh ' + value.toLocaleString('en-US');
                        }
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
    
    // Monthly Sales Chart - Last 6 Months
    const monthlySalesCtx = document.getElementById('monthlySalesChart');
    const monthlySalesData = {
        labels: <?= json_encode(array_column($last6MonthsSales ?? [], 'monthName')) ?>,
        datasets: [{
            label: 'Monthly Sales (Tsh)',
            data: <?= json_encode(array_column($last6MonthsSales ?? [], 'sales')) ?>,
            backgroundColor: [
                'rgba(37, 99, 235, 0.8)',
                'rgba(96, 165, 250, 0.8)',
                'rgba(37, 99, 235, 0.8)',
                'rgba(96, 165, 250, 0.8)',
                'rgba(37, 99, 235, 0.8)',
                'rgba(96, 165, 250, 0.8)'
            ],
            borderColor: [
                'rgb(37, 99, 235)',
                'rgb(96, 165, 250)',
                'rgb(37, 99, 235)',
                'rgb(96, 165, 250)',
                'rgb(37, 99, 235)',
                'rgb(96, 165, 250)'
            ],
            borderWidth: 2,
            borderRadius: 8,
            borderSkipped: false,
        }]
    };
    
    new Chart(monthlySalesCtx, {
        type: 'bar',
        data: monthlySalesData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Sales: Tsh ' + context.parsed.y.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Tsh ' + value.toLocaleString('en-US');
                        }
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>
<?php $this->endSection() ?>

