<?php
/**
 * Custom Shop - Edit Product
 * Form to edit existing products
 */

include '../config.php';

// Check if user is logged in
$is_logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

if (!$is_logged_in) {
    header('Location: index.php');
    exit;
}

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$message = '';

// Get product from database
$conn = getDBConnection();
$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

if (!$product) {
    header('Location: manage_products.php');
    exit;
}

// Handle form submission
if (isset($_POST['update_product'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];
    $image = $product['image'];
    
    // Handle file upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $target_dir = '../uploads/';
        $file_name = time() . '_' . basename($_FILES['image']['name']);
        $target_file = $target_dir . $file_name;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image = $file_name;
        }
    } elseif (!empty($_POST['image_path'])) {
        // Use predefined image path
        $image = $_POST['image_path'];
    }
    
    // Update database
    $sql = "UPDATE products SET name = ?, description = ?, price = ?, image = ?, category = ?, stock = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdssii", $name, $description, $price, $image, $category, $stock, $product_id);
    
    if ($stmt->execute()) {
        $message = 'Product updated successfully!';
        // Refresh product data
        $sql = "SELECT * FROM products WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();
    } else {
        $message = 'Error updating product!';
    }
    
    $stmt->close();
}
$conn->close();

// Define categories
$categories = ['Jeans', 'Summer', 'Winter', 'Cosmetics', 'Footwear'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Custom Shop Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
    .form-container {
        max-width: 600px;
        margin: 2rem auto;
        padding: 2rem;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    </style>
</head>
<body>
    <main class="container">
        <div class="form-container">
            <h2>Edit Product</h2>
            
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <form method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name">Product Name:</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description:</label>
                    <textarea id="description" name="description" rows="4" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                </div>
                
                <div class="form-group">
Price (₹):
                    <input type="number" id="price" name="price" step="0.01" min="0" value="<?php echo $product['price']; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="category">Category:</label>
                    <select id="category" name="category" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat; ?>" <?php echo ($product['category'] === $cat) ? 'selected' : ''; ?>><?php echo $cat; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="stock">Stock Quantity:</label>
                    <input type="number" id="stock" name="stock" min="0" value="<?php echo $product['stock']; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="image">Product Image (upload file):</label>
                    <input type="file" id="image" name="image" accept="image/*">
                    <p>Current: <?php echo $product['image']; ?></p>
                </div>
                
                <div class="form-group">
                    <label for="image_path">Or Use Predefined Image Path:</label>
                    <input type="text" id="image_path" name="image_path" value="<?php echo htmlspecialchars($product['image']); ?>" placeholder="e.g., images/jeans/jeans1.png">
                </div>
                
                <button type="submit" name="update_product" class="btn">Update Product</button>
                <a href="manage_products.php" class="btn" style="background-color: #7f8c8d;">Cancel</a>
            </form>
        </div>
    </main>
</body>
</html>
