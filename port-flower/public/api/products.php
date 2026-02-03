<?php
/**
 * Products API
 * Search and filter products via AJAX
 */

require_once '../../config/config.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? 'search';

switch ($action) {
    case 'search':
        searchProducts();
        break;
    case 'featured':
        getFeaturedProducts();
        break;
    case 'get':
        getProduct();
        break;
    default:
        jsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
}

/**
 * Search products
 */
function searchProducts()
{
    $query = trim($_GET['q'] ?? '');
    $category = (int) ($_GET['category'] ?? 0);
    $limit = min((int) ($_GET['limit'] ?? 12), 50);

    try {
        $db = Database::getInstance()->getConnection();

        $where = [];
        $params = [];

        if (!empty($query)) {
            $where[] = "(p.name LIKE :query OR p.description LIKE :query)";
            $params['query'] = "%$query%";
        }

        if ($category > 0) {
            $where[] = "p.category_id = :category";
            $params['category'] = $category;
        }

        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        $sql = "SELECT p.id, p.name, p.price, p.image_url, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                $whereClause 
                ORDER BY p.id DESC 
                LIMIT :limit";

        $stmt = $db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        $products = $stmt->fetchAll();

        jsonResponse(['success' => true, 'products' => $products]);

    } catch (Exception $e) {
        jsonResponse(['success' => false, 'message' => 'Search failed'], 500);
    }
}

/**
 * Get featured products
 */
function getFeaturedProducts()
{
    $limit = min((int) ($_GET['limit'] ?? 8), 20);

    try {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT p.id, p.name, p.price, p.image_url, c.name as category_name 
                              FROM products p 
                              LEFT JOIN categories c ON p.category_id = c.id 
                              WHERE p.featured = 1 
                              ORDER BY p.id DESC 
                              LIMIT :limit");
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        $products = $stmt->fetchAll();

        jsonResponse(['success' => true, 'products' => $products]);

    } catch (Exception $e) {
        jsonResponse(['success' => false, 'message' => 'Failed to get products'], 500);
    }
}

/**
 * Get single product
 */
function getProduct()
{
    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        jsonResponse(['success' => false, 'message' => 'Invalid product ID']);
    }

    try {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT p.*, c.name as category_name 
                              FROM products p 
                              LEFT JOIN categories c ON p.category_id = c.id 
                              WHERE p.id = :id");
        $stmt->execute(['id' => $id]);
        $product = $stmt->fetch();

        if (!$product) {
            jsonResponse(['success' => false, 'message' => 'Product not found'], 404);
        }

        jsonResponse(['success' => true, 'product' => $product]);

    } catch (Exception $e) {
        jsonResponse(['success' => false, 'message' => 'Failed to get product'], 500);
    }
}
