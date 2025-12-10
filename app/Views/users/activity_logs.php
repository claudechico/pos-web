<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
        <h3 class="card-title" style="color: white; margin: 0;">
            <i class="fas fa-history"></i> Activity Logs - <?= esc($user['name']) ?>
        </h3>
        <a href="<?= base_url('users') ?>" class="btn" style="background: white; color: var(--primary); border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; text-decoration: none; margin-top: 0.5rem; display: inline-block;">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
    
    <div style="margin-bottom: 1.5rem; padding: 1rem; background: var(--gray-100); border-radius: 8px;">
        <p><strong>User:</strong> <?= esc($user['name']) ?> (<?= esc($user['email']) ?>)</p>
        <p><strong>Role:</strong> <span class="badge badge-primary"><?= ucfirst($user['role']) ?></span></p>
        <p><strong>Total Activities:</strong> <?= count($logs) ?></p>
    </div>
    
    <table class="table">
        <thead>
            <tr>
                <th>Date & Time</th>
                <th>Action</th>
                <th>Module</th>
                <th>Record ID</th>
                <th>Details</th>
                <th>IP Address</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($logs)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--gray-500);">No activity logs found for this user</td>
                </tr>
            <?php else: ?>
                <?php foreach ($logs as $log): ?>
                <tr>
                    <td><?= date('M d, Y H:i:s', strtotime($log['created_at'])) ?></td>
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
                                    <div><strong>Old:</strong> <pre style="margin: 0.25rem 0; font-size: 0.7rem; white-space: pre-wrap;"><?= esc($log['old_value']) ?></pre></div>
                                <?php endif; ?>
                                <?php if ($log['new_value']): ?>
                                    <div><strong>New:</strong> <pre style="margin: 0.25rem 0; font-size: 0.7rem; white-space: pre-wrap;"><?= esc($log['new_value']) ?></pre></div>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td style="font-size: 0.75rem; color: var(--gray-500);"><?= esc($log['ip_address'] ?? '-') ?></td>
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

