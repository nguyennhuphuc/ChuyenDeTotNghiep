<?php
// admin/product/add.php
require_once __DIR__ . '/../../config.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

$conn = connectDB();
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ten_sp = trim($_POST['ten_sp']);
    $gia = floatval($_POST['gia']);
    $gia_cu = floatval($_POST['gia_cu'] ?? 0);
    $mo_ta = trim($_POST['mo_ta']);
    $danh_muc = $_POST['danh_muc'];

    // Upload ảnh
    $anh = '';
    if (isset($_FILES['anh']) && $_FILES['anh']['error'] == 0) {
        $upload_dir = __DIR__ . '/../../uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $anh = time() . '_' . basename($_FILES['anh']['name']);
        $target = $upload_dir . $anh;
        if (move_uploaded_file($_FILES['anh']['tmp_name'], $target)) {
            // Thành công
        } else {
            $errors[] = "Lỗi upload ảnh.";
        }
    }

    if (empty($ten_sp) || $gia <= 0 || empty($danh_muc)) {
        $errors[] = "Vui lòng điền đầy đủ tên sản phẩm, giá và danh mục.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO products (ten_sp, gia, gia_cu, mo_ta, anh, danh_muc) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sddsss", $ten_sp, $gia, $gia_cu, $mo_ta, $anh, $danh_muc);
        if ($stmt->execute()) {
            $success = "Thêm sản phẩm thành công!";
        } else {
            $errors[] = "Lỗi khi thêm: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Sản Phẩm - Admin Cozy Corner</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin.css">
</head>
<body>
    <?php require_once __DIR__ . '/../includes/admin_header.php'; ?>

    <h2>Thêm Sản Phẩm Mới</h2>

    <?php if ($success): ?>
        <p style="color: green; font-weight: bold;"><?= $success ?></p>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div style="color: red; margin-bottom: 20px;">
            <?php foreach ($errors as $err): ?>
                <p><?= $err ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" style="max-width: 600px;">
        <div style="margin-bottom: 15px;">
            <label>Tên sản phẩm:</label><br>
            <input type="text" name="ten_sp" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>Giá bán:</label><br>
            <input type="number" name="gia" step="1000" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>Giá cũ (nếu có):</label><br>
            <input type="number" name="gia_cu" step="1000" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>Danh mục:</label><br>
            <select name="danh_muc" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                <option value="Chao">Chảo</option>
                <option value="Noi">Nồi</option>
                <option value="Chen">Chén</option>
                <option value="Thot">Thớt</option>
                <option value="DoDien">Đồ điện</option>
                <option value="Dao">Dao</option>
            </select>
        </div>

        <div style="margin-bottom: 15px;">
            <label>Mô tả:</label><br>
            <textarea name="mo_ta" rows="5" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"></textarea>
        </div>

        <div style="margin-bottom: 15px;">
            <label>Ảnh sản phẩm:</label><br>
            <input type="file" name="anh" accept="image/*">
        </div>

        <button type="submit" style="padding: 12px 30px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer;">Thêm sản phẩm</button>
    </form>

    <?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
</body>
</html>