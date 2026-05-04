<?php
/**
 * Custom Shop - Order History
 * Display all placed orders with tracking status
 */

include '../config.php';

// Get orders from database (for logged in users)
$conn = getDBConnection();
$orders = [];

// Try to get orders by customer info from session (if available)
$customer_name = isset($_SESSION['last_order_name']) ? $_SESSION['last_order_name'] : '';
$customer_mobile = isset($_SESSION['last_order_mobile']) ? $_SESSION['last_order_mobile'] : '';

// Get all orders (for this demo, show all recent orders)
$sql = "SELECT * FROM orders ORDER BY created_at DESC LIMIT 50";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}
$conn->close();

// Also get orders from session (backup)
$session_orders = isset($_SESSION['orders']) ? $_SESSION['orders'] : [];

// Merge and organize orders by order_id
$orders_by_id = [];
foreach ($orders as $order) {
    $orderId = $order['id'];
    if (!isset($orders_by_id[$orderId])) {
        $orders_by_id[$orderId] = [
            'order_id' => $orderId,
            'customer_name' => $order['customer_name'],
            'customer_mobile' => $order['customer_mobile'],
            'customer_address' => $order['customer_address'],
            'status' => $order['status'],
            'created_at' => $order['created_at'],
            'items' => []
        ];
    }
    $orders_by_id[$orderId]['items'][] = [
        'product_name' => $order['product_name'],
        'quantity' => $order['quantity'],
        'price' => $order['price'],
        'total_price' => $order['total_price']
    ];
}

// Add session orders
foreach ($session_orders as $order) {
    $orderId = 'ORD-' . $order['order_id'];
    if (!isset($orders_by_id[$orderId])) {
        $orders_by_id[$orderId] = [
            'order_id' => $orderId,
            'customer_name' => $order['customer_name'],
            'customer_mobile' => $order['customer_mobile'],
            'customer_address' => $order['customer_address'],
            'status' => $order['status'],
            'created_at' => $order['created_at'],
            'items' => $order['items']
        ];
    }
}

// Convert to array
$order_list = array_values($orders_by_id);

// Reverse to show newest first
usort($order_list, function($a, $b) {
    return strtotime($b['created_at']) - strtotime($a['created_at']);
});

// Status colors
$status_colors = [
    'pending' => '#f39c12',
    'processing' => '#3498db',
    'shipped' => '#9b59b6',
    'delivered' => '#27ae60',
    'cancelled' => '#e74c3c'
];

// Status flow explanation
$status_flow = [
    'Processing' => 'Your order is being prepared',
    'Shipped' => 'Your order is on its way',
    'Delivered' => 'Your order has been delivered'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Custom Shop</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        .order-page {
            padding: 2rem 0;
        }

        .order-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .order-header {
            margin-bottom: 2rem;
        }

        .order-header h1 {
            color: #2c3e50;
            font-size: 2rem;
            margin: 0 0 0.5rem 0;
        }

        .order-header p {
            color: #7f8c8d;
            margin: 0;
        }

        /* Status Flow */
        .status-flow {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .status-step {
            text-align: center;
            flex: 1;
            position: relative;
        }

        .status-step:not(:last-child):after {
            content: '→';
            position: absolute;
            right: -10px;
            top: 50%;
            transform: translateY(-50%);
            color: #ccc;
            font-size: 1.5rem;
        }

        .status-step-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #eee;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin: 0 auto 0.5rem;
        }

        .status-step-icon.active {
            background: #27ae60;
            color: white;
        }

        .status-step-label {
            font-weight: bold;
            color: #333;
            font-size: 0.9rem;
        }

        .status-step-desc {
            color: #7f8c8d;
            font-size: 0.8rem;
        }

        /* Order Cards */
        .order-list {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .order-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .order-card-header {
            background: #f8f9fa;
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
        }

        .order-id {
            font-weight: bold;
            color: #2c3e50;
            font-size: 1.1rem;
        }

        .order-date {
            color: #7f8c8d;
            font-size: 0.9rem;
        }

        .order-status-badge {
            padding: 0.4rem 1rem;
            border-radius: 20px;
            color: white;
            font-size: 0.85rem;
            font-weight: bold;
            text-transform: capitalize;
        }

        .order-card-body {
            padding: 1.5rem;
        }

        .order-items {
            margin-bottom: 1rem;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f5f5f5;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .order-item-name {
            color: #333;
        }

        .order-item-qty {
            color: #7f8c8d;
            font-size: 0.9rem;
            margin-left: 0.5rem;
        }

        .order-item-price {
            font-weight: bold;
            color: #27ae60;
        }

        .order-total {
            display: flex;
            justify-content: space-between;
            padding-top: 1rem;
            border-top: 2px solid #eee;
            font-size: 1.2rem;
            font-weight: bold;
            color: #27ae60;
        }

        .order-delivery-info {
            margin-top: 1rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .order-delivery-info h4 {
            margin: 0 0 0.5rem 0;
            color: #2c3e50;
        }

        .order-delivery-info p {
            margin: 0.25rem 0;
            color: #555;
            font-size: 0.9rem;
        }

        /* Empty State */
        .empty-orders {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .empty-orders-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .empty-orders p {
            color: #7f8c8d;
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
        }

        .empty-orders .btn {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 1rem 2rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .empty-orders .btn:hover {
            background: #5568d3;
        }

        @media (max-width: 768px) {
            .status-flow {
                flex-direction: column;
                gap: 1rem;
            }

            .status-step:not(:last-child):after {
                content: '↓';
                right: 50%;
                top: auto;
                bottom: -15px;
                transform: translateX(50%);
            }

            .order-card-header {
                flex-direction: column;
                gap: 0.5rem;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="modern-header" style="background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <nav class="navbar">
            <div class="container">
                <div class="nav-content">
                    <div class="logo-section">
                        <a href="../index.php" class="logo">
                            <span class="logo-icon">✨</span>
                            <span class="logo-text">Custom Shop</span>
                        </a>
                    </div>
                    <nav class="nav-menu">
                        <a href="../index.php" class="nav-link">Home</a>
                        <a href="cart.php" class="nav-link">Cart</a>
                        <a href="order.php" class="nav-link active">Orders</a>
                    </nav>
                </div>
            </div>
        </nav>
    </header>

    <!-- Order Section -->
    <main class="order-page">
        <div class="order-container">
            <div class="order-header">
                <h1>📦 My Orders</h1>
                <p>Track your order status and delivery</p>
            </div>

            <!-- Status Flow Explanation -->
            <div class="status-flow">
                <div class="status-step">
                    <div class="status-step-icon">📋</div>
                    <div class="status-step-label">Processing</div>
                    <div class="status-step-desc">Order being prepared</div>
                </div>
                <div class="status-step">
                    <div class="status-step-icon">📦</div>
                    <div class="status-step-label">Shipped</div>
                    <div class="status-step-desc">On its way</div>
                </div>
                <div class="status-step">
                    <div class="status-step-icon">🚚</div>
                    <div class="status-step-label">Out for Delivery</div>
                    <div class="status-step-desc">Near you</div>
                </div>
                <div class="status-step">
                    <div class="status-step-icon">✅</div>
                    <div class="status-step-label">Delivered</div>
                    <div class="status-step-desc">Received</div>
                </div>
            </div>

            <?php if (count($order_list) > 0): ?>
                <div class="order-list">
                    <?php foreach ($order_list as $order): ?>
                        <?php
                        $status = strtolower($order['status']);
                        $status_color = isset($status_colors[$status]) ? $status_colors[$status] : '#f39c12';
                        $order_total = 0;
                        foreach ($order['items'] as $item) {
                            $order_total += isset($item['total_price']) ? $item['total_price'] : ($item['price'] * $item['quantity']);
                        }
                        ?>
                        <div class="order-card">
                            <div class="order-card-header">
                                <div>
                                    <div class="order-id">Order #<?php echo htmlspecialchars($order['order_id']); ?></div>
                                    <div class="order-date"><?php echo date('F j, Y, g:i A', strtotime($order['created_at'])); ?></div>
                                </div>
                                <div class="order-status-badge" style="background: <?php echo $status_color; ?>">
                                    <?php echo htmlspecialchars(ucfirst($order['status'])); ?>
                                </div>
                            </div>
                            
                            <div class="order-card-body">
                                <div class="order-items">
                                    <?php foreach ($order['items'] as $item): ?>
                                        <div class="order-item">
                                            <div>
                                                <span class="order-item-name"><?php echo htmlspecialchars($item['product_name']); ?></span>
                                                <span class="order-item-qty">x<?php echo $item['quantity']; ?></span>
                                            </div>
                                            <div class="order-item-price">₹<?php echo number_format($item['price'] * $item['quantity'], 0); ?></div>
</xai:function_call}


<xai:function_call name="edit_file">
<parameter name="path">c:/xampp/htdocs/custom_shop/pages/order.php
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <div class="order-total">
                                    <span>Total</span>
                                    <span>₹<?php echo number_format($order_total, 0); ?></span>
                                </div>
</xai:function_call}


<xai:function_call name="edit_file">
<parameter name="path">c:/xampp/htdocs/custom_shop/TODO.md
                                
<div class="order-delivery-info">
                                    <h4>📍 Delivery Address</h4>
                                    <p><?php echo htmlspecialchars($order['customer_address']); ?></p>
                                </div>
                                
                                <div style="margin-top: 1rem; text-align: center;">
                                    <a href="otp_verification.php" class="btn" style="background: #3498db; display: inline-block;">🚚 Track Order</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            <?php else: ?>
                <!-- Empty Orders -->
                <div class="empty-orders">
                    <div class="empty-orders-icon">📦</div>
                    <p>No orders yet</p>
                    <a href="../index.php" class="btn">Start Shopping</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer style="background: #2c3e50; color: white; text-align: center; padding: 2rem 0; margin-top: 3rem;">
        <div class="container">
            <p>&copy; 2024 Custom Shop. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
