<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="card" style="box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
        <h3 class="card-title" style="color: white; margin: 0;">
            <i class="fas fa-receipt"></i> Sale Details - <?= esc($sale['sale_number']) ?>
        </h3>
        <a href="<?= base_url('sales') ?>" class="btn" style="background: white; color: var(--primary); border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; text-decoration: none; margin-top: 0.5rem; display: inline-block;">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
    
    <div class="row" style="margin-bottom: 2rem;">
        <div class="col-6">
            <h4 style="margin-bottom: 1rem;">Customer Information</h4>
            <p><strong>Name:</strong> <?= esc($sale['customer_name'] ?? 'Walk-in Customer') ?></p>
            <?php if ($sale['customer_email']): ?>
                <p><strong>Email:</strong> <?= esc($sale['customer_email']) ?></p>
            <?php endif; ?>
            <?php if ($sale['customer_phone']): ?>
                <p><strong>Phone:</strong> <?= esc($sale['customer_phone']) ?></p>
            <?php endif; ?>
        </div>
        <div class="col-6">
            <h4 style="margin-bottom: 1rem;">Sale Information</h4>
            <p><strong>Date:</strong> <?= date('F d, Y H:i:s', strtotime($sale['created_at'])) ?></p>
            <p><strong>Cashier:</strong> <?= esc($sale['user_name']) ?></p>
            <p><strong>Payment Method:</strong> <?= ucfirst(str_replace('_', ' ', $sale['payment_method'])) ?></p>
            <p><strong>Status:</strong> <span class="badge badge-success"><?= ucfirst($sale['payment_status']) ?></span></p>
        </div>
    </div>
    
    <table class="table">
        <thead>
            <tr>
                <th>Product</th>
                <th>SKU</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Discount</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
                <td><?= esc($item['product_name']) ?></td>
                <td><?= esc($item['sku'] ?? 'N/A') ?></td>
                <td><?= $item['quantity'] ?></td>
                <td><?= currency($item['unit_price']) ?></td>
                <td><?= currency($item['discount']) ?></td>
                <td><?= currency($item['subtotal']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" style="text-align: right; font-weight: 600;">Subtotal:</td>
                <td style="font-weight: 600;"><?= currency($sale['subtotal']) ?></td>
            </tr>
            <tr>
                <td colspan="5" style="text-align: right; font-weight: 600;">Tax:</td>
                <td style="font-weight: 600;"><?= currency($sale['tax']) ?></td>
            </tr>
            <tr>
                <td colspan="5" style="text-align: right; font-weight: 600;">Discount:</td>
                <td style="font-weight: 600;"><?= currency($sale['discount']) ?></td>
            </tr>
            <tr style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white;">
                <td colspan="5" style="text-align: right; font-weight: 700; font-size: 1.5rem; padding: 1rem;">Total:</td>
                <td style="font-weight: 700; font-size: 1.5rem; padding: 1rem; color: white;"><?= currency($sale['total']) ?></td>
            </tr>
        </tfoot>
    </table>
    
    <?php if ($sale['notes']): ?>
        <div style="margin-top: 1rem;">
            <strong>Notes:</strong> <?= esc($sale['notes']) ?>
        </div>
    <?php endif; ?>
    
    <div style="margin-top: 2rem; text-align: center; display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
        <a href="<?= base_url('receipt/print/' . $sale['id']) ?>" target="_blank" class="btn btn-primary" style="padding: 1rem 2rem; font-size: 1.1rem; font-weight: 600; border-radius: 10px; box-shadow: 0 4px 6px rgba(37, 99, 235, 0.3); text-decoration: none; display: inline-block;">
            <i class="fas fa-receipt"></i> View Receipt
        </a>
        <a href="<?= base_url('receipt/print/' . $sale['id'] . '?autoprint=1') ?>" target="_blank" class="btn btn-success" style="padding: 1rem 2rem; font-size: 1.1rem; font-weight: 600; border-radius: 10px; box-shadow: 0 4px 6px rgba(22, 163, 74, 0.3); text-decoration: none; display: inline-block;">
            <i class="fas fa-print"></i> Print Receipt
        </a>
        <a href="<?= base_url('returns/create?sale_id=' . $sale['id']) ?>" class="btn" style="background: var(--danger); color: white; padding: 1rem 2rem; font-size: 1.1rem; font-weight: 600; border-radius: 10px; box-shadow: 0 4px 6px rgba(220, 38, 38, 0.3); text-decoration: none; display: inline-block;">
            <i class="fas fa-undo"></i> Return Items
        </a>
    </div>
</div>
<?= $this->endSection() ?>

