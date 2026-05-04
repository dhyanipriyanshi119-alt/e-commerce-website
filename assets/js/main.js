// Custom Shop - Main JavaScript
// Clean, working cart and filtering

// Update cart count on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
});

// ============================================
// Add to Cart Function
// ============================================

function addToCart(productId) {
    // Use AJAX to add to cart via PHP
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', 1);

    fetch('pages/add_to_cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update cart badge
            const cartBadgeElement = document.getElementById('cart-badge');
            if (cartBadgeElement) {
                cartBadgeElement.textContent = data.cart_count;
                // Add pulse animation
                cartBadgeElement.style.animation = 'none';
                setTimeout(() => {
                    cartBadgeElement.style.animation = 'pulse 0.6s ease-out';
                }, 10);
            }
            alert('Product added to cart!');
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to add product to cart');
    });
}

// ============================================
// Category Filter Function
// ============================================

function filterByCategory(category) {
    // Get all product cards
    const productCards = document.querySelectorAll('.product-card');

    // Filter products based on category
    productCards.forEach(card => {
        const cardCategory = card.getAttribute('data-category');

        if (category === 'all' || cardCategory === category) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });

    // Update filter button styles
    document.querySelectorAll('.filter-btn').forEach(btn => {
        const btnFilter = btn.getAttribute('data-filter');
        if (btnFilter === category) {
            btn.style.background = '#667eea';
            btn.style.color = 'white';
        } else {
            btn.style.background = 'white';
            btn.style.color = '#333';
        }
    });

    // Prevent default and stop propagation
    return false;
}

// ============================================
// Cart Count Update (from PHP session)
// ============================================

function updateCartCount() {
    // Cart count is loaded from PHP session on page load
    // This function refreshes the display if needed
    fetch('pages/get_cart_count.php')
    .then(response => response.json())
    .then(data => {
        const cartBadgeElement = document.getElementById('cart-badge');
        if (cartBadgeElement && data.count !== undefined) {
            cartBadgeElement.textContent = data.count;
        }
    })
    .catch(error => {
        // Silent fail - cart count will show PHP value
    });
}