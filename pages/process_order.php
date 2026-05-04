<?php
/**
 * Custom Shop - Process Order
 * Handle order submission and save to database
 */

include '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cart.php');
    exit;
}

// Get form data
$name = sanitize($_POST['name'] ?? '');
$mobile = sanitize($_POST['mobile'] ?? '');
$address = sanitize($_POST['address'] ?? '');
$notes = sanitize($_POST['notes'] ?? '');
$payment_method = sanitize($_POST['payment_method'] ?? 'cod');

// Validate
if (empty($name) || empty($mobile) || empty($address)) {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Error - Custom Shop</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body { font-family: sans-serif; padding: 2rem; text-align: center; }
        </style>
    </head>
    <body class="bg-light">
        <div class="container py-5">
            <div class="alert alert-danger">
                <h2>Please fill in all required fields</h2>
                <a href="cart.php" class="btn btn-primary mt-3">Go Back to Cart</a>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Get cart data from session
$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

if (empty($cart_items)) {
    header('Location: cart.php');
    exit;
}

// Calculate total
$cart_total = 0;
foreach ($cart_items as $item) {
    if (isset($item['price'], $item['quantity'])) {
        $cart_total += $item['price'] * $item['quantity'];
    }
}

$conn = getDBConnection();
$order_id = 0;

// Try to insert order
try {
    $stmt = $conn->prepare("INSERT INTO orders (product_id, product_name, quantity, price, total_price, custom_image, customer_name, customer_mobile, customer_address, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Processing')");
    if ($stmt) {
        foreach ($cart_items as $item) {
            $product_id = (int)($item['product_id'] ?? 0);
            $product_name = $item['name'] ?? 'Product';
            $price = $item['price'] ?? 0;
            $quantity = (int)($item['quantity'] ?? 1);
            $total_price = $price * $quantity;
            $image = $item['image'] ?? '';

            $stmt->bind_param("isddddssss", $product_id, $product_name, $quantity, $price, $total_price, $image, $name, $mobile, $address);
            $stmt->execute();
            $order_id = $conn->insert_id;
        }
        $stmt->close();
    }
} catch (Exception $e) {
    error_log("Order insert error: " . $e->getMessage());
}

$conn->close();

// Save order info in session
$_SESSION['last_order_name'] = $name;
$_SESSION['last_order_mobile'] = $mobile;
$_SESSION['last_order_id'] = $order_id;

// Clear cart
$_SESSION['cart'] = [];
$_SESSION['order_placed'] = true;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success - Custom Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e8eef5 100%);
            min-height: 100vh;
        }
        .success-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            padding: 3rem;
            max-width: 500px;
        }
    </style>
</head>
<body>
    <div class="min-vh-100 d-flex align-items-center justify-content-center p-4">
        <div class="success-container text-center">
            <div class="display-1 mb-3">✅</div>
            <h1 class="text-success h2 mb-3">Order Placed Successfully!</h1>
            <p class="lead">Thank you, <?php echo htmlspecialchars($name); ?>!</p>
            <p>Your order has been placed and will be processed soon.</p>

            <div class="text-start bg-light p-4 rounded-4 my-4">
                <h5 class="mb-3">Order Details</h5>
                <p class="mb-1"><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
                <p class="mb-1"><strong>Mobile:</strong> <?php echo htmlspecialchars($mobile); ?></p>
                <p class="mb-1"><strong>Address:</strong> <?php echo htmlspecialchars($address); ?></p>
                <p class="mb-1"><strong>Items:</strong> <?php echo count($cart_items); ?></p>
                <p class="mb-0"><strong>Total Amount:</strong> <span class="text-success fw-bold fs-5">₹<?php echo number_format($cart_total, 0); ?></span></p>
            </div>

            <?php if ($payment_method === 'cod'): ?>
            <div class="alert alert-warning">
                💰 Please pay <strong>₹<?php echo number_format($cart_total, 0); ?></strong> when your order is delivered.
            </div>
            <?php endif; ?>

            <div class="d-flex gap-2 justify-content-center flex-wrap">
                <a href="otp_verification.php" class="btn btn-primary">Verify OTP & Track Order</a>
                <a href="../index.php" class="btn btn-outline-primary">Continue Shopping</a>
            </div>
        </div>
    </div>
</body>
</html>