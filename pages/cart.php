<?php
/**
 * Custom Shop - Shopping Cart
 * Complete cart with products, quantities, totals, and checkout
 */

include '../config.php';

// Handle remove from cart
if (isset($_GET['remove'])) {
    $remove_index = (int)$_GET['remove'];
    if (isset($_SESSION['cart'][$remove_index])) {
        unset($_SESSION['cart'][$remove_index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    header('Location: cart.php');
    exit;
}

// Handle update quantity
if (isset($_POST['update_quantity'])) {
    $index = (int)$_POST['index'];
    $quantity = (int)$_POST['quantity'];

    if (isset($_SESSION['cart'][$index])) {
        if ($quantity > 0) {
            $_SESSION['cart'][$index]['quantity'] = $quantity;
        } else {
            unset($_SESSION['cart'][$index]);
            $_SESSION['cart'] = array_values($_SESSION['cart']);
        }
    }
    header('Location: cart.php');
    exit;
}

// Handle clear cart
if (isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
    header('Location: cart.php');
    exit;
}

// Calculate cart totals
$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$cart_total = 0;
$total_items = 0;

foreach ($cart_items as $item) {
    if (isset($item['price']) && isset($item['quantity'])) {
        $cart_total += $item['price'] * $item['quantity'];
        $total_items += $item['quantity'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Custom Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        html { scroll-behavior: smooth; }

        body { background: #f5f6fa; }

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
            color: #1a1a1a;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .navbar-brand:hover { color: #667eea; }
        .nav-buttons {
            flex-shrink: 0;
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        /* ========== CART LAYOUT ========== */
        .cart-container {
            display: flex;
            gap: 2rem;
            align-items: flex-start;
        }
        .cart-items-section { flex: 0 0 68%; }
        .order-summary-section { flex: 0 0 30%; position: sticky; top: 1rem; }

        @media (max-width: 991px) {
            .cart-container { flex-direction: column; }
            .cart-items-section, .order-summary-section { flex: 0 0 100%; }
            .order-summary-section { position: static; }
        }

        /* ========== CARDS ========== */
        .cart-card, .summary-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .summary-card { background: #fff; }

        /* ========== PRODUCT ITEM ========== */
        .cart-item {
            display: flex;
            gap: 1.5rem;
            padding: 1.5rem;
            border-bottom: 1px solid #eee;
            align-items: center;
        }
        .cart-item:last-child { border-bottom: none; }
        .cart-item img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 12px;
        }
        .cart-item-details { flex: 1; }
        .cart-item-actions { display: flex; flex-direction: column; align-items: center; gap: 0.75rem; }

        /* ========== MODERN INPUT FIELDS ========== */
        .modern-input {
            border: 2px solid #e8e8e8;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            background: #fff;
        }
        .modern-input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
            outline: none;
        }
        .modern-textarea {
            border: 2px solid #e8e8e8;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            resize: vertical;
        }
        .modern-textarea:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
            outline: none;
        }

        /* ========== BUTTONS ========== */
        .btn-buy-all {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 0.875rem 1.5rem;
            font-weight: 600;
            font-size: 1rem;
            width: 100%;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-buy-all:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }
        .btn-continue-ghost {
            display: block;
            width: 100%;
            padding: 0.75rem;
            background: transparent;
            border: 2px solid #667eea;
            color: #667eea;
            border-radius: 10px;
            text-decoration: none;
            text-align: center;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }
        .btn-continue-ghost:hover {
            background: #667eea;
            color: white;
        }

        /* ========== CHECKOUT SECTION ========== */
        #checkout-section {
            margin-top: 50px;
            padding-top: 2rem;
        }

        /* ========== PAYMENT OPTIONS ========== */
        .payment-option {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .payment-option:hover {
            border-color: #667eea !important;
            background: #f8f9ff;
        }
        .payment-option.selected {
            border-color: #667eea;
            background: #f0f2ff;
        }

        /* ========== CONTINUE SHOPPING ========== */
        .continue-shopping-wrapper {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
        }

        /* ========== REMOVE LINK ========== */
        .btn-remove {
            color: #e74c3c;
            text-decoration: none;
            font-size: 0.875rem;
            transition: color 0.3s ease;
        }
        .btn-remove:hover { color: #c0392b; }

        /* Quantity buttons */
        .qty-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid #ddd;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .qty-btn:hover {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        .qty-value {
            min-width: 40px;
            text-align: center;
            font-weight: 600;
        }

        @media (max-width: 576px) {
            .cart-item { flex-direction: column; align-items: flex-start; }
            .cart-item img { width: 100%; height: 150px; }
            .cart-item-actions { width: 100%; flex-direction: row; justify-content: space-between; }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="bg-white shadow-sm sticky-top">
        <nav class="navbar navbar-expand-lg navbar-light bg-white py-3">
            <div class="container">
                <div class="navbar-custom">
                    <a class="navbar-brand" href="../index.php">Custom Shop</a>
                    <div class="nav-buttons">
                        <a href="wishlist.php" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-2">
                            <span>Wishlist</span>
                        </a>
                        <a href="cart.php" class="btn btn-primary btn-sm d-flex align-items-center gap-2 position-relative">
                            Cart
                            <span class="badge bg-danger"><?php echo $total_items; ?></span>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Cart Section -->
    <main class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2 fw-bold" style="color: #1a1a1a;">Shopping Cart</h1>
            <span class="badge bg-primary px-3 py-2"><?php echo $total_items; ?> items</span>
        </div>

        <?php if (count($cart_items) > 0): ?>
        <div class="cart-container">
            <!-- Cart Items Section -->
            <div class="cart-items-section">
                <div class="card cart-card">
                    <div class="card-body p-0">
                        <?php foreach ($cart_items as $index => $item): ?>
                            <?php
                            $item_subtotal = isset($item['price']) && isset($item['quantity']) ? $item['price'] * $item['quantity'] : 0;
                            ?>
                            <div class="cart-item">
                                <!-- Image -->
                                <img src="../<?php echo htmlspecialchars($item['image'] ?? 'uploads/no-image.jpg'); ?>"
                                     alt="<?php echo htmlspecialchars($item['name'] ?? 'Product'); ?>"
                                     onerror="this.src='../uploads/no-image.jpg'">

                                <!-- Details -->
                                <div class="cart-item-details">
                                    <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($item['name'] ?? 'Product'); ?></h5>
                                    <?php if (!empty($item['category'])): ?>
                                        <span class="badge bg-secondary mb-2"><?php echo htmlspecialchars($item['category']); ?></span>
                                    <?php endif; ?>
                                    <p class="text-success fw-bold mb-0 fs-5">₹<?php echo number_format($item['price'] ?? 0, 0); ?></p>
                                </div>

                                <!-- Quantity Controls -->
                                <div class="cart-item-actions">
                                    <div class="d-flex align-items-center gap-2">
                                        <form method="post" class="d-flex align-items-center gap-1">
                                            <input type="hidden" name="index" value="<?php echo $index; ?>">
                                            <input type="hidden" name="update_quantity" value="1">
                                            <button type="submit" name="quantity" value="<?php echo max(1, ($item['quantity'] ?? 1) - 1); ?>" class="qty-btn">-</button>
                                        </form>
                                        <span class="qty-value"><?php echo $item['quantity'] ?? 1; ?></span>
                                        <form method="post" class="d-flex align-items-center gap-1">
                                            <input type="hidden" name="index" value="<?php echo $index; ?>">
                                            <input type="hidden" name="update_quantity" value="1">
                                            <button type="submit" name="quantity" value="<?php echo ($item['quantity'] ?? 1) + 1; ?>" class="qty-btn">+</button>
                                        </form>
                                    </div>
                                    <a href="cart.php?remove=<?php echo $index; ?>" class="btn-remove" onclick="return confirm('Remove this item?')">Remove</a>
                                </div>

                                <!-- Subtotal -->
                                <div class="text-end" style="min-width: 90px;">
                                    <p class="fw-bold text-success mb-0 fs-5">₹<?php echo number_format($item_subtotal, 0); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <div class="p-3 text-end">
                            <a href="cart.php?clear=1" class="btn-remove" onclick="return confirm('Clear all items?')">Clear Cart</a>
                        </div>
                    </div>
                </div>

                <!-- Checkout Section -->
                <div id="checkout-section" class="card cart-card mt-4">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4">Checkout</h4>
                        <form method="post" action="process_order.php">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold mb-2">Full Name *</label>
                                    <input type="text" name="name" class="form-control modern-input" required placeholder="Enter your full name">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold mb-2">Mobile Number *</label>
                                    <input type="tel" name="mobile" class="form-control modern-input" required placeholder="Enter your mobile">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold mb-2">Delivery Address *</label>
                                    <textarea name="address" class="form-control modern-textarea" required rows="3" placeholder="Enter your delivery address"></textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold mb-2">Order Notes (Optional)</label>
                                    <textarea name="notes" class="form-control modern-textarea" rows="2" placeholder="Any special instructions?"></textarea>
                                </div>
                            </div>

                            <h5 class="mt-4 mb-3 fw-semibold">Payment Method</h5>
                            <div class="row g-2 mb-4">
                                <div class="col-md-6">
                                    <label class="payment-option p-3 border rounded-3 d-flex align-items-center gap-3" onclick="this.classList.toggle('selected')">
                                        <input type="radio" name="payment_method" value="cod" checked class="form-check-input">
                                        <span class="fs-5">💵</span>
                                        <span class="fw-medium">Cash on Delivery</span>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <label class="payment-option p-3 border rounded-3 d-flex align-items-center gap-3" onclick="this.classList.toggle('selected')">
                                        <input type="radio" name="payment_method" value="online" class="form-check-input">
                                        <span class="fs-5">💳</span>
                                        <span class="fw-medium">Online Payment</span>
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success btn-lg w-100 py-3 fw-semibold">
                                Place Order - Pay ₹<?php echo number_format($cart_total, 0); ?>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Order Summary Section -->
            <div class="order-summary-section">
                <div class="card summary-card">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4">Order Summary</h4>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Subtotal (<?php echo $total_items; ?> items)</span>
                            <span class="fw-semibold">₹<?php echo number_format($cart_total, 0); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Shipping</span>
                            <span class="text-success fw-semibold">Free</span>
                        </div>
                        <hr class="my-3">
                        <div class="d-flex justify-content-between mb-4">
                            <strong class="fs-5">Total</strong>
                            <strong class="text-success fs-4">₹<?php echo number_format($cart_total, 0); ?></strong>
                        </div>

                        <!-- Buy All Items Button - Scrolls to Checkout -->
                        <button type="button" class="btn-buy-all" onclick="document.getElementById('checkout-section').scrollIntoView({behavior: 'smooth'})">
                            Buy All Items
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Continue Shopping - Outside and Below Order Summary -->
        <div class="continue-shopping-wrapper">
            <a href="../index.php" class="btn-continue-ghost">Continue Shopping</a>
        </div>

        <?php else: ?>
        <!-- Empty Cart -->
        <div class="text-center py-5">
            <div class="display-1 mb-4">🛒</div>
            <h2 class="fw-bold">Your cart is empty</h2>
            <p class="text-muted mb-4">Start shopping to add items to your cart</p>
            <a href="../index.php" class="btn btn-primary px-4 py-2">Start Shopping</a>
        </div>
        <?php endif; ?>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; 2024 Custom Shop. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>