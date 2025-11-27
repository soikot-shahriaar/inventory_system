-- Inventory Management System Database Setup
-- This file creates the necessary database and tables for the inventory system

-- Create database
CREATE DATABASE IF NOT EXISTS inventory_management;
USE inventory_management;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    quantity INT NOT NULL DEFAULT 0,
    price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    sku VARCHAR(50) UNIQUE,
    category VARCHAR(50),
    minimum_stock INT DEFAULT 0,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
);

-- Create indexes for better performance
CREATE INDEX idx_products_name ON products(name);
CREATE INDEX idx_products_category ON products(category);
CREATE INDEX idx_products_quantity ON products(quantity);
CREATE INDEX idx_users_username ON users(username);
CREATE INDEX idx_users_email ON users(email);

-- Insert sample data for testing (optional)
-- Default admin user (password: admin123)
INSERT INTO users (username, email, password_hash, first_name, last_name) VALUES 
('admin', 'admin@inventory.com', '$2y$10$cULYIpSuCV241DfhxI0RHeTowaWcvLBjHNUNG2.3ZmpdZbHEAUyxu', 'Admin', 'User');

-- Sample products
INSERT INTO products (name, description, quantity, price, sku, category, minimum_stock, created_by) VALUES 
('Laptop Computer', 'High-performance laptop for business use', 25, 899.99, 'LAP001', 'Electronics', 5, 1),
('Office Chair', 'Ergonomic office chair with lumbar support', 15, 249.99, 'CHR001', 'Furniture', 3, 1),
('Wireless Mouse', 'Bluetooth wireless mouse with precision tracking', 50, 29.99, 'MOU001', 'Electronics', 10, 1),
('Notebook Set', 'Pack of 5 professional notebooks', 100, 19.99, 'NOT001', 'Stationery', 20, 1),
('Desk Lamp', 'LED desk lamp with adjustable brightness', 30, 79.99, 'LAM001', 'Furniture', 5, 1);

