<?php
/**
 * Custom Shop - OTP Verification Page
 * OTP delivery confirmation before order tracking
 * 
 * Features:
 * - Random 4-digit OTP generation
 * - Simulated SMS delivery with random delay (3-10 seconds)
 * - OTP verification before tracking
 */

include '../config.php';

// Handle OTP verification form submission
$verification_result = null;
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify_otp'])) {
    $entered_otp = sanitize($_POST['otp_code'] ?? '');
    
    // Get stored OTP from session
    $stored_otp = isset($_SESSION['order_otp']) ? $_SESSION['order_otp'] : '';
    $order_id = isset($_SESSION['otp_order_id']) ? $_SESSION['otp_order_id'] : '';
    
    if (empty($entered_otp)) {
        $error_message = 'Please enter the OTP code';
} elseif ($entered_otp !== $stored_otp) {
        $error_message = 'Invalid OTP. Please try again.';
    } else {
        // OTP verified successfully
        $_SESSION['otp_verified'] = true;
        $_SESSION['otp_verified_order_id'] = $order_id;
        
        // Clear OTP from session (one-time use)
        unset($_SESSION['order_otp']);
        
        // Redirect to order tracking
        header('Location: order_tracking.php');
        exit;
    }
}

// Generate new OTP if not already set (on first load)
if (!isset($_SESSION['order_otp'])) {
    // Generate random 4-digit OTP
    $otp = strval(rand(1000, 9999));
    $_SESSION['order_otp'] = $otp;
    $_SESSION['otp_order_id'] = $_SESSION['last_order_id'] ?? 'ORD-' . time();
    
    // Log the OTP for demo purposes (in real system this would be sent via SMS)
    error_log("OTP Generated for order: " . $_SESSION['otp_order_id'] . " - OTP: " . $otp);
}

// Get order details for display
$order_id = $_SESSION['last_order_id'] ?? $_SESSION['otp_order_id'];
$customer_mobile = isset($_SESSION['last_order_mobile']) ? substr($_SESSION['last_order_mobile'], -4) : 'XXXX';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification - Custom Shop</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .otp-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 3rem;
            max-width: 450px;
            width: 100%;
            text-align: center;
        }

        .otp-icon {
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

        /* OTP Animation Section */
        .otp-sending-section {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .sending-animation {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }

        .phone-icon {
            font-size: 3rem;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.1); opacity: 0.7; }
        }

        .sending-text {
            color: #667eea;
            font-weight: bold;
            font-size: 1.1rem;
        }

        .sending-subtext {
            color: #7f8c8d;
            font-size: 0.9rem;
        }

        .dots {
            display: inline-flex;
            gap: 5px;
        }

        .dots span {
            width: 8px;
            height: 8px;
            background: #667eea;
            border-radius: 50%;
            animation: bounce 1.4s infinite ease-in-out both;
        }

        .dots span:nth-child(1) { animation-delay: -0.32s; }
        .dots span:nth-child(2) { animation-delay: -0.16s; }
        .dots span:nth-child(3) { animation-delay: 0s; }

        @keyframes bounce {
            0%, 80%, 100% { transform: scale(0); }
            40% { transform: scale(1); }
        }

        /* OTP Display Section (hidden initially) */
        .otp-display-section {
            display: none;
            background: #e8f5e9;
            border: 2px solid #4caf50;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .otp-display-section.show {
            display: block;
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .otp-sent-message {
            color: #2e7d32;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .otp-number-display {
            font-size: 2rem;
            font-weight: bold;
            color: #1b5e20;
            letter-spacing: 0.5rem;
            font-family: monospace;
        }

        .mobile-hint {
            color: #7f8c8d;
            font-size: 0.85rem;
            margin-top: 0.5rem;
        }

        /* Verification Form */
        .verification-form {
            margin-top: 1.5rem;
        }

        .otp-input-group {
            margin-bottom: 1rem;
        }

        .otp-input {
            width: 100%;
            padding: 1rem;
            font-size: 1.5rem;
            text-align: center;
            letter-spacing: 0.5rem;
            border: 2px solid #ddd;
            border-radius: 12px;
            outline: none;
            transition: border-color 0.3s;
        }

        .otp-input:focus {
            border-color: #667eea;
        }

        .otp-input.error {
            border-color: #e74c3c;
            animation: shake 0.5s;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        .submit-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .submit-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
        }

/* Error Message */
        .error-message {
            background: #ffebee;
            color: #c62828;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            display: none;
        }

        .error-message.show {
            display: block;
            animation: fadeIn 0.3s ease-in;
        }

        /* Success Message */
        .success-message {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            display: none;
            border: 2px solid #4caf50;
        }

        .success-message.show {
            display: block;
            animation: fadeIn 0.3s ease-in;
        }

        /* Order Info */
        .order-info {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #eee;
        }

        .order-info p {
            color: #7f8c8d;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .order-id {
            font-weight: bold;
            color: #2c3e50;
        }

        .resend-link {
            color: #667eea;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .resend-link:hover {
            text-decoration: underline;
        }

        /* Demo notice */
        .demo-notice {
            background: #fff3e0;
            border: 1px solid #ffe0b2;
            border-radius: 8px;
            padding: 0.75rem;
            margin-top: 1rem;
            font-size: 0.8rem;
            color: #e65100;
        }

        @media (max-width: 480px) {
            .otp-container {
                padding: 2rem 1.5rem;
            }

            h1 {
                font-size: 1.5rem;
            }

            .otp-input {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>
    <div class="otp-container">
        <div class="otp-icon">📱</div>
        <h1>OTP Verification</h1>
        <p class="subtitle">Verify your order before tracking delivery</p>

        <!-- OTP Sending Animation Section -->
        <div class="otp-sending-section">
            <div class="sending-animation" id="sendingSection">
                <div class="phone-icon">📲</div>
                <div class="sending-text" id="sendingText">Sending OTP<span class="dots"><span></span><span></span><span></span></span></div>
                <div class="sending-subtext">Waiting for OTP...</div>
            </div>
        </div>

        <!-- OTP Display Section (shown after delay) -->
        <div class="otp-display-section" id="otpDisplaySection">
            <div class="otp-sent-message">✅ OTP sent to your registered mobile number</div>
            <div class="otp-number-display" id="otpDisplay"></div>
            <div class="mobile-hint">OTP ending in ***-<?php echo $customer_mobile; ?></div>
        </div>

<!-- Verification Form -->
        <div class="verification-form" id="verificationForm" style="display: none;">
            <?php if ($success_message): ?>
                <div class="success-message show">✅ <?php echo htmlspecialchars($success_message); ?></div>
            <?php elseif ($error_message): ?>
                <div class="error-message show"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>

            <?php if (!$success_message): ?>
            <form method="post" action="">
                <div class="otp-input-group">
                    <input 
                        type="text" 
                        name="otp_code" 
                        class="otp-input <?php echo $error_message ? 'error' : ''; ?>" 
                        id="otpInput"
                        placeholder="Enter 4-digit OTP"
                        maxlength="4"
                        autocomplete="off"
                        required
                    >
                </div>
                <button type="submit" name="verify_otp" class="submit-btn">Verify OTP</button>
            </form>
            <?php endif; ?>
        </div>

        <!-- Order Info -->
        <div class="order-info">
            <p>Order ID: <span class="order-id">#<?php echo htmlspecialchars($order_id); ?></span></p>
            <a href="#" class="resend-link" onclick="location.reload(); return false;">Resend OTP</a>
        </div>

        <!-- Demo Notice -->
        <div class="demo-notice">
            💡 Demo Mode: This is a simulation. Use any 4-digit number shown above.
        </div>
    </div>

    <script>
// Configuration
        const MIN_DELAY = 3000;  // 3 seconds
        const MAX_DELAY = 5000; // 5 seconds
        
        // Generate random delay between 3-10 seconds
        const randomDelay = Math.floor(Math.random() * (MAX_DELAY - MIN_DELAY + 1)) + MIN_DELAY;
        
        // Elements
        const sendingSection = document.getElementById('sendingSection');
        const sendingText = document.getElementById('sendingText');
        const otpDisplaySection = document.getElementById('otpDisplaySection');
        const otpDisplay = document.getElementById('otpDisplay');
        const verificationForm = document.getElementById('verificationForm');
        
        // Messages for animation
        const messages = [
            'Connecting to SMS gateway...',
            'Sending OTP to your mobile...',
            'Preparing your security code...',
            'Almost there...'
        ];
        
        // Animate sending text
        let messageIndex = 0;
        const messageInterval = setInterval(() => {
            if (messageIndex < messages.length - 1) {
                messageIndex++;
                sendingText.innerHTML = messages[messageIndex] + '<span class="dots"><span></span><span></span><span></span></span>';
            }
        }, 1500);
        
        // Clear message interval after delay
        setTimeout(() => {
            clearInterval(messageInterval);
        }, randomDelay);
        
        // Show OTP after random delay
        setTimeout(() => {
            // Get OTP from hidden PHP variable or session
            const otp = '<?php echo $_SESSION["order_otp"] ?? ""; ?>';
            
            // Update sending section
            sendingSection.innerHTML = '<div class="phone-icon">✅</div><div class="sending-text" style="color: #27ae60;">OTP Delivered!</div>';
            
            // Display OTP
            otpDisplay.textContent = otp;
            otpDisplaySection.classList.add('show');
            
            // Show verification form with animation
            setTimeout(() => {
                verificationForm.style.display = 'block';
                verificationForm.classList.add('show');
                
                // Auto-focus input
                document.getElementById('otpInput').focus();
            }, 500);
            
        }, randomDelay);
        
        // Input validation - only numbers allowed
        document.getElementById('otpInput').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
        
        // Auto-submit when 4 digits entered
        document.getElementById('otpInput').addEventListener('keyup', function(e) {
            if (this.value.length === 4) {
                // Small delay to show the input
                setTimeout(() => {
                    this.form.querySelector('button[type="submit"]').click();
                }, 300);
            }
        });
    </script>
</body>
</html>
