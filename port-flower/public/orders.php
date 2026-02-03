<?php
/**
 * Orders Page
 * View user's order history
 */

require_once '../config/config.php';

$pageTitle = 'My Orders';

// Redirect if not logged in
if (!isLoggedIn()) {
    setFlash('error', 'Please login to view your orders');
    redirect(SITE_URL);
}

// Get user's orders
try {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT o.*, 
                          (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count
                          FROM orders o 
                          WHERE o.user_id = ? 
                          ORDER BY o.created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $orders = $stmt->fetchAll();
} catch (Exception $e) {
    $orders = [];
}

include INCLUDES_PATH . 'header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1>My Orders</h1>
        <p>View your order history</p>
        <div class="breadcrumb">
            <a href="<?php echo SITE_URL; ?>">Home</a>
            <span>/</span>
            <span>Orders</span>
        </div>
    </div>
</div>

<section class="orders-page">
    <div class="container">
        <?php if (hasFlash('success')): ?>
            <div class="alert alert-success"><?php echo escape(getFlash('success')); ?></div>
        <?php endif; ?>

        <?php if (!empty($orders)): ?>
            <div class="orders-list">
                <?php foreach ($orders as $order): ?>
                    <?php
                    // Get order items
                    $stmt = $db->prepare("SELECT oi.*, p.name, p.image_url 
                                          FROM order_items oi 
                                          JOIN products p ON oi.product_id = p.id 
                                          WHERE oi.order_id = ?");
                    $stmt->execute([$order['id']]);
                    $orderItems = $stmt->fetchAll();
                    ?>

                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <span class="order-id">Order #<?php echo $order['id']; ?></span>
                                <span class="order-date">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" style="display:inline;vertical-align:middle;margin-right:5px;">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                    <?php echo date('F j, Y', strtotime($order['created_at'])); ?>
                                </span>
                            </div>
                            <span class="order-status <?php echo strtolower($order['status']); ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </div>

                        <div class="order-items">
                            <?php foreach ($orderItems as $item): ?>
                                <div class="order-item">
                                    <div class="order-item-image">
                                        <?php if (!empty($item['image_url'])): ?>
                                            <img src="<?php echo escape($item['image_url']); ?>"
                                                alt="<?php echo escape($item['name']); ?>">
                                        <?php endif; ?>
                                    </div>
                                    <div class="order-item-info">
                                        <h4><?php echo escape($item['name']); ?></h4>
                                        <p>Quantity: <?php echo $item['quantity']; ?></p>
                                    </div>
                                    <div class="order-item-price">
                                        <?php echo formatPrice($item['price_snapshot'] * $item['quantity']); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="order-total">
                            <span>Total</span>
                            <span><?php echo formatPrice($order['total_amount']); ?></span>
                        </div>

                        <?php 
                        $deliveryInfo = json_decode($order['delivery_info'] ?? '{}', true);
                        if (!empty($deliveryInfo['recipient_name'])): 
                        ?>
                            <div
                                style="padding: 15px 30px; font-size: 14px; color: var(--text-muted); background: var(--secondary-light);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    style="display:inline;vertical-align:middle;margin-right:8px;">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                                Delivery to: <?php echo escape($deliveryInfo['recipient_name']); ?> -
                                <?php echo escape($deliveryInfo['address'] ?? ''); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-cart">
                <div class="empty-cart-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <polyline points="10 9 9 9 8 9"></polyline>
                    </svg>
                </div>
                <h3>No Orders Yet</h3>
                <p>Start shopping to see your orders here</p>
                <a href="products.php" class="btn btn-primary">Browse Products</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include INCLUDES_PATH . 'footer.php'; ?>