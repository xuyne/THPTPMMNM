-- Chạy file này trong Laragon > Database để khởi tạo CSDL

CREATE DATABASE IF NOT EXISTS my_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE my_store;

-- Tạo bảng danh mục
CREATE TABLE IF NOT EXISTS category (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT
);

-- Tạo bảng sản phẩm
CREATE TABLE IF NOT EXISTS product (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    category_id INT,
    FOREIGN KEY (category_id) REFERENCES category(id) ON DELETE CASCADE
);

-- Dữ liệu mẫu cho category
INSERT INTO category (name, description) VALUES
('Điện thoại', 'Danh mục các loại điện thoại'),
('Laptop', 'Danh mục các loại laptop'),
('Máy tính bảng', 'Danh mục các loại máy tính bảng'),
('Phụ kiện', 'Danh mục phụ kiện điện tử'),
('Thiết bị âm thanh', 'Danh mục loa, tai nghe, micro');

-- Dữ liệu mẫu cho product
INSERT INTO product (name, description, price, category_id) VALUES
('iPhone 15 Pro Max', 'Điện thoại Apple cao cấp, chip A17 Pro, camera 48MP', 35000000, 1),
('Samsung Galaxy S24', 'Điện thoại Android hàng đầu, màn hình Dynamic AMOLED', 22000000, 1),
('MacBook Pro M3', 'Laptop Apple chip M3, màn hình Liquid Retina 14 inch', 55000000, 2),
('Dell XPS 15', 'Laptop Windows cao cấp, màn hình OLED 4K', 45000000, 2),
('iPad Pro M2', 'Máy tính bảng Apple chip M2, màn hình Liquid Retina XDR', 28000000, 3),
('AirPods Pro', 'Tai nghe không dây chống ồn chủ động', 7000000, 5);
