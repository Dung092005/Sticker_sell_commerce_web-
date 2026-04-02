-- Tiji Shop Database Setup
-- Run this SQL in MySQL Workbench

CREATE DATABASE IF NOT EXISTS sticker_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE sticker_shop;

-- Admins table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    image VARCHAR(255) DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    image VARCHAR(255) DEFAULT NULL,
    description TEXT,
    price DECIMAL(10, 0) NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Create default admin account (username: admin, password: admin123)
INSERT INTO admins (username, password_hash) VALUES 
('admin', '$2y$10$bH4B5ScivA3S5QP98eGsWOMik1LfVA04NFa32s5zKkHoDVSlHNPTu');

-- Sample categories
INSERT INTO categories (name, slug, image) VALUES 
('Cute Animals', 'cute-animals', NULL),
('Flowers', 'flowers', NULL),
('Food & Drinks', 'food-drinks', NULL),
('Quotes', 'quotes', NULL);

-- Sample products
INSERT INTO products (category_id, name, slug, image, description, price) VALUES 
(1, 'Cute Cat Sticker', 'cute-cat-sticker', NULL, 'Sticker mèo dễ thương, phù hợp trang trí laptop, điện thoại.', 15000),
(1, 'Happy Dog Sticker', 'happy-dog-sticker', NULL, 'Sticker chó vui vẻ, chất liệu vinyl chống nước.', 12000),
(2, 'Rose Bouquet', 'rose-bouquet', NULL, 'Sticker bó hoa hồng lãng mạn.', 18000),
(2, 'Sunflower Field', 'sunflower-field', NULL, 'Sticker cánh đồng hoa hướng dương tươi sáng.', 20000),
(3, 'Bubble Tea', 'bubble-tea', NULL, 'Sticker trà sữa trân châu siêu cute.', 10000),
(3, 'Pizza Slice', 'pizza-slice', NULL, 'Sticker miếng pizza hấp dẫn.', 8000),
(4, 'Stay Positive', 'stay-positive', NULL, 'Sticker quote tích cực, truyền cảm hứng.', 15000),
(4, 'Dream Big', 'dream-big', NULL, 'Sticker quote ước mơ lớn.', 15000);
