<?php
// admin/product/delete.php
require_once __DIR__ . '/../../config.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $conn = connectDB();
    $stmt = $conn->prepare("SELECT anh FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();

    if ($product) {
        // Xóa ảnh nếu có
        if ($product['anh']) {
            $file = __DIR__ . '/../../uploads/' . $product['anh'];
            if (file_exists($file)) unlink($file);
        }

        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            header("Location: list.php?success=1");
        } else {
            header("Location: list.php?error=1");
        }
        $stmt->close();
    }
}

header("Location: list.php");
exit;
?>