<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Categories</h3>
        <button onclick="document.getElementById('addCategoryModal').style.display='block'" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Category
        </button>
    </div>
    
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($categories)): ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: var(--gray-500);">No categories found</td>
                </tr>
            <?php else: ?>
                <?php foreach ($categories as $category): ?>
                <tr>
                    <td><?= $category['id'] ?></td>
                    <td><?= esc($category['name']) ?></td>
                    <td><?= esc($category['description'] ?? 'N/A') ?></td>
                    <td>
                        <span class="badge <?= $category['status'] == 'active' ? 'badge-success' : 'badge-danger' ?>">
                            <?= ucfirst($category['status']) ?>
                        </span>
                    </td>
                    <td>
                        <button onclick="editCategory(<?= htmlspecialchars(json_encode($category)) ?>)" class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">
                            <i class="fas fa-edit"></i>
                        </button>
                        <a href="<?= base_url('categories/delete/' . $category['id']) ?>" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;" onclick="return confirm('Are you sure?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Add Category Modal -->
<div id="addCategoryModal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5);">
    <div style="background: white; margin: 5% auto; padding: 2rem; border-radius: 8px; width: 90%; max-width: 500px;">
        <h3 style="margin-bottom: 1.5rem;">Add Category</h3>
        <form action="<?= base_url('categories/store') ?>" method="post">
            <div class="form-group">
                <label class="form-label">Name *</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                <button type="button" onclick="document.getElementById('addCategoryModal').style.display='none'" class="btn btn-outline">Cancel</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Category Modal -->
<div id="editCategoryModal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5);">
    <div style="background: white; margin: 5% auto; padding: 2rem; border-radius: 8px; width: 90%; max-width: 500px;">
        <h3 style="margin-bottom: 1.5rem;">Edit Category</h3>
        <form id="editCategoryForm" method="post">
            <div class="form-group">
                <label class="form-label">Name *</label>
                <input type="text" name="name" id="editCategoryName" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" id="editCategoryDescription" class="form-control" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" id="editCategoryStatus" class="form-select">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                <button type="button" onclick="document.getElementById('editCategoryModal').style.display='none'" class="btn btn-outline">Cancel</button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
function editCategory(category) {
    document.getElementById('editCategoryName').value = category.name;
    document.getElementById('editCategoryDescription').value = category.description || '';
    document.getElementById('editCategoryStatus').value = category.status;
    document.getElementById('editCategoryForm').action = '<?= base_url('categories/update/') ?>' + category.id;
    document.getElementById('editCategoryModal').style.display = 'block';
}
</script>
<?= $this->endSection() ?>

