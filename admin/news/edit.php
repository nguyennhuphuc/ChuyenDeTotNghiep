<?php
// admin/news/edit.php
require_once __DIR__ . '/../../config.php';

// Chỉ start session nếu chưa có
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

$conn = connectDB();
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$news = null;
$errors = [];

if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM news WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $news = $result->fetch_assoc();
    $stmt->close();
}

if (!$news) {
    $errors[] = "Tin tức không tồn tại!";
} else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tieu_de = trim($_POST['tieu_de']);
    $noi_dung = trim($_POST['noi_dung']);

    $anh = $news['anh']; // Giữ ảnh cũ nếu không upload mới
    if (isset($_FILES['anh']) && $_FILES['anh']['error'] == 0) {
        $upload_dir = __DIR__ . '/../../uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $anh_new = time() . '_' . basename($_FILES['anh']['name']);
        $target = $upload_dir . $anh_new;
        if (move_uploaded_file($_FILES['anh']['tmp_name'], $target)) {
            // Xóa ảnh cũ nếu có
            if ($anh && file_exists($upload_dir . $anh)) {
                unlink($upload_dir . $anh);
            }
            $anh = $anh_new;
        } else {
            $errors[] = "Lỗi upload ảnh mới.";
        }
    }

    if (empty($tieu_de) || empty($noi_dung)) {
        $errors[] = "Vui lòng điền đầy đủ tiêu đề và nội dung.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE news SET tieu_de = ?, noi_dung = ?, anh = ? WHERE id = ?");
        $stmt->bind_param("sssi", $tieu_de, $noi_dung, $anh, $id);
        if ($stmt->execute()) {
            // Cập nhật thành công → redirect về list.php
            header("Location: list.php?success=updated");
            exit; // Dừng script ngay để redirect
        } else {
            $errors[] = "Lỗi cập nhật: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa Tin Tức - Admin Cozy Corner</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin.css">
</head>
<body>
    <?php require_once __DIR__ . '/../includes/admin_header.php'; ?>

    <h2>Sửa Tin Tức: <?= htmlspecialchars($news['tieu_de'] ?? '') ?></h2>

    <a href="list.php" style="display: inline-block; margin-bottom: 20px;">← Quay lại danh sách</a>

    <?php if (!empty($errors)): ?>
        <div style="color: red; margin-bottom: 20px;">
            <?php foreach ($errors as $err): ?>
                <p><?= $err ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($news): ?>
        <form method="POST" enctype="multipart/form-data" style="max-width: 800px;">
            <div style="margin-bottom: 15px;">
                <label>Tiêu đề:</label><br>
                <input type="text" name="tieu_de" value="<?= htmlspecialchars($news['tieu_de']) ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label>Nội dung:</label><br>
                <textarea name="noi_dung" rows="12" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"><?= htmlspecialchars($news['noi_dung']) ?></textarea>
            </div>

            <div style="margin-bottom: 15px;">
                <label>Ảnh đại diện hiện tại:</label><br>
                <?php if ($news['anh']): ?>
                    <img src="<?= BASE_URL ?>uploads/<?= htmlspecialchars($news['anh']) ?>" alt="" width="200" style="border-radius: 5px; margin-bottom: 10px;">
                <?php else: ?>
                    <p>Chưa có ảnh</p>
                <?php endif; ?>
                <br>
                <label>Upload ảnh mới (nếu muốn thay):</label><br>
                <input type="file" name="anh" accept="image/*">
            </div>

            <button type="submit" style="padding: 12px 30px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">Cập nhật tin tức</button>
        </form>
    <?php else: ?>
        <p style="color: red;">Tin tức không tồn tại hoặc đã bị xóa.</p>
    <?php endif; ?>

    <?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
</body>
</html>