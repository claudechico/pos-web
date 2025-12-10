<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
        <h3 class="card-title" style="color: white; margin: 0;">
            <i class="fas fa-shopping-bag"></i> Purchase Order - <?= esc($order['order_number']) ?>
        </h3>
        <a href="<?= base_url('purchase-orders') ?>" class="btn" style="background: white; color: var(--primary); border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; text-decoration: none; margin-top: 0.5rem; display: inline-block;">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
    
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    
    <div class="row" style="margin-bottom: 2rem;">
        <div class="col-6">
            <h4 style="margin-bottom: 1rem;">Order Information</h4>
            <p><strong>PO Number:</strong> <?= esc($order['order_number']) ?></p>
            <p><strong>Supplier:</strong> <?= esc($order['supplier_name'] ?? 'N/A') ?></p>
            <?php if ($order['supplier_name']): ?>
                <p><strong>Contact:</strong> <?= esc($order['contact_person'] ?? '') ?></p>
                <p><strong>Phone:</strong> <?= esc($order['phone'] ?? '') ?></p>
                <p><strong>Email:</strong> <?= esc($order['email'] ?? '') ?></p>
            <?php endif; ?>
            <p><strong>Status:</strong> 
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
            </p>
        </div>
        <div class="col-6">
            <h4 style="margin-bottom: 1rem;">Details</h4>
            <p><strong>Created By:</strong> <?= esc($order['created_by_name']) ?></p>
            <p><strong>Date:</strong> <?= date('F d, Y H:i', strtotime($order['created_at'])) ?></p>
            <?php if ($order['approved_by_name']): ?>
                <p><strong>Approved By:</strong> <?= esc($order['approved_by_name']) ?></p>
                <p><strong>Approved At:</strong> <?= date('F d, Y H:i', strtotime($order['approved_at'])) ?></p>
            <?php endif; ?>
            <?php if ($order['received_by_name']): ?>
                <p><strong>Received By:</strong> <?= esc($order['received_by_name']) ?></p>
            <?php endif; ?>
            <p><strong>Total:</strong> <span style="font-size: 1.25rem; font-weight: 700; color: var(--primary);"><?= currency($order['total']) ?></span></p>
        </div>
    </div>
    
    <?php if ($grn): ?>
    <div style="margin-bottom: 2rem; padding: 1rem; background: var(--gray-100); border-radius: 8px;">
        <h4 style="margin-bottom: 0.5rem;">Goods Received Note (GRN)</h4>
        <p><strong>GRN Number:</strong> <?= esc($grn['grn_number']) ?></p>
        <p><strong>Received Date:</strong> <?= date('F d, Y H:i', strtotime($grn['received_date'])) ?></p>
        <?php if ($grn['notes']): ?>
            <p><strong>Notes:</strong> <?= esc($grn['notes']) ?></p>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    
    <table class="table">
        <thead>
            <tr>
                <th>Product</th>
                <th>SKU</th>
                <th>Quantity</th>
                <th>Unit Price</th>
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
                <td><strong><?= currency($item['subtotal']) ?></strong></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white;">
                <td colspan="4" style="text-align: right; font-weight: 700; font-size: 1.25rem; padding: 1rem;">Total:</td>
                <td style="font-weight: 700; font-size: 1.25rem; padding: 1rem; color: white;"><?= currency($order['total']) ?></td>
            </tr>
        </tfoot>
    </table>
    
    <?php if ($order['status'] === 'draft' || $order['status'] === 'pending'): ?>
    <div style="margin-top: 2rem; text-align: center;">
        <?php 
        $userRole = session()->get('user_role');
        $permissionModel = new \App\Models\PermissionModel();
        $canApprove = ($userRole === 'admin') || $permissionModel->hasPermission($userRole, 'purchase-orders', 'approve');
        $canCancel = ($userRole === 'admin') || $permissionModel->hasPermission($userRole, 'purchase-orders', 'update');
        ?>
        <?php if ($canApprove): ?>
        <a href="<?= base_url('purchase-orders/approve/' . $order['id']) ?>" class="btn btn-success" style="padding: 1rem 2rem; font-size: 1.1rem; font-weight: 600; border-radius: 10px; text-decoration: none; display: inline-block; margin-right: 1rem;" onclick="return confirm('Approve this purchase order?')">
            <i class="fas fa-check"></i> Approve Order
        </a>
        <?php endif; ?>
        <?php if ($canCancel): ?>
        <a href="<?= base_url('purchase-orders/cancel/' . $order['id']) ?>" class="btn btn-danger" style="padding: 1rem 2rem; font-size: 1.1rem; font-weight: 600; border-radius: 10px; text-decoration: none; display: inline-block;" onclick="return confirm('Cancel this purchase order?')">
            <i class="fas fa-times"></i> Cancel Order
        </a>
        <?php endif; ?>
    </div>
    <?php elseif ($order['status'] === 'approved'): ?>
    <div style="margin-top: 2rem; text-align: center;">
        <?php 
        $userRole = session()->get('user_role');
        $permissionModel = new \App\Models\PermissionModel();
        $canReceive = ($userRole === 'admin') || $permissionModel->hasPermission($userRole, 'purchase-orders', 'receive');
        ?>
        <?php if ($canReceive): ?>
        <a href="<?= base_url('purchase-orders/receive/' . $order['id']) ?>" class="btn btn-info" style="padding: 1rem 2rem; font-size: 1.1rem; font-weight: 600; border-radius: 10px; text-decoration: none; display: inline-block;">
            <i class="fas fa-truck"></i> Receive Goods
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>
<?php $this->endSection() ?>

