<?php
// includes/header.php
require_once __DIR__ . '/../config.php';  // Include config để lấy BASE_URL và session

// Kiểm tra trạng thái đăng nhập
$is_logged_in = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
$profile_link = $is_logged_in ? BASE_URL . 'view/user/CapNhatTaiKhoan.php' : BASE_URL . 'view/user/DangNhap.php';
$user_title   = $is_logged_in ? 'Tài khoản của tôi' : 'Đăng nhập / Đăng ký';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COZY CORNER</title>

    <!-- Reset CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css">

    <!-- Font Open Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

    <!-- CSS chính (chung cho toàn site) -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/TrangChu.css">


    <!-- CSS riêng cho từng trang - chỉ include ở view cụ thể, không nên include hết ở header -->
    <!-- Ví dụ: nếu trang chủ cần CSS riêng, include ở TrangChu.php thay vì ở đây -->

    <!-- Font Awesome (cho icon save, user, v.v. nếu cần sau này) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- HEADER -->
<header class="navbar">
    <div class="navbar__logo">
        <a href="<?= BASE_URL ?>">
            <img src="<?= BASE_URL ?>assets/icon/Cozy Corner.svg" alt="Logo Cozy Corner">
        </a>
    </div>

    <nav class="navbar__menu">
        <ul class="navbar__list">
            <li class="navbar__item">
                <a href="<?= BASE_URL ?>" class="navbar__link">Trang Chủ</a>
            </li>
            <li class="navbar__item nav__item--has-dropdown">
                <a href="<?= BASE_URL ?>view/product/DanhMucSanPham.php" class="navbar__link">Sản Phẩm</a>
                <div class="dropdown">
                    <div class="dropdown__column">
                        <div class="dropdown__title">Nồi</div>
                        <ul class="dropdown__list">
                            <li class="dropdown__item"><a href="#" class="dropdown__link">Nồi inox</a></li>
                            <li class="dropdown__item"><a href="#" class="dropdown__link">Nồi hấp</a></li>
                            <li class="dropdown__item"><a href="#" class="dropdown__link">Nồi lẩu</a></li>
                        </ul>
                    </div>
                    <div class="dropdown__column">
                        <div class="dropdown__title">Chảo</div>
                        <ul class="dropdown__list">
                            <li class="dropdown__item"><a href="#" class="dropdown__link">Chảo inox</a></li>
                            <li class="dropdown__item"><a href="#" class="dropdown__link">Chảo nhôm</a></li>
                            <li class="dropdown__item"><a href="#" class="dropdown__link">Chảo chống dính</a></li>
                        </ul>
                    </div>
                    <div class="dropdown__column">
                        <div class="dropdown__title">Nồi điện</div>
                        <ul class="dropdown__list">
                            <li class="dropdown__item"><a href="#" class="dropdown__link">Nồi cơm</a></li>
                            <li class="dropdown__item"><a href="#" class="dropdown__link">Nồi chiên không dầu</a></li>
                            <li class="dropdown__item"><a href="#" class="dropdown__link">Nồi lẩu điện</a></li>
                            <li class="dropdown__item"><a href="#" class="dropdown__link">Nồi áp suất điện</a></li>
                        </ul>
                    </div>
                </div>
            </li>
            <li class="navbar__item">
                <a href="<?= BASE_URL ?>view/news/DanhMucTinTuc.php" class="navbar__link">Tin Tức</a>
            </li>
            <li class="navbar__item">
                <a href="<?= BASE_URL ?>LienHe.php" class="navbar__link">Liên Hệ</a>
            </li>
        </ul>
    </nav>

    <div class="navbar__actions">
        <div class="navbar__search">
            <form action="<?= BASE_URL ?>view/product/DanhMucSanPham.php" method="GET">
                <input type="text" name="search" class="navbar__search-input" placeholder="Tìm kiếm sản phẩm...">
                <button type="submit" class="navbar__search-button">
                    <img src="<?= BASE_URL ?>assets/icon/Icon-search.svg" alt="Icon Search">
                </button>
            </form>
        </div>

        <div class="navbar__icons">
            <a class="navbar__icon navbar__icon--user" href="<?= $profile_link ?>" title="<?= $user_title ?>">
                <img src="<?= BASE_URL ?>assets/icon/Icon-user.svg" alt="Icon User">
            </a>

            <button class="navbar__icon navbar__icon--cart js__cart-btn">
                <img src="<?= BASE_URL ?>assets/icon/Icon-cart.svg" alt="Icon Cart">
                <span class="navbar__cart-count">0</span>
            </button>
        </div>

        <label for="navbar__mobile-check" class="navbar__bars-btn">
            <img src="<?= BASE_URL ?>assets/icon/icon-bars.svg" alt="icon bars">
        </label>
    </div>

    <!-- nav mobile -->
    <input type="checkbox" hidden class="navbar__mobile-input" id="navbar__mobile-check">

    <label for="navbar__mobile-check" class="navbar__overlay"></label>  

    <nav class="navbar__mobile">
        <div class="navbar__mobile-logo">
            <img src="<?= BASE_URL ?>assets/icon/Cozy Corner.svg" alt="Logo Cozy Corner">
            <label for="navbar__mobile-check">
                <img class="navbar__mobile-close" src="<?= BASE_URL ?>assets/icon/icon-close.svg" alt="icon close">
            </label>
        </div>

        <ul class="navbar__mobile-list">
            <li class="navbar__mobile-item">
                <a href="<?= BASE_URL ?>" class="navbar__mobile-link">Trang Chủ</a>
            </li>
            <li class="navbar__mobile-item">
                <a href="<?= BASE_URL ?>view/product/DanhMucSanPham.php" class="navbar__mobile-link">Sản Phẩm</a>

                <input type="checkbox" hidden name="" class="nav__mobile--has-dropdown" id="nav__mobile-item--has-dropdown">
                <label for="nav__mobile-item--has-dropdown">
                    <img src="<?= BASE_URL ?>assets/icon/icon-down-black.svg" alt="icon down">
                </label>

                <div class="dropdown__mobile">
                    <div class="dropdown__column">
                        <div class="dropdown__title">Nồi</div>
                        <ul class="dropdown__mobile-list">
                            <li class="dropdown__item"><a href="#" class="dropdown__link">Nồi inox</a></li>
                            <li class="dropdown__item"><a href="#" class="dropdown__link">Nồi hấp</a></li>
                            <li class="dropdown__item"><a href="#" class="dropdown__link">Nồi lẩu</a></li>
                        </ul>
                    </div>
                    <div class="dropdown__column">
                        <div class="dropdown__title">Chảo</div>
                        <ul class="dropdown__mobile-list">
                            <li class="dropdown__item"><a href="#" class="dropdown__link">Chảo inox</a></li>
                            <li class="dropdown__item"><a href="#" class="dropdown__link">Chảo nhôm</a></li>
                            <li class="dropdown__item"><a href="#" class="dropdown__link">Chảo chống dính</a></li>
                        </ul>
                    </div>
                    <div class="dropdown__column">
                        <div class="dropdown__title">Nồi điện</div>
                        <ul class="dropdown__mobile-list">
                            <li class="dropdown__item"><a href="#" class="dropdown__link">Nồi cơm</a></li>
                            <li class="dropdown__item"><a href="#" class="dropdown__link">Nồi chiên không dầu</a></li>
                            <li class="dropdown__item"><a href="#" class="dropdown__link">Nồi lẩu điện</a></li>
                            <li class="dropdown__item"><a href="#" class="dropdown__link">Nồi áp suất điện</a></li>
                        </ul>
                    </div>
                </div>
            </li>
            <li class="navbar__mobile-item">
                <a href="<?= BASE_URL ?>view/news/DanhMucTinTuc.php" class="navbar__mobile-link">Tin Tức</a>
            </li>
            <li class="navbar__mobile-item">
                <a href="<?= BASE_URL ?>LienHe.php" class="navbar__mobile-link">Liên Hệ</a>
            </li>

            <!-- Thêm mục Tài khoản / Đăng nhập ở mobile nav -->
            <li class="navbar__mobile-item">
                <a href="<?= $profile_link ?>" class="navbar__mobile-link">
                    <?= $is_logged_in ? 'Tài khoản' : 'Đăng nhập' ?>
                </a>
            </li>
        </ul>
    </nav>
    <!-- nav mobile -->
</header>