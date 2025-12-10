<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Reports</h3>
    </div>
    
    <div class="row" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; margin-top: 1rem;">
        <div class="report-card" onclick="window.location.href='<?= base_url('reports/sales') ?>'">
            <div class="report-icon" style="background: linear-gradient(135deg, #2563EB 0%, #60A5FA 100%);">
                <i class="fas fa-chart-line"></i>
            </div>
            <h3>Sales Report</h3>
            <p>View detailed sales reports and analytics</p>
        </div>
        
        <div class="report-card" onclick="window.location.href='<?= base_url('reports/products') ?>'">
            <div class="report-icon" style="background: linear-gradient(135deg, #16A34A 0%, #22C55E 100%);">
                <i class="fas fa-box"></i>
            </div>
            <h3>Products Report</h3>
            <p>View product performance and inventory</p>
        </div>
        
        <div class="report-card" onclick="window.location.href='<?= base_url('reports/most-sold') ?>'">
            <div class="report-icon" style="background: linear-gradient(135deg, #DC2626 0%, #EF4444 100%);">
                <i class="fas fa-fire"></i>
            </div>
            <h3>Most Sold Products</h3>
            <p>Top selling products analysis</p>
        </div>
        
        <div class="report-card" onclick="window.location.href='<?= base_url('reports/expenses') ?>'">
            <div class="report-icon" style="background: linear-gradient(135deg, #F59E0B 0%, #FBBF24 100%);">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <h3>Expenses Report</h3>
            <p>Track and analyze business expenses</p>
        </div>
        
        <div class="report-card" onclick="window.location.href='<?= base_url('reports/credits-losses') ?>'">
            <div class="report-icon" style="background: linear-gradient(135deg, #8B5CF6 0%, #A78BFA 100%);">
                <i class="fas fa-balance-scale"></i>
            </div>
            <h3>Credits & Losses</h3>
            <p>Monitor credits and losses</p>
        </div>
        
        <div class="report-card" onclick="window.location.href='<?= base_url('reports/stock-movement') ?>'">
            <div class="report-icon" style="background: linear-gradient(135deg, #06B6D4 0%, #22D3EE 100%);">
                <i class="fas fa-warehouse"></i>
            </div>
            <h3>Stock Movement</h3>
            <p>Track inventory transactions</p>
        </div>
        
        <div class="report-card" onclick="window.location.href='<?= base_url('reports/daily-sales') ?>'">
            <div class="report-icon" style="background: linear-gradient(135deg, #10B981 0%, #34D399 100%);">
                <i class="fas fa-calendar-day"></i>
            </div>
            <h3>Daily Sales</h3>
            <p>View sales for a specific date</p>
        </div>
        
        <div class="report-card" onclick="window.location.href='<?= base_url('reports/sales-by-cashier') ?>'">
            <div class="report-icon" style="background: linear-gradient(135deg, #6366F1 0%, #818CF8 100%);">
                <i class="fas fa-user-tie"></i>
            </div>
            <h3>Sales by Cashier</h3>
            <p>Analyze sales performance by cashier</p>
        </div>
        
        <div class="report-card" onclick="window.location.href='<?= base_url('reports/profit-loss') ?>'">
            <div class="report-icon" style="background: linear-gradient(135deg, #EC4899 0%, #F472B6 100%);">
                <i class="fas fa-chart-pie"></i>
            </div>
            <h3>Profit & Loss</h3>
            <p>View profit and loss analysis</p>
        </div>
    </div>
</div>

<style>
.report-card {
    background: var(--white);
    border-radius: 12px;
    padding: 2rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    border: 1px solid var(--gray-200);
}

.report-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.15);
    border-color: var(--primary);
}

.report-icon {
    width: 64px;
    height: 64px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1rem;
    color: white;
    font-size: 1.75rem;
}

.report-card h3 {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--text);
    margin-bottom: 0.5rem;
}

.report-card p {
    color: var(--gray-500);
    font-size: 0.875rem;
    line-height: 1.5;
}
</style>
<?= $this->endSection() ?>

