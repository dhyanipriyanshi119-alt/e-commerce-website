<?php
/**
 * Add to Cart Handler
 * Handles AJAX POST requests with full product details
 */
require_once '../config.php';

header('Content-Type: application/json');

$response = array('success' => false, 'message' => '', 'cart_count' => 0);

try {
    $product_id = 0;
    $quantity = 1;

    // Handle POST (form submission)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
        $product_id = (int)$_POST['product_id'];
        $product_name = isset($_POST['product_name']) ? $_POST['product_name'] : 'Product';
        $product_price = isset($_POST['product_price']) ? (float)$_POST['product_price'] : 0;
        $product_image = isset($_POST['product_image']) ? $_POST['product_image'] : '';
        $product_category = isset($_POST['product_category']) ? $_POST['product_category'] : '';
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

        if ($product_id <= 0) {
            throw new Exception('Invalid product ID');
        }

        // Initialize cart session
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = array();
        }

        // Check if product already exists with same details (for array format)
        $found = false;
        $found_key = null;
        foreach ($_SESSION['cart'] as $key => $item) {
            if (isset($item['product_id']) && $item['product_id'] === $product_id) {
                $found = true;
                $found_key = $key;
                break;
            }
        }

        if ($found && $found_key !== null) {
            $_SESSION['cart'][$found_key]['quantity'] += $quantity;
        } else {
            // Add new item with full details
            $_SESSION['cart'][] = array(
                'product_id' => $product_id,
                'name' => $product_name,
                'price' => $product_price,
                'image' => $product_image,
                'category' => $product_category,
                'quantity' => $quantity
            );
        }

    }
    // Handle GET (legacy AJAX format: ?id=XX&quantity=YY)
    elseif (isset($_GET['id'])) {
        $product_id = (int)$_GET['id'];
        $quantity = isset($_GET['quantity']) ? (int)$_GET['quantity'] : 1;

        if ($product_id <= 0) {
            throw new Exception('Invalid product ID');
        }

        // Get product from database
        $conn = getDBConnection();
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            throw new Exception('Product not found');
        }

        $product = $result->fetch_assoc();
        $stmt->close();
        $conn->close();

        // Initialize cart
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = array();
        }

        // Check if exists
        $found = false;
        $found_key = null;
        foreach ($_SESSION['cart'] as $key => $item) {
            if (isset($item['product_id']) && $item['product_id'] === $product_id) {
                $found = true;
                $found_key = $key;
                break;
            }
        }

        if ($found && $found_key !== null) {
            $_SESSION['cart'][$found_key]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][] = array(
                'product_id' => $product_id,
                'name' => $product['name'],
                'price' => (float)$product['price'],
                'image' => $product['image'],
                'category' => $product['category'],
                'quantity' => $quantity
            );
        }
    } else {
        throw new Exception('Invalid request');
    }

    // Count total cart items
    $cart_count = 0;
    foreach ($_SESSION['cart'] as $item) {
        if (isset($item['quantity'])) {
            $cart_count += $item['quantity'];
        }
    }

    $response = array(
        'success' => true,
        'message' => 'Product added to cart!',
        'cart_count' => $cart_count
    );

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
?>