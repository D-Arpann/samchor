<?php
/**
 * Cart API
 * Handles add, update, remove cart operations via AJAX
 */

// Buffer output to prevent any stray output before JSON
ob_start();

require_once '../../config/config.php';

// Clear any buffered output and set JSON header
ob_end_clean();
header('Content-Type: application/json');

// Only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

// Check if logged in
if (!isLoggedIn()) {
    jsonResponse(['success' => false, 'message' => 'Please login first', 'require_login' => true], 401);
}

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

// Initialize cart if needed
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

switch ($action) {
    case 'add':
        addToCart($input);
        break;
    case 'update':
        updateCart($input);
        break;
    case 'set':
        setCartQuantity($input);
        break;
    case 'remove':
        removeFromCart($input);
        break;
    case 'get':
        getCart();
        break;
    default:
        jsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
}

/**
 * Add product to cart
 */
function addToCart($data)
{
    $productId = (int) ($data['product_id'] ?? 0);
    $quantity = (int) ($data['quantity'] ?? 1);

    if ($productId <= 0 || $quantity <= 0) {
        jsonResponse(['success' => false, 'message' => 'Invalid product or quantity']);
    }

    try {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT p.*, c.name as category_name FROM products p 
                              LEFT JOIN categories c ON p.category_id = c.id 
                              WHERE p.id = :id");
        $stmt->execute(['id' => $productId]);
        $product = $stmt->fetch();

        if (!$product) {
            jsonResponse(['success' => false, 'message' => 'Product not found']);
        }

        // Add or update cart
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$productId] = [
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image_url'],
                'category' => $product['category_name'],
                'quantity' => $quantity
            ];
        }

        jsonResponse([
            'success' => true,
            'message' => 'Added to cart',
            'cart_count' => getCartCount(),
            'cart_total' => getCartTotal()
        ]);

    } catch (Exception $e) {
        jsonResponse(['success' => false, 'message' => 'Failed to add to cart'], 500);
    }
}

/**
 * Update cart quantity (relative change)
 */
function updateCart($data)
{
    $productId = (int) ($data['product_id'] ?? 0);
    $change = (int) ($data['change'] ?? 0);

    if (!isset($_SESSION['cart'][$productId])) {
        jsonResponse(['success' => false, 'message' => 'Product not in cart']);
    }

    $_SESSION['cart'][$productId]['quantity'] += $change;

    // Remove if quantity is 0 or less
    if ($_SESSION['cart'][$productId]['quantity'] <= 0) {
        unset($_SESSION['cart'][$productId]);
    }

    jsonResponse([
        'success' => true,
        'message' => 'Cart updated',
        'cart_count' => getCartCount(),
        'cart_total' => getCartTotal()
    ]);
}

/**
 * Set cart quantity (absolute value)
 */
function setCartQuantity($data)
{
    $productId = (int) ($data['product_id'] ?? 0);
    $quantity = (int) ($data['quantity'] ?? 0);

    if (!isset($_SESSION['cart'][$productId])) {
        jsonResponse(['success' => false, 'message' => 'Product not in cart']);
    }

    if ($quantity <= 0) {
        unset($_SESSION['cart'][$productId]);
        $itemTotal = 0;
    } else {
        $_SESSION['cart'][$productId]['quantity'] = $quantity;
        $itemTotal = $_SESSION['cart'][$productId]['price'] * $quantity;
    }

    jsonResponse([
        'success' => true,
        'message' => 'Cart updated',
        'cart_count' => getCartCount(),
        'cart_total' => getCartTotal(),
        'item_total' => $itemTotal
    ]);
}

/**
 * Remove product from cart
 */
function removeFromCart($data)
{
    $productId = (int) ($data['product_id'] ?? 0);

    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
    }

    jsonResponse([
        'success' => true,
        'message' => 'Item removed',
        'cart_count' => getCartCount(),
        'cart_total' => getCartTotal()
    ]);
}

/**
 * Get cart contents
 */
function getCart()
{
    jsonResponse([
        'success' => true,
        'cart' => $_SESSION['cart'],
        'cart_count' => getCartCount(),
        'cart_total' => getCartTotal()
    ]);
}
