# New Features Implementation Plan - Custom Shop

## Information Gathered

### Current Project Structure:
1. **config.php** - Session and database configuration
2. **pages/cart.php** - Shopping cart with checkout form already implemented
3. **pages/process_order.php** - Order processing (saves to database, clears cart)
4. **admin/view_orders.php** - Admin order management with status updates
5. **pages/add_to_cart.php** - Add to cart functionality with static product data
6. **index.php** - Main page with product grid (JavaScript-based rendering)
7. **database.sql** - Database schema with orders table

### Existing Features:
- ✅ Cart system (session-based)
- ✅ Checkout form in cart.php (name, mobile, address, payment method)
- ✅ Order processing (saves to MySQL orders table)
- ✅ Order status management (admin)
- ✅ Add to cart functionality

---

## Plan

### 1. WISHLIST SYSTEM ❤️

**Files to create:**
- `pages/add_to_wishlist.php` - Backend to add/remove from wishlist
- `pages/wishlist.php` - Wishlist display page

**Changes needed:**
- Update `index.php` - Add "Add to Wishlist" button on each product card

**Implementation:**
- Use PHP SESSION for wishlist storage (array of product_id, name, price, image)
- Wishlist in session: `$_SESSION['wishlist'][] = ['product_id' => X, 'name' => '...', 'price' => X, 'image' => '...']`

---

### 2. CHECKOUT SYSTEM 💳 (Already exists in cart.php!)

**Existing:**
- Checkout form already in cart.php (name, mobile, address)
- Payment methods UI (COD, Online) already implemented
- process_order.php handles order placement

**Enhancement needed:**
- Make order tracking work properly by saving complete order info to orders table

**Database update:**
- Add customer_mobile field to orders table (if missing)

---

### 3. ORDER TRACKING SYSTEM 📦

**Files to create:**
- `pages/order.php` - User order history page

**Changes needed:**
- Update `pages/process_order.php` - Save complete order with customer info and order_id
- Use SESSION for order history or improved database storage

**Implementation:**
- Create new table or use enhanced orders storage
- Order data includes: order_id, customer_name, mobile, address, products list, total, status

---

## Detailed Step-by-Step Implementation

### Step 1: Create wishlist backend (add_to_wishlist.php)
- Handle add/remove requests
- Return JSON response
- Prevent duplicates

### Step 2: Create wishlist page (wishlist.php)
- Display wishlist products
- "Remove from wishlist" button for each item
- "Add to Cart" button for each item

### Step 3: Update index.php
- Add wishlist button to product cards
- Add wishlist icon to header

### Step 4: Update order tracking
- Ensure process_order.php saves complete order info
- Create order.php page for order history
- Show order_id, products, total, status

---

## Current Issue Identified:

The existing order system in process_order.php tries to insert orders but may fail if the orders table schema doesn't match. Need to ensure:
1. Mobile number field exists
2. Order grouping works properly
3. Order ID is returned for tracking

**Solution:**
- Modify process_order.php to save a complete order record (with all items in one order)
- Use session for order history as backup

---

## Files to Edit/Create:

### New Files:
1. `pages/add_to_wishlist.php` - Add to wishlist handler
2. `pages/wishlist.php` - Wishlist page
3. `pages/order.php` - Order history/tracking page

### Modified Files:
1. `index.php` - Add wishlist buttons
2. `config.php` - Add wishlist helper functions (optional)
3. `pages/process_order.php` - Fix order save, add order_id tracking

---

## Followup Steps:

1. Test wishlist functionality
2. Test checkout flow
3. Test order tracking page
4. Verify admin can see orders with status

This plan adds all three requested features while keeping existing cart system intact.
