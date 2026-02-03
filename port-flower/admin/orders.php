<?php
/**
 * Admin Orders Management
 * View orders and update status
 */

require_once '../config/config.php';

$pageTitle = 'Orders';
$error = '';
$success = '';

try {
    $db = Database::getInstance()->getConnection();

    // Handle status update
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
        $orderId = (int) $_POST['order_id'];
        $status = $_POST['status'];

        $validStatuses = ['pending', 'processing', 'completed', 'cancelled'];
        if (in_array($status, $validStatuses)) {
            $stmt = $db->prepare("UPDATE orders SET status = :status WHERE id = :id");
            $stmt->execute(['status' => $status, 'id' => $orderId]);
            $success = 'Order status updated successfully!';
        }
    }

    // Get orders with customer info
    $stmt = $db->query("SELECT o.*, u.name as customer_name, u.email as customer_email, u.phone as customer_phone 
                        FROM orders o 
                        LEFT JOIN users u ON o.user_id = u.id 
                        ORDER BY o.created_at DESC");
    $orders = $stmt->fetchAll();

    // Get order items for each order
    foreach ($orders as &$order) {
        $stmt = $db->prepare("SELECT oi.*, p.name as product_name, p.image_url 
                              FROM order_items oi 
                              LEFT JOIN products p ON oi.product_id = p.id 
                              WHERE oi.order_id = :order_id");
        $stmt->execute(['order_id' => $order['id']]);
        $order['items'] = $stmt->fetchAll();
        $order['delivery_info'] = json_decode($order['delivery_info'], true);
    }

} catch (Exception $e) {
    $error = 'Database error occurred';
    $orders = [];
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

<div class="admin-card">
    <div class="admin-card-header">
        <h2>All Orders (
            <?php echo count($orders); ?>)
        </h2>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Items</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($orders)): ?>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#
                            <?php echo $order['id']; ?>
                        </td>
                        <td>
                            <strong>
                                <?php echo escape($order['customer_name'] ?? 'Guest'); ?>
                            </strong><br>
                            <small>
                                <?php echo escape($order['customer_email'] ?? ''); ?>
                            </small>
                        </td>
                        <td>
                            <?php echo count($order['items']); ?> item(s)
                            <details style="margin-top: 5px;">
                                <summary style="cursor: pointer; font-size: 12px; color: var(--accent-purple);">View items
                                </summary>
                                <ul style="font-size: 12px; margin-top: 5px; padding-left: 15px;">
                                    <?php foreach ($order['items'] as $item): ?>
                                        <li>
                                            <?php echo escape($item['product_name'] ?? 'Product'); ?> ×
                                            <?php echo $item['quantity']; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </details>
                        </td>
                        <td><strong>
                                <?php echo formatPrice($order['total_amount']); ?>
                            </strong></td>
                        <td>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <select name="status" onchange="this.form.submit()" class="form-control"
                                    style="padding: 5px 10px; font-size: 12px; width: auto;">
                                    <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>
                                        >Pending</option>
                                    <option value="processing" <?php echo $order['status'] === 'processing' ? 'selected' : ''; ?>
                                        >Processing</option>
                                    <option value="completed" <?php echo $order['status'] === 'completed' ? 'selected' : ''; ?>
                                        >Completed</option>
                                    <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>
                                        >Cancelled</option>
                                </select>
                            </form>
                        </td>
                        <td>
                            <?php echo date('M d, Y', strtotime($order['created_at'])); ?><br>
                            <small>
                                <?php echo date('h:i A', strtotime($order['created_at'])); ?>
                            </small>
                        </td>
                        <td>
                            <details>
                                <summary class="table-btn edit" style="cursor: pointer;">View Details</summary>
                                <div
                                    style="padding: 15px; background: var(--secondary-cream); margin-top: 10px; border-radius: var(--btn-radius); font-size: 13px;">
                                    <?php if ($order['delivery_info']): ?>
                                        <p><strong>Delivery To:</strong></p>
                                        <p>
                                            <?php echo escape($order['delivery_info']['recipient_name'] ?? ''); ?>
                                        </p>
                                        <p>
                                            <?php echo escape($order['delivery_info']['phone'] ?? ''); ?>
                                        </p>
                                        <p>
                                            <?php echo escape($order['delivery_info']['address'] ?? ''); ?>
                                        </p>
                                        <?php if (!empty($order['delivery_info']['notes'])): ?>
                                            <p><strong>Notes:</strong>
                                                <?php echo escape($order['delivery_info']['notes']); ?>
                                            </p>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <p>No delivery info</p>
                                    <?php endif; ?>
                                </div>
                            </details>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align: center; padding: 40px;">No orders yet</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/admin_footer.php'; ?>