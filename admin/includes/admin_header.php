<?php
// admin/includes/admin_header.php
require_once __DIR__ . '/../../config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Cozy Corner</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
</head>
<body class="admin-body">

<header class="admin-header">
    <div class="admin-logo">
        <h1>Admin Cozy Corner</h1>
    </div>
    <div class="admin-menu">
        <a href="<?= BASE_URL ?>admin/index.php">Dashboard</a>
        <a href="<?= BASE_URL ?>admin/product/list.php">Sản phẩm</a>
        <a href="<?= BASE_URL ?>admin/news/list.php">Tin tức</a>
        <a href="<?= BASE_URL ?>admin/logout.php">Đăng xuất</a>
    </div>
</header>

<div class="admin-container">