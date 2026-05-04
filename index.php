<?php
/**
 * Custom Shop - Homepage (INR FIXED)
 * Display ALL products from database - ALL PRICES ×80
 */

// Session handled in config.php
require_once __DIR__ . '/config.php';

// Handle POST requests for cart and wishlist
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_to_cart'])) {
        $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
        if ($product_id > 0) {
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }
            if (!isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id] = 0;
            }
            $_SESSION['cart'][$product_id]++;
            header('Location: index.php?added=cart');
            exit;
        }
    }

    if (isset($_POST['add_to_wishlist'])) {
        $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
        if ($product_id > 0) {
            if (!isset($_SESSION['wishlist'])) {
                $_SESSION['wishlist'] = [];
            }
            if (!in_array($product_id, $_SESSION['wishlist'])) {
                $_SESSION['wishlist'][] = $product_id;
            }
            header('Location: index.php?added=wishlist');
            exit;
        }
    }
}

// Get ALL products from database - no LIMIT
$conn = getDBConnection();
$sql = "SELECT * FROM products ORDER BY category, name";
$result = $conn->query($sql);
$products = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

$conn->close();

// Define missing variables to prevent undefined variable warnings
$wishlist_count = isset($_SESSION['wishlist']) ? count($_SESSION['wishlist']) : 0;
$badge_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

// Group products by category - using actual DB categories: Summer, Winter, Cosmetics, Jeans
$products_by_category = [];
foreach ($products as $product) {
    $cat = $product['category'];
    if (!isset($products_by_category[$cat])) {
        $products_by_category[$cat] = [];
    }
    $products_by_category[$cat][] = $product;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom Shop - Personalized Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-HAOqr69GswW4v1rF+K0XrE4msg4FvV1XNPmgNuzm+jq8hJ2QwrN+U/VEPrBzSR+5" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* ========== MODERN UI COLOR PALETTE ========== */
        :root {
            --primary: #4f46e5;       /* Indigo */
            --primary-hover: #4338ca;
            --secondary: #6b7280;
            --bg-light: #f9fafb;
            --bg-white: #ffffff;
            --text-dark: #1f2937;
            --text-muted: #6b7280;
            --border-light: #e5e7eb;
            --shadow-soft: 0 4px 20px rgba(0, 0, 0, 0.08);
            --shadow-hover: 0 8px 30px rgba(79, 70, 229, 0.15);
        }

        body { background: var(--bg-light); }
        .btn-white { background: var(--bg-white); }

        /* ========== HEADER / NAVBAR ========== */
        .navbar-custom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }
        .navbar-brand {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            font-weight: 800;
            font-size: 24px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-dark);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .navbar-brand:hover { color: var(--primary); }
        .nav-buttons {
            flex-shrink: 0;
            display: flex;
            gap: 0.75rem;
            align-items: center;
        }
        .nav-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: var(--bg-white);
            border: 2px solid var(--border-light);
            border-radius: 12px;
            color: var(--text-dark);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .nav-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
            box-shadow: var(--shadow-soft);
        }
        .nav-btn .badge {
            background: var(--primary);
            color: white;
            font-size: 0.75rem;
            padding: 0.2rem 0.5rem;
            border-radius: 20px;
        }

        /* ========== HERO SECTION ========== */
        .hero-section {
            padding: 50px 0;
            background: var(--bg-white);
        }
        .hero-text {
            text-align: center;
            padding: 0 20px;
        }
        .hero-text h1 {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 2.5rem;
            color: var(--text-dark);
            margin-bottom: 1rem;
        }
        .hero-text p {
            color: var(--text-muted);
            font-size: 1.1rem;
        }

        /* ========== CATEGORY CARDS - MODERN STYLE ========== */
        .category-container {
            display: flex !important;
            flex-direction: row !important;
            justify-content: center;
            gap: 24px;
            margin-bottom: 50px !important;
            padding-bottom: 1rem;
        }
        .category-card {
            background: var(--bg-white) !important;
            border: none !important;
            border-radius: 20px !important;
            padding: 1.5rem 1rem !important;
            box-shadow: var(--shadow-soft) !important;
            text-align: center;
            transition: all 0.3s ease !important;
            width: 180px;
            cursor: pointer;
        }
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover) !important;
        }
        .category-card .icon {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            display: block;
        }
        .category-card h5 {
            color: var(--text-dark);
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        .category-card p {
            color: var(--text-muted);
            font-size: 0.85rem;
            margin: 0;
        }

        /* ========== FILTER BUTTONS ========== */
        #categoryFilters {
            display: flex;
            flex-wrap: nowrap !important;
            overflow-x: auto;
            justify-content: center;
            gap: 0.75rem;
            padding: 0.75rem 0;
            -webkit-overflow-scrolling: touch;
            margin-bottom: 2rem;
        }
        #categoryFilters::-webkit-scrollbar {
            display: none;
        }
        .filter-btn {
            white-space: nowrap;
            flex-shrink: 0;
            padding: 0.625rem 1.25rem;
            border-radius: 25px;
            font-weight: 500;
            border: 2px solid var(--border-light);
            background: var(--bg-white);
            color: var(--text-dark);
            transition: all 0.3s ease;
        }
        .filter-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }
        .filter-btn.active {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        /* ========== PRODUCT GRID ========== */
        #productsGrid {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
        }
        #productsGrid > .col-md-3 {
            flex: 0 0 calc(25% - 1.5rem);
            max-width: calc(25% - 1.5rem);
        }
        .product-card-wrapper {
            position: relative;
            height: 100%;
        }
        .product-card-wrapper .card {
            border: none;
            border-radius: 20px;
            box-shadow: var(--shadow-soft);
            overflow: hidden;
            height: 100%;
            transition: all 0.3s ease;
            background: var(--bg-white);
        }
        .product-card-wrapper .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }
        .product-card-wrapper .card-img-top {
            height: 220px;
            object-fit: cover;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        }
        .product-card-wrapper .card-body {
            padding: 1.25rem;
        }
        .product-card-wrapper .card-title {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }
        .product-card-wrapper .price {
            color: var(--primary);
            font-weight: 700;
            font-size: 1.25rem;
        }

        /* Heart/Wishlist Button - Floating on Image */
        .product-wishlist-btn {
            position: absolute;
            top: 15px;
            left: 15px;
            z-index: 10;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--bg-white);
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1.1rem;
        }
        .product-wishlist-btn:hover {
            background: #fee2e2;
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.3);
        }

        /* Modern Add to Cart Button */
        .btn-add-cart {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
        }
        .btn-add-cart:hover {
            background: var(--primary-hover);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 991px) {
            #productsGrid > .col-md-3 {
                flex: 0 0 calc(33.333% - 1.5rem);
                max-width: calc(33.333% - 1.5rem);
            }
        }
        @media (max-width: 768px) {
            #productsGrid > .col-md-3 {
                flex: 0 0 calc(50% - 1rem);
                max-width: calc(50% - 1rem);
            }
            .category-container {
                gap: 12px;
            }
            .category-container .category-card {
                width: 160px !important;
                padding: 1.5rem 1rem !important;
            }
            .category-container .category-card .icon {
                font-size: 2.5rem;
            }
            .hero-text h1 {
                font-size: 1.75rem;
            }
            #categoryFilters {
                justify-content: flex-start;
            }
        }
        @media (max-width: 576px) {
            .category-container {
                flex-direction: row !important;
                flex-wrap: wrap;
                justify-content: center;
            }
            .category-container .category-card {
                width: calc(50% - 10px) !important;
            }
            .nav-btn {
                padding: 0.4rem 0.75rem;
                font-size: 0.85rem;
            }
            .navbar-brand {
                font-size: 18px !important;
            }
        }
        @media (max-width: 480px) {
            #productsGrid > .col-md-3 {
                flex: 0 0 100%;
                max-width: 100%;
            }
        }

        /* ========== OFFER SLIDES ========== */
        .offer-slide {
            min-width: 200px;
            max-width: 200px;
            flex-shrink: 0;
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        #offersCarousel {
            display: flex !important;
            gap: 1rem;
            overflow: visible;
            padding: 0.5rem;
            will-change: transform;
        }
        .offers-wrapper {
            overflow: hidden;
            width: 100%;
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
        <header class="bg-white shadow-sm sticky-top">
        <nav class="navbar navbar-expand-lg navbar-light bg-white py-3">
            <div class="container">
                <div class="navbar-custom">
                    <a class="navbar-brand" href="index.php">Custom Shop</a>
                    <div class="nav-buttons">
                        <a href="pages/wishlist.php" class="nav-btn">
                            <span>♥</span>
                            <span>Wishlist</span>
                            <span class="badge"><?php echo $wishlist_count; ?></span>
                        </a>
                        <a href="pages/cart.php" class="nav-btn">
                            <span>🛒</span>
                            <span>Cart</span>
                            <span class="badge"><?php echo $badge_count; ?></span>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <?php if (isset($_GET['added'])): ?>
        <div class="alert alert-success alert-dismissible fade show m-0" role="alert" style="position: fixed; top: 80px; left: 50%; transform: translateX(-50%); z-index: 1000; width: auto; max-width: 90%;">
            <?php if ($_GET['added'] === 'cart'): ?>
                Product added to cart successfully!
            <?php elseif ($_GET['added'] === 'wishlist'): ?>
                Product added to wishlist successfully!
            <?php endif; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <section class="hero-section">
        <div class="container">
            <div class="hero-text">
                <h1>Shop Summer, Winter, Cosmetics & Footwear</h1>
                <p>Only approved categories are listed here, with clean browsing and ₹ prices.</p>
            </div>
        </div>
    </section>

    <section class="bg-light py-5">
        <div class="container">
            <div class="category-container">
                <button class="category-card" onclick="filterByCategory('Summer')" data-category="Summer">
                    <span class="icon">☀️</span>
                    <h5>Summer</h5>
                    <p>T-Shirts & Jeans</p>
                </button>
                <button class="category-card" onclick="filterByCategory('Winter')" data-category="Winter">
                    <span class="icon">❄️</span>
                    <h5>Winter</h5>
                    <p>Hoodies & Jackets</p>
                </button>
                <button class="category-card" onclick="filterByCategory('Cosmetics')" data-category="Cosmetics">
                    <span class="icon">💄</span>
                    <h5>Cosmetics</h5>
                    <p>Makeup essentials</p>
                </button>
                <button class="category-card" onclick="filterByCategory('Footwear')" data-category="Footwear">
                    <span class="icon">👠</span>
                    <h5>Footwear</h5>
                    <p>Shoes & Heels</p>
                </button>
                <button class="category-card" onclick="filterByCategory('Jewelry')" data-category="Jewelry">
                    <span class="icon">💎</span>
                    <h5>Jewelry</h5>
                    <p>Necklaces, Rings & Earrings</p>
                </button>
            </div>

            <div id="categoryFilters" class="d-flex flex-wrap gap-2 justify-content-center mb-4">
                <button class="filter-btn active" data-filter="all" onclick="filterByCategory('all')">All</button>
                <button class="filter-btn" data-filter="Summer" onclick="filterByCategory('Summer')">☀️ Summer</button>
                <button class="filter-btn" data-filter="Winter" onclick="filterByCategory('Winter')">❄️ Winter</button>
                <button class="filter-btn" data-filter="Cosmetics" onclick="filterByCategory('Cosmetics')">💄 Cosmetics</button>
                <button class="filter-btn" data-filter="Footwear" onclick="filterByCategory('Footwear')">👠 Footwear</button>
                <button class="filter-btn" data-filter="Jewelry" onclick="filterByCategory('Jewelry')">💎 Jewelry</button>
            </div>

            <div id="footwearSubcategories" class="d-flex flex-wrap gap-2 justify-content-center mb-4" style="display: none;">
                <button class="filter-btn" data-filter="Footwear_Shoes" onclick="filterByCategory('Footwear_Shoes')">👟 Shoes</button>
                <button class="filter-btn" data-filter="Footwear_Heels" onclick="filterByCategory('Footwear_Heels')">👠 Heels</button>
            </div>

            <div id="jewelrySubcategories" class="d-flex flex-wrap gap-2 justify-content-center mb-4" style="display: none;">
                <button class="filter-btn" data-filter="Jewelry_Necklaces" onclick="filterByCategory('Jewelry_Necklaces')">📿 Necklaces</button>
                <button class="filter-btn" data-filter="Jewelry_Rings" onclick="filterByCategory('Jewelry_Rings')">💍 Rings</button>
                <button class="filter-btn" data-filter="Jewelry_Earrings" onclick="filterByCategory('Jewelry_Earrings')">✨ Earrings</button>
            </div>
        </div>
    </section>

    <main class="container py-4">
        <div class="mb-4">
            <h2 class="h4">All Products</h2>
        </div>
        <div class="row g-4" id="productsGrid"></div>
    </main>

    <section class="py-5" style="background: linear-gradient(135deg, #fff5e1, #ffe8cc);">
        <div class="container">
            <div class="row align-items-end mb-4">
                <div class="col-md-8">
                    <h2 class="h4 text-danger">🔥 Hot Offers</h2>
                    <p class="text-muted">Grab the best ₹ deals before they expire.</p>
                </div>
            </div>
            <div class="offers-wrapper">
                <div id="offersCarousel"></div>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <p class="mb-0">&copy; 2024 Custom Shop. All rights reserved.</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Load offers on page load - now properly inside script tag
    document.addEventListener('DOMContentLoaded', function() {
        loadOffers();
    });

    // Add to cart function
    function addToCart(productId, name, price, image, category) {
        var formData = new FormData();
        formData.append('product_id', productId);
        formData.append('product_name', name || 'Product');
        formData.append('product_price', price || 0);
        formData.append('product_image', image || '');
        formData.append('product_category', category || '');

        fetch('pages/add_to_cart.php', {
            method: 'POST',
            body: formData
        })
        .then(function(response) { return response.json(); })
        .then(function(data) {
            if (data.success) {
                alert('Product added to cart!');
                location.reload();
            } else {
                alert(data.message || 'Failed to add to cart');
            }
        })
        .catch(function(error) {
            console.error('Error:', error);
            alert('Failed to add product to cart');
        });
    }

    // ============================================
    // Category-based Product Data with All Images - INR PRICES (×80)
    // ============================================
    var categoryProducts = {
        // Summer: T-Shirts (6) + Jeans (6) = 12 products
        'Summer': [
            { id: 7, name: 'Summer T-Shirt', image: 'images/summer/tshirt1.png', price: 1599, category: 'Summer' },
            { id: 8, name: 'Graphic Tee', image: 'images/summer/tshirt2.png', price: 1999, category: 'Summer' },
            { id: 9, name: 'Premium Cotton Tee', image: 'images/summer/tshirt3.png', price: 2399, category: 'Summer' },
            { id: 10, name: 'V-Neck Tee', image: 'images/summer/tshirt4.png', price: 1839, category: 'Summer' },
            { id: 11, name: 'Polo Shirt', image: 'images/summer/tshirt5.png', price: 2799, category: 'Summer' },
            { id: 12, name: 'Tank Top', image: 'images/summer/tshirt6.png', price: 1279, category: 'Summer' },
            { id: 1, name: 'Classic Jeans', image: 'images/jeans/jeans1.png', price: 3999, category: 'Summer' },
            { id: 2, name: 'Slim Fit Jeans', image: 'images/jeans/jeans2.png', price: 4399, category: 'Summer' },
            { id: 3, name: 'Relaxed Jeans', image: 'images/jeans/jeans3.png', price: 3599, category: 'Summer' },
            { id: 4, name: 'Skinny Jeans', image: 'images/jeans/jeans4.png', price: 4239, category: 'Summer' },
            { id: 5, name: 'Denim Jacket', image: 'images/jeans/jeans5.png', price: 6399, category: 'Summer' },
            { id: 6, name: 'Distressed Jeans', image: 'images/jeans/jeans6.png', price: 4799, category: 'Summer' }
        ],
        // Winter: Hoodies (6)
        'Winter': [
            { id: 13, name: 'Winter Hoodie', image: 'images/winter/hoodie1.png', price: 4799, category: 'Winter' },
            { id: 14, name: 'Pullover Hoodie', image: 'images/winter/hoddie2.png', price: 4399, category: 'Winter' },
            { id: 15, name: 'Zip Hoodie', image: 'images/winter/hoddie3.png', price: 5199, category: 'Winter' },
            { id: 16, name: 'Sweater', image: 'images/winter/hoddie4.png', price: 3999, category: 'Winter' },
            { id: 17, name: 'Fleece Jacket', image: 'images/winter/hoddie5.png', price: 5999, category: 'Winter' },
            { id: 18, name: 'Winter Coat', image: 'images/winter/hoddie6.png', price: 10399, category: 'Winter' }
        ],
        // Cosmetics: Lipstick + Lipgloss + Nailpolish (10)
        'Cosmetics': [
            { id: 19, name: 'Matte Lipstick', image: 'images/cosmetics/lipstick1.png', price: 1519, category: 'Cosmetics' },
            { id: 20, name: 'Red Lipstick', image: 'images/cosmetics/lipstick2.png', price: 1359, category: 'Cosmetics' },
            { id: 21, name: 'Pink Lipstick', image: 'images/cosmetics/lipstick3.png', price: 1439, category: 'Cosmetics' },
            { id: 22, name: 'Lip Gloss', image: 'images/cosmetics/lipgloss1.png', price: 1039, category: 'Cosmetics' },
            { id: 23, name: 'Glitter Gloss', image: 'images/cosmetics/lipgloss2.png', price: 1199, category: 'Cosmetics' },
            { id: 24, name: 'Nude Gloss', image: 'images/cosmetics/lipgloss3.png', price: 1119, category: 'Cosmetics' },
            { id: 25, name: 'Nail Polish Red', image: 'images/cosmetics/nailpolish1.png', price: 799, category: 'Cosmetics' },
            { id: 26, name: 'Nail Polish Pink', image: 'images/cosmetics/nailpolish2.png', price: 799, category: 'Cosmetics' },
            { id: 27, name: 'Nail Polish Purple', image: 'images/cosmetics/nailpolish3.png', price: 799, category: 'Cosmetics' },
            { id: 28, name: 'Nail Polish Blue', image: 'images/cosmetics/nailpolish4.png', price: 799, category: 'Cosmetics' }
        ],
        // Footwear - All products (Shoes + Heels = 11 products)
        'Footwear': [
            { id: 29, name: 'Casual Shoes', image: 'images/shoes/shoes1.png', price: 3999, category: 'Footwear' },
            { id: 30, name: 'Running Shoes', image: 'images/shoes/shoes2.png', price: 6399, category: 'Footwear' },
            { id: 31, name: 'Leather Shoes', image: 'images/shoes/shoes3.png', price: 7999, category: 'Footwear' },
            { id: 32, name: 'Sports Shoes', image: 'images/shoes/shoes4.png', price: 5599, category: 'Footwear' },
            { id: 33, name: 'Canvas Shoes', image: 'images/shoes/shoes5.png', price: 3199, category: 'Footwear' },
            { id: 34, name: 'Sneakers', image: 'images/shoes/shoes6.png', price: 4799, category: 'Footwear' },
            { id: 35, name: 'High Heels', image: 'images/heels/heels1.png', price: 5599, category: 'Footwear' },
            { id: 36, name: 'Stiletto Heels', image: 'images/heels/heels2.png', price: 6399, category: 'Footwear' },
            { id: 37, name: 'Block Heels', image: 'images/heels/heels3.png', price: 4799, category: 'Footwear' },
            { id: 38, name: 'Platform Heels', image: 'images/heels/heels4.png', price: 7199, category: 'Footwear' },
            { id: 39, name: 'Wedge Heels', image: 'images/heels/heels5.png', price: 5999, category: 'Footwear' }
        ],
        // Footwear - Shoes only (6 products)
        'Footwear_Shoes': [
            { id: 29, name: 'Casual Shoes', image: 'images/shoes/shoes1.png', price: 3999, category: 'Footwear' },
            { id: 30, name: 'Running Shoes', image: 'images/shoes/shoes2.png', price: 6399, category: 'Footwear' },
            { id: 31, name: 'Leather Shoes', image: 'images/shoes/shoes3.png', price: 7999, category: 'Footwear' },
            { id: 32, name: 'Sports Shoes', image: 'images/shoes/shoes4.png', price: 5599, category: 'Footwear' },
            { id: 33, name: 'Canvas Shoes', image: 'images/shoes/shoes5.png', price: 3199, category: 'Footwear' },
            { id: 34, name: 'Sneakers', image: 'images/shoes/shoes6.png', price: 4799, category: 'Footwear' }
        ],
        'Footwear_Heels': [
            { id: 35, name: 'High Heels', image: 'images/heels/heels1.png', price: 5599, category: 'Footwear' },
            { id: 36, name: 'Stiletto Heels', image: 'images/heels/heels2.png', price: 6399, category: 'Footwear' },
            { id: 37, name: 'Block Heels', image: 'images/heels/heels3.png', price: 4799, category: 'Footwear' },
            { id: 38, name: 'Platform Heels', image: 'images/heels/heels4.png', price: 7199, category: 'Footwear' },
            { id: 39, name: 'Wedge Heels', image: 'images/heels/heels5.png', price: 5999, category: 'Footwear' }
        ],
        // Jewelry - All products (Necklaces + Rings + Earrings)
        'Jewelry': [
            { id: 40, name: 'Gold Necklace', image: 'images/necklace/necklace1.png', price: 8999, category: 'Jewelry' },
            { id: 41, name: 'Silver Necklace', image: 'images/necklace/necklace2.png', price: 6999, category: 'Jewelry' },
            { id: 42, name: 'Pearl Necklace', image: 'images/necklace/necklace3.png', price: 7999, category: 'Jewelry' },
            { id: 43, name: 'Diamond Necklace', image: 'images/necklace/necklace4.png', price: 15999, category: 'Jewelry' },
            { id: 44, name: 'Gold Ring', image: 'images/ring/ring1.png', price: 2999, category: 'Jewelry' },
            { id: 45, name: 'Silver Ring', image: 'images/ring/ring2.png', price: 1999, category: 'Jewelry' },
            { id: 46, name: 'Gold Earrings', image: 'images/earing/earing1.png', price: 3999, category: 'Jewelry' },
            { id: 47, name: 'Silver Earrings', image: 'images/earing/earing2.png', price: 2999, category: 'Jewelry' },
            { id: 48, name: 'Diamond Earrings', image: 'images/earing/earing3.png', price: 7999, category: 'Jewelry' }
        ],
        // Jewelry - Necklaces only
        'Jewelry_Necklaces': [
            { id: 40, name: 'Gold Necklace', image: 'images/necklace/necklace1.png', price: 8999, category: 'Jewelry' },
            { id: 41, name: 'Silver Necklace', image: 'images/necklace/necklace2.png', price: 6999, category: 'Jewelry' },
            { id: 42, name: 'Pearl Necklace', image: 'images/necklace/necklace3.png', price: 7999, category: 'Jewelry' },
            { id: 43, name: 'Diamond Necklace', image: 'images/necklace/necklace4.png', price: 15999, category: 'Jewelry' }
        ],
        // Jewelry - Rings only
        'Jewelry_Rings': [
            { id: 44, name: 'Gold Ring', image: 'images/ring/ring1.png', price: 2999, category: 'Jewelry' },
            { id: 45, name: 'Silver Ring', image: 'images/ring/ring2.png', price: 1999, category: 'Jewelry' }
        ],
        // Jewelry - Earrings only
        'Jewelry_Earrings': [
            { id: 46, name: 'Gold Earrings', image: 'images/earing/earing1.png', price: 3999, category: 'Jewelry' },
            { id: 47, name: 'Silver Earrings', image: 'images/earing/earing2.png', price: 2999, category: 'Jewelry' },
            { id: 48, name: 'Diamond Earrings', image: 'images/earing/earing3.png', price: 7999, category: 'Jewelry' }
        ]
    };

    // Get all products function
    function getAllProducts() {
        return [
            ...categoryProducts['Summer'],
            ...categoryProducts['Winter'],
            ...categoryProducts['Cosmetics'],
            ...categoryProducts['Footwear'],
            ...categoryProducts['Jewelry']
        ];
    }

    // Render products to grid
    function renderProducts(products) {
        var grid = document.getElementById('productsGrid');
        if (!grid) return;

        var html = '';
        products.forEach(function(product) {
            html += '<div class="col-md-3 col-sm-6 mb-4"><div class="product-card-wrapper"><button type="button" class="product-wishlist-btn" onclick="addToWishlist(' + product.id + ', \'' + product.name.replace(/'/g, "\\'") + '\', ' + product.price + ', \'' + product.image + '\', \'' + (product.category || '') + '\')">&#10084;&#65039;</button><div class="card h-100"><img src="' + product.image + '" class="card-img-top" alt="' + product.name + '" onerror="this.src=\'uploads/no-image.jpg\'"><div class="card-body"><h5 class="card-title">' + product.name + '</h5><p class="price">₹' + Math.round(product.price) + '</p><button type="button" class="btn-add-cart" onclick="addToCart(' + product.id + ', \'' + product.name.replace(/'/g, "\\'") + '\', ' + product.price + ', \'' + product.image + '\', \'' + (product.category || '') + '\')">Add to Cart</button></div></div></div></div>';
        });
        grid.innerHTML = html;
    }

    // Add to wishlist function
    function addToWishlist(productId, name, price, image, category) {
        var formData = new FormData();
        formData.append('product_id', productId);
        formData.append('product_name', name);
        formData.append('product_price', price);
        formData.append('product_image', image);
        formData.append('product_category', category);

        fetch('pages/add_to_wishlist.php', {
            method: 'POST',
            body: formData
        })
        .then(function(response) { return response.json(); })
        .then(function(data) {
            if (data.success) {
                alert('Added to wishlist!');
                location.reload();
            } else {
                alert(data.message || 'Failed to add to wishlist');
            }
        })
        .catch(function(error) {
            console.error('Error:', error);
            alert('Failed to add to wishlist');
        });
    }

    // Robust filter function
    function filterProducts(category) {
        console.log('Filtering by:', category);

        var products;
        if (category === 'all') {
            products = getAllProducts();
        } else {
            products = categoryProducts[category] || [];
        }

        // Render filtered products
        renderProducts(products);

        // Show/hide footwear subcategories
        var footwearSubcats = document.getElementById('footwearSubcategories');
        if (footwearSubcats) {
            if (category === 'Footwear' || category === 'Footwear_Shoes' || category === 'Footwear_Heels') {
                footwearSubcats.style.display = 'flex';
            } else {
                footwearSubcats.style.display = 'none';
            }
        }

        // Show/hide jewelry subcategories
        var jewelrySubcats = document.getElementById('jewelrySubcategories');
        if (jewelrySubcats) {
            if (category === 'Jewelry' || category === 'Jewelry_Necklaces' || category === 'Jewelry_Rings' || category === 'Jewelry_Earrings') {
                jewelrySubcats.style.display = 'flex';
            } else {
                jewelrySubcats.style.display = 'none';
            }
        }

        // Update filter tab buttons styling
        var allBtns = document.querySelectorAll('.filter-btn');
        allBtns.forEach(function(btn) {
            var btnFilter = btn.getAttribute('data-filter');
            if (btnFilter === category) {
                btn.style.background = '#667eea';
                btn.style.color = 'white';
            } else {
                btn.style.background = 'white';
                btn.style.color = '#333';
            }
        });

        // Also update category cards styling
        var allCards = document.querySelectorAll('.category-card');
        allCards.forEach(function(btn) {
            var btnCat = btn.getAttribute('data-category');
            if (btnCat === category) {
                btn.style.borderColor = '#667eea';
                btn.style.boxShadow = '0 0 0 2px #667eea';
            } else {
                btn.style.borderColor = '#ddd';
                btn.style.boxShadow = 'none';
            }
        });
    }

    // Legacy function for backward compatibility
    function filterByCategory(category) {
        filterProducts(category);
        return false;
    }

    // Load products on page load - show all
    document.addEventListener('DOMContentLoaded', function() {
        renderProducts(getAllProducts());
    });

    // Load offers carousel
    // ============================================
    // Hot Offers Carousel - WITH AUTO SLIDING (INR PRICES)
    // ============================================
    function loadOffers() {
        const carousel = document.getElementById('offersCarousel');
        if (!carousel) return;

        // 5 hot offer products with INR prices
        const offers = [
            { id: 7, name: 'Summer T-Shirt', originalPrice: 2399, price: 1199, discount: 50, image: 'images/summer/tshirt1.png', category: 'Summer' },
            { id: 13, name: 'Winter Hoodie', originalPrice: 4799, price: 3359, discount: 30, image: 'images/winter/hoodie1.png', category: 'Winter' },
            { id: 19, name: 'Matte Lipstick', originalPrice: 1519, price: 759, discount: 50, image: 'images/cosmetics/lipstick1.png', category: 'Cosmetics' },
            { id: 1, name: 'Classic Jeans', originalPrice: 3999, price: 2799, discount: 30, image: 'images/jeans/jeans1.png', category: 'Jeans' },
            { id: 9, name: 'Premium Cotton Tee', originalPrice: 1999, price: 1399, discount: 30, image: 'images/summer/tshirt3.png', category: 'Summer' }
        ];

        // Double the offers for infinite loop effect
        const allOffers = [...offers, ...offers];

        let html = '';
        allOffers.forEach((product) => {
            html += '<div class="offer-slide"><div style="position: absolute; top: 10px; right: 10px; background: linear-gradient(135deg, #e74c3c, #c0392b); color: white; padding: 0.25rem 0.5rem; border-radius: 20px; font-size: 0.7rem; font-weight: bold; z-index: 2;">' + product.discount + '% OFF</div><div style="height: 130px; overflow: hidden; background: #f5f5f5;"><img src="' + product.image + '" alt="' + product.name + '" style="width: 100%; height: 100%; object-fit: cover;"></div><div style="padding: 0.75rem;"><h4 style="font-size: 0.85rem; margin-bottom: 0.25rem; color: #333; font-weight: 600;">' + product.name + '</h4><div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;"><span style="color: #e74c3c; font-weight: bold; font-size: 1rem;">₹' + product.price + '</span><span style="color: #999; font-size: 0.75rem; text-decoration: line-through;">₹' + product.originalPrice + '</span></div><button onclick="addToCart(' + product.id + ', \'' + product.name.replace(/'/g, "\\'") + '\', ' + product.price + ', \'' + product.image + '\', \'' + product.category + '\')" style="width: 100%; padding: 0.5rem; background: linear-gradient(135deg, #e74c3c, #c0392b); color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 0.8rem; font-weight: 600;">Add to Cart</button></div></div>';
        });

        carousel.innerHTML = html;

        // AUTO SLIDING - Continuous smooth infinite loop
        let currentIndex = 0;
        const totalOriginalOffers = offers.length;
        const slideWidth = 220; // card width + gap

        function autoSlide() {
            currentIndex++;
            // When we reach the second set of offers, reset to beginning
            if (currentIndex >= totalOriginalOffers) {
                // Quick reset without transition
                carousel.style.transition = 'none';
                carousel.style.transform = 'translateX(0)';
                currentIndex = 0;
                // Force reflow
                carousel.offsetHeight;
                // Re-enable transition
                carousel.style.transition = 'transform 0.5s ease';
            }
            carousel.style.transform = 'translateX(-' + (currentIndex * slideWidth) + 'px)';
        }

        // Start auto-sliding every 2 seconds
        carousel.style.transition = 'transform 0.5s ease';
        setInterval(autoSlide, 2000);
    }
    </script>
</body>
</html>
