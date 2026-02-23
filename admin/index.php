<?php
// admin/index.php
require_once __DIR__ . '/includes/admin_header.php';

// Giả lập thống kê (sau này lấy từ DB)
$total_products = 150;
$total_news = 45;
$total_orders = 320;
$total_users = 850;
?>

<h2>Dashboard</h2>

<div class="admin-stats">
    <div class="stat-box">
        <h3>Tổng sản phẩm</h3>
        <div class="number"><?= $total_products ?></div>
    </div>
    <div class="stat-box">
        <h3>Tổng tin tức</h3>
        <div class="number"><?= $total_news ?></div>
    </div>
    <div class="stat-box">
        <h3>Đơn hàng hôm nay</h3>
        <div class="number"><?= $total_orders ?></div>
    </div>
    <div class="stat-box">
        <h3>Người dùng đăng ký</h3>
        <div class="number"><?= $total_users ?></div>
    </div>
</div>

<div class="admin-card">
    <h2>Hoạt động gần đây</h2>
    <p>Chưa có hoạt động nào được ghi nhận. (Sau này hiển thị log thêm/sửa/xóa)</p>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>