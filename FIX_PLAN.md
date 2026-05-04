# E-Commerce Fix Plan

**Status: Approved & In Progress**

## Information Gathered
- index.php: Structure restored, nav links fixed, no Jewellery, 4 categories (Summer, Winter, Cosmetics, Footwear), CSS linked, Bootstrap not needed (custom CSS comprehensive), JS intact.
- assets/css/style.css: Comprehensive modern styles - no changes needed.
- pages/cart.php, pages/products.php: Clean PHP, proper ₹ prices, no backslashes.
- admin/, pages/: No backslash issues (search returned 0).
- pages/ has 14 PHP files - all clean.
- No PHP syntax errors.

## Plan
1. **index.php**:
   - Fix remaining category section \" → ".
   - Remove Jewellery nav link completely.
   - Add Bootstrap CDN.
   - Ensure 4 categories only.

2. **Database**:
   - Run SQL to set prices 1000-3000 INR.

3. **pages/products.php, cart.php**: Already good.

4. **Global**: No other backslashes.

## Dependent Files
- index.php (main)
- database.sql (prices)

## Followup
- Syntax check
- Run XAMPP, test http://localhost/custom_shop/
- Verify 4 categories, no Jewellery, proper UI, ₹ prices.

Proceeding with final fixes.

