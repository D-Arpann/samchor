<?php
/**
 * Shopping Cart Page
 * View and manage cart items
 */

require_once '../config/config.php';

$pageTitle = 'Shopping Cart';

// Redirect if not logged in
if (!isLoggedIn()) {
    setFlash('error', 'Please login to view your cart');
    redirect(SITE_URL);
}

// Get cart items with product details
$cartItems = [];
$subtotal = 0;

if (!empty($_SESSION['cart'])) {
    try {
        $db = Database::getInstance()->getConnection();
        $productIds = array_keys($_SESSION['cart']);
        $placeholders = str_repeat('?,', count($productIds) - 1) . '?';
        
        $stmt = $db->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
        $stmt->execute($productIds);
        $products = $stmt->fetchAll();
        
        foreach ($products as $product) {
            $cartItem = $_SESSION['cart'][$product['id']];
            $quantity = (int) $cartItem['quantity'];
            $itemTotal = $product['price'] * $quantity;
            $subtotal += $itemTotal;
            
            $cartItems[] = [
                'product' => $product,
                'quantity' => $quantity,
                'total' => $itemTotal
            ];
        }
    } catch (Exception $e) {
        // Database error
    }
}

$shipping = $subtotal >= 2000 ? 0 : 150;
$total = $subtotal + $shipping;

include INCLUDES_PATH . 'header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1>Shopping Cart</h1>
        <p>Review your items before checkout</p>
        <div class="breadcrumb">
            <a href="<?php echo SITE_URL; ?>">Home</a>
            <span>/</span>
            <span>Cart</span>
        </div>
    </div>
</div>

<section class="cart-page">
    <div class="container">
        <?php if (!empty($cartItems)): ?>
            <div class="cart-layout">
                <div class="cart-items">
                    <div class="cart-header">
                        <h2>Your Items (<?php echo count($cartItems); ?>)</h2>
                    </div>
                    
                    <?php foreach ($cartItems as $item): ?>
                        <div class="cart-item" data-product-id="<?php echo $item['product']['id']; ?>">
                            <div class="cart-item-image">
                                <?php if (!empty($item['product']['image_url'])): ?>
                                    <img src="<?php echo escape($item['product']['image_url']); ?>"
                                        alt="<?php echo escape($item['product']['name']); ?>">
                                <?php endif; ?>
                            </div>
                            <div class="cart-item-info">
                                <h3><?php echo escape($item['product']['name']); ?></h3>
                                <p><?php echo formatPrice($item['product']['price']); ?> each</p>
                            </div>
                            <div class="quantity-control">
                                <button class="qty-btn" onclick="updateCartQuantity(<?php echo $item['product']['id']; ?>, <?php echo $item['quantity'] - 1; ?>)">−</button>
                                <span><?php echo $item['quantity']; ?></span>
                                <button class="qty-btn" onclick="updateCartQuantity(<?php echo $item['product']['id']; ?>, <?php echo $item['quantity'] + 1; ?>)">+</button>
                            </div>
                            <div class="cart-item-price"><?php echo formatPrice($item['total']); ?></div>
                            <button class="cart-item-remove" onclick="removeFromCart(<?php echo $item['product']['id']; ?>)" title="Remove item">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="cart-summary">
                    <h3>Order Summary</h3>
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span><?php echo formatPrice($subtotal); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span><?php echo $shipping > 0 ? formatPrice($shipping) : 'Free'; ?></span>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span><?php echo formatPrice($total); ?></span>
                    </div>
                    
                    <a href="checkout.php" class="btn btn-primary">Proceed to Checkout</a>
                    <a href="products.php" class="btn btn-secondary" style="margin-top:10px;">Continue Shopping</a>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-cart">
                <div class="empty-cart-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                </div>
                <h3>Your cart is empty</h3>
                <p>Looks like you haven't added any flowers to your cart yet</p>
                <a href="products.php" class="btn btn-primary">Browse Products</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include INCLUDES_PATH . 'footer.php'; ?>