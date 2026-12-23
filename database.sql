CREATE DATABASE IF NOT EXISTS shopease CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shopease;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    name VARCHAR(160) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    image_url VARCHAR(500) DEFAULT NULL,
    active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;

INSERT IGNORE INTO categories (id, name) VALUES
(1, 'Electronics'), (2, 'Fashion'), (3, 'Home & Kitchen'),
(4, 'Books'), (5, 'Sports & Fitness'), (6, 'Beauty');

INSERT INTO products (category_id, name, description, price, stock, image_url) VALUES
(1, 'Wireless Headphones', 'Comfortable wireless headphones for music, calls and everyday use.', 1499.00, 25, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=900&q=80'),
(1, 'Smart Watch', 'A stylish smart watch for activity tracking and notifications.', 2299.00, 18, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=900&q=80'),
(1, 'Bluetooth Speaker', 'Portable speaker for clear sound at home or outdoors.', 999.00, 30, 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?auto=format&fit=crop&w=900&q=80'),
(2, 'Casual Sneakers', 'Everyday sneakers designed for comfort and a clean look.', 1799.00, 20, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=900&q=80'),
(2, 'Classic Backpack', 'A practical backpack for college, work and travel.', 1199.00, 22, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=900&q=80'),
(3, 'Ceramic Coffee Set', 'A simple ceramic cup set for your kitchen and dining table.', 799.00, 15, 'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?auto=format&fit=crop&w=900&q=80'),
(3, 'Desk Lamp', 'A minimal desk lamp for study and work spaces.', 899.00, 16, 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=900&q=80'),
(4, 'The Art of Learning', 'An inspiring book about curiosity, learning and personal growth.', 399.00, 40, 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=900&q=80'),
(5, 'Yoga Mat', 'A non-slip mat for yoga, stretching and home workouts.', 699.00, 28, 'https://images.unsplash.com/photo-1592432678016-e910b452f9a2?auto=format&fit=crop&w=900&q=80'),
(6, 'Daily Care Kit', 'A handy everyday personal-care essentials kit.', 549.00, 19, 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=900&q=80');
