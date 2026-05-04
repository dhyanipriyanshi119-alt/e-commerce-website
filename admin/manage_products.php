<?php
/**
 * Custom Shop - Manage Products
 * Edit and delete products from the database
 */

include '../config.php';

// Check if user is logged in
$is_logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

if (!$is_logged_in) {
    header('Location: index.php');
    exit;
}

$message = '';

// Handle delete
if (isset($_GET['delete'])) {
    $product_id = (int)$_GET['delete'];
    
    $conn = getDBConnection();
    $sql = "DELETE FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
    
    if ($stmt->execute()) {
        $message = 'Product deleted successfully!';
    }
    
    $stmt->close();
    $conn->close();
}

// Get all products
$conn = getDBConnection();
$sql = "SELECT * FROM products ORDER BY created_at DESC";
$result = $conn->query($sql);
$products = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Custom Shop Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
    .admin-container {
        max-width: 1000px;
        margin: 2rem auto;
        padding: 2rem;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .product-row {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        border-bottom: 1px solid #ddd;
    }
    .product-row:last-child {
        border-bottom: none;
    }
    .product-thumb {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 4px;
    }
    .product-details {
        flex: 1;
    }
    </style>
</head>
<body>
    <main class="container">
        <div class="admin-container">
            <h2>Manage Products</h2>
            
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <div class="admin-links" style="margin-bottom: 2rem;">
                <a href="index.php">Back to Admin</a>
                <a href="add_product.php">Add New Product</a>
            </div>
            
            <?php if (count($products) > 0): ?>
<table>
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td>
                                    <img src="../<?php echo $product['image'] ?: 'uploads/no-image.jpg'; ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                                         style="width: 60px; height: 60px; object-fit: cover;">
                                </td>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td><?php echo htmlspecialchars($product['category']); ?></td>
                                    <td>₹<?php echo number_format($product['price'], 0); ?></td>
                                <td><?php echo $product['stock']; ?></td>
                                <td>
                                    <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn" style="padding: 0.5rem 1rem;">
                                        Edit
                                    </a>
                                    <a href="?delete=<?php echo $product['id']; ?>" 
                                       class="btn btn-danger" 
                                       style="padding: 0.5rem 1rem;"
                                       onclick="return confirm('Are you sure you want to delete this product?')">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No products found. <a href="add_product.php">Add your first product!</a></p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
