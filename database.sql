CREATE DATABASE pos_app;
USE pos_app;

-- Tabel user
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255)
);

-- Tabel penjualan
CREATE TABLE sales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100),
    price INT,
    quantity INT,
    total INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);