-- Gallery Café Database Schema
-- This file contains the database structure for the Gallery Café application

-- Create database
CREATE DATABASE IF NOT EXISTS cafe_db;
USE cafe_db;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    user_level ENUM('user', 'admin', 'staff') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Food items table
CREATE TABLE IF NOT EXISTS food_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category VARCHAR(100),
    cuisine VARCHAR(100),
    image_url VARCHAR(255),
    availability TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    item_name VARCHAR(255) NOT NULL,
    quantity INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Reservations table
CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    reservation_datetime DATETIME NOT NULL,
    party_size INT NOT NULL,
    special_requests TEXT,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user (password: admin123)
-- Note: Change this password after first login!
INSERT INTO users (name, email, password, user_level) 
VALUES ('Admin', 'admin@gallerycafe.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')
ON DUPLICATE KEY UPDATE email=email;

-- Sample food items (optional - remove if you want to add your own)
INSERT INTO food_items (name, description, price, category, cuisine, image_url) VALUES
('Rice and Curry', 'Traditional Sri Lankan rice and curry with multiple side dishes', 850.00, 'Main Course', 'Sri Lankan', 'images/Rice and Curry.jpeg'),
('Cuttlefish Curry', 'Spicy cuttlefish curry with coconut milk', 1200.00, 'Main Course', 'Sri Lankan', 'images/Cuttlefish Curry.jpeg'),
('Egg Roti', 'Crispy roti filled with eggs and vegetables', 350.00, 'Breakfast', 'Sri Lankan', 'images/Egg Roti .jpeg'),
('Mutton Rolls', 'Deep-fried pastry rolls filled with spiced mutton', 450.00, 'Appetizer', 'Sri Lankan', 'images/Mutton Rolls.jpeg'),
('Americano', 'Classic espresso-based coffee', 400.00, 'Beverage', 'Coffee', 'images/Americano.jpeg'),
('Flat White', 'Smooth espresso with steamed milk', 450.00, 'Beverage', 'Coffee', 'images/Flat White .webp'),
('Mocha', 'Espresso with chocolate and steamed milk', 500.00, 'Beverage', 'Coffee', 'images/Mocha.jpeg'),
('Mojito', 'Refreshing mint and lime cocktail', 550.00, 'Beverage', 'Mocktail', 'images/Mojito.jpeg'),
('Tiramisu', 'Italian coffee-flavored dessert', 650.00, 'Dessert', 'Italian', 'images/Tiramisu.jpeg'),
('Cheesecake', 'Creamy cheesecake with graham cracker crust', 600.00, 'Dessert', 'American', 'images/Cheesecake.jpeg'),
('Apple Pie', 'Classic apple pie with cinnamon', 550.00, 'Dessert', 'American', 'images/Apple Pie .jpeg'),
('Chocolate Chip Cookies', 'Fresh baked chocolate chip cookies', 300.00, 'Dessert', 'American', 'images/Chocolate Chip Cookies.jpeg'),
('Panna Cotta', 'Italian cream dessert with berry sauce', 700.00, 'Dessert', 'Italian', 'images/Panna Cotta.jpeg')
ON DUPLICATE KEY UPDATE name=name;
