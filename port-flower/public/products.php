<?php
/**
 * Products Listing Page
 * Browse all products with search and category filtering
 */

require_once '../config/config.php';

$pageTitle = 'Products';

// Get categories
try {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->query("SELECT c.*, COUNT(p.id) as product_count FROM categories c 
                        LEFT JOIN products p ON c.id = p.category_id 
                        GROUP BY c.id ORDER BY c.name");
    $categories = $stmt->fetchAll();
} catch (Exception $e) {
    $categories = [];
}

// Build query based on filters
$where = [];
$params = [];

// Category filter
$selectedCategory = isset($_GET['category']) ? (int) $_GET['category'] : null;
if ($selectedCategory) {
    $where[] = "p.category_id = :category";
    $params['category'] = $selectedCategory;
}

// Search filter
$searchQuery = isset($_GET['search']) ? trim($_GET['search']) : '';
if ($searchQuery) {
    $where[] = "(p.name LIKE :search OR p.description LIKE :search)";
    $params['search'] = "%$searchQuery%";
}

// Price filter
$minPrice = isset($_GET['min_price']) ? (float) $_GET['min_price'] : null;
$maxPrice = isset($_GET['max_price']) ? (float) $_GET['max_price'] : null;
if ($minPrice !== null && $minPrice > 0) {
    $where[] = "p.price >= :min_price";
    $params['min_price'] = $minPrice;
}
if ($maxPrice !== null && $maxPrice > 0) {
    $where[] = "p.price <= :max_price";
    $params['max_price'] = $maxPrice;
}

// Sort
$sortOptions = [
    'newest' => 'p.id DESC',
    'price_low' => 'p.price ASC',
    'price_high' => 'p.price DESC',
    'name' => 'p.name ASC'
];
$sort = isset($_GET['sort']) && isset($sortOptions[$_GET['sort']]) ? $_GET['sort'] : 'newest';
$orderBy = $sortOptions[$sort];

// Build final query
$whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

try {
    $sql = "SELECT p.*, c.name as category_name FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            $whereClause ORDER BY $orderBy";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();
} catch (Exception $e) {
    $products = [];
}

include INCLUDES_PATH . 'header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1>Our Products</h1>
        <p>Discover our beautiful collection of flowers and arrangements</p>
        <div class="breadcrumb">
            <a href="<?php echo SITE_URL; ?>">Home</a>
            <span>/</span>
            <span>Products</span>
        </div>
    </div>
</div>

<!-- Products Page -->
<section class="products-page">
    <div class="container">
        <div class="products-layout">
            <!-- Sidebar -->
            <aside class="products-sidebar">
                <form action="" method="GET">
                    <!-- Search -->
                    <div class="sidebar-section">
                        <h4>Search</h4>
                        <div class="search-box">
                            <input type="text" name="search" placeholder="Search flowers..."
                                value="<?php echo escape($searchQuery); ?>">
                        </div>
                    </div>

                    <!-- Categories -->
                    <div class="sidebar-section">
                        <h4>Categories</h4>
                        <ul class="category-list">
                            <li>
                                <a href="?<?php echo http_build_query(array_merge($_GET, ['category' => ''])); ?>"
                                    class="<?php echo !$selectedCategory ? 'active' : ''; ?>">
                                    All Categories
                                    <span class="category-count">
                                        <?php echo count($products); ?>
                                    </span>
                                </a>
                            </li>
                            <?php foreach ($categories as $cat): ?>
                                <li>
                                    <a href="?<?php echo http_build_query(array_merge($_GET, ['category' => $cat['id']])); ?>"
                                        class="<?php echo $selectedCategory == $cat['id'] ? 'active' : ''; ?>">
                                        <?php echo escape($cat['name']); ?>
                                        <span class="category-count">
                                            <?php echo $cat['product_count']; ?>
                                        </span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- Price Range -->
                    <div class="sidebar-section">
                        <h4>Price Range</h4>
                        <div class="price-range">
                            <input type="number" name="min_price" placeholder="Min"
                                value="<?php echo $minPrice ?: ''; ?>">
                            <span>-</span>
                            <input type="number" name="max_price" placeholder="Max"
                                value="<?php echo $maxPrice ?: ''; ?>">
                        </div>
                        <button type="submit" class="btn btn-outline" style="width: 100%; margin-top: 15px;">Apply
                            Filters</button>
                    </div>
                </form>
            </aside>

            <!-- Products Grid -->
            <div class="products-main">
                <div class="products-toolbar">
                    <span class="results-count">
                        <?php echo count($products); ?> products found
                    </span>
                    <select class="sort-select"
                        onchange="window.location='?<?php echo http_build_query(array_merge($_GET, ['sort' => ''])); ?>'.replace('sort=', 'sort=' + this.value)">
                        <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                        <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price: Low to
                            High</option>
                        <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price: High to
                            Low</option>
                        <option value="name" <?php echo $sort === 'name' ? 'selected' : ''; ?>>Name: A-Z</option>
                    </select>
                </div>

                <?php if (!empty($products)): ?>
                    <div class="products-listing">
                        <?php foreach ($products as $product): ?>
                            <div class="product-card"
                                onclick="window.location.href='product.php?id=<?php echo $product['id']; ?>'">
                                <div class="product-top-info">
                                    <span class="product-category">
                                        <?php echo escape($product['category_name'] ?? 'Flowers'); ?>
                                    </span>
                                    <h3 class="product-name">
                                        <?php echo escape($product['name']); ?>
                                    </h3>
                                </div>
                                <div class="product-image">
                                    <?php if (!empty($product['image_url'] ?? '')): ?>
                                        <img src="<?php echo escape($product['image_url']); ?>"
                                            alt="<?php echo escape($product['name']); ?>">
                                    <?php endif; ?>
                                    <?php if (!empty($product['featured'] ?? false)): ?>
                                        <span class="product-dot"></span>
                                    <?php endif; ?>
                                </div>
                                <div class="product-bottom-info">
                                    <p class="product-price">
                                        <?php echo formatPrice($product['price']); ?>
                                    </p>
                                    <button class="btn-cart-icon"
                                        onclick="event.stopPropagation(); addToCart(<?php echo $product['id']; ?>)">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <circle cx="9" cy="21" r="1"></circle>
                                            <circle cx="20" cy="21" r="1"></circle>
                                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-cart">
                        <div class="empty-cart-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
                            </svg>
                        </div>
                        <h3>No Products Found</h3>
                        <p>Try adjusting your search or filters</p>
                        <a href="products.php" class="btn btn-primary">Clear Filters</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . 'footer.php'; ?>