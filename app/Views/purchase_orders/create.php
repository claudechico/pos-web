<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
        <h3 class="card-title" style="color: white; margin: 0;">
            <i class="fas fa-shopping-bag"></i> Create Purchase Order
        </h3>
        <a href="<?= base_url('purchase-orders') ?>" class="btn" style="background: white; color: var(--primary); border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; text-decoration: none; margin-top: 0.5rem; display: inline-block;">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
    
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>
    
    <form method="post" action="<?= base_url('purchase-orders/store') ?>" id="poForm">
        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Supplier</label>
                    <select name="supplier_id" id="supplierSelect" class="form-control">
                        <option value="">-- Select Supplier --</option>
                        <?php foreach ($suppliers as $supplier): ?>
                            <option value="<?= $supplier['id'] ?>"><?= esc($supplier['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
        
        <div style="margin: 2rem 0;">
            <h4 style="margin-bottom: 1rem;">Items</h4>
            <div style="margin-bottom: 1rem;">
                <select id="productSelect" class="form-control" style="display: inline-block; width: 300px; margin-right: 1rem;">
                    <option value="">-- Select Product --</option>
                    <?php foreach ($products as $product): ?>
                        <option value="<?= $product['id'] ?>" data-name="<?= esc($product['name']) ?>" data-sku="<?= esc($product['sku']) ?>">
                            <?= esc($product['name']) ?> (<?= esc($product['sku']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="button" onclick="addProduct()" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Product
                </button>
            </div>
            
            <table class="table" id="itemsTable">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="itemsBody">
                    <!-- Items will be added here -->
                </tbody>
                <tfoot>
                    <tr style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white;">
                        <td colspan="4" style="text-align: right; font-weight: 700; font-size: 1.25rem; padding: 1rem;">Total:</td>
                        <td style="font-weight: 700; font-size: 1.25rem; padding: 1rem; color: white;" id="totalAmount">Tsh 0.00</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <input type="hidden" name="items" id="itemsInput">
        
        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 2px solid var(--gray-200);">
            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem; font-size: 1rem; font-weight: 600;">
                <i class="fas fa-save"></i> Create Purchase Order
            </button>
            <a href="<?= base_url('purchase-orders') ?>" class="btn btn-secondary" style="padding: 0.75rem 2rem; font-size: 1rem; font-weight: 600; text-decoration: none; display: inline-block;">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
let items = [];
let itemIndex = 0;

function addProduct() {
    const select = document.getElementById('productSelect');
    const option = select.options[select.selectedIndex];
    
    if (!option.value) {
        alert('Please select a product');
        return;
    }
    
    const productId = option.value;
    const productName = option.dataset.name;
    const sku = option.dataset.sku;
    
    // Check if product already added
    if (items.find(item => item.product_id === productId)) {
        alert('Product already added');
        return;
    }
    
    const item = {
        index: itemIndex++,
        product_id: productId,
        product_name: productName,
        sku: sku,
        quantity: 1,
        unit_price: 0
    };
    
    items.push(item);
    renderItems();
    select.selectedIndex = 0;
}

function removeItem(index) {
    items = items.filter(item => item.index !== index);
    renderItems();
}

function updateItem(index, field, value) {
    const item = items.find(item => item.index === index);
    if (item) {
        item[field] = field === 'quantity' || field === 'unit_price' ? parseFloat(value) || 0 : value;
        item.subtotal = item.quantity * item.unit_price;
        renderItems();
    }
}

function renderItems() {
    const tbody = document.getElementById('itemsBody');
    tbody.innerHTML = '';
    
    let total = 0;
    
    items.forEach(item => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${item.product_name}</td>
            <td>${item.sku}</td>
            <td>
                <input type="number" class="form-control" min="1" value="${item.quantity}" 
                       onchange="updateItem(${item.index}, 'quantity', this.value)" style="width: 100px;">
            </td>
            <td>
                <input type="number" step="0.01" class="form-control" min="0" value="${item.unit_price}" 
                       onchange="updateItem(${item.index}, 'unit_price', this.value)" style="width: 120px;">
            </td>
            <td><strong>${formatCurrency(item.subtotal || 0)}</strong></td>
            <td>
                <button type="button" onclick="removeItem(${item.index})" class="btn btn-danger" style="padding: 0.25rem 0.5rem;">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(row);
        total += item.subtotal || 0;
    });
    
    document.getElementById('totalAmount').textContent = formatCurrency(total);
    document.getElementById('itemsInput').value = JSON.stringify(items);
}

function formatCurrency(amount) {
    return 'Tsh ' + parseFloat(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
}

document.getElementById('poForm').addEventListener('submit', function(e) {
    if (items.length === 0) {
        e.preventDefault();
        alert('Please add at least one item');
        return false;
    }
    document.getElementById('itemsInput').value = JSON.stringify(items);
});
</script>
<?php $this->endSection() ?>

