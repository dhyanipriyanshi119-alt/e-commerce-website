-- Custom Shop Database SQL
-- Run this file in phpMyAdmin or MySQL to create the database and tables

-- Create database
CREATE DATABASE IF NOT EXISTS custom_shop;
USE custom_shop;

-- ============================================
-- USER AUTHENTICATION TABLES
-- ============================================

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- User wishlist table (user-specific wishlist)
CREATE TABLE IF NOT EXISTS user_wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    product_price DECIMAL(10,2) NOT NULL,
    product_image VARCHAR(255),
    category VARCHAR(50),
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- User cart table (user-specific cart)
CREATE TABLE IF NOT EXISTS user_cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    product_price DECIMAL(10,2) NOT NULL,
    product_image VARCHAR(255),
    category VARCHAR(50),
    quantity INT NOT NULL DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Drop existing products table and recreate with category
DROP TABLE IF EXISTS products;

-- Products table with category
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    category VARCHAR(50) NOT NULL,
    stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table (updated with user_id for logged-in users)
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    custom_image VARCHAR(255),
    customer_name VARCHAR(100),
    customer_email VARCHAR(100),
    customer_address TEXT,
    status VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Cart table (for storing cart items temporarily)
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(100) NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Insert sample products with categories and images from the images folder
-- Jeans category
INSERT INTO products (name, description, price, image, category, stock) VALUES
('Classic Jeans', 'Premium quality classic fit jeans', 49.99, 'images/jeans/jeans1.png', 'Jeans', 100),
('Slim Fit Jeans', 'Modern slim fit jeans', 54.99, 'images/jeans/jeans2.png', 'Jeans', 80),
('Relaxed Jeans', 'Comfortable relaxed fit jeans', 44.99, 'images/jeans/jeans3.png', 'Jeans', 75),
('Skinny Jeans', 'Stylish skinny jeans', 52.99, 'images/jeans/jeans4.png', 'Jeans', 60),
('Denim Jacket', 'Classic denim jacket', 79.99, 'images/jeans/jeans5.png', 'Jeans', 40),
('Distressed Jeans', 'Vintage distressed jeans', 59.99, 'images/jeans/jeans6.png', 'Jeans', 50);

-- Summer category (T-shirts)
INSERT INTO products (name, description, price, image, category, stock) VALUES
('Summer T-Shirt', 'Light and comfortable summer t-shirt', 19.99, 'images/summer/tshirt1.png', 'Summer', 150),
('Graphic Tee', 'Bold graphic t-shirt design', 24.99, 'images/summer/tshirt2.png', 'Summer', 120),
('Premium Cotton Tee', '100% premium cotton t-shirt', 29.99, 'images/summer/tshirt3.png', 'Summer', 100),
('V-Neck Tee', 'Classic v-neck t-shirt', 22.99, 'images/summer/tshirt4.png', 'Summer', 130),
('Polo Shirt', 'Elegant polo shirt', 34.99, 'images/summer/tshirt5.png', 'Summer', 80),
('Tank Top', 'Breathable tank top', 15.99, 'images/summer/tshirt6.png', 'Summer', 200);

-- Winter category (Hoodies, Sweaters)
INSERT INTO products (name, description, price, image, category, stock) VALUES
('Winter Hoodie', 'Warm and cozy winter hoodie', 59.99, 'images/winter/hoodie1.png', 'Winter', 90),
('Pullover Hoodie', 'Classic pullover hoodie', 54.99, 'images/winter/hoddie2.png', 'Winter', 85),
('Zip Hoodie', 'Full zip hoodie', 64.99, 'images/winter/hoddie3.png', 'Winter', 70),
('Sweater', 'Comfortable knit sweater', 49.99, 'images/winter/hoddie4.png', 'Winter', 60),
('Fleece Jacket', 'Warm fleece jacket', 74.99, 'images/winter/hoddie5.png', 'Winter', 50),
('Winter Coat', 'Heavy duty winter coat', 129.99, 'images/winter/hoddie6.png', 'Winter', 30);

-- Cosmetics category
INSERT INTO products (name, description, price, image, category, stock) VALUES
('Matte Lipstick', 'Long-lasting matte lipstick', 18.99, 'images/cosmetics/lipstick1.png', 'Cosmetics', 200),
('Red Lipstick', 'Classic red lipstick', 16.99, 'images/cosmetics/lipstick2.png', 'Cosmetics', 180),
('Pink Lipstick', 'Trendy pink lipstick', 17.99, 'images/cosmetics/lipstick3.png', 'Cosmetics', 150),
('Lip Gloss', 'Shiny lip gloss collection', 12.99, 'images/cosmetics/lipgloss1.png', 'Cosmetics', 250),
('Glitter Gloss', 'Glitter lip gloss', 14.99, 'images/cosmetics/lipgloss2.png', 'Cosmetics', 200),
('Nude Gloss', 'Natural nude lip gloss', 13.99, 'images/cosmetics/lipgloss3.png', 'Cosmetics', 220),
('Nail Polish Red', 'Classic red nail polish', 9.99, 'images/cosmetics/nailpolish1.png', 'Cosmetics', 300),
('Nail Polish Pink', 'Trendy pink nail polish', 9.99, 'images/cosmetics/nailpolish2.png', 'Cosmetics', 280),
('Nail Polish Purple', 'Bold purple nail polish', 9.99, 'images/cosmetics/nailpolish3.png', 'Cosmetics', 250),
('Nail Polish Blue', 'Cool blue nail polish', 9.99, 'images/cosmetics/nailpolish4.png', 'Cosmetics', 260);

-- Footwear - Shoes category
INSERT INTO products (name, description, price, image, category, stock) VALUES
('Casual Shoes', 'Comfortable casual shoes', 49.99, 'images/shoes/shoes1.png', 'Footwear', 80),
('Running Shoes', 'Professional running shoes', 79.99, 'images/shoes/shoes2.png', 'Footwear', 60),
('Leather Shoes', 'Formal leather shoes', 99.99, 'images/shoes/shoes3.png', 'Footwear', 50),
('Sports Shoes', 'Lightweight sports shoes', 69.99, 'images/shoes/shoes4.png', 'Footwear', 70),
('Canvas Shoes', 'Breathable canvas shoes', 39.99, 'images/shoes/shoes5.png', 'Footwear', 90),
('Sneakers', 'Classic white sneakers', 59.99, 'images/shoes/shoes6.png', 'Footwear', 85);

-- Footwear - Heels category
INSERT INTO products (name, description, price, image, category, stock) VALUES
('High Heels', 'Elegant high heels', 69.99, 'images/heels/heels1.png', 'Footwear', 75),
('Stiletto Heels', 'Classic stiletto heels', 79.99, 'images/heels/heels2.png', 'Footwear', 60),
('Block Heels', 'Comfortable block heels', 59.99, 'images/heels/heels3.png', 'Footwear', 70),
('Platform Heels', 'Stylish platform heels', 89.99, 'images/heels/heels4.png', 'Footwear', 45),
('Wedge Heels', 'Elegant wedge heels', 74.99, 'images/heels/heels5.png', 'Footwear', 55);
