<?php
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
    $tieu_de = trim($_POST['tieu_de']);
    $noi_dung = trim($_POST['noi_dung']);

    // Upload ảnh
    $anh = '';
    if (isset($_FILES['anh']) && $_FILES['anh']['error'] == 0) {
        $upload_dir = __DIR__ . '/../../uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $anh = time() . '_' . basename($_FILES['anh']['name']);
        $target = $upload_dir . $anh;
        if (move_uploaded_file($_FILES['anh']['tmp_name'], $target)) {
            // OK
        } else {
            $errors[] = "Lỗi upload ảnh.";
        }
    }

    if (empty($tieu_de) || empty($noi_dung)) {
        $errors[] = "Vui lòng điền đầy đủ tiêu đề và nội dung.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO news (tieu_de, noi_dung, anh) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $tieu_de, $noi_dung, $anh);
        if ($stmt->execute()) {
            $success = "Thêm tin tức thành công!";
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
    <title>Thêm Tin Tức - Admin Cozy Corner</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin.css">
</head>
<body>
    <?php require_once __DIR__ . '/../includes/admin_header.php'; ?>

    <h2>Thêm Tin Tức Mới</h2>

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

    <form method="POST" enctype="multipart/form-data" style="max-width: 800px;">
        <div style="margin-bottom: 15px;">
            <label>Tiêu đề:</label><br>
            <input type="text" name="tieu_de" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>Nội dung:</label><br>
            <textarea name="noi_dung" rows="10" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"></textarea>
        </div>

        <div style="margin-bottom: 15px;">
            <label>Ảnh đại diện (nếu có):</label><br>
            <input type="file" name="anh" accept="image/*">
        </div>

        <button type="submit" style="padding: 12px 30px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer;">Thêm tin tức</button>
    </form>

    <?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
</body>
</html>