CREATE DATABASE IF NOT EXISTS shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    price DECIMAL(12,2) NOT NULL DEFAULT 0,
    quantity INT NOT NULL DEFAULT 0,
    category_id INT NOT NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Dữ liệu mẫu
INSERT INTO categories (name) VALUES ('Điện thoại'), ('Laptop');

INSERT INTO products (name, price, quantity, category_id) VALUES
('iPhone 15 Pro',      28990000, 10, 1),
('Samsung Galaxy S24', 22990000, 15, 1),
('MacBook Air M3',     27490000,  5, 2),
('Dell XPS 13',        25990000,  8, 2);
