-- ============================================================
-- GameLap Store — Database Schema (7 Tables, 3NF)
-- Database Systems Semester Project
-- ============================================================
-- NORMALIZATION PROCESS:
--
-- 1NF: All columns are atomic (no repeating groups, no arrays).
--       Example: product specs (processor, ram, storage) are
--       individual columns, not a single "specs" blob.
--
-- 2NF: Every non-key attribute depends on the ENTIRE primary key.
--       Example: order_items table separates per-item data
--       (quantity, unit_price) from order-level data (order_date,
--       status) which depends only on order_id.
--
-- 3NF: No transitive dependencies.
--       Example: brand_name depends on brand_id, not on product_id.
--       So brand info lives in its own `brands` table, not in `products`.
--       Similarly, category_name is in `categories`, not in `products`.
-- ============================================================

CREATE DATABASE IF NOT EXISTS laptop_store;
USE laptop_store;

-- ============================================================
-- TABLE 1: brands
-- Stores laptop manufacturer/brand information.
-- Eliminates transitive dependency: brand details no longer
-- embedded inside the products table.
-- ============================================================
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS brands;

CREATE TABLE brands (
    brand_id    INT AUTO_INCREMENT PRIMARY KEY,
    brand_name  VARCHAR(100) NOT NULL UNIQUE,
    country     VARCHAR(100) DEFAULT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLE 2: categories
-- Stores product categories (Gaming, Ultrabook, Workstation).
-- Eliminates transitive dependency: category info separated
-- from the products table.
-- ============================================================
CREATE TABLE categories (
    category_id   INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description   TEXT DEFAULT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLE 3: products
-- Full product catalog with specs. Each product belongs to
-- exactly ONE brand (many-to-one) and ONE category (many-to-one).
-- Foreign keys enforce referential integrity.
-- ============================================================
CREATE TABLE products (
    product_id   INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(200) NOT NULL,
    brand_id     INT NOT NULL,
    category_id  INT NOT NULL,
    processor    VARCHAR(100) DEFAULT NULL,
    ram          VARCHAR(50)  DEFAULT NULL,
    storage      VARCHAR(100) DEFAULT NULL,
    gpu          VARCHAR(100) DEFAULT NULL,
    display_size VARCHAR(50)  DEFAULT NULL,
    price        DECIMAL(10,2) NOT NULL,
    stock        INT NOT NULL DEFAULT 10,
    image_url    VARCHAR(500) DEFAULT NULL,
    description  TEXT DEFAULT NULL,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (brand_id)    REFERENCES brands(brand_id)     ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLE 4: customers
-- Stores customer information separately from orders.
-- Eliminates redundancy: customer name, email, phone, address
-- are NOT repeated in every order row.
-- ============================================================
CREATE TABLE customers (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(200) NOT NULL,
    email       VARCHAR(200) NOT NULL UNIQUE,
    phone       VARCHAR(30)  NOT NULL,
    address     TEXT NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLE 5: orders
-- Order header. Each order belongs to exactly ONE customer
-- (many-to-one). Order-level data (date, status) lives here,
-- NOT in order_items. This satisfies 2NF.
-- ============================================================
CREATE TABLE orders (
    order_id    INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    order_date  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status      ENUM('Pending','Processing','Shipped','Delivered','Cancelled') DEFAULT 'Pending',
    total_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLE 6: order_items
-- Line items for each order. Each row links ONE order to ONE
-- product with quantity and unit_price snapshot. This is the
-- key 2NF decomposition: per-item data separated from per-order
-- data.
-- ============================================================
CREATE TABLE order_items (
    item_id    INT AUTO_INCREMENT PRIMARY KEY,
    order_id   INT NOT NULL,
    product_id INT NOT NULL,
    quantity   INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES orders(order_id)     ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLE 7: payments
-- Payment record per order. Separated from orders table to
-- satisfy 3NF: payment method and payment status are
-- independent attributes that don't depend on order status.
-- ============================================================
CREATE TABLE payments (
    payment_id     INT AUTO_INCREMENT PRIMARY KEY,
    order_id       INT NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    amount         DECIMAL(10,2) NOT NULL,
    payment_date   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    payment_status ENUM('Pending','Completed','Failed','Refunded') DEFAULT 'Completed',
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;


-- ============================================================
-- SEED DATA
-- ============================================================

-- Brands
INSERT INTO brands (brand_name, country) VALUES
('Alienware', 'USA'),
('ASUS',      'Taiwan'),
('Acer',      'Taiwan'),
('Lenovo',    'China'),
('MSI',       'Taiwan'),
('Razer',     'USA'),
('HP',        'USA'),
('Gigabyte',  'Taiwan');

-- Categories
INSERT INTO categories (category_name, description) VALUES
('Gaming',      'High-performance laptops designed for gaming'),
('Ultrabook',   'Thin and lightweight laptops for portability');

-- Products (8 laptops)
INSERT INTO products (product_name, brand_id, category_id, processor, ram, storage, gpu, display_size, price, stock, image_url, description) VALUES
('Alienware M18 R2', 1, 1, 'Intel i9-14900HX', '64GB DDR5', '2TB NVMe SSD', 'NVIDIA RTX 4090', '18-inch 240Hz',   2999.00, 10, 'https://images.unsplash.com/photo-1603302576837-37561b2e2302?w=800', '18-inch flagship gaming laptop with top-tier specs and 240Hz display'),
('ASUS ROG G16',     2, 1, 'Intel i9-14900H',  '32GB DDR5', '1TB NVMe SSD', 'NVIDIA RTX 4080', '16-inch 240Hz',   2199.00,  8, 'https://images.unsplash.com/photo-1593642632559-0c6d3fc62b89?w=800', 'Slim gaming laptop with excellent performance and portability'),
('Acer Predator',    3, 1, 'Intel i7-14700HX',  '32GB DDR5', '2TB NVMe SSD', 'NVIDIA RTX 4070', '16-inch 165Hz',   1799.00, 12, 'https://images.unsplash.com/photo-1525547719571-a2d4ac8945e2?w=800', 'Affordable gaming powerhouse with solid specs'),
('Lenovo Legion',    4, 1, 'Intel i9-14900HX',  '32GB DDR5', '2TB NVMe SSD', 'NVIDIA RTX 4080', '16-inch 240Hz',   2499.00,  6, 'https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?w=800', 'Professional-grade gaming laptop with premium build quality'),
('MSI Stealth 17',   5, 2, 'Intel i7-14700H',   '32GB DDR5', '2TB NVMe SSD', 'NVIDIA RTX 4070', '17.3-inch 144Hz', 1999.00,  9, 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800', 'Ultra-thin gaming laptop with elegant design'),
('Razer Blade 18',   6, 1, 'Intel i9-14900HX',  '64GB DDR5', '4TB NVMe SSD', 'NVIDIA RTX 4090', '18-inch 4K',      3299.00,  5, 'https://images.unsplash.com/photo-1629131726692-1accd0c53ce0?w=800', 'Premium 4K gaming laptop with uncompromised specs'),
('HP Omen 16',       7, 1, 'Intel i7-14700HX',  '16GB DDR5', '1TB NVMe SSD', 'NVIDIA RTX 4060', '16.1-inch 165Hz', 1499.00, 15, 'https://images.unsplash.com/photo-1544731612-de7f96afe55f?w=800', 'Budget-friendly gaming laptop with great value'),
('Gigabyte Aorus 15',8, 1, 'Intel i7-14700H',   '16GB DDR5', '1TB NVMe SSD', 'NVIDIA RTX 4060', '15.6-inch 165Hz', 1599.00, 11, 'https://images.unsplash.com/photo-1602080858428-57174f9431cf?w=800', 'Versatile laptop for both gaming and productivity');
