<?php $this->extend('layout') ?>

<?php $this->section('content') ?>
<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1.5rem -1.5rem; padding: 1.5rem;">
        <h3 class="card-title" style="color: white; margin: 0;">
            <i class="fas fa-key"></i> Permission Management
        </h3>
    </div>
    
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>
    
    <div style="margin-bottom: 2rem; padding: 1rem; background: var(--gray-100); border-radius: 8px;">
        <p><strong>Note:</strong> Admin role has all permissions by default and cannot be modified. Use this interface to manage permissions for Manager and Cashier roles.</p>
    </div>
    
    <?php foreach ($roles as $role): ?>
        <?php if ($role === 'admin') continue; // Skip admin as it has all permissions ?>
        
        <div style="margin-bottom: 3rem;">
            <h3 style="margin-bottom: 1rem; color: var(--primary);">
                <?php
                $roleColors = [
                    'manager' => 'badge-warning',
                    'cashier' => 'badge-info'
                ];
                $roleClass = $roleColors[$role] ?? 'badge-secondary';
                ?>
                <span class="badge <?= $roleClass ?>" style="font-size: 1rem; padding: 0.5rem 1rem;"><?= ucfirst($role) ?></span>
                Permissions
            </h3>
            
            <form method="post" action="<?= base_url('permissions/bulk-update') ?>" id="form_<?= $role ?>">
                <input type="hidden" name="role" value="<?= $role ?>">
                
                <table class="table" style="font-size: 0.9rem;">
                    <thead>
                        <tr>
                            <th style="width: 200px;">Module</th>
                            <?php foreach ($permissionTypes as $permType): ?>
                                <th style="text-align: center; width: 100px;"><?= ucfirst($permType) ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($modules as $moduleKey => $moduleName): ?>
                        <tr>
                            <td><strong><?= $moduleName ?></strong></td>
                            <?php foreach ($permissionTypes as $permType): ?>
                                <td style="text-align: center;">
                                    <?php
                                    $hasPermission = isset($allPermissions[$role][$moduleKey]) && 
                                                   in_array($permType, $allPermissions[$role][$moduleKey]);
                                    $checkboxId = "perm_{$role}_{$moduleKey}_{$permType}";
                                    $checkboxName = "perm_{$role}_{$moduleKey}_{$permType}";
                                    ?>
                                    <label style="cursor: pointer; display: inline-block;">
                                        <input type="checkbox" 
                                               id="<?= $checkboxId ?>"
                                               name="<?= $checkboxName ?>"
                                               value="1"
                                               <?= $hasPermission ? 'checked' : '' ?>
                                               onchange="togglePermission('<?= $role ?>', '<?= $moduleKey ?>', '<?= $permType ?>', this)"
                                               style="width: 20px; height: 20px; cursor: pointer;">
                                    </label>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <div style="margin-top: 1.5rem; text-align: right;">
                    <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem; font-size: 1rem; font-weight: 600;">
                        <i class="fas fa-save"></i> Save <?= ucfirst($role) ?> Permissions
                    </button>
                </div>
            </form>
        </div>
    <?php endforeach; ?>
</div>

<script>
function togglePermission(role, module, permission, checkbox) {
    const enabled = checkbox.checked;
    
    // Optional: AJAX call to update immediately without form submit
    fetch('<?= base_url('permissions/toggle') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({
            role: role,
            module: module,
            permission: permission,
            enabled: enabled ? '1' : '0'
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'error') {
            // Revert checkbox if error
            checkbox.checked = !enabled;
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        checkbox.checked = !enabled;
    });
}
</script>
<?php $this->endSection() ?>

