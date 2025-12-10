<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
        <h3 class="card-title" style="color: white; margin: 0;">
            <i class="fas fa-truck"></i> Receive Goods - <?= esc($order['order_number']) ?>
        </h3>
        <a href="<?= base_url('purchase-orders/view/' . $order['id']) ?>" class="btn" style="background: white; color: var(--primary); border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; text-decoration: none; margin-top: 0.5rem; display: inline-block;">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
    
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>
    
    <form method="post" action="<?= base_url('purchase-orders/store-receive/' . $order['id']) ?>" id="receiveForm">
        <div style="margin-bottom: 2rem; padding: 1rem; background: var(--gray-100); border-radius: 8px;">
            <p><strong>PO Number:</strong> <?= esc($order['order_number']) ?></p>
            <p><strong>Supplier:</strong> <?= esc($order['supplier_name'] ?? 'N/A') ?></p>
            <p><strong>Total:</strong> <?= currency($order['total']) ?></p>
        </div>
        
        <h4 style="margin-bottom: 1rem;">Received Items</h4>
        <table class="table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Ordered Qty</th>
                    <th>Current Stock</th>
                    <th>Received Qty *</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= esc($item['product_name']) ?></td>
                    <td><?= esc($item['sku'] ?? 'N/A') ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= $item['stock_quantity'] ?? 0 ?></td>
                    <td>
                        <input type="number" 
                               name="received_quantity_<?= $item['product_id'] ?>" 
                               class="form-control received-qty" 
                               min="0" 
                               max="<?= $item['quantity'] ?>" 
                               value="<?= $item['quantity'] ?>"
                               data-product-id="<?= $item['product_id'] ?>"
                               required
                               style="width: 120px;">
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div class="form-group" style="margin-top: 2rem;">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control" rows="4" placeholder="Any notes about the received goods..."></textarea>
        </div>
        
        <input type="hidden" name="items" id="itemsInput">
        
        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 2px solid var(--gray-200);">
            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem; font-size: 1rem; font-weight: 600;">
                <i class="fas fa-check"></i> Confirm Receipt
            </button>
            <a href="<?= base_url('purchase-orders/view/' . $order['id']) ?>" class="btn btn-secondary" style="padding: 0.75rem 2rem; font-size: 1rem; font-weight: 600; text-decoration: none; display: inline-block;">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
document.getElementById('receiveForm').addEventListener('submit', function(e) {
    const items = [];
    const qtyInputs = document.querySelectorAll('.received-qty');
    
    qtyInputs.forEach(input => {
        const productId = input.dataset.productId;
        const quantity = parseInt(input.value) || 0;
        if (quantity > 0) {
            items.push({
                product_id: productId,
                received_quantity: quantity
            });
        }
    });
    
    if (items.length === 0) {
        e.preventDefault();
        alert('Please specify at least one received quantity');
        return false;
    }
    
    document.getElementById('itemsInput').value = JSON.stringify(items);
});
</script>
<?php $this->endSection() ?>

