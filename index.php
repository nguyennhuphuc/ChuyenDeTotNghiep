<?php
// index.php - Điểm vào chính của website (MVC router đơn giản)

// 1. Include file config (BASE_URL, DB, session, v.v.)
require_once __DIR__ . '/config.php';

// 2. Bắt đầu session nếu chưa có (để dùng $_SESSION cho đăng nhập)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 3. Lấy URL từ query string (?url=...) hoặc mặc định là trang chủ
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : 'home';
$url = filter_var($url, FILTER_SANITIZE_URL);  // Làm sạch URL để tránh tấn công
$segments = explode('/', $url);

// 4. Xác định controller và action
$controllerName = !empty($segments[0]) ? ucfirst($segments[0]) . 'Controller' : 'HomeController';
$action = !empty($segments[1]) ? $segments[1] : 'index';  // Mặc định action là index

// 5. Đường dẫn đến file controller
$controllerFile = __DIR__ . '/controllers/' . $controllerName . '.php';

// 6. Kiểm tra và load controller
if (file_exists($controllerFile)) {
    require_once $controllerFile;

    // Tạo instance controller
    $controller = new $controllerName();

    // Kiểm tra action tồn tại thì gọi, không thì báo lỗi
    if (method_exists($controller, $action)) {
        // Gọi action với tham số nếu có (ví dụ: /product/chitiet/123 → action=chitiet, param=123)
        $params = array_slice($segments, 2);
        call_user_func_array([$controller, $action], $params);
    } else {
        // Action không tồn tại → trang 404
        echo "<h1>404 - Action không tồn tại: $action</h1>";
    }
} else {
    // Controller không tồn tại → trang 404
    //echo "<h1>404 - Controller không tồn tại: $controllerName</h1>";
}

// index.php (hoặc file route chính)
require_once __DIR__ . '/controllers/NewsController.php';

$controller = new NewsController();

// Route đơn giản ví dụ
if ($_SERVER['REQUEST_URI'] == '/DanhMucTinTuc' || $_SERVER['REQUEST_URI'] == '/view/news/DanhMucTinTuc.php') {
    $controller->index();
} else {
    // Các route khác...
}

// index.php (hoặc file route chính)
require_once __DIR__ . '/controllers/ContactController.php';

$controller = new ContactController();

// Route ví dụ cho trang Liên Hệ
if (strpos($_SERVER['REQUEST_URI'], '/LienHe') !== false || $_SERVER['REQUEST_URI'] == '/view/LienHe.php') {
    $controller->index();
} else {
    // Các route khác...
}
?>