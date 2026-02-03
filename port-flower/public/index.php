<?php
/**
 * Homepage
 * Hero, What We Offer, Products, Delivery Map, Contact sections
 */

require_once '../config/config.php';

$pageTitle = 'Home';

// Get featured products from database
try {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT p.*, c.name as category_name FROM products p 
                          LEFT JOIN categories c ON p.category_id = c.id 
                          WHERE p.featured = 1 
                          ORDER BY p.id DESC LIMIT 8");
    $stmt->execute();
    $featuredProducts = $stmt->fetchAll();
} catch (Exception $e) {
    $featuredProducts = [];
}

include INCLUDES_PATH . 'header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Flowers to any point in Kathmandu for your loved ones.</h1>
            <p class="hero-description">
                Flowers are our love, our inspiration and our care for you! We will be happy to share all genuine
                emotions,
                flexible delivery conditions and modern author's flower arrangements.
            </p>
            <div class="hero-buttons">
                <a href="products.php" class="btn btn-primary">Choose Bouquet</a>
            </div>
        </div>
        <div class="hero-image">
            <div class="hero-circle"></div>
            <div class="hero-image-placeholder">
                <!-- Lavender bouquet image placeholder -->
            </div>
        </div>
    </div>
    <div class="hero-location">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
            <circle cx="12" cy="10" r="3"></circle>
        </svg>
        Our address: Naxal, Kathmandu
    </div>
</section>

<!-- What We Offer Section -->
<section class="offers-section">
    <div class="container">
        <div class="offers-header">
            <h2 class="offers-title">What do we offer?</h2>

            <div class="offers-features">
                <div class="offer-feature">
                    <div class="offer-feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="1" y="3" width="15" height="13" rx="2" ry="2"></rect>
                            <path d="M16 8h4a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2h-4"></path>
                            <circle cx="5.5" cy="18.5" r="2.5"></circle>
                            <circle cx="18.5" cy="18.5" r="2.5"></circle>
                        </svg>
                    </div>
                    <h4>Timely Delivery</h4>
                    <p>We deliver bouquets at a convenient time for customers and on the agreed day.</p>
                </div>

                <div class="offer-feature">
                    <div class="offer-feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                    </div>
                    <h4>Presence in Every City</h4>
                    <p>We deliver bouquets to all major locations within Kathmandu Valley.</p>
                </div>

                <div class="offer-feature">
                    <div class="offer-feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        </svg>
                    </div>
                    <h4>Flowers for Every Taste</h4>
                    <p>We make bouquets not only of roses, but also of peonies, lavender, and seasonal flowers.</p>
                </div>
            </div>
        </div>

        <div class="offers-grid">
            <div class="offer-card">
                <div class="offer-card-image">
                    <!-- Flower image placeholder -->
                </div>
                <div class="offer-card-content">
                    <h3>Flower delivery throughout Kathmandu!</h3>
                    <p>Today not everyone has the opportunity to congratulate their mom, daughter, sister, with their
                        favorite custom arrangement, we know this is not easy. We collect bouquets at key points
                        throughout
                        Kathmandu to help share your love.</p>
                    <a href="products.php" class="offer-card-link">
                        See how we work
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="offer-card">
                <div class="offer-card-image">
                    <!-- Flower image placeholder -->
                </div>
                <div class="offer-card-content">
                    <h3>Flowers that won't wilt for a week?</h3>
                    <p>We buy only the freshest flowers and deliver same-day for maximum freshness.</p>
                    <a href="products.php" class="offer-card-link">
                        Learn more
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="offer-profile">
                <div class="offer-profile-avatar">
                    <!-- Avatar placeholder -->
                </div>
                <h4>Samriddhi Chand</h4>
                <span>Professional Florist</span>
                <p>Elena has been creating floral compositions since 2018. She most often works with wedding
                    arrangements and custom orders.</p>
            </div>
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="products-section" id="products">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Choose your perfect bouquet</h2>
            <p class="section-subtitle">Browse our collection of handcrafted flower arrangements</p>
        </div>

        <div class="products-grid">
            <?php if (!empty($featuredProducts)): ?>
                <?php foreach ($featuredProducts as $product): ?>
                    <div class="product-card" onclick="window.location.href='product.php?id=<?php echo $product['id']; ?>'">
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
                        </div>
                        <div class="product-bottom-info">
                            <p class="product-price">
                                <?php echo formatPrice($product['price']); ?>
                            </p>
                            <button class="btn-cart-icon"
                                onclick="event.stopPropagation(); addToCart(<?php echo $product['id']; ?>)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="9" cy="21" r="1"></circle>
                                    <circle cx="20" cy="21" r="1"></circle>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Placeholder products when database is empty -->
                <?php
                $placeholderNames = ['Spring Roses', 'Pink Peonies', 'Lavender Dreams', 'Wedding Bliss'];
                $placeholderPrices = [2500, 3200, 1800, 4500];
                for ($i = 0; $i < 4; $i++):
                    ?>
                    <div class="product-card" onclick="window.location.href='products.php'">
                        <div class="product-top-info">
                            <span class="product-category">Bouquets</span>
                            <h3 class="product-name"><?php echo $placeholderNames[$i]; ?></h3>
                        </div>
                        <div class="product-image">
                            <!-- Image placeholder -->
                        </div>
                        <div class="product-bottom-info">
                            <p class="product-price"><?php echo formatPrice($placeholderPrices[$i]); ?></p>
                            <button class="btn-cart-icon" onclick="event.stopPropagation(); addToCart(<?php echo $i + 1; ?>)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="9" cy="21" r="1"></circle>
                                    <circle cx="20" cy="21" r="1"></circle>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                <?php endfor; ?>
            <?php endif; ?>
        </div>

        <div class="text-center">
            <a href="products.php" class="btn btn-secondary">View All Products</a>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . 'footer.php'; ?>