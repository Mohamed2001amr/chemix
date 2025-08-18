-- Chemical Hub Database Schema

CREATE DATABASE IF NOT EXISTS chemical_hub;
USE chemical_hub;

-- Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(100) NOT NULL,
    stock_quantity INT NOT NULL DEFAULT 0,
    image_url VARCHAR(255),
    model3D_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    user_type ENUM('admin', 'customer') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Remember Me Tokens Table
CREATE TABLE IF NOT EXISTS remember_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token VARCHAR(255) NOT NULL,
    expiry DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    order_status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order Items Table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
);

-- Add contact_messages table
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `read` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Default Admin User
INSERT INTO users (username, email, password, user_type) 
VALUES ('admin', 'admin@chemicalhub.com', '$2y$10$8Rv0aU5tGT3L4xJoQXnM8.A/dSbqv4kM6jXs/KY3xVzSx2QcRHoT2', 'admin');
-- Default password is 'admin123' (hashed with bcrypt)

-- Insert Sample Categories
INSERT INTO categories (name, description) VALUES
('Organic Compounds', 'Carbon-based chemical compounds'),
('Inorganic Compounds', 'Chemical compounds not primarily containing carbon-hydrogen bonds'),
('Laboratory Equipment', 'Tools and equipment for chemical laboratories'),
('Acids & Bases', 'Chemicals with specific pH properties'),
('Solvents', 'Substances that dissolve solutes');

-- Insert Sample Products
INSERT INTO products (name, description, price, category, stock_quantity, image_url) VALUES
('Sodium Hydroxide', 'High purity sodium hydroxide pellets (NaOH)', 29.99, 'Inorganic Compounds', 100, 'sodium_hydroxide.jpg'),
('Sulfuric Acid', '98% concentrated sulfuric acid (H2SO4)', 45.50, 'Acids & Bases', 50, 'sulfuric_acid.jpg'),
('Methanol', 'HPLC grade methanol solvent (CH3OH)', 32.75, 'Solvents', 200, 'methanol.jpg'),
('Laboratory Glassware Set', 'Complete set of borosilicate glassware for chemistry labs', 159.99, 'Laboratory Equipment', 25, 'glassware_set.jpg'),
('Benzene', 'Pure benzene solvent (C6H6)', 38.25, 'Organic Compounds', 75, 'benzene.jpg'),
('Hydrochloric Acid', '37% concentrated hydrochloric acid (HCl)', 27.99, 'Acids & Bases', 80, 'hydrochloric_acid.jpg'),
('Digital pH Meter', 'Professional digital pH meter with calibration solution', 89.99, 'Laboratory Equipment', 30, 'ph_meter.jpg'),
('Acetone', 'Pure acetone solvent (C3H6O)', 24.50, 'Solvents', 150, 'acetone.jpg'); 