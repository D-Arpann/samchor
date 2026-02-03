<?php
/**
 * Admin Products Management
 * Full CRUD operations
 */

require_once '../config/config.php';

$pageTitle = 'Products';
$action = $_GET['action'] ?? 'list';
$id = (int) ($_GET['id'] ?? 0);
$error = '';
$success = '';

try {
    $db = Database::getInstance()->getConnection();

    // Get categories for dropdown
    $stmt = $db->query("SELECT * FROM categories ORDER BY name");
    $categories = $stmt->fetchAll();

    // Handle form submissions
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? '');
        $category_id = (int) ($_POST['category_id'] ?? 0);
        $description = trim($_POST['description'] ?? '');
        $price = (float) ($_POST['price'] ?? 0);
        $image_url = trim($_POST['image_url'] ?? '');
        $featured = isset($_POST['featured']) ? 1 : 0;

        if (empty($name) || $price <= 0) {
            $error = 'Product name and valid price are required';
        } else {
            if ($action === 'add') {
                $stmt = $db->prepare("INSERT INTO products (name, category_id, description, price, image_url, featured) 
                                      VALUES (:name, :category_id, :description, :price, :image_url, :featured)");
                $stmt->execute([
                    'name' => $name,
                    'category_id' => $category_id ?: null,
                    'description' => $description,
                    'price' => $price,
                    'image_url' => $image_url,
                    'featured' => $featured
                ]);
                $success = 'Product created successfully!';
                $action = 'list';
            } elseif ($action === 'edit' && $id > 0) {
                $stmt = $db->prepare("UPDATE products SET name = :name, category_id = :category_id, description = :description, 
                                      price = :price, image_url = :image_url, featured = :featured WHERE id = :id");
                $stmt->execute([
                    'name' => $name,
                    'category_id' => $category_id ?: null,
                    'description' => $description,
                    'price' => $price,
                    'image_url' => $image_url,
                    'featured' => $featured,
                    'id' => $id
                ]);
                $success = 'Product updated successfully!';
                $action = 'list';
            }
        }
    }

    // Handle delete
    if ($action === 'delete' && $id > 0) {
        $stmt = $db->prepare("DELETE FROM products WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $success = 'Product deleted successfully!';
        $action = 'list';
    }

    // Get products list
    $stmt = $db->query("SELECT p.*, c.name as category_name FROM products p 
                        LEFT JOIN categories c ON p.category_id = c.id 
                        ORDER BY p.id DESC");
    $products = $stmt->fetchAll();

    // Get product for editing
    $product = null;
    if ($action === 'edit' && $id > 0) {
        $stmt = $db->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $product = $stmt->fetch();
        if (!$product) {
            $action = 'list';
        }
    }

} catch (Exception $e) {
    $error = 'Database error occurred';
    $products = [];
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
    <!-- Products List -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h2>All Products (
                <?php echo count($products); ?>)
            </h2>
            <a href="?action=add" class="btn btn-primary">+ Add Product</a>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Featured</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $prod): ?>
                        <tr>
                            <td>
                                <?php echo $prod['id']; ?>
                            </td>
                            <td>
                                <?php if ($prod['image_url']): ?>
                                    <img src="<?php echo escape($prod['image_url']); ?>" class="admin-table-image" alt="">
                                <?php else: ?>
                                    <div class="admin-table-image" style="display:flex;align-items:center;justify-content:center;">🌷
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><strong>
                                    <?php echo escape($prod['name']); ?>
                                </strong></td>
                            <td>
                                <?php echo escape($prod['category_name'] ?? '-'); ?>
                            </td>
                            <td>
                                <?php echo formatPrice($prod['price']); ?>
                            </td>
                            <td>
                                <?php echo $prod['featured'] ? '⭐' : '-'; ?>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="?action=edit&id=<?php echo $prod['id']; ?>" class="table-btn edit">Edit</a>
                                    <a href="?action=delete&id=<?php echo $prod['id']; ?>" class="table-btn delete"
                                        onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px;">No products found. <a href="?action=add">Add
                                one now</a></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
    <!-- Add/Edit Product Form -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h2>
                <?php echo $action === 'add' ? 'Add New Product' : 'Edit Product'; ?>
            </h2>
            <a href="products.php" class="btn btn-outline">← Back to List</a>
        </div>

        <div style="padding: 25px;">
            <form method="POST" class="admin-form">
                <div class="form-group">
                    <label for="name">Product Name *</label>
                    <input type="text" id="name" name="name" class="form-control"
                        value="<?php echo escape($product['name'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="category_id">Category</label>
                    <select id="category_id" name="category_id" class="form-control">
                        <option value="">-- Select Category --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo (($product['category_id'] ?? '') == $cat['id']) ? 'selected' : ''; ?>>
                                <?php echo escape($cat['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="price">Price (Rs.) *</label>
                    <input type="number" id="price" name="price" class="form-control" step="0.01" min="0"
                        value="<?php echo escape($product['price'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" class="form-control"
                        rows="4"><?php echo escape($product['description'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="image_url">Image URL</label>
                    <input type="url" id="image_url" name="image_url" class="form-control"
                        placeholder="https://example.com/image.jpg"
                        value="<?php echo escape($product['image_url'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label class="form-check">
                        <input type="checkbox" name="featured" value="1" <?php echo !empty($product['featured']) ? 'checked' : ''; ?>>
                        <span>Featured Product (show on homepage)</span>
                    </label>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <?php echo $action === 'add' ? 'Create Product' : 'Update Product'; ?>
                    </button>
                    <a href="products.php" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php include 'includes/admin_footer.php'; ?>