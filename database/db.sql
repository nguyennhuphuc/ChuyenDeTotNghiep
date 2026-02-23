-- Nếu bạn muốn xóa sạch và tạo lại từ đầu (CẨN THẬN, chỉ dùng khi test)
-- DROP DATABASE IF EXISTS do_gia_dung;

CREATE DATABASE IF NOT EXISTS do_gia_dung CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE do_gia_dung;

-- Bảng admins (quản trị viên)
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    ho_ten VARCHAR(100),
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng users (khách hàng)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ho_ten VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    mat_khau VARCHAR(255) NOT NULL,
    so_dien_thoai VARCHAR(20),
    dia_chi TEXT,
    gioi_tinh ENUM('Anh', 'Chị') DEFAULT 'Anh',
    ngay_sinh DATE,
    avatar VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng products (sản phẩm) - ĐÃ THÊM CỘT trang_thai
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_sp VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE DEFAULT NULL,
    gia DECIMAL(12,2) NOT NULL,
    gia_cu DECIMAL(12,2) DEFAULT NULL,
    mo_ta TEXT,
    anh VARCHAR(255) DEFAULT NULL,
    danh_muc ENUM('Chao', 'Noi', 'Chen', 'Thot', 'DoDien', 'Dao', 'NoiDien') NOT NULL,
    so_luong_ton INT DEFAULT 100,
    luot_ban INT DEFAULT 0,
    luot_xem INT DEFAULT 0,
    trang_thai ENUM('HienThi', 'An', 'HetHang') DEFAULT 'HienThi',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng orders (đơn hàng)
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    tong_tien DECIMAL(12,2) NOT NULL,
    dia_chi_giao TEXT NOT NULL,
    trang_thai ENUM('ChoXacNhan', 'DangGiao', 'HoanThanh', 'Huy') DEFAULT 'ChoXacNhan',
    ghi_chu TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Bảng order_details (chi tiết đơn hàng)
CREATE TABLE IF NOT EXISTS order_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    so_luong INT NOT NULL,
    gia DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Bảng news (tin tức)
CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tieu_de VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE DEFAULT NULL,
    noi_dung TEXT NOT NULL,
    anh VARCHAR(255) DEFAULT NULL,
    luot_xem INT DEFAULT 0,
    trang_thai ENUM('HienThi', 'An') DEFAULT 'HienThi',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng contacts (liên hệ)
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ho_ten VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    so_dien_thoai VARCHAR(20),
    noi_dung TEXT NOT NULL,
    trang_thai ENUM('ChuaDoc', 'DaDoc') DEFAULT 'ChuaDoc',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Dữ liệu mẫu (test)

-- Admin mẫu (username: admin, password: 123456 - hash an toàn)
INSERT IGNORE INTO admins (username, password, ho_ten, email) 
VALUES ('admin', '$2y$10$J0z8z0z0z0z0z0z0z0z0zO0z0z0z0z0z0z0z0z0z0z0z0z0z0z0z0', 'Admin Cozy', 'admin@cozycorner.vn');

-- User mẫu
INSERT IGNORE INTO users (ho_ten, email, mat_khau) 
VALUES ('Phúc Test', 'phuc@test.com', '$2y$10$J0z8z0z0z0z0z0z0z0z0zO0z0z0z0z0z0z0z0z0z0z0z0z0z0z0z0');
