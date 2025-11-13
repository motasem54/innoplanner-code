-- Database Schema for Accessories E-commerce Website
-- Create Database
CREATE DATABASE IF NOT EXISTS accessories_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE accessories_shop;

-- Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    stock INT DEFAULT 0,
    is_featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    INDEX idx_category (category_id),
    INDEX idx_featured (is_featured)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    phone VARCHAR(20),
    address TEXT,
    is_admin BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Cart Table
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(100) NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_session (session_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    customer_email VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    customer_address TEXT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Order Items Table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(200) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Sample Categories
INSERT INTO categories (name, description, image) VALUES
('الساعات', 'ساعات يد فاخرة وعصرية', 'watches.jpg'),
('المجوهرات', 'مجوهرات ذهبية وفضية', 'jewelry.jpg'),
('النظارات', 'نظارات شمسية وطبية', 'glasses.jpg'),
('الحقائب', 'حقائب يد وحقائب ظهر', 'bags.jpg'),
('الأحزمة', 'أحزمة جلدية وقماشية', 'belts.jpg');

-- Insert Sample Products
INSERT INTO products (category_id, name, description, price, image, stock, is_featured) VALUES
(1, 'ساعة رولكس كلاسيكية', 'ساعة فاخرة من الستانلس ستيل مع حركة أوتوماتيكية', 2500.00, 'watch1.jpg', 10, TRUE),
(1, 'ساعة كاسيو رياضية', 'ساعة رياضية مقاومة للماء مع ميزات متعددة', 150.00, 'watch2.jpg', 25, FALSE),
(2, 'قلادة ذهبية', 'قلادة من الذهب عيار 18 قيراط', 800.00, 'necklace1.jpg', 15, TRUE),
(2, 'أقراط فضية', 'أقراط أنيقة من الفضة الإسترلينية', 120.00, 'earrings1.jpg', 30, FALSE),
(3, 'نظارة شمسية راي بان', 'نظارة شمسية كلاسيكية مع حماية UV400', 350.00, 'glasses1.jpg', 20, TRUE),
(3, 'نظارة شمسية بولارايزد', 'نظارة شمسية رياضية بعدسات مستقطبة', 180.00, 'glasses2.jpg', 35, FALSE),
(4, 'حقيبة يد جلدية', 'حقيبة يد أنيقة من الجلد الطبيعي', 450.00, 'bag1.jpg', 12, TRUE),
(4, 'حقيبة ظهر عملية', 'حقيبة ظهر للاستخدام اليومي مع جيوب متعددة', 200.00, 'bag2.jpg', 40, FALSE),
(5, 'حزام جلدي رجالي', 'حزام من الجلد الأصلي مع إبزيم معدني', 80.00, 'belt1.jpg', 50, FALSE),
(5, 'حزام نسائي أنيق', 'حزام نحيف مع إبزيم ذهبي', 60.00, 'belt2.jpg', 45, FALSE);

-- Insert Sample Admin User
-- Password: admin123 (hashed using password_hash)
INSERT INTO users (username, email, password, full_name, is_admin) VALUES
('admin', 'admin@accessories.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'مدير الموقع', TRUE);
