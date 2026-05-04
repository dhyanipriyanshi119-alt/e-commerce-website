# CustomShop – E-commerce Website
## MCA Final Year Project Summary Report

---

## 1. Project Title
**CustomShop – E-commerce Website**

---

## 2. Introduction

CustomShop is a full-featured e-commerce website developed as an MCA final year project. It allows users to browse products, add items to cart, place orders, and track their deliveries in real-time. The system also includes an admin panel for managing products and orders. One unique feature is the OTP (One-Time Password) login system that provides secure authentication for users, and an order tracking system with animated map visualization to show delivery progress.

---

## 3. Problem Statement

Traditional e-commerce websites often lack secure authentication methods and user-friendly order tracking features. Customers face issues like:
- Insecure password-based login systems
- Complex order tracking without visual feedback
- Limited admin control over products and orders
- No personalization options for users

This project addresses these problems by implementing OTP-based login for enhanced security and an interactive map-based order tracking system for better user experience.

---

## 4. Objectives of the Project

- To develop a secure e-commerce platform with OTP-based user authentication
- To provide a user-friendly interface for browsing and purchasing products
- To implement a shopping cart and wishlist feature for users
- To create an order tracking system with animated map visualization
- To build an admin panel for managing products and orders efficiently
- To simulate payment processing for demonstration purposes

---

## 5. Scope of the Project

**User Features:**
- User registration and login with OTP verification
- Product browsing by category
- Add to cart and wishlist functionality
- Order placement and payment simulation
- Order tracking with map animation

**Admin Features:**
- Add, edit, and delete products
- View and manage customer orders
- Dashboard overview

---

## 6. Technologies Used

| Component | Technology |
|-----------|-------------|
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP |
| Database | MySQL |
| Server | XAMPP (Apache) |

---

## 7. Key Features

### 7.1 User Registration & OTP Login
- Users can register with their details
- Login via OTP sent to registered mobile/email
- Secure authentication without password记忆

### 7.2 Product Listing
- Products displayed in categories (cosmetics, shoes, summer wear, winter wear, jeans, heels)
- Each product shows image, name, price, and description
-filter and search functionality

### 7.3 Add to Cart
- Users can add multiple products to cart
- Cart shows quantity and total price
- Option to update quantity or remove items

### 7.4 Order Placement
- Checkout process to confirm order
- Order details saved in database
- Order confirmation displayed to user

### 7.5 Payment Simulation
- Simulated payment gateway (no real transaction)
- Success/failure messages displayed
- Order status updated after payment

### 7.6 Order Tracking with Map Animation
- Interactive map showing delivery route
- Animated marker moving from warehouse to delivery location
- Real-time status updates (Processing → Shipped → Out for Delivery → Delivered)

### 7.7 Admin Panel
- Dashboard with order statistics
- Product management (add, edit, delete)
- Order management (view status, update)
- Sales overview

---

## 8. System Overview

The CustomShop e-commerce system works as follows:

1. **User Registration:** User signs up with mobile/email and receives OTP for verification
2. **Login:** User enters OTP to authenticate and access the platform
3. **Browse Products:** User views products by category on the homepage
4. **Add to Cart:** User selects products and adds them to cart
5. **Checkout:** User reviews cart, enters delivery details, and places order
6. **Payment:** User simulates payment and receives confirmation
7. **Order Tracking:** User can track order status with animated map
8. **Admin Management:** Admin manages products and monitors orders

**Database Structure:**
- Users table (id, name, email, phone, password)
- Products table (id, name, category, price, image, description)
- Orders table (id, user_id, total, status, date)
- Order_items table (id, order_id, product_id, quantity, price)

---

## 9. Expected Outcome

- A fully functional e-commerce website with OTP authentication
- User-friendly interface for shopping and order management
- Interactive order tracking with map animation
- Efficient admin panel for product and order management
- Demonstration of complete e-commerce workflow

---

## 10. Conclusion

CustomShop is a comprehensive e-commerce solution developed as an MCA final year project. It successfully incorporates all essential e-commerce features including secure OTP login, product browsing, shopping cart, order placement, payment simulation, and interactive order tracking with map animation. The admin panel provides complete control over products and orders. This project demonstrates practical implementation of web development skills using PHP, MySQL, HTML, CSS, and JavaScript.

---

*Submitted for MCA Final Year Project Evaluation*
