<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
        <h3 class="card-title" style="color: white; margin: 0;">
            <i class="fas fa-history"></i> Audit Trail
        </h3>
    </div>
    
    <form method="get" style="margin-bottom: 2rem; display: flex; gap: 1rem; align-items: end; flex-wrap: wrap;">
        <div class="form-group" style="flex: 1; min-width: 150px;">
            <label class="form-label">Module</label>
            <select name="module" class="form-control">
                <option value="">All Modules</option>
                <option value="products" <?= $module === 'products' ? 'selected' : '' ?>>Products</option>
                <option value="sales" <?= $module === 'sales' ? 'selected' : '' ?>>Sales</option>
                <option value="customers" <?= $module === 'customers' ? 'selected' : '' ?>>Customers</option>
                <option value="returns" <?= $module === 'returns' ? 'selected' : '' ?>>Returns</option>
                <option value="expenses" <?= $module === 'expenses' ? 'selected' : '' ?>>Expenses</option>
                <option value="settings" <?= $module === 'settings' ? 'selected' : '' ?>>Settings</option>
            </select>
        </div>
        <div class="form-group" style="flex: 1; min-width: 150px;">
            <label class="form-label">Limit</label>
            <select name="limit" class="form-control">
                <option value="50" <?= ($limit ?? 100) == 50 ? 'selected' : '' ?>>50</option>
                <option value="100" <?= ($limit ?? 100) == 100 ? 'selected' : '' ?>>100</option>
                <option value="200" <?= ($limit ?? 100) == 200 ? 'selected' : '' ?>>200</option>
                <option value="500" <?= ($limit ?? 100) == 500 ? 'selected' : '' ?>>500</option>
            </select>
        </div>
        <div>
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="<?= base_url('audit-trail') ?>" class="btn btn-secondary" style="text-decoration: none; display: inline-block; padding: 0.625rem 1rem;">Reset</a>
        </div>
    </form>
    
    <table class="table">
        <thead>
            <tr>
                <th>Date & Time</th>
                <th>User</th>
                <th>Action</th>
                <th>Module</th>
                <th>Record ID</th>
                <th>Details</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($logs)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--gray-500);">No audit logs found</td>
                </tr>
            <?php else: ?>
                <?php foreach ($logs as $log): ?>
                <tr>
                    <td><?= date('M d, Y H:i:s', strtotime($log['created_at'])) ?></td>
                    <td><?= esc($log['user_name'] ?? 'System') ?></td>
                    <td><span class="badge badge-primary"><?= esc($log['action']) ?></span></td>
                    <td><span class="badge badge-secondary"><?= esc($log['module']) ?></span></td>
                    <td><?= $log['record_id'] ? '#' . $log['record_id'] : '-' ?></td>
                    <td>
                        <?php if ($log['old_value'] || $log['new_value']): ?>
                            <button onclick="showDetails(<?= $log['id'] ?>)" class="btn btn-sm" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">
                                <i class="fas fa-eye"></i> View
                            </button>
                            <div id="details_<?= $log['id'] ?>" style="display: none; margin-top: 0.5rem; padding: 0.5rem; background: var(--gray-100); border-radius: 4px; font-size: 0.75rem;">
                                <?php if ($log['old_value']): ?>
                                    <div><strong>Old:</strong> <pre style="margin: 0.25rem 0; font-size: 0.7rem;"><?= esc($log['old_value']) ?></pre></div>
                                <?php endif; ?>
                                <?php if ($log['new_value']): ?>
                                    <div><strong>New:</strong> <pre style="margin: 0.25rem 0; font-size: 0.7rem;"><?= esc($log['new_value']) ?></pre></div>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function showDetails(id) {
    const details = document.getElementById('details_' + id);
    if (details.style.display === 'none') {
        details.style.display = 'block';
    } else {
        details.style.display = 'none';
    }
}
</script>
<?php $this->endSection() ?>

