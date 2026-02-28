-- =============================================
-- Online Shop Database
-- Institution: Takoradi Technical University
-- Department: Computer Science
-- =============================================

CREATE DATABASE IF NOT EXISTS online_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE online_shop;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    image VARCHAR(255)
) ENGINE=InnoDB;

-- Real Products
INSERT INTO products (name, price, description, image) VALUES
('Wireless Headphones', 89.99, 'Premium noise-cancelling wireless headphones with 30-hour battery life and superior sound quality.', 'assets/images/wireless-headphones.jpg'),
('Smart Watch Pro', 199.99, 'Advanced smartwatch with health tracking, GPS, and 7-day battery. Compatible with iOS and Android.', 'assets/images/smart-watch_pro.jpg'),
('Gaming Keyboard', 59.99, 'Mechanical RGB gaming keyboard with customizable backlighting and ultra-responsive keys.', 'assets/images/gaming-keyboard.jpg'),
('Portable Speaker', 49.99, 'Waterproof Bluetooth speaker with 360° sound and 12-hour playtime. Perfect for outdoor use.', 'assets/images/portable-speaker.jpg'),
('USB-C Hub 7-in-1', 39.99, 'Multifunctional USB-C hub with HDMI, USB 3.0, SD card reader, and 100W power delivery.', 'assets/images/usb-c-hub-7-in-1.jpg'),
('Laptop Stand', 29.99, 'Ergonomic adjustable aluminum laptop stand compatible with all laptops 10-17 inches.', 'assets/images/laptop-stand.jpg');