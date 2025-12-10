<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
        <h3 class="card-title" style="color: white; margin: 0;">
            <i class="fas fa-undo"></i> Create Return
        </h3>
        <a href="<?= base_url('returns') ?>" class="btn" style="background: white; color: var(--primary); border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; text-decoration: none; margin-top: 0.5rem; display: inline-block;">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
    
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>
    
    <form method="post" action="<?= base_url('returns/store') ?>" id="returnForm">
        <div class="form-group">
            <label class="form-label">Select Sale</label>
            <select name="sale_id" id="saleSelect" class="form-control" required onchange="loadSaleItems(this.value)">
                <option value="">-- Select a Sale --</option>
                <?php foreach ($sales as $s): ?>
                    <option value="<?= $s['id'] ?>" <?= ($sale && $sale['id'] == $s['id']) ? 'selected' : '' ?>>
                        <?= esc($s['sale_number']) ?> - <?= esc($s['customer_name'] ?? 'Walk-in') ?> - <?= currency($s['total']) ?> - <?= date('M d, Y', strtotime($s['created_at'])) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <?php if ($sale): ?>
        <div id="saleDetails" style="margin: 1.5rem 0; padding: 1rem; background: var(--gray-100); border-radius: 8px;">
            <h4 style="margin-bottom: 1rem;">Sale Information</h4>
            <div class="row">
                <div class="col-6">
                    <p><strong>Sale #:</strong> <?= esc($sale['sale_number']) ?></p>
                    <p><strong>Customer:</strong> <?= esc($sale['customer_name'] ?? 'Walk-in') ?></p>
                    <p><strong>Date:</strong> <?= date('M d, Y H:i', strtotime($sale['created_at'])) ?></p>
                </div>
                <div class="col-6">
                    <p><strong>Total:</strong> <?= currency($sale['total']) ?></p>
                    <p><strong>Payment:</strong> <?= ucfirst(str_replace('_', ' ', $sale['payment_method'])) ?></p>
                </div>
            </div>
        </div>
        
        <div style="margin: 1.5rem 0;">
            <h4 style="margin-bottom: 1rem;">Select Items to Return</h4>
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Return Qty</th>
                        <th>Return Amount</th>
                        <th>Reason</th>
                    </tr>
                </thead>
                <tbody id="itemsTable">
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= esc($item['product_name']) ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td><?= currency($item['unit_price']) ?></td>
                        <td>
                            <input type="number" 
                                   name="return_qty_<?= $item['id'] ?>" 
                                   class="form-control return-qty" 
                                   min="1" 
                                   max="<?= $item['quantity'] ?>" 
                                   value="0"
                                   data-item-id="<?= $item['id'] ?>"
                                   data-product-id="<?= $item['product_id'] ?>"
                                   data-unit-price="<?= $item['unit_price'] ?>"
                                   onchange="calculateReturnAmount(<?= $item['id'] ?>)">
                        </td>
                        <td>
                            <input type="text" 
                                   name="return_amount_<?= $item['id'] ?>" 
                                   class="form-control return-amount" 
                                   readonly 
                                   value="0.00">
                        </td>
                        <td>
                            <input type="text" 
                                   name="item_reason_<?= $item['id'] ?>" 
                                   class="form-control" 
                                   placeholder="Reason for return">
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="form-group">
            <label class="form-label">Return Reason</label>
            <textarea name="reason" class="form-control" rows="3" placeholder="General reason for this return" required></textarea>
        </div>
        
        <div style="margin: 1.5rem 0; padding: 1rem; background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 8px;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 1.25rem; font-weight: 600;">Total Return Amount:</span>
                <span style="font-size: 1.5rem; font-weight: 700;" id="totalReturnAmount">Tsh 0.00</span>
            </div>
        </div>
        
        <input type="hidden" name="sale_id" value="<?= $sale['id'] ?>">
        <input type="hidden" name="items" id="itemsInput">
        
        <div style="margin-top: 2rem;">
            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem; font-size: 1rem; font-weight: 600;">
                <i class="fas fa-save"></i> Create Return
            </button>
            <a href="<?= base_url('returns') ?>" class="btn btn-secondary" style="padding: 0.75rem 2rem; font-size: 1rem; font-weight: 600; text-decoration: none; display: inline-block;">
                Cancel
            </a>
        </div>
        <?php else: ?>
        <div style="text-align: center; padding: 3rem; color: var(--gray-500);">
            <i class="fas fa-info-circle" style="font-size: 3rem; margin-bottom: 1rem;"></i>
            <p>Please select a sale to create a return</p>
        </div>
        <?php endif; ?>
    </form>
</div>

<script>
function loadSaleItems(saleId) {
    if (saleId) {
        window.location.href = '<?= base_url('returns/create') ?>?sale_id=' + saleId;
    }
}

function calculateReturnAmount(itemId) {
    const qtyInput = document.querySelector(`input[name="return_qty_${itemId}"]`);
    const amountInput = document.querySelector(`input[name="return_amount_${itemId}"]`);
    const unitPrice = parseFloat(qtyInput.dataset.unitPrice);
    const qty = parseInt(qtyInput.value) || 0;
    
    const amount = qty * unitPrice;
    amountInput.value = amount.toFixed(2);
    
    updateTotalReturn();
    updateItemsInput();
}

function updateTotalReturn() {
    const amounts = document.querySelectorAll('.return-amount');
    let total = 0;
    amounts.forEach(input => {
        total += parseFloat(input.value) || 0;
    });
    document.getElementById('totalReturnAmount').textContent = 'Tsh ' + total.toFixed(2);
}

function updateItemsInput() {
    const items = [];
    const qtyInputs = document.querySelectorAll('.return-qty');
    
    qtyInputs.forEach(input => {
        const qty = parseInt(input.value) || 0;
        if (qty > 0) {
            const itemId = input.dataset.itemId;
            const amount = parseFloat(document.querySelector(`input[name="return_amount_${itemId}"]`).value) || 0;
            const reason = document.querySelector(`input[name="item_reason_${itemId}"]`).value || '';
            
            const row = input.closest('tr');
            const productIdInput = row.querySelector('input[data-product-id]');
            const productId = productIdInput ? productIdInput.dataset.productId : '';
            
            items.push({
                sale_item_id: itemId,
                product_id: productId,
                quantity: qty,
                amount: amount,
                item_reason: reason
            });
        }
    });
    
    document.getElementById('itemsInput').value = JSON.stringify(items);
}

document.getElementById('returnForm').addEventListener('submit', function(e) {
    const items = JSON.parse(document.getElementById('itemsInput').value || '[]');
    if (items.length === 0) {
        e.preventDefault();
        alert('Please select at least one item to return');
        return false;
    }
});
</script>
<?php $this->endSection() ?>

