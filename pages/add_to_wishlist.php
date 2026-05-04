<?php
/**
 * Add to Wishlist Handler
 * Handles POST forms with product details
 */
require_once '../config.php';

header('Content-Type: application/json');

$response = array('success' => false, 'message' => '', 'wishlist_count' => 0);

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['product_id'])) {
        throw new Exception('Invalid request');
    }

    $product_id = (int)$_POST['product_id'];
    if ($product_id <= 0) {
        throw new Exception('Invalid product ID');
    }

    $product_name = isset($_POST['product_name']) ? $_POST['product_name'] : 'Product';
    $product_price = isset($_POST['product_price']) ? (float)$_POST['product_price'] : 0;
    $product_image = isset($_POST['product_image']) ? $_POST['product_image'] : '';
    $product_category = isset($_POST['product_category']) ? $_POST['product_category'] : '';

    // Initialize wishlist session
    if (!isset($_SESSION['wishlist'])) {
        $_SESSION['wishlist'] = array();
    }

    // Check if product already in wishlist
    $exists = false;
    foreach ($_SESSION['wishlist'] as $item) {
        if (isset($item['product_id']) && $item['product_id'] === $product_id) {
            $exists = true;
            break;
        }
    }

    if (!$exists) {
        $_SESSION['wishlist'][] = array(
            'product_id' => $product_id,
            'name' => $product_name,
            'price' => $product_price,
            'image' => $product_image,
            'category' => $product_category
        );
    }

    // Count wishlist items
    $wishlist_count = count($_SESSION['wishlist']);

    $response = array(
        'success' => true,
        'message' => 'Added to wishlist!',
        'wishlist_count' => $wishlist_count
    );

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
?>