<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Customers</h3>
        <button onclick="document.getElementById('addCustomerModal').style.display='block'" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Customer
        </button>
    </div>
    
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($customers)): ?>
                <tr>
                    <td colspan="7" style="text-align: center; color: var(--gray-500);">No customers found</td>
                </tr>
            <?php else: ?>
                <?php foreach ($customers as $customer): ?>
                <tr>
                    <td><?= $customer['id'] ?></td>
                    <td><?= esc($customer['name']) ?></td>
                    <td><?= esc($customer['email'] ?? 'N/A') ?></td>
                    <td><?= esc($customer['phone'] ?? 'N/A') ?></td>
                    <td><?= esc($customer['address'] ?? 'N/A') ?></td>
                    <td>
                        <span class="badge <?= $customer['status'] == 'active' ? 'badge-success' : 'badge-danger' ?>">
                            <?= ucfirst($customer['status']) ?>
                        </span>
                    </td>
                    <td>
                        <button onclick="editCustomer(<?= htmlspecialchars(json_encode($customer)) ?>)" class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">
                            <i class="fas fa-edit"></i>
                        </button>
                        <a href="<?= base_url('customers/delete/' . $customer['id']) ?>" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;" onclick="return confirm('Are you sure?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Add Customer Modal -->
<div id="addCustomerModal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5);">
    <div style="background: white; margin: 5% auto; padding: 2rem; border-radius: 8px; width: 90%; max-width: 500px;">
        <h3 style="margin-bottom: 1.5rem;">Add Customer</h3>
        <form action="<?= base_url('customers/store') ?>" method="post">
            <div class="form-group">
                <label class="form-label">Name *</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                <button type="button" onclick="document.getElementById('addCustomerModal').style.display='none'" class="btn btn-outline">Cancel</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Customer Modal -->
<div id="editCustomerModal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5);">
    <div style="background: white; margin: 5% auto; padding: 2rem; border-radius: 8px; width: 90%; max-width: 500px;">
        <h3 style="margin-bottom: 1.5rem;">Edit Customer</h3>
        <form id="editCustomerForm" method="post">
            <div class="form-group">
                <label class="form-label">Name *</label>
                <input type="text" name="name" id="editCustomerName" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" id="editCustomerEmail" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" id="editCustomerPhone" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Address</label>
                <textarea name="address" id="editCustomerAddress" class="form-control" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" id="editCustomerStatus" class="form-select">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                <button type="button" onclick="document.getElementById('editCustomerModal').style.display='none'" class="btn btn-outline">Cancel</button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
function editCustomer(customer) {
    document.getElementById('editCustomerName').value = customer.name;
    document.getElementById('editCustomerEmail').value = customer.email || '';
    document.getElementById('editCustomerPhone').value = customer.phone || '';
    document.getElementById('editCustomerAddress').value = customer.address || '';
    document.getElementById('editCustomerStatus').value = customer.status;
    document.getElementById('editCustomerForm').action = '<?= base_url('customers/update/') ?>' + customer.id;
    document.getElementById('editCustomerModal').style.display = 'block';
}
</script>
<?= $this->endSection() ?>

