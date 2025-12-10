<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
        <h3 class="card-title" style="color: white; margin: 0;">
            <i class="fas fa-shopping-bag"></i> Purchase Orders
        </h3>
        <?php 
        $permissionModel = new \App\Models\PermissionModel();
        $userRole = session()->get('user_role');
        $canCreate = ($userRole === 'admin') || $permissionModel->hasPermission($userRole, 'purchase-orders', 'create');
        ?>
        <?php if ($canCreate): ?>
        <a href="<?= base_url('purchase-orders/create') ?>" class="btn" style="background: white; color: var(--primary); border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; text-decoration: none; margin-top: 0.5rem; display: inline-block;">
            <i class="fas fa-plus"></i> Create PO
        </a>
        <?php endif; ?>
    </div>
    
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    
    <form method="get" style="margin-bottom: 2rem; display: flex; gap: 1rem; align-items: end;">
        <div class="form-group" style="flex: 1; min-width: 200px;">
            <label class="form-label">Filter by Status</label>
            <select name="status" class="form-control" onchange="this.form.submit()">
                <option value="">All Status</option>
                <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draft</option>
                <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="approved" <?= $status === 'approved' ? 'selected' : '' ?>>Approved</option>
                <option value="received" <?= $status === 'received' ? 'selected' : '' ?>>Received</option>
                <option value="cancelled" <?= $status === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
            </select>
        </div>
    </form>
    
    <table class="table">
        <thead>
            <tr>
                <th>PO Number</th>
                <th>Supplier</th>
                <th>Total</th>
                <th>Status</th>
                <th>Created By</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($orders)): ?>
                <tr>
                    <td colspan="7" style="text-align: center; color: var(--gray-500);">No purchase orders found</td>
                </tr>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td><strong><?= esc($order['order_number']) ?></strong></td>
                    <td><?= esc($order['supplier_name'] ?? 'N/A') ?></td>
                    <td><?= currency($order['total']) ?></td>
                    <td>
                        <?php
                        $statusColors = [
                            'draft' => 'badge-secondary',
                            'pending' => 'badge-warning',
                            'approved' => 'badge-info',
                            'received' => 'badge-success',
                            'cancelled' => 'badge-danger'
                        ];
                        $statusClass = $statusColors[$order['status']] ?? 'badge-secondary';
                        ?>
                        <span class="badge <?= $statusClass ?>"><?= ucfirst($order['status']) ?></span>
                    </td>
                    <td><?= esc($order['created_by_name']) ?></td>
                    <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="<?= base_url('purchase-orders/view/' . $order['id']) ?>" class="btn btn-primary" style="padding: 0.25rem 0.75rem; font-size: 0.875rem; text-decoration: none;">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <?php if ($order['status'] === 'draft' || $order['status'] === 'pending'): ?>
                                <?php 
                                $canApprove = ($userRole === 'admin') || $permissionModel->hasPermission($userRole, 'purchase-orders', 'approve');
                                ?>
                                <?php if ($canApprove): ?>
                                <a href="<?= base_url('purchase-orders/approve/' . $order['id']) ?>" class="btn btn-success" style="padding: 0.25rem 0.75rem; font-size: 0.875rem; text-decoration: none;" onclick="return confirm('Approve this purchase order?')">
                                    <i class="fas fa-check"></i> Approve
                                </a>
                                <?php endif; ?>
                            <?php elseif ($order['status'] === 'approved'): ?>
                                <?php 
                                $canReceive = ($userRole === 'admin') || $permissionModel->hasPermission($userRole, 'purchase-orders', 'receive');
                                ?>
                                <?php if ($canReceive): ?>
                                <a href="<?= base_url('purchase-orders/receive/' . $order['id']) ?>" class="btn btn-info" style="padding: 0.25rem 0.75rem; font-size: 0.875rem; text-decoration: none;">
                                    <i class="fas fa-truck"></i> Receive
                                </a>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $this->endSection() ?>

