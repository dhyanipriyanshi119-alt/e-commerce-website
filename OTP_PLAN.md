# OTP Delivery Confirmation System - Implementation Plan

## Information Gathered

### Current Order Flow:
- `pages/cart.php` → User fills checkout form
- `pages/process_order.php` → Processes order, saves to DB, shows success with "Track Order" button
- `pages/order.php` → Displays all orders with tracking status directly

### Session Variables Used:
- `$_SESSION['cart']` - Cart items
- `$_SESSION['last_order_id']` - Last order ID
- `$_SESSION['last_order_name']` - Customer name
- `$_SESSION['last_order_mobile']` - Customer mobile
- `$_SESSION['order_placed']` - Order placed flag

---

## Plan

### Files to Create:
1. **pages/otp_verification.php** - Main OTP verification page (with random delay simulation)
2. **pages/delivery_tracking.php** - Fake delivery tracking page with map simulation

### Files to Modify:
1. **pages/process_order.php** - Change redirect from "Track Order" button to auto-redirect to OTP page

### Implementation Details:

#### 1. OTP Generation (Fake/Simulation):
- Generate random 4-digit OTP: `rand(1000, 9999)`
- Store in `$_SESSION['order_otp']`
- Store order ID in `$_SESSION['otp_order_id']`

#### 2. Random OTP Delay Effect:
- JavaScript `setTimeout` with random delay (3000-10000ms)
- Show "Waiting for OTP..." animation
- Display "OTP sent to your registered mobile number" message

#### 3. OTP Verification:
- Input field for 4-digit OTP
- Compare with session OTP
- If correct: Show success, redirect to delivery tracking
- If wrong: Show error message

#### 4. Delivery Tracking Animation:
- Fake map visualization (CSS/Canvas)
- Progress bar showing 10-minute fake delivery
- Status updates: "Processing" → "Shipped" → "Out for Delivery" → "Delivered"

---

## Execution Steps:

### Step 1: Create OTP Verification Page
- File: `pages/otp_verification.php`
- Features:
  - Generate and store OTP in session on page load
  - Display "Sending OTP..." with random delay animation
  - Show actual OTP (for demo purposes) after delay
  - Input field + Submit button
  - Validation logic

### Step 2: Modify Process Order Page
- Change the success page to redirect to OTP verification
- Remove direct "Track Order" button (or make it go to OTP first)

### Step 3: Create Delivery Tracking Page
- File: `pages/delivery_tracking.php`
- Features:
  - Map simulation (CSS-based)
  - 10-minute countdown/progress animation
  - Status updates every ~2.5 minutes
  - Final "Delivered" state

---

## Follow-up Steps:
1. Test the OTP flow: Place order → OTP verification → Tracking
2. Ensure session variables are properly cleared
3. Test error handling for wrong OTP
