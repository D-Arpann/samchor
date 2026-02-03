<?php
/**
 * Product Detail Page
 */

require_once '../config/config.php';

$productId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if (!$productId) redirect(SITE_URL . 'products.php');

try {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT p.*, c.name as category_name FROM products p 
                          LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
    $stmt->execute([$productId]);
    $product = $stmt->fetch();
    if (!$product) redirect(SITE_URL . 'products.php');
} catch (Exception $e) {
    redirect(SITE_URL . 'products.php');
}

$pageTitle = $product['name'];
include INCLUDES_PATH . 'header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><?php echo escape($product['name']); ?></h1>
        <div class="breadcrumb">
            <a href="<?php echo SITE_URL; ?>">Home</a>
            <span>/</span>
            <a href="<?php echo SITE_URL; ?>products.php">Products</a>
            <span>/</span>
            <span><?php echo escape($product['name']); ?></span>
        </div>
    </div>
</div>

<section class="product-detail-section">
    <div class="container">
        <div class="product-detail-grid">
            <div class="product-detail-image">
                <?php if (!empty($product['image_url'])): ?>
                    <img src="<?php echo escape($product['image_url']); ?>" alt="<?php echo escape($product['name']); ?>">
                <?php else: ?>
                    <div class="no-image-placeholder">
                        <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><rect x="3" y="3" width="18" height="18" rx="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="product-detail-info">
                <span class="product-badge"><?php echo escape($product['category_name'] ?? 'Flowers'); ?></span>
                <h1 class="product-detail-title"><?php echo escape($product['name']); ?></h1>
                <p class="product-detail-price"><?php echo formatPrice($product['price']); ?></p>
                
                <div class="product-detail-desc">
                    <?php echo nl2br(escape($product['description'] ?? 'A beautiful flower arrangement handcrafted with the freshest blooms.')); ?>
                </div>
                
                <div class="product-features">
                    <div class="feature"><span class="check-icon">✓</span> Fresh flowers</div>
                    <div class="feature"><span class="check-icon">✓</span> Same-day delivery</div>
                    <div class="feature"><span class="check-icon">✓</span> Handcrafted daily</div>
                    <div class="feature"><span class="check-icon">✓</span> Gift wrapping included</div>
                </div>
                
                <div class="product-add-section">
                    <div class="quantity-control">
                        <button class="qty-btn" onclick="decrementQty()">−</button>
                        <span id="productQty">1</span>
                        <button class="qty-btn" onclick="incrementQty()">+</button>
                    </div>
                    <button class="btn btn-primary btn-add-cart" onclick="addToCartWithQty(<?php echo $product['id']; ?>)">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                        Add to Cart
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
let qty = 1;
function incrementQty() { qty++; document.getElementById('productQty').textContent = qty; }
function decrementQty() { if (qty > 1) { qty--; document.getElementById('productQty').textContent = qty; } }

function addToCartWithQty(productId) {
    fetch('api/cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'add', product_id: productId, quantity: qty })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showNotification('Added to cart!', 'success');
            const cartCount = document.querySelector('.cart-count');
            if (cartCount) cartCount.textContent = data.cart_count;
        } else {
            if (data.require_login) openAuthModal('login');
            else showNotification(data.message || 'Error', 'error');
        }
    })
    .catch(() => showNotification('An error occurred', 'error'));
}
</script>

<?php include INCLUDES_PATH . 'footer.php'; ?>