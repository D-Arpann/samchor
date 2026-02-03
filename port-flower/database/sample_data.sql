-- =====================================================
-- FLOWER SHOP SAMPLE DATA
-- =====================================================

USE flower_shop;

-- =====================================================
-- ADMIN USER
-- Password: admin123
-- =====================================================
INSERT INTO users (name, email, phone, password, role) VALUES
('Admin User', 'admin@flowershop.com', '9800000000', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- =====================================================
-- SAMPLE USER
-- Password: user123
-- =====================================================
INSERT INTO users (name, email, phone, password, role) VALUES
('John Doe', 'user@example.com', '9811111111', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

-- =====================================================
-- CATEGORIES
-- =====================================================
INSERT INTO categories (name, description, image_url) VALUES
('Bouquets', 'Hand-tied flower bouquets perfect for any occasion', ''),
('Arrangements', 'Professionally designed floral arrangements in vases', ''),
('Wedding', 'Special wedding flowers including bridal bouquets and centerpieces', ''),
('Sympathy', 'Thoughtful sympathy and funeral flower arrangements', ''),
('Gifts', 'Flower gift sets with chocolates, teddy bears, and more', '');

-- =====================================================
-- PRODUCTS
-- =====================================================
INSERT INTO products (category_id, name, description, price, image_url, featured) VALUES
-- Bouquets
(1, 'Rose Romance', 'A stunning bouquet of 12 fresh red roses, wrapped in elegant paper.', 2500.00, '', 1),
(1, 'Spring Delight', 'Colorful mix of seasonal spring flowers in vibrant hues.', 1800.00, '', 1),
(1, 'Pink Elegance', 'Beautiful arrangement of pink roses and carnations.', 2200.00, '', 1),
(1, 'Sunflower Sunshine', 'Bright sunflowers paired with greenery for a cheerful touch.', 1500.00, '', 1),

-- Arrangements
(2, 'Garden Paradise', 'A lush arrangement of mixed garden flowers in a ceramic vase.', 3500.00, '', 1),
(2, 'Orchid Excellence', 'Elegant orchids arranged in a modern glass container.', 4500.00, '', 1),
(2, 'Tropical Dreams', 'Exotic tropical flowers creating a statement piece.', 3800.00, '', 0),
(2, 'Classic White', 'Pure white flowers including roses, lilies, and baby breath.', 2800.00, '', 1),

-- Wedding
(3, 'Bridal Bliss Bouquet', 'Perfect bridal bouquet with white roses and delicate greenery.', 5500.00, '', 1),
(3, 'Bridesmaid Bouquet', 'Complementary bouquet for bridesmaids in soft pastel tones.', 2500.00, '', 0),
(3, 'Ceremony Centerpiece', 'Grand floral centerpiece for wedding ceremonies.', 8000.00, '', 0),

-- Sympathy
(4, 'Peaceful Tribute', 'Respectful arrangement to express condolences.', 3200.00, '', 0),
(4, 'Eternal Memory', 'White lilies and roses in a serene arrangement.', 3500.00, '', 0),

-- Gifts
(5, 'Love Package', 'Red roses with premium chocolates and a teddy bear.', 4200.00, '', 1),
(5, 'Birthday Surprise', 'Colorful flowers with a birthday balloon and cake.', 3800.00, '', 0),
(5, 'Thank You Bundle', 'Mixed flowers with a thank you card and sweets.', 2500.00, '', 0);

-- =====================================================
-- SAMPLE ORDER
-- =====================================================
INSERT INTO orders (user_id, total_amount, status, delivery_info) VALUES
(2, 4300.00, 'completed', '{"full_name": "John Doe", "phone": "9811111111", "address": "123 Main Street", "city": "Kathmandu", "notes": "Please deliver before 5 PM"}');

INSERT INTO order_items (order_id, product_id, quantity, price_snapshot) VALUES
(1, 1, 1, 2500.00),
(1, 4, 1, 1500.00);
