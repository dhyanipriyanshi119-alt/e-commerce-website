-- JEWELLERY + INR PRICE FIX for custom_shop database
-- Run in phpMyAdmin: Import → Select custom_shop → SQL tab → Paste/Execute

USE custom_shop;

-- 1. BACKUP FIRST: Export → Quick → custom_shop → Go

-- 2. Convert ALL existing prices to INR (x80, rounded)
UPDATE products SET price = ROUND(price * 80);

-- 3. Insert 9 Jewellery products (using existing images)
INSERT INTO products (name, description, price, image, category, stock) VALUES
('Gold Plated Hoop Earrings', 'Elegant everyday hoops', 999, 'images/earing/earing1.png', 'Jewellery', 50),
('Diamond Stud Earrings', 'Sparkling CZ diamond studs', 1299, 'images/earing/earing2.png', 'Jewellery', 40),
('Pearl Drop Earrings', 'Classic pearl drop design', 1499, 'images/earing/earing3.png', 'Jewellery', 35),
('Simple Gold Band Ring', 'Minimalist gold band', 499, 'images/ring/ring1.png', 'Jewellery', 60),
('Diamond Solitaire Ring', 'Elegant solitaire ring', 799, 'images/ring/ring2.png', 'Jewellery', 45),
('Classic Pearl Necklace', 'Timeless single strand', 1999, 'images/necklace/necklace1.png', 'Jewellery', 30),
('Layered Gold Chain', 'Perfect for layering', 2499, 'images/necklace/necklace2.png', 'Jewellery', 25),
('Statement Bib Necklace', 'Bold statement piece', 2999, 'images/necklace/necklace3.png', 'Jewellery', 20),
('Modern Choker Necklace', 'Trendy choker design', 3999, 'images/necklace/necklace4.png', 'Jewellery', 15);

-- 4. Verify: SELECT category, COUNT(*), MIN(price), MAX(price) FROM products GROUP BY category;
-- Expected: Jewellery:9, 499-3999 + others ~799-3999 INR

-- SUCCESS: 48 total products, Jewellery showing in admin/manage_products.php

