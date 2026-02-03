<?php
/**
 * Checkout Page
 * Complete order with delivery information
 */

require_once '../config/config.php';

$pageTitle = 'Checkout';

// Redirect if not logged in
if (!isLoggedIn()) {
    setFlash('error', 'Please login to checkout');
    redirect(SITE_URL);
}

// Redirect if cart is empty
if (empty($_SESSION['cart'])) {
    redirect(SITE_URL . 'cart.php');
}

// Get cart items
$cartItems = [];
$subtotal = 0;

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
    redirect(SITE_URL . 'cart.php');
}

$shipping = $subtotal >= 2000 ? 0 : 150;
$total = $subtotal + $shipping;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        setFlash('error', 'Invalid security token');
        redirect(SITE_URL . 'checkout.php');
    }

    $recipientName = trim($_POST['recipient_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (empty($recipientName) || empty($phone) || empty($address)) {
        setFlash('error', 'Please fill in all required fields');
    } else {
        try {
            $db->beginTransaction();

            // Prepare delivery info as JSON
            $deliveryInfo = json_encode([
                'recipient_name' => $recipientName,
                'phone' => $phone,
                'address' => $address,
                'notes' => trim($_POST['notes'] ?? '')
            ]);

            // Create order
            $stmt = $db->prepare("INSERT INTO orders (user_id, total_amount, status, delivery_info) 
                                  VALUES (?, ?, 'pending', ?)");
            $stmt->execute([
                $_SESSION['user_id'],
                $total,
                $deliveryInfo
            ]);
            $orderId = $db->lastInsertId();

            // Add order items
            $stmt = $db->prepare("INSERT INTO order_items (order_id, product_id, quantity, price_snapshot) VALUES (?, ?, ?, ?)");
            foreach ($cartItems as $item) {
                $stmt->execute([
                    $orderId,
                    $item['product']['id'],
                    $item['quantity'],
                    $item['product']['price']
                ]);
            }

            $db->commit();

            // Clear cart
            unset($_SESSION['cart']);

            setFlash('success', 'Order placed successfully! Order #' . $orderId);
            redirect(SITE_URL . 'orders.php');

        } catch (Exception $e) {
            $db->rollBack();
            setFlash('error', 'Failed to place order. Please try again.');
        }
    }
}

include INCLUDES_PATH . 'header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1>Checkout</h1>
        <p>Complete your order</p>
        <div class="breadcrumb">
            <a href="<?php echo SITE_URL; ?>">Home</a>
            <span>/</span>
            <a href="<?php echo SITE_URL; ?>cart.php">Cart</a>
            <span>/</span>
            <span>Checkout</span>
        </div>
    </div>
</div>

<section class="checkout-page">
    <div class="container">
        <?php if (hasFlash('error')): ?>
            <div class="alert alert-error"><?php echo escape(getFlash('error')); ?></div>
        <?php endif; ?>

        <div class="checkout-layout">
            <form class="checkout-form" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">

                <h2>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="var(--accent-purple)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        style="display:inline;vertical-align:middle;margin-right:10px;">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    Delivery Information
                </h2>

                <div class="form-group">
                    <label for="recipient_name">Recipient Name *</label>
                    <input type="text" id="recipient_name" name="recipient_name" class="form-control"
                        placeholder="Who will receive the flowers?" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" class="form-control" placeholder="Contact number"
                            required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email (optional)</label>
                        <input type="email" id="email" name="email" class="form-control"
                            placeholder="For order updates">
                    </div>
                </div>

                <div class="form-group">
                    <label for="address">Delivery Address *</label>
                    <textarea id="address" name="address" class="form-control" rows="3"
                        placeholder="Full delivery address including city, street, and building number"
                        required></textarea>
                </div>

                <div class="form-group">
                    <label for="notes">Special Instructions (optional)</label>
                    <textarea id="notes" name="notes" class="form-control" rows="2"
                        placeholder="Any special delivery instructions or message to include"></textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                    Place Order - <?php echo formatPrice($total); ?>
                </button>
            </form>

            <div class="cart-summary">
                <h3>Order Summary</h3>

                <?php foreach ($cartItems as $item): ?>
                    <div
                        style="display: flex; gap: 15px; padding: 15px 0; border-bottom: 1px solid var(--secondary-cream);">
                        <div
                            style="width: 60px; height: 60px; background: var(--secondary-cream); border-radius: 8px; overflow: hidden;">
                            <?php if (!empty($item['product']['image_url'])): ?>
                                <img src="<?php echo escape($item['product']['image_url']); ?>"
                                    style="width: 100%; height: 100%; object-fit: cover;">
                            <?php endif; ?>
                        </div>
                        <div style="flex: 1;">
                            <h4 style="font-size: 15px; font-weight: 400; margin-bottom: 5px;">
                                <?php echo escape($item['product']['name']); ?></h4>
                            <span style="font-size: 13px; color: var(--text-muted);">Qty:
                                <?php echo $item['quantity']; ?></span>
                        </div>
                        <div style="font-weight: 600; color: var(--accent-purple);">
                            <?php echo formatPrice($item['total']); ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="summary-row" style="margin-top: 20px;">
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

                <div style="margin-top: 20px; padding: 15px; background: var(--secondary-cream); border-radius: 8px;">
                    <div style="display: flex; align-items: center; gap: 10px; font-size: 14px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="var(--accent-purple)" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        </svg>
                        <span>Secure checkout with 100% money-back guarantee</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . 'footer.php'; ?>