<?php
// admin/product/edit.php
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
$product = null;
$errors = [];

if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();
}

if (!$product) {
    $errors[] = "Sản phẩm không tồn tại!";
} else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ten_sp = trim($_POST['ten_sp']);
    $gia = floatval($_POST['gia']);
    $gia_cu = floatval($_POST['gia_cu'] ?? 0);
    $mo_ta = trim($_POST['mo_ta']);
    $danh_muc = $_POST['danh_muc'];

    $anh = $product['anh']; // Giữ ảnh cũ nếu không upload mới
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

    if (empty($ten_sp) || $gia <= 0 || empty($danh_muc)) {
        $errors[] = "Vui lòng điền đầy đủ tên sản phẩm, giá và danh mục.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE products SET ten_sp = ?, gia = ?, gia_cu = ?, mo_ta = ?, anh = ?, danh_muc = ? WHERE id = ?");
        $stmt->bind_param("sddsssi", $ten_sp, $gia, $gia_cu, $mo_ta, $anh, $danh_muc, $id);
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
    <title>Sửa Sản Phẩm - Admin Cozy Corner</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin.css">
</head>
<body>
    <?php require_once __DIR__ . '/../includes/admin_header.php'; ?>

    <h2>Sửa Sản Phẩm: <?= htmlspecialchars($product['ten_sp'] ?? '') ?></h2>

    <a href="list.php" style="display: inline-block; margin-bottom: 20px;">← Quay lại danh sách</a>

    <?php if (!empty($errors)): ?>
        <div style="color: red; margin-bottom: 20px;">
            <?php foreach ($errors as $err): ?>
                <p><?= $err ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($product): ?>
        <form method="POST" enctype="multipart/form-data" style="max-width: 600px;">
            <div style="margin-bottom: 15px;">
                <label>Tên sản phẩm:</label><br>
                <input type="text" name="ten_sp" value="<?= htmlspecialchars($product['ten_sp']) ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label>Giá bán:</label><br>
                <input type="number" name="gia" step="1000" value="<?= $product['gia'] ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label>Giá cũ (nếu có):</label><br>
                <input type="number" name="gia_cu" step="1000" value="<?= $product['gia_cu'] ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label>Danh mục:</label><br>
                <select name="danh_muc" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="Chao" <?= $product['danh_muc'] == 'Chao' ? 'selected' : '' ?>>Chảo</option>
                    <option value="Noi" <?= $product['danh_muc'] == 'Noi' ? 'selected' : '' ?>>Nồi</option>
                    <option value="Chen" <?= $product['danh_muc'] == 'Chen' ? 'selected' : '' ?>>Chén</option>
                    <option value="Thot" <?= $product['danh_muc'] == 'Thot' ? 'selected' : '' ?>>Thớt</option>
                    <option value="DoDien" <?= $product['danh_muc'] == 'DoDien' ? 'selected' : '' ?>>Đồ điện</option>
                    <option value="Dao" <?= $product['danh_muc'] == 'Dao' ? 'selected' : '' ?>>Dao</option>
                </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label>Mô tả:</label><br>
                <textarea name="mo_ta" rows="5" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"><?= htmlspecialchars($product['mo_ta']) ?></textarea>
            </div>

            <div style="margin-bottom: 15px;">
                <label>Ảnh hiện tại:</label><br>
                <?php if ($product['anh']): ?>
                    <img src="<?= BASE_URL ?>uploads/<?= htmlspecialchars($product['anh']) ?>" alt="" width="150" style="border-radius: 5px; margin-bottom: 10px;">
                <?php else: ?>
                    <p>Chưa có ảnh</p>
                <?php endif; ?>
                <br>
                <label>Upload ảnh mới (nếu muốn thay):</label><br>
                <input type="file" name="anh" accept="image/*">
            </div>

            <button type="submit" style="padding: 12px 30px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">Cập nhật sản phẩm</button>
        </form>
    <?php else: ?>
        <p style="color: red;">Sản phẩm không tồn tại hoặc đã bị xóa.</p>
    <?php endif; ?>

    <?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
</body>
</html>