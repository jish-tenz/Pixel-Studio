-- ============================================================
-- pixel_studio.sql  —  Database setup for Pixel Studio
-- Run this in phpMyAdmin or MySQL CLI before using the site
-- ============================================================

-- Create and select the database
CREATE DATABASE IF NOT EXISTS pixel_studio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pixel_studio;

-- ── CATEGORIES TABLE ──────────────────────────────────────
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;

CREATE TABLE categories (
    categoryID   INT          NOT NULL AUTO_INCREMENT,
    categoryName VARCHAR(100) NOT NULL,
    PRIMARY KEY (categoryID)
) ENGINE=InnoDB;

-- Three categories (as required by assignment)
INSERT INTO categories (categoryName) VALUES
    ('UI/UX Design'),
    ('Branding'),
    ('Web Development');

-- ── PRODUCTS TABLE ────────────────────────────────────────
CREATE TABLE products (
    productID   INT           NOT NULL AUTO_INCREMENT,
    categoryID  INT           NOT NULL,
    productCode VARCHAR(20)   NOT NULL,
    productName VARCHAR(150)  NOT NULL,
    listPrice   DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (productID),
    FOREIGN KEY (categoryID) REFERENCES categories(categoryID)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Sample data — design studio products/services
INSERT INTO products (categoryID, productCode, productName, listPrice) VALUES
    -- UI/UX Design (categoryID = 1)
    (1, 'UIUX-001', 'Mobile App UX Package',        2500.00),
    (1, 'UIUX-002', 'Website UI Design (5 pages)',   1800.00),
    (1, 'UIUX-003', 'Wireframe & Prototype Kit',      950.00),
    (1, 'UIUX-004', 'Usability Testing Report',       650.00),

    -- Branding (categoryID = 2)
    (2, 'BRND-001', 'Full Brand Identity Package',   3500.00),
    (2, 'BRND-002', 'Logo Design (3 concepts)',      1200.00),
    (2, 'BRND-003', 'Brand Guidelines Document',      800.00),
    (2, 'BRND-004', 'Social Media Kit (10 templates)', 600.00),

    -- Web Development (categoryID = 3)
    (3, 'WDEV-001', 'Full Website Build (6 pages)',  4500.00),
    (3, 'WDEV-002', 'PHP + MySQL Web App',           6000.00),
    (3, 'WDEV-003', 'Bootstrap Responsive Redesign', 2800.00),
    (3, 'WDEV-004', 'Website Maintenance (monthly)', 350.00);

-- ── USERS TABLE ───────────────────────────────────────────
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    userID    INT          NOT NULL AUTO_INCREMENT,
    fullName  VARCHAR(100) NOT NULL,
    email     VARCHAR(100) NOT NULL UNIQUE,
    password  VARCHAR(255) NOT NULL,
    createdAt TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (userID)
) ENGINE=InnoDB;

-- Verify products data
SELECT p.productID, p.productCode, p.productName, p.listPrice, c.categoryName
FROM products p
JOIN categories c ON p.categoryID = c.categoryID
ORDER BY c.categoryName, p.productName;
