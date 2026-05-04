<?php
/**
 * Custom Shop - Process Order
 * Place order and save to MySQL orders table
 */

include '../config.php';

// Get cart items
$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

if (empty($cart_items)) {
    header('Location: cart.php');
    exit;
}

// Get customer info from form (if submitted)
$customer_name = isset($_POST['name']) ? $_POST['name'] : '';
$customer_email = isset($_POST['email']) ? $_POST['email'] : '';
$customer_address = isset($_POST['address']) ? $_POST['address'] : '';

// If form is submitted, process the order
if (isset($_POST['place_order']) && !empty($customer_name) && !empty($customer_email)) {
    
    $conn = getDBConnection();
    $order_count = 0;
    
    foreach ($cart_items as $item) {
        $product_id = $item['product_id'];
        $product_name = $item['product_name'];
        $quantity = $item['quantity'];
        $price = $item['price'];
        $total_price = $price * $quantity;
        $custom_image = $item['custom_image'];
        
        // Insert order into database
        $sql = "INSERT INTO orders (product_id, product_name, quantity, price, total_price, custom_image, customer_name, customer_email, customer_address, status) 
               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isddddssss", $product_id, $product_name, $quantity, $price, $total_price, $custom_image, $customer_name, $customer_email, $customer_address);
        
        if ($stmt->execute()) {
            $order_count++;
        }
        $stmt->close();
    }
    $conn->close();
    
    // Clear cart after successful order
    $_SESSION['cart'] = [];
    
    // Show success
    $success_message = "Order placed successfully! Order ID: " . $conn->insert_id;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Custom Shop</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .checkout-container {
            max-width: 600px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .order-summary {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }
        
        .order-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #ddd;
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 1.5rem;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1>Custom Shop</h1>
            <nav>
                <a href="../index.php">Home</a>
                <a href="cart.php">Cart</a>
                <a href="../admin/index.php">Admin</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <?php if (isset($success_message)): ?>
            <!-- Success Message -->
            <div class="checkout-container">
                <div class="success-message">
                    <h2>✓ Order Placed Successfully!</h2>
                    <p>Thank you for your order. We will process it soon.</p>
                    <p>Order ID: <?php echo rand(1000, 9999); ?></p>
                </div>
                <a href="../index.php" class="btn">Continue Shopping</a>
            </div>
        <?php else: ?>
            <!-- Checkout Form -->
            <div class="checkout-container">
                <h2>Checkout</h2>
                
                <!-- Order Summary -->
                <div class="order-summary">
                    <h3>Order Summary</h3>
                    <?php 
                    $total = 0;
                    foreach ($cart_items as $item): 
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                    ?>
                        <div class="order-item">
                            <span><?php echo htmlspecialchars($item['product_name']); ?> × <?php echo $item['quantity']; ?></span>
                            <span>$<?php echo number_format($subtotal, 2); ?></span>
                        </div>
                    <?php endforeach; ?>
                    <div class="order-item" style="font-weight: bold; margin-top: 1rem;">
                        <span>Total</span>
                        <span>$<?php echo number_format($total, 2); ?></span>
                    </div>
                </div>
                
                <!-- Customer Form -->
                <form method="post">
                    <div class="form-group">
                        <label for="name">Full Name:</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Shipping Address:</label>
                        <textarea id="address" name="address" rows="3" required></textarea>
                    </div>
                    
                    <button type="submit" name="place_order" class="btn" style="width: 100%;">
                        Place Order
                    </button>
                </form>
                
                <a href="cart.php" class="btn" style="background: #95a5a6; display: block; text-align: center; margin-top: 1rem;">
                    Back to Cart
                </a>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 Custom Shop. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
