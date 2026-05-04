<?php
/**
 * Custom Shop - Wishlist
 * Display all saved wishlist products with option to add to cart or remove
 */

include '../config.php';

// Handle remove from wishlist
if (isset($_GET['remove'])) {
    $remove_index = (int)$_GET['remove'];
    if (isset($_SESSION['wishlist'][$remove_index])) {
        unset($_SESSION['wishlist'][$remove_index]);
        $_SESSION['wishlist'] = array_values($_SESSION['wishlist']);
    }
    header('Location: wishlist.php');
    exit;
}

// Handle add to cart from wishlist
if (isset($_GET['add_to_cart'])) {
    $add_index = (int)$_GET['add_to_cart'];
    if (isset($_SESSION['wishlist'][$add_index])) {
        $item = $_SESSION['wishlist'][$add_index];

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Check if product already in cart
        $found = false;
        foreach ($_SESSION['cart'] as $key => $cart_item) {
            if (isset($cart_item['product_id']) && $cart_item['product_id'] === $item['product_id']) {
                $_SESSION['cart'][$key]['quantity'] += 1;
                $found = true;
                break;
            }
        }

        if (!$found) {
            $_SESSION['cart'][] = [
                'product_id' => $item['product_id'],
                'name' => $item['name'],
                'price' => $item['price'],
                'image' => $item['image'],
                'category' => $item['category'] ?? '',
                'quantity' => 1
            ];
        }

        // Remove from wishlist
        unset($_SESSION['wishlist'][$add_index]);
        $_SESSION['wishlist'] = array_values($_SESSION['wishlist']);

        header('Location: cart.php');
        exit;
    }
}

// Get wishlist items
$wishlist_items = isset($_SESSION['wishlist']) ? $_SESSION['wishlist'] : [];

// Calculate totals
$wishlist_total = 0;
foreach ($wishlist_items as $item) {
    $wishlist_total += $item['price'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist - Custom Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Header -->
    <header class="bg-white shadow-sm sticky-top">
        <nav class="navbar navbar-expand-lg navbar-light bg-white">
            <div class="container">
                <a class="navbar-brand fw-bold text-primary" href="../index.php">Custom Shop</a>
                <div class="d-flex gap-2">
                    <a href="wishlist.php" class="btn btn-outline-danger position-relative">
                        Wishlist
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?php echo count($wishlist_items); ?>
                        </span>
                    </a>
                    <a href="cart.php" class="btn btn-outline-secondary">Cart</a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Wishlist Section -->
    <main class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">❤️ My Wishlist</h1>
            <span class="badge bg-danger fs-6"><?php echo count($wishlist_items); ?> items</span>
        </div>

        <?php if (count($wishlist_items) > 0): ?>
        <div class="row">
            <?php foreach ($wishlist_items as $index => $item): ?>
                <div class="col-md-4 col-lg-3 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="../<?php echo htmlspecialchars($item['image'] ?? 'uploads/no-image.jpg'); ?>"
                             alt="<?php echo htmlspecialchars($item['name'] ?? 'Product'); ?>"
                             class="card-img-top"
                             style="height: 200px; object-fit: cover;"
                             onerror="this.src='../uploads/no-image.jpg'">

                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($item['name'] ?? 'Product'); ?></h5>
                            <?php if (!empty($item['category'])): ?>
                                <span class="badge bg-secondary mb-2"><?php echo htmlspecialchars($item['category']); ?></span>
                            <?php endif; ?>
                            <p class="text-success fw-bold">₹<?php echo number_format($item['price'] ?? 0, 0); ?></p>

                            <div class="d-flex gap-2 mt-auto">
                                <a href="wishlist.php?add_to_cart=<?php echo $index; ?>" class="btn btn-success btn-sm flex-grow-1">Add to Cart</a>
                                <a href="wishlist.php?remove=<?php echo $index; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Remove from wishlist?')">Remove</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Summary -->
        <div class="card shadow-sm mt-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <span>Total (<?php echo count($wishlist_items); ?> items)</span>
                <span class="text-success fw-bold fs-5">₹<?php echo number_format($wishlist_total, 0); ?></span>
            </div>
        </div>

        <?php else: ?>
        <!-- Empty Wishlist -->
        <div class="text-center py-5">
            <div class="display-1 mb-4">❤️</div>
            <h2>Your wishlist is empty</h2>
            <p class="text-muted mb-4">Save items you love to your wishlist</p>
            <a href="../index.php" class="btn btn-primary">Browse Products</a>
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