<?php
session_start(); // ✅ VERY IMPORTANT

include '../config.php';

// Check login
$is_logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

$message = '';

// Login
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['admin_logged_in'] = true;
        header("Location: index.php");
        exit();
    } else {
        $message = 'Invalid username or password!';
    }
}

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Panel - Custom Shop</title>

<!-- ✅ Bootstrap FIX -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

<style>
.admin-container {
    max-width: 900px;
    margin: 2rem auto;
    padding: 2rem;
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
</style>

</head>

<body class="bg-light">

<?php if (!$is_logged_in): ?>

<div class="container mt-5">
    <div class="admin-container">

        <h2 class="mb-3">Admin Login</h2>

        <?php if ($message): ?>
            <div class="alert alert-danger"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="post">

            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" name="login" class="btn btn-primary w-100">Login</button>

        </form>

    </div>
</div>

<?php else: ?>

<div class="container mt-5">

    <div class="admin-container">

        <div class="d-flex justify-content-between mb-3">
            <h2>Admin Panel</h2>
            <a href="?logout=1" class="btn btn-danger">Logout</a>
        </div>

        <div class="mb-4">
            <a href="add_product.php" class="btn btn-success">Add Product</a>
            <a href="manage_products.php" class="btn btn-warning">Manage</a>
            <a href="view_orders.php" class="btn btn-info">Orders</a>
        </div>

        <h4>Recent Orders</h4>

        <?php
        $conn = getDBConnection();
        $result = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5");
        ?>

        <?php if ($result->num_rows > 0): ?>

        <table class="table table-bordered mt-3">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>

            <?php while ($row = $result->fetch_assoc()): ?>

                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td>₹<?php echo number_format($row['total_price'], 0); ?></td>
                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                </tr>

            <?php endwhile; ?>

            </tbody>
        </table>

        <?php else: ?>
            <p>No orders yet.</p>
        <?php endif; ?>

        <?php $conn->close(); ?>

    </div>

</div>

<?php endif; ?>

</body>
</html>