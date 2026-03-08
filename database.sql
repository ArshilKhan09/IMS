-- ============================================================
-- INVENTORY MANAGEMENT SYSTEM - DATABASE SCHEMA
-- ============================================================

CREATE DATABASE IF NOT EXISTS inventory_db;
USE inventory_db;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff') DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Suppliers Table
CREATE TABLE IF NOT EXISTS suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150),
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    sku VARCHAR(50) NOT NULL UNIQUE,
    category_id INT,
    supplier_id INT,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    cost_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    quantity INT NOT NULL DEFAULT 0,
    min_stock INT NOT NULL DEFAULT 5,
    unit VARCHAR(30) DEFAULT 'pcs',
    description TEXT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL
);

-- Stock Transactions Table
CREATE TABLE IF NOT EXISTS stock_transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    type ENUM('stock_in', 'stock_out', 'adjustment') NOT NULL,
    quantity INT NOT NULL,
    note TEXT,
    user_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- ============================================================
-- SEED DATA
-- ============================================================

INSERT INTO users (name, email, password, role) VALUES
('Admin User', 'admin@inventory.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
-- Default password: password

INSERT INTO categories (name, description) VALUES
('Electronics', 'Electronic devices and accessories'),
('Stationery', 'Office and school stationery'),
('Furniture', 'Office and home furniture'),
('Clothing', 'Apparel and garments'),
('Food & Beverages', 'Consumable food products');

INSERT INTO suppliers (name, email, phone, address) VALUES
('TechCorp Ltd.', 'supply@techcorp.com', '+91-9876543210', 'Mumbai, Maharashtra'),
('OfficeSupplies Co.', 'info@officesupplies.com', '+91-9123456780', 'Pune, Maharashtra'),
('GlobalTrade Inc.', 'orders@globaltrade.com', '+91-9988776655', 'Delhi, India');

INSERT INTO products (name, sku, category_id, supplier_id, price, cost_price, quantity, min_stock, unit, description) VALUES
('Laptop Dell XPS', 'ELEC-001', 1, 1, 75000.00, 60000.00, 15, 3, 'pcs', '15 inch Dell XPS Laptop'),
('Wireless Mouse', 'ELEC-002', 1, 1, 999.00, 600.00, 50, 10, 'pcs', 'Logitech Wireless Mouse'),
('A4 Paper Ream', 'STAT-001', 2, 2, 350.00, 250.00, 200, 20, 'ream', '500 sheets per ream'),
('Ball Pen (Blue)', 'STAT-002', 2, 2, 10.00, 5.00, 500, 50, 'pcs', 'Reynolds Blue Ball Pen'),
('Office Chair', 'FURN-001', 3, 2, 8500.00, 6000.00, 10, 2, 'pcs', 'Ergonomic Office Chair'),
('USB Hub 4-port', 'ELEC-003', 1, 1, 599.00, 300.00, 30, 5, 'pcs', '4-Port USB 2.0 Hub');
