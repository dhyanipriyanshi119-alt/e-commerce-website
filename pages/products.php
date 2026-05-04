<?php
/**
 * Products by Category - PHP E-Commerce
 * Example: http://localhost/custom_shop/pages/products.php?category=Summer
 */

require_once '../config.php';

$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$conn = getDBConnection();

$sql = "SELECT * FROM products";
$params = [];
$types = "";

if ($category !== 'all') {
    $sql .= " WHERE category = ?";
    $params[] = $category;
    $types .= "s";
}

$sql .= " ORDER BY name";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$products = [];

while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ucfirst(htmlspecialchars($category)); ?> Products - Custom Shop</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Navbar -->
    <header style="background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <nav style="max-width: 1200px; margin: 0 auto; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center;">
            <a href="../index.php" style="font-size: 1.5rem; font-weight: bold; color: #667eea; text-decoration: none;">Custom Shop</a>
            <div style="display: flex; gap: 1rem;">
                <a href="../index.php">Home</a>
                <a href="../pages/cart.php">Cart</a>
                <a href="../pages/wishlist.php">Wishlist</a>
            </div>
        </nav>
    </header>

    <main style="max-width: 1200px; margin: 2rem auto; padding: 0 1rem;">
        <div style="margin-bottom: 2rem;">
            <h1 style="font-size: 2.5rem; color: #2c3e50;"><?php echo ucfirst(htmlspecialchars($category)); ?> (<?php echo count($products); ?>)</h1>
            <?php if ($category !== 'all'): ?>
                <a href="products.php" style="color: #667eea; text-decoration: none;">← All Categories</a>
            <?php endif; ?>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1.5rem;">
            <?php foreach ($products as $product): ?>
                <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: transform 0.2s;">
                    <div style="height: 200px; overflow: hidden;">
                        <img src="../<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" 
                             style="width: 100%; height: 100%; object-fit: cover;" 
                             onerror="this.src='../uploads/no-image.jpg'">
                    </div>
                    <div style="padding: 1.5rem;">
                        <h3 style="margin: 0 0 0.5rem 0; font-size: 1.2rem;"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <div style="font-size: 1.5rem; font-weight: bold; color: #27ae60; margin-bottom: 1rem;">₹<?php echo number_format($product['price'], 0); ?></div>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="../pages/product.php?id=<?php echo $product['id']; ?>" style="flex: 1; background: #667eea; color: white; padding: 0.75rem; text-align: center; text-decoration: none; border-radius: 6px;">View</a>
                            <a href="../pages/add_to_cart.php?id=<?php echo $product['id']; ?>" style="background: #27ae60; color: white; padding: 0.75rem; text-align: center; text-decoration: none; border-radius: 6px; width: 120px;">Add to Cart</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($products)): ?>
            <div style="text-align: center; padding: 4rem; background: white; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                <h2>No products found in this category.</h2>
                <a href="../index.php" style="background: #667eea; color: white; padding: 1rem 2rem; text-decoration: none; border-radius: 8px;">Browse All Products</a>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
