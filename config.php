<?php
// config.php - Cấu hình toàn cục cho dự án

// Đường dẫn gốc của website (dùng trong link, asset, redirect)
define('BASE_URL', 'http://localhost/cozycorner/');  // Đã đúng với tên folder của bạn

// Folder asset
define('ASSET_URL', BASE_URL . 'assets/');
define('IMG_URL', ASSET_URL . 'img/');
define('ICON_URL', ASSET_URL . 'icon/');

// Thông tin kết nối database (MySQL)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');           // XAMPP mặc định không có pass
define('DB_NAME', 'do_gia_dung'); // Tên DB bạn đã tạo

/**
 * Hàm kết nối database
 * @return mysqli object
 */
function connectDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    // Kiểm tra kết nối
    if ($conn->connect_error) {
        // Trong môi trường production, không nên hiển thị lỗi chi tiết
        // die("Kết nối DB thất bại: " . $conn->connect_error);
        // Thay vào đó: log lỗi và hiển thị thông báo thân thiện
        error_log("DB Connection Error: " . $conn->connect_error);
        die("Hệ thống đang gặp sự cố kết nối cơ sở dữ liệu. Vui lòng thử lại sau!");
    }

    // Set charset để hỗ trợ tiếng Việt đầy đủ
    $conn->set_charset("utf8mb4");

    return $conn;
}

// Khởi động session (nên có ở config để mọi trang đều dùng được)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// (Tùy chọn) Đặt múi giờ cho Việt Nam
date_default_timezone_set('Asia/Ho_Chi_Minh');

// (Tùy chọn) Hàm helper để tạo URL đẹp
function url($path = '') {
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

// (Tùy chọn) Hàm helper hiển thị thông báo session
function showSessionMessage() {
    if (isset($_SESSION['success_message'])) {
        echo '<div class="alert alert-success">' . htmlspecialchars($_SESSION['success_message']) . '</div>';
        unset($_SESSION['success_message']);
    }
    if (isset($_SESSION['error_message'])) {
        echo '<div class="alert alert-danger">' . htmlspecialchars($_SESSION['error_message']) . '</div>';
        unset($_SESSION['error_message']);
    }
}
?>