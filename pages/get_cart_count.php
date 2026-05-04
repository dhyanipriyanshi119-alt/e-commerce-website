<?php
/**
 * Custom Shop - Get Cart Count
 * Returns cart item count as JSON
 */

include '../config.php';

$count = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        if (isset($item['quantity'])) {
            $count += (int)$item['quantity'];
        } else {
            $count++;
        }
    }
}

echo json_encode(['count' => $count]);
?>