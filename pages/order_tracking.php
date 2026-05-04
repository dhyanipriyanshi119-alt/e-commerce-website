<?php
/**
 * Custom Shop - Order Tracking Page
 * Fake delivery tracking with animated progress
 * 
 * Features:
 * - Progress bar animation (0% to 100%)
 * - Status updates: Packed → Shipped → Out for Delivery → Delivered
 */

include '../config.php';

// Check if OTP was verified (security check)
if (!isset($_SESSION['otp_verified']) || !$_SESSION['otp_verified']) {
    header('Location: otp_verification.php');
    exit;
}

// Get order details from session
$order_id = isset($_SESSION['otp_verified_order_id']) ? $_SESSION['otp_verified_order_id'] : 'ORD-' . time();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Tracking - Custom Shop</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .tracking-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 3rem;
            max-width: 500px;
            width: 100%;
            text-align: center;
        }

        .tracking-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        h1 {
            color: #2c3e50;
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }

        .subtitle {
            color: #7f8c8d;
            margin-bottom: 2rem;
        }

        /* Order ID Box */
        .order-box {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .order-box h2 {
            color: #2c3e50;
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }

        .order-number {
            font-size: 1.5rem;
            font-weight: bold;
            color: #11998e;
            font-family: monospace;
        }

        /* Progress Container */
        .progress-container {
            margin: 2rem 0;
        }

        .progress-bar-bg {
            background: #e0e0e0;
            border-radius: 25px;
            height: 30px;
            overflow: hidden;
            position: relative;
        }

        .progress-bar-fill {
            background: linear-gradient(90deg, #11998e 0%, #38ef7d 100%);
            height: 100%;
            width: 0%;
            border-radius: 25px;
            transition: width 1s ease-in-out;
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }

        .progress-text {
            color: white;
            font-weight: bold;
            padding-right: 10px;
            font-size: 0.9rem;
        }

        /* Status Steps */
        .status-timeline {
            display: flex;
            justify-content: space-between;
            margin-top: 2rem;
            position: relative;
        }

        .status-timeline::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 4px;
            background: #e0e0e0;
            z-index: 0;
        }

        .status-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            z-index: 1;
            flex: 1;
        }

        .step-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            transition: all 0.5s ease;
        }

        .step-icon.active {
            background: #11998e;
            color: white;
            animation: pulse 1s infinite;
        }

        .step-icon.completed {
            background: #38ef7d;
            color: white;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(17, 153, 142, 0.7); }
            50% { transform: scale(1.1); box-shadow: 0 0 0 10px rgba(17, 153, 142, 0); }
        }

        .step-label {
            font-size: 0.75rem;
            color: #7f8c8d;
            font-weight: 500;
        }

        .step-label.active {
            color: #11998e;
            font-weight: bold;
        }

        /* Current Status Message */
        .current-status {
            background: #e8f5e9;
            border: 2px solid #38ef7d;
            border-radius: 12px;
            padding: 1.5rem;
            margin-top: 2rem;
        }

        .current-status-label {
            color: #7f8c8d;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .current-status-text {
            color: #11998e;
            font-weight: bold;
            font-size: 1.2rem;
        }

        /* Delivery Complete */
        .delivery-complete {
            display: none;
            animation: fadeIn 0.5s ease-in;
        }

        .delivery-complete.show {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        .success-icon {
            font-size: 4rem;
            color: #38ef7d;
            margin-bottom: 1rem;
        }

        .delivery-message {
            color: #2c3e50;
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }

        .delivery-submessage {
            color: #7f8c8d;
            font-size: 0.9rem;
        }

        /* Back Link */
        .back-link {
            margin-top: 2rem;
            display: inline-block;
            color: #11998e;
            text-decoration: none;
            font-weight: 500;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .tracking-container {
                padding: 2rem 1.5rem;
            }

            h1 {
                font-size: 1.5rem;
            }

            .step-label {
                font-size: 0.65rem;
            }

            .status-timeline {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
    <div class="tracking-container">
        <div class="tracking-icon">🚚</div>
        <h1>Order Tracking</h1>
        <p class="subtitle">Real-time delivery status</p>

        <!-- Order ID -->
        <div class="order-box">
            <h2>Order Number</h2>
            <div class="order-number">#<?php echo htmlspecialchars($order_id); ?></div>
        </div>

        <!-- Progress Bar -->
        <div class="progress-container">
            <div class="progress-bar-bg">
                <div class="progress-bar-fill" id="progressBar">
                    <span class="progress-text" id="progressText">0%</span>
                </div>
            </div>
        </div>

        <!-- Status Timeline -->
        <div class="status-timeline">
            <div class="status-step">
                <div class="step-icon" id="step1">📦</div>
                <span class="step-label" id="label1">Packed</span>
            </div>
            <div class="status-step">
                <div class="step-icon" id="step2">🚚</div>
                <span class="step-label" id="label2">Shipped</span>
            </div>
            <div class="status-step">
                <div class="step-icon" id="step3">🚶</div>
                <span class="step-label" id="label3">Out for Delivery</span>
            </div>
            <div class="status-step">
                <div class="step-icon" id="step4">🏠</div>
                <span class="step-label" id="label4">Delivered</span>
            </div>
        </div>

        <!-- Current Status -->
        <div class="current-status" id="currentStatus">
            <div class="current-status-label">Current Status:</div>
            <div class="current-status-text" id="statusText">Preparing your order...</div>
        </div>

        <!-- Delivery Complete Message -->
        <div class="delivery-complete" id="deliveryComplete">
            <div class="success-icon">✅</div>
            <div class="delivery-message">Order Delivered Successfully!</div>
            <div class="delivery-submessage">Thank you for shopping with Custom Shop</div>
        </div>

        <a href="../index.php" class="back-link">← Back to Home</a>
    </div>

    <script>
        // Status stages
        const stages = [
            { percent: 25, status: 'Packed', icon: 'step1', label: 'label1' },
            { percent: 50, status: 'Shipped', icon: 'step2', label: 'label2' },
            { percent: 75, status: 'Out for Delivery', icon: 'step3', label: 'label3' },
            { percent: 100, status: 'Delivered', icon: 'step4', label: 'label4' }
        ];

        let currentStage = 0;
        const progressBar = document.getElementById('progressBar');
        const progressText = document.getElementById('progressText');
        const statusText = document.getElementById('statusText');
        const currentStatusDiv = document.getElementById('currentStatus');
        const deliveryComplete = document.getElementById('deliveryComplete');

        // Update progress
        function updateProgress() {
            if (currentStage < stages.length) {
                const stage = stages[currentStage];
                
                // Update progress bar
                progressBar.style.width = stage.percent + '%';
                progressText.textContent = stage.percent + '%';
                
                // Update status text
                statusText.textContent = stage.status;
                
                // Update step icons
                const icon = document.getElementById(stage.icon);
                const label = document.getElementById(stage.label);
                
                // Mark current step as active
                icon.classList.add('active');
                label.classList.add('active');
                
                // Mark previous steps as completed
                for (let i = 0; i < currentStage; i++) {
                    const prevStage = stages[i];
                    document.getElementById(prevStage.icon).classList.add('completed');
                    document.getElementById(prevStage.icon).classList.remove('active');
                }
                
                currentStage++;
                
                // Move to next stage after delay
                if (currentStage < stages.length) {
                    setTimeout(updateProgress, 3000); // 3 seconds per stage
                } else {
                    // Show delivery complete
                    setTimeout(showDeliveryComplete, 2000);
                }
            }
        }

        // Show delivery complete message
        function showDeliveryComplete() {
            currentStatusDiv.style.display = 'none';
            deliveryComplete.classList.add('show');
        }

        // Start animation after page loads
        setTimeout(updateProgress, 1000);
    </script>
</body>
</html>
