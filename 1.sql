-- 1. إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS electronics_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE electronics_db;

-- 2. جدول المستخدمين (شامل كل شروطك: تشفير، نوع المستخدم، والحالة)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL, -- سيتم تخزينه مشفر (Password Encryption)
    gender ENUM('Male', 'Female') NOT NULL,
    image VARCHAR(255) DEFAULT 'default_user.png', -- صورة المستخدم
    birth_date DATE NOT NULL,
    user_type ENUM('admin', 'user') DEFAULT 'user', -- للتفريق بين الأدمن والمستخدم
    status TINYINT(1) DEFAULT 1, -- (1 للنشط، 0 للموقف) لتحقيق شرط "تفعيل الحسابات"
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. جدول الأصناف (لتصنيف المنتجات)
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    category_image VARCHAR(255)
);

-- 4. جدول المنتجات (قسم المنتجات)
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    stock INT DEFAULT 0,
    category_id INT,
    status TINYINT(1) DEFAULT 1, -- (1 معروض / 0 مخفي) كما طلبت
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- 5. جدول السلة (للمرحلة قبل الشراء)
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- 6. جدول الطلبات (الأرشيف النهائي)
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 7. تفاصيل الطلب (المنتجات التي تم شراؤها فعلياً)
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price_at_purchase DECIMAL(10, 2) NOT NULL, -- السعر وقت الشراء
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);
ALTER TABLE order_items ADD COLUMN price DECIMAL(10,2) NOT NULL AFTER quantity;