# Order Tracking Flow Fix - TODO

## Task: Fix and implement complete Order Tracking flow

### Issues to Fix:
1. process_order.php - Track Order goes to order.php instead of otp_verification.php
2. order.php - Missing Track Order button on each order card
3. order_tracking.php - Missing fake map animation with animated bike/scotty boy
4. otp_verification.php - Ensure OTP displays correctly

---

## TODO List:

- [ ] STEP 1: Fix process_order.php - Redirect to otp_verification.php
- [ ] STEP 2: Fix order.php - Add Track Order button to each order
- [ ] STEP 3: Enhance order_tracking.php - Add fake map with animated delivery icon
- [ ] STEP 4: Test the complete flow

---

## Implementation Notes:
- Fake map: Use CSS/JS to create animated route from warehouse to destination
- Animated delivery icon: Use bike emoji or custom SVG that moves along the route
- Progress: 10 minutes fake simulation (faster for demo - 30-60 seconds)
- Status updates: Packed → Shipped → Out for Delivery → Near Location → Delivered
