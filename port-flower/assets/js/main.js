/**
 * Main JavaScript
 * Handles navigation, cart, and UI interactions
 */

// Mobile menu toggle
function toggleMobileMenu() {
    const navMenu = document.getElementById('navMenu');
    navMenu.classList.toggle('active');
}

// Navbar scroll effect
window.addEventListener('scroll', function () {
    const navbar = document.getElementById('navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// Add to cart function
async function addToCart(productId, quantity = 1) {
    // Check if user is logged in (cart-icon only shows when logged in)
    const isLoggedIn = document.querySelector('.cart-icon') !== null;

    if (!isLoggedIn) {
        openAuthModal('login');
        return;
    }

    try {
        const response = await fetch('/port-flower/public/api/cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'add',
                product_id: productId,
                quantity: quantity
            })
        });

        const data = await response.json();

        if (data.success) {
            updateCartBadge(data.cart_count);
            showNotification('Added to cart!', 'success');
        } else {
            showNotification(data.message || 'Failed to add to cart', 'error');
        }
    } catch (error) {
        console.error('Error adding to cart:', error);
        showNotification('An error occurred', 'error');
    }
}

// Update cart badge
function updateCartBadge(count) {
    const badge = document.getElementById('cartBadge');
    if (badge) {
        badge.textContent = count > 0 ? count : '';
        badge.style.display = count > 0 ? 'flex' : 'none';
    }
}

// Update cart quantity via AJAX
async function updateCartQuantity(productId, newQuantity) {
    // If new quantity is 0 or less, remove item
    if (newQuantity <= 0) {
        removeFromCart(productId);
        return;
    }

    try {
        const response = await fetch('/port-flower/public/api/cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'set',
                product_id: productId,
                quantity: newQuantity
            })
        });

        const data = await response.json();

        if (data.success) {
            // Update UI without reload
            updateCartUI(productId, newQuantity, data.cart_count, data.cart_total, data.item_total);
        } else {
            showNotification(data.message || 'Failed to update cart', 'error');
        }
    } catch (error) {
        console.error('Error updating cart:', error);
        showNotification('An error occurred', 'error');
    }
}

// Update cart UI without page reload
function updateCartUI(productId, quantity, cartCount, cartTotal, itemTotal) {
    const cartItem = document.querySelector(`.cart-item[data-product-id="${productId}"]`);
    if (cartItem) {
        // Update quantity display
        const qtySpan = cartItem.querySelector('.quantity-control span');
        if (qtySpan) qtySpan.textContent = quantity;
        
        // Update item total
        const priceDiv = cartItem.querySelector('.cart-item-price');
        if (priceDiv && itemTotal) priceDiv.textContent = 'Rs. ' + itemTotal.toFixed(2);
        
        // Update quantity buttons
        const minusBtn = cartItem.querySelector('.qty-btn:first-child');
        const plusBtn = cartItem.querySelector('.qty-btn:last-child');
        if (minusBtn) minusBtn.setAttribute('onclick', `updateCartQuantity(${productId}, ${quantity - 1})`);
        if (plusBtn) plusBtn.setAttribute('onclick', `updateCartQuantity(${productId}, ${quantity + 1})`);
    }
    
    // Update cart badge
    updateCartBadge(cartCount);
    
    // Update summary totals
    updateCartSummary(cartTotal);
}

// Update cart summary section
function updateCartSummary(cartTotal) {
    const shipping = cartTotal >= 2000 ? 0 : 150;
    const total = cartTotal + shipping;
    
    const summaryRows = document.querySelectorAll('.summary-row');
    summaryRows.forEach(row => {
        const label = row.querySelector('span:first-child');
        const value = row.querySelector('span:last-child');
        if (label && value) {
            if (label.textContent === 'Subtotal') {
                value.textContent = 'Rs. ' + cartTotal.toFixed(2);
            } else if (label.textContent === 'Shipping') {
                value.textContent = shipping > 0 ? 'Rs. ' + shipping.toFixed(2) : 'Free';
            } else if (label.textContent === 'Total') {
                value.textContent = 'Rs. ' + total.toFixed(2);
            }
        }
    });
}

// Remove from cart via AJAX
async function removeFromCart(productId) {
    try {
        const response = await fetch('/port-flower/public/api/cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'remove',
                product_id: productId
            })
        });

        const data = await response.json();

        if (data.success) {
            // Remove item from DOM
            const cartItem = document.querySelector(`.cart-item[data-product-id="${productId}"]`);
            if (cartItem) {
                cartItem.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => {
                    cartItem.remove();
                    // Update cart count in header
                    updateCartBadge(data.cart_count);
                    // Update summary
                    updateCartSummary(data.cart_total);
                    // Update items count
                    const cartHeader = document.querySelector('.cart-header h2');
                    if (cartHeader) {
                        const remaining = document.querySelectorAll('.cart-item').length;
                        cartHeader.textContent = `Your Items (${remaining})`;
                    }
                    // If cart is empty, reload to show empty state
                    if (data.cart_count === 0) {
                        window.location.reload();
                    }
                }, 300);
            }
            showNotification('Item removed', 'success');
        } else {
            showNotification(data.message || 'Failed to remove item', 'error');
        }
    } catch (error) {
        console.error('Error removing from cart:', error);
        showNotification('An error occurred', 'error');
    }
}

// Show notification
function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existing = document.querySelector('.notification');
    if (existing) {
        existing.remove();
    }

    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        padding: 15px 25px;
        background: ${type === 'success' ? '#28a745' : type === 'error' ? '#dc3545' : '#17a2b8'};
        color: white;
        border-radius: 8px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        z-index: 3000;
        animation: slideIn 0.3s ease;
    `;
    notification.textContent = message;

    document.body.appendChild(notification);

    // Auto remove after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Add animation styles
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(style);

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Product search with debounce
let searchTimeout;
function handleProductSearch(input) {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        const searchForm = input.closest('form');
        if (searchForm) {
            searchForm.submit();
        }
    }, 500);
}

// Form validation helper
function validateForm(form) {
    const inputs = form.querySelectorAll('[required]');
    let isValid = true;

    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.style.borderColor = '#dc3545';
            isValid = false;
        } else {
            input.style.borderColor = '';
        }
    });

    return isValid;
}

// Initialize page
document.addEventListener('DOMContentLoaded', function () {
    // Close mobile menu when clicking outside
    document.addEventListener('click', function (e) {
        const navMenu = document.getElementById('navMenu');
        const menuToggle = document.getElementById('menuToggle');

        if (navMenu && navMenu.classList.contains('active')) {
            if (!navMenu.contains(e.target) && !menuToggle.contains(e.target)) {
                navMenu.classList.remove('active');
            }
        }
    });
});
