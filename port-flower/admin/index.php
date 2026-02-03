<?php
/**
 * Admin Dashboard
 */

require_once '../config/config.php';

$pageTitle = 'Dashboard';

// Get statistics
try {
    $db = Database::getInstance()->getConnection();
    
    // Total orders
    $stmt = $db->query("SELECT COUNT(*) as count FROM orders");
    $totalOrders = $stmt->fetch()['count'];
    
    // Total products
    $stmt = $db->query("SELECT COUNT(*) as count FROM products");
    $totalProducts = $stmt->fetch()['count'];
    
    // Total categories
    $stmt = $db->query("SELECT COUNT(*) as count FROM categories");
    $totalCategories = $stmt->fetch()['count'];
    
    // Total revenue
    $stmt = $db->query("SELECT SUM(total_amount) as total FROM orders WHERE status != 'cancelled'");
    $result = $stmt->fetch();
    $totalRevenue = $result['total'] ?? 0;
    
    // Recent orders
    $stmt = $db->query("SELECT o.*, u.name as customer_name FROM orders o 
                        LEFT JOIN users u ON o.user_id = u.id 
                        ORDER BY o.created_at DESC LIMIT 5");
    $recentOrders = $stmt->fetchAll();
    
} catch (Exception $e) {
    $totalOrders = $totalProducts = $totalCategories = $totalRevenue = 0;
    $recentOrders = [];
}

include 'includes/admin_header.php';
?>

<!-- Dashboard Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Orders</h3>
        <div class="stat-value"><?php echo number_format($totalOrders); ?></div>
    </div>
    
    <div class="stat-card">
        <h3>Total Products</h3>
        <div class="stat-value"><?php echo number_format($totalProducts); ?></div>
    </div>
    
    <div class="stat-card">
        <h3>Categories</h3>
        <div class="stat-value"><?php echo number_format($totalCategories); ?></div>
    </div>
    
    <div class="stat-card accent">
        <h3>Total Revenue</h3>
        <div class="stat-value"><?php echo formatPrice($totalRevenue); ?></div>
    </div>
</div>

<!-- Recent Orders -->
<div class="admin-card">
    <div class="admin-card-header">
        <h2>Recent Orders</h2>
        <a href="orders.php" class="btn btn-outline">View All</a>
    </div>
    
    <table class="admin-table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($recentOrders)): ?>
                <?php foreach ($recentOrders as $order): ?>
                <tr>
                    <td>#<?php echo $order['id']; ?></td>
                    <td><?php echo escape($order['customer_name'] ?? 'Guest'); ?></td>
                    <td><?php echo formatPrice($order['total_amount']); ?></td>
                    <td><span class="status-badge <?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                    <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center; padding: 40px;">No orders yet</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/admin_footer.php'; ?>
