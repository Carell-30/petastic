-- =====================================================
-- PETASTIC DATABASE SETUP
-- Run this SQL script to create the required tables
-- =====================================================

-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS petastic_db;
USE petastic_db;

-- =====================================================
-- USERS TABLE
-- Stores admin and staff user accounts
-- =====================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'staff',
    full_name VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin user (username: admin, password: admin)
-- Insert single staff account (username: staff, password: staff123)
-- WARNING: Change these passwords in production!
INSERT INTO users (username, password, role, full_name) VALUES 
('admin', 'admin', 'admin', 'Shop Owner'),
('staff', 'staff123', 'staff', 'Staff Employee')
ON DUPLICATE KEY UPDATE username=username;

-- =====================================================
-- PRODUCTS TABLE
-- Stores all pet shop product inventory
-- =====================================================
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(100),
    quantity INT DEFAULT 0,
    price DECIMAL(10,2) DEFAULT 0.00,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample products for testing
INSERT INTO products (name, category, quantity, price) VALUES
('Dog Food Premium 5kg', 'Dog Food', 25, 850.00),
('Cat Litter 10L', 'Cat Supplies', 15, 320.00),
('Pet Shampoo', 'Grooming', 8, 180.00),
('Chew Toys Set', 'Dog Toys', 5, 250.00),
('Fish Food 100g', 'Fish Supplies', 0, 120.00)
ON DUPLICATE KEY UPDATE id=id;

-- =====================================================
-- ACTIVITY LOGS TABLE
-- Tracks all user actions (create, update, delete)
-- =====================================================
CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    action VARCHAR(20) NOT NULL,
    product_name VARCHAR(255),
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- INDEXES FOR BETTER PERFORMANCE
-- =====================================================
CREATE INDEX idx_products_quantity ON products(quantity);
CREATE INDEX idx_products_category ON products(category);
CREATE INDEX idx_activity_created ON activity_logs(created_at);
CREATE INDEX idx_activity_user ON activity_logs(user_id);

-- =====================================================
-- VERIFICATION QUERIES
-- Run these to verify tables were created
-- =====================================================
-- Show all tables
SHOW TABLES;

-- Show table structures
DESCRIBE users;
DESCRIBE products;
DESCRIBE activity_logs;

-- Show sample data
SELECT * FROM users;
SELECT * FROM products;
SELECT COUNT(*) as total_products FROM products;
