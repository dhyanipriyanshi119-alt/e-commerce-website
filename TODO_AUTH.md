# TODO - User Authentication System Implementation

## Phase 1: Database Updates
- [x] Update database.sql with users, user_wishlist, user_cart tables
- [x] Add user_id column to orders table

## Phase 2: Authentication Pages
- [x] Create pages/auth.php - Common auth functions
- [x] Create pages/register.php - Registration form
- [x] Create pages/login.php - Login form
- [x] Create pages/logout.php - Logout handler

## Phase 3: Wishlist System Update
- [x] Update pages/add_to_wishlist.php - DB save option
- [x] Update pages/wishlist.php - DB read option

## Phase 4: Cart System Update
- [ ] Update pages/add_to_cart.php - DB save option (optional)
- [ ] Update pages/cart.php - DB read option (optional)

## Phase 5: Order System Update
- [ ] Update pages/process_order.php - Add user_id (optional)

## Phase 6: UI Updates
- [x] Update index.php header - Login/Register buttons
- [x] Update pages/wishlist.php header
- [ ] Update pages/cart.php header (optional)
- [ ] Update pages/order.php - Add login protection (optional)

## Phase 7: Testing
- [ ] Test registration
- [ ] Test login/logout
- [ ] Test wishlist persistence
- [ ] Test cart persistence
- [ ] Test order linking
