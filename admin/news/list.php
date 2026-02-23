<?php
// admin/news/list.php
require_once __DIR__ . '/../../config.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

$conn = connectDB();
// Đổi DESC thành ASC để ID từ thấp → cao (cũ nhất ở trên)
$result = $conn->query("SELECT * FROM news ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Tin tức - Admin Cozy Corner</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin.css">
</head>
<body>
    <?php require_once __DIR__ . '/../includes/admin_header.php'; ?>

    <h2>Quản lý Tin tức</h2>

    <a href="add.php" class="btn btn-success" style="display: inline-block; padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; margin-bottom: 20px;">Thêm tin tức mới</a>

    <?php if ($result->num_rows > 0): ?>
        <table class="admin-table">
            <tr>
                <th>ID</th>
                <th>Ảnh</th>
                <th>Tiêu đề</th>
                <th>Lượt xem</th>
                <th>Trạng thái</th>
                <th>Ngày tạo</th>
                <th>Hành động</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td>
                        <?php if ($row['anh']): ?>
                            <img src="<?= BASE_URL ?>uploads/<?= htmlspecialchars($row['anh']) ?>" alt="" width="80">
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row['tieu_de']) ?></td>
                    <td><?= $row['luot_xem'] ?></td>
                    <td><?= $row['trang_thai'] ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                    <td class="admin-action">
                        <a href="edit.php?id=<?= $row['id'] ?>" class="edit">Sửa</a>
                        <a href="delete.php?id=<?= $row['id'] ?>" class="delete" onclick="return confirm('Xóa tin tức này?')">Xóa</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>Chưa có tin tức nào.</p>
    <?php endif; ?>

    <?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
</body>
</html>