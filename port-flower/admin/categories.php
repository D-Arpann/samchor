<?php
/**
 * Admin Categories Management
 * Full CRUD operations
 */

require_once '../config/config.php';

$pageTitle = 'Categories';
$action = $_GET['action'] ?? 'list';
$id = (int) ($_GET['id'] ?? 0);
$error = '';
$success = '';

try {
    $db = Database::getInstance()->getConnection();

    // Handle form submissions
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $image_url = trim($_POST['image_url'] ?? '');

        if (empty($name)) {
            $error = 'Category name is required';
        } else {
            if ($action === 'add') {
                $stmt = $db->prepare("INSERT INTO categories (name, description, image_url) VALUES (:name, :description, :image_url)");
                $stmt->execute(['name' => $name, 'description' => $description, 'image_url' => $image_url]);
                $success = 'Category created successfully!';
                $action = 'list';
            } elseif ($action === 'edit' && $id > 0) {
                $stmt = $db->prepare("UPDATE categories SET name = :name, description = :description, image_url = :image_url WHERE id = :id");
                $stmt->execute(['name' => $name, 'description' => $description, 'image_url' => $image_url, 'id' => $id]);
                $success = 'Category updated successfully!';
                $action = 'list';
            }
        }
    }

    // Handle delete
    if ($action === 'delete' && $id > 0) {
        $stmt = $db->prepare("DELETE FROM categories WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $success = 'Category deleted successfully!';
        $action = 'list';
    }

    // Get categories list
    $stmt = $db->query("SELECT c.*, COUNT(p.id) as product_count FROM categories c 
                        LEFT JOIN products p ON c.id = p.category_id 
                        GROUP BY c.id ORDER BY c.name");
    $categories = $stmt->fetchAll();

    // Get category for editing
    $category = null;
    if ($action === 'edit' && $id > 0) {
        $stmt = $db->prepare("SELECT * FROM categories WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $category = $stmt->fetch();
        if (!$category) {
            $action = 'list';
        }
    }

} catch (Exception $e) {
    $error = 'Database error occurred';
    $categories = [];
}

include 'includes/admin_header.php';
?>

<?php if ($success): ?>
    <div class="alert alert-success">
        <?php echo escape($success); ?>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error">
        <?php echo escape($error); ?>
    </div>
<?php endif; ?>

<?php if ($action === 'list'): ?>
    <!-- Categories List -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h2>All Categories</h2>
            <a href="?action=add" class="btn btn-primary">+ Add Category</a>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Products</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td>
                                <?php echo $cat['id']; ?>
                            </td>
                            <td>
                                <?php if ($cat['image_url']): ?>
                                    <img src="<?php echo escape($cat['image_url']); ?>" class="admin-table-image" alt="">
                                <?php else: ?>
                                    <div class="admin-table-image" style="display:flex;align-items:center;justify-content:center;">📁
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><strong>
                                    <?php echo escape($cat['name']); ?>
                                </strong></td>
                            <td>
                                <?php echo escape(truncate($cat['description'], 50)); ?>
                            </td>
                            <td>
                                <?php echo $cat['product_count']; ?>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="?action=edit&id=<?php echo $cat['id']; ?>" class="table-btn edit">Edit</a>
                                    <a href="?action=delete&id=<?php echo $cat['id']; ?>" class="table-btn delete"
                                        onclick="return confirm('Are you sure you want to delete this category?')">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px;">No categories found. <a
                                href="?action=add">Add one now</a></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
    <!-- Add/Edit Category Form -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h2>
                <?php echo $action === 'add' ? 'Add New Category' : 'Edit Category'; ?>
            </h2>
            <a href="categories.php" class="btn btn-outline">← Back to List</a>
        </div>

        <div style="padding: 25px;">
            <form method="POST" class="admin-form">
                <div class="form-group">
                    <label for="name">Category Name *</label>
                    <input type="text" id="name" name="name" class="form-control"
                        value="<?php echo escape($category['name'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" class="form-control"
                        rows="4"><?php echo escape($category['description'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="image_url">Image URL</label>
                    <input type="url" id="image_url" name="image_url" class="form-control"
                        placeholder="https://example.com/image.jpg"
                        value="<?php echo escape($category['image_url'] ?? ''); ?>">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <?php echo $action === 'add' ? 'Create Category' : 'Update Category'; ?>
                    </button>
                    <a href="categories.php" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php include 'includes/admin_footer.php'; ?>