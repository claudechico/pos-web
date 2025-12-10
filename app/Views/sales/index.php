<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="card" style="box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
        <h3 class="card-title" style="color: white; margin: 0;">
            <i class="fas fa-shopping-cart"></i> Sales
        </h3>
        <a href="<?= base_url('sales/create') ?>" class="btn" style="background: white; color: var(--primary); border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; text-decoration: none; margin-top: 0.5rem; display: inline-block;">
            <i class="fas fa-plus"></i> New Sale
        </a>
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
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($sales)): ?>
                <tr>
                    <td colspan="10" style="text-align: center; color: var(--gray-500);">No sales found</td>
                </tr>
            <?php else: ?>
                <?php foreach ($sales as $sale): ?>
                <tr style="transition: all 0.2s;">
                    <td><strong style="color: var(--primary);"><?= esc($sale['sale_number']) ?></strong></td>
                    <td><?= esc($sale['customer_name'] ?? 'Walk-in') ?></td>
                    <td><?= esc($sale['user_name']) ?></td>
                    <td><?= currency($sale['subtotal']) ?></td>
                    <td><?= currency($sale['tax']) ?></td>
                    <td><?= currency($sale['discount']) ?></td>
                    <td><strong style="color: var(--success); font-size: 1.1rem;"><?= currency($sale['total']) ?></strong></td>
                    <td>
                        <span class="badge badge-success" style="padding: 0.5rem 0.75rem; font-weight: 600;">
                            <?= ucfirst(str_replace('_', ' ', $sale['payment_method'])) ?>
                        </span>
                    </td>
                    <td><?= date('M d, Y H:i', strtotime($sale['created_at'])) ?></td>
                    <td>
                        <a href="<?= base_url('sales/view/' . $sale['id']) ?>" class="btn btn-primary" style="padding: 0.5rem 0.75rem; font-size: 0.875rem; border-radius: 6px;">
                            <i class="fas fa-eye"></i> View
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>

