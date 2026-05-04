# OTP Implementation Plan

## Information Gathered:
- **File:** `pages/otp_verification.php` already exists with full OTP implementation
- **File:** `config.php` has session_start() and sanitize function
- **Current implementation includes:**
  - OTP generation (4-digit random using rand(1000, 9999))
  - Session storage ($_SESSION['order_otp'])
  - Delayed display with animation
  - Validation logic with error messages

## Issues to Fix:
1. Delay is 3-10 seconds (MAX_DELAY = 10000) - need to change to 8000ms per requirement (3-8 seconds)
2. On success, redirects to `delivery_tracking.php` which doesn't exist - should show success message instead
3. Page requires order_placed or last_order_id session - should work standalone for demo

## Plan:

### Step 1: Update OTP Delay (3-8 seconds)
Change JavaScript config:
- MIN_DELAY: 3000 (3 seconds) - already correct
- MAX_DELAY: 10000 → 8000 (8 seconds) - update this

### Step 2: Update Success Action
Change PHP verification to show success message instead of redirect:
- Remove header('Location: delivery_tracking.php');
- Set success message in $verification_result
- Display success message in HTML

### Step 3: Make Page Standalone
Remove redirect requirement for order:
- Allow page to work even without order_placed session
- Use a demo order ID for display

### Step 4: Ensure OTP Display Shows "OTP is being sent..."
- Update animation text to match requirement

## Dependent Files:
- `pages/otp_verification.php` (main file to edit)
- `config.php` (already correct, no changes needed)

## Followup Steps:
- Test OTP page loads without errors
- Verify delay animation works (3-8 seconds)
- Test OTP validation with correct code (should show success)
- Test OTP validation with wrong code (should show error)
