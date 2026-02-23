<?php
// admin/news/delete.php
require_once __DIR__ . '/../../config.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $conn = connectDB();
    $stmt = $conn->prepare("SELECT anh FROM news WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $news = $result->fetch_assoc();
    $stmt->close();

    if ($news) {
        // Xóa ảnh nếu có
        if ($news['anh']) {
            $file = __DIR__ . '/../../uploads/' . $news['anh'];
            if (file_exists($file)) unlink($file);
        }

        $stmt = $conn->prepare("DELETE FROM news WHERE id = ?");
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