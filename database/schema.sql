CREATE DATABASE IF NOT EXISTS ecommerce;
USE ecommerce;

-- users and products are temporary.
-- Replace them with the real tables from Member 8 and Member 2 when merging.
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    stock INT NOT NULL DEFAULT 0
);

-- one review per user per product (the UNIQUE key makes "edit review" work)
CREATE TABLE IF NOT EXISTS reviews (
    review_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    rating TINYINT NOT NULL,
    review_text TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_review (user_id, product_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

-- the composite primary key stops duplicate wishlist rows
CREATE TABLE IF NOT EXISTS wishlist (
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, product_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

-- demo data. HASH_HERE is a placeholder: temp_login.php does not need it,
-- but replace it with a real password_hash() value once registration is working
INSERT INTO users (username, email, password_hash, role) VALUES
('admin_demo', 'admin@demo.com', 'HASH_HERE', 'admin'),
('customer_demo', 'customer@demo.com', 'HASH_HERE', 'customer');

INSERT INTO products (name, price, stock) VALUES
('Gaming Laptop 15"', 54999.00, 10),
('Mechanical Keyboard', 2499.00, 25),
('Wireless Mouse', 799.00, 40);
