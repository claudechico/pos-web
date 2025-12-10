<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<style>
.product-card {
    background: var(--white);
    border: 2px solid var(--gray-200);
    border-radius: 12px;
    padding: 1.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    margin-bottom: 0.5rem;
}

.product-card:hover {
    border-color: var(--primary);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
    transform: translateY(-2px);
}

.cart-item {
    background: var(--white);
    border: 1px solid var(--gray-200);
    border-radius: 10px;
    padding: 1.25rem;
    margin-bottom: 1rem;
    transition: all 0.2s;
}

.cart-item:hover {
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.quantity-btn {
    background: var(--primary);
    color: white;
    border: none;
    border-radius: 6px;
    width: 32px;
    height: 32px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
}

.quantity-btn:hover {
    background: var(--secondary);
    transform: scale(1.05);
}

.remove-btn {
    background: var(--danger);
    color: white;
    border: none;
    border-radius: 6px;
    padding: 0.5rem 0.75rem;
    cursor: pointer;
    transition: all 0.2s;
}

.remove-btn:hover {
    background: #B91C1C;
    transform: scale(1.05);
}

.summary-box {
    background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    color: white;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 1rem;
}

.summary-box .total-amount {
    font-size: 2rem;
    font-weight: 700;
    margin-top: 0.5rem;
}
</style>

<div class="row" style="gap: 2rem;">
    <div class="col-8">
        <div class="card" style="box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
                <h3 class="card-title" style="color: white; margin: 0;">
                    <i class="fas fa-box"></i> Products
                </h3>
            </div>
            <div style="padding: 1.5rem;">
                <input type="text" id="searchProduct" class="form-control" placeholder="🔍 Search products..." style="margin-bottom: 2rem; border-radius: 8px; border: 2px solid var(--gray-200); padding: 0.875rem;">
                <div id="productsList" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 1.5rem;">
                    <?php if (isset($products) && is_array($products)): ?>
                        <?php foreach ($products as $product): ?>
                        <?php if ($product['status'] == 'active' && $product['stock_quantity'] > 0): ?>
                        <div class="product-card" onclick="addToCart(<?= htmlspecialchars(json_encode($product)) ?>)">
                            <div style="font-weight: 700; margin-bottom: 0.75rem; color: var(--text); font-size: 1rem;"><?= esc($product['name']) ?></div>
                            <div style="color: var(--primary); font-weight: 700; font-size: 1.1rem; margin-bottom: 0.5rem;"><?= currency($product['price']) ?></div>
                            <div style="font-size: 0.8rem; color: var(--gray-500); background: var(--gray-100); padding: 0.25rem 0.5rem; border-radius: 4px; display: inline-block;">
                                <i class="fas fa-cubes"></i> Stock: <?= $product['stock_quantity'] ?>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="color: var(--gray-500); text-align: center; padding: 2rem;">No products available</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-4">
        <div class="card" style="box-shadow: 0 4px 6px rgba(0,0,0,0.1); position: sticky; top: 1rem;">
            <div class="card-header" style="background: linear-gradient(135deg, var(--success) 0%, #22C55E 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
                <h3 class="card-title" style="color: white; margin: 0;">
                    <i class="fas fa-shopping-cart"></i> Cart
                </h3>
            </div>
            <form id="saleForm" action="<?= base_url('sales/store') ?>" method="post">
                <input type="hidden" name="customer_id" id="customer_id">
                <input type="hidden" name="items" id="itemsInput">
                <input type="hidden" name="subtotal" id="subtotalInput">
                <input type="hidden" name="tax" id="taxInput">
                <input type="hidden" name="discount" id="discountInput">
                <input type="hidden" name="total" id="totalInput">
                
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label class="form-label" style="margin-bottom: 0.5rem;">Customer</label>
                    <select id="customerSelect" class="form-select" style="border-radius: 8px; border: 2px solid var(--gray-200); padding: 0.75rem;">
                        <option value="">Walk-in Customer</option>
                        <?php foreach ($customers as $customer): ?>
                            <option value="<?= $customer['id'] ?>"><?= esc($customer['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div id="cartItems" style="max-height: 350px; overflow-y: auto; margin-bottom: 1.5rem;">
                    <p style="color: var(--gray-500); text-align: center; padding: 2rem;">Cart is empty</p>
                </div>
                
                <div style="border-top: 2px solid var(--gray-200); padding-top: 2rem;">
                    <div class="summary-box">
                        <div style="font-size: 0.875rem; opacity: 0.9;">Total Amount</div>
                        <div class="total-amount" id="total">Tsh 0.00</div>
                    </div>
                    
                    <div style="background: var(--gray-100); padding: 1.25rem; border-radius: 8px; margin-bottom: 1.5rem;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; font-size: 0.9rem;">
                            <span style="color: var(--gray-600);">Subtotal:</span>
                            <span id="subtotal" style="font-weight: 600;">Tsh 0.00</span>
                        </div>
                        <div class="form-group" style="margin-bottom: 1rem;">
                            <label class="form-label" style="font-size: 0.875rem; margin-bottom: 0.5rem;">Tax (%)</label>
                            <input type="number" id="taxPercent" class="form-control" value="0" step="0.01" onchange="calculateTotal()" style="border-radius: 6px; padding: 0.75rem;">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" style="font-size: 0.875rem; margin-bottom: 0.5rem;">Discount (Tsh)</label>
                            <input type="number" id="discountAmount" class="form-control" value="0" step="0.01" onchange="calculateTotal()" style="border-radius: 6px; padding: 0.75rem;">
                        </div>
                    </div>
                    
                    <div class="form-group" style="margin-bottom: 1.5rem;">
                        <label class="form-label" style="margin-bottom: 0.5rem;">Payment Method</label>
                        <select name="payment_method" class="form-select" style="border-radius: 8px; border: 2px solid var(--gray-200); padding: 0.75rem;">
                            <option value="cash">💵 Cash</option>
                            <option value="card">💳 Card</option>
                            <option value="mobile_payment">📱 Mobile Payment</option>
                            <option value="credit">📋 Credit</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom: 1.5rem;">
                        <label class="form-label" style="margin-bottom: 0.5rem;">Notes</label>
                        <textarea name="notes" class="form-control" rows="2" style="border-radius: 8px; border: 2px solid var(--gray-200); padding: 0.75rem;"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success" style="width: 100%; padding: 1rem; font-size: 1.1rem; font-weight: 600; border-radius: 10px; box-shadow: 0 4px 6px rgba(22, 163, 74, 0.3);" id="checkoutBtn" disabled>
                        <i class="fas fa-check-circle"></i> Complete Sale
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let cart = [];

function addToCart(product) {
    const existingItem = cart.find(item => item.product_id === product.id);
    if (existingItem) {
        if (existingItem.quantity < product.stock_quantity) {
            existingItem.quantity++;
            existingItem.subtotal = existingItem.quantity * existingItem.price;
        } else {
            alert('Insufficient stock');
            return;
        }
    } else {
        cart.push({
            product_id: product.id,
            name: product.name,
            price: parseFloat(product.price),
            quantity: 1,
            discount: 0,
            subtotal: parseFloat(product.price)
        });
    }
    updateCart();
}

function removeFromCart(index) {
    cart.splice(index, 1);
    updateCart();
}

function updateQuantity(index, change) {
    const item = cart[index];
    const newQuantity = item.quantity + change;
    if (newQuantity > 0) {
        item.quantity = newQuantity;
        item.subtotal = item.quantity * item.price - item.discount;
        updateCart();
    }
}

function updateCart() {
    const cartItemsDiv = document.getElementById('cartItems');
    if (cart.length === 0) {
        cartItemsDiv.innerHTML = '<p style="color: var(--gray-500); text-align: center; padding: 2rem;">Cart is empty</p>';
        document.getElementById('checkoutBtn').disabled = true;
    } else {
        cartItemsDiv.innerHTML = cart.map((item, index) => `
            <div class="cart-item">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.75rem;">
                    <div style="flex: 1;">
                        <div style="font-weight: 700; color: var(--text); margin-bottom: 0.25rem; font-size: 1rem;">${item.name}</div>
                        <div style="color: var(--gray-500); font-size: 0.8rem;">Tsh ${item.price.toFixed(2)} each</div>
                    </div>
                    <button type="button" onclick="removeFromCart(${index})" class="remove-btn">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div style="display: flex; align-items: center; gap: 0.75rem; background: var(--gray-100); padding: 0.5rem; border-radius: 8px;">
                        <button type="button" onclick="updateQuantity(${index}, -1)" class="quantity-btn">-</button>
                        <span style="font-weight: 700; min-width: 30px; text-align: center; font-size: 1.1rem;">${item.quantity}</span>
                        <button type="button" onclick="updateQuantity(${index}, 1)" class="quantity-btn">+</button>
                    </div>
                    <div style="font-weight: 700; color: var(--primary); font-size: 1.1rem;">Tsh ${item.subtotal.toFixed(2)}</div>
                </div>
            </div>
        `).join('');
        document.getElementById('checkoutBtn').disabled = false;
    }
    calculateTotal();
}

function calculateTotal() {
    const subtotal = cart.reduce((sum, item) => sum + item.subtotal, 0);
    const taxPercent = parseFloat(document.getElementById('taxPercent').value) || 0;
    const discountAmount = parseFloat(document.getElementById('discountAmount').value) || 0;
    const tax = subtotal * (taxPercent / 100);
    const total = subtotal + tax - discountAmount;
    
    document.getElementById('subtotal').textContent = 'Tsh ' + subtotal.toFixed(2);
    document.getElementById('total').textContent = 'Tsh ' + total.toFixed(2);
    
    document.getElementById('subtotalInput').value = subtotal;
    document.getElementById('taxInput').value = tax;
    document.getElementById('discountInput').value = discountAmount;
    document.getElementById('totalInput').value = total;
    document.getElementById('itemsInput').value = JSON.stringify(cart);
}

document.getElementById('customerSelect').addEventListener('change', function() {
    document.getElementById('customer_id').value = this.value;
});

document.getElementById('saleForm').addEventListener('submit', function(e) {
    if (cart.length === 0) {
        e.preventDefault();
        alert('Cart is empty');
        return false;
    }
});

// Search functionality
document.getElementById('searchProduct').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach(card => {
        const text = card.textContent.toLowerCase();
        card.style.display = text.includes(searchTerm) ? 'block' : 'none';
    });
});
</script>
<?= $this->endSection() ?>

