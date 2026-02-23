<?php
// views/product/DanhMucSanPham.php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../config.php';

// Kết nối DB và lấy danh sách sản phẩm đang hiển thị
$conn = connectDB();
$result = $conn->query("SELECT * FROM products WHERE trang_thai = 'HienThi' ORDER BY luot_ban DESC LIMIT 20");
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
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/DanhMucSanPham.css">

    <!-- CSS riêng cho từng trang - chỉ include ở view cụ thể, không nên include hết ở header -->
    <!-- Ví dụ: nếu trang chủ cần CSS riêng, include ở TrangChu.php thay vì ở đây -->

    <!-- Font Awesome (cho icon save, user, v.v. nếu cần sau này) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<!-- BANNER -->
<div class="banner__product">
    <img class="banner__img" src="<?= BASE_URL ?>assets/img/Banner-DanhMucSanPham.png" alt="Banner Danh Muc San Pham">
</div>

<!-- BREADCRUMB -->
<ul class="breadcrumb">
    <li><a href="<?= BASE_URL ?>">Trang chủ</a></li>
    <li><img src="<?= BASE_URL ?>assets/icon/icon-next.svg" alt="icon next"></li>
    <li><a href="<?= BASE_URL ?>view/product/DanhMucSanPham.php">Sản phẩm</a></li>
</ul>

<!-- CONTENT -->
<div class="content">
    <!-- Bộ lọc (desktop) -->
    <div class="filter">
        <div class="filter__header">
            <img src="<?= BASE_URL ?>assets/icon/icon-boloc.svg" alt="icon bo loc">
            <div class="filter__title">Bộ lọc</div>
        </div>
    
        <div class="filter__section">
            <div class="filter__label">Giá</div>
            <div class="filter__price">
                <input type="range" class="filter__range" min="0" max="2500000" value="1250000">
                <div class="filter__price-values">
                    <span class="filter__price-min">0đ</span>
                    <span>~</span>
                    <span class="filter__price-max">2.500.000đ</span>
                </div>
            </div>
        </div>
    
        <div class="filter__section">
            <div class="filter__label">Danh Mục Sản Phẩm</div>
            <ul class="filter__list">
                <li class="filter__item">
                    <input type="checkbox" id="chao" class="filter__checkbox" checked>
                    <label for="chao" class="filter__label-text">Chảo</label>
                </li>
                <li class="filter__item">
                    <input type="checkbox" id="noi" class="filter__checkbox">
                    <label for="noi" class="filter__label-text">Nồi</label>
                </li>
                <li class="filter__item">
                    <input type="checkbox" id="chen" class="filter__checkbox">
                    <label for="chen" class="filter__label-text">Chén</label>
                </li>
                <li class="filter__item">
                    <input type="checkbox" id="thot" class="filter__checkbox">
                    <label for="thot" class="filter__label-text">Thớt</label>
                </li>
                <li class="filter__item">
                    <input type="checkbox" id="do-dien" class="filter__checkbox">
                    <label for="do-dien" class="filter__label-text">Đồ điện</label>
                </li>
                <li class="filter__item">
                    <input type="checkbox" id="dao" class="filter__checkbox">
                    <label for="dao" class="filter__label-text">Dao</label>
                </li>
            </ul>
        </div>
    
        <div class="filter__section">
            <h3 class="filter__label">Đồ Điện Gia Dụng</h3>
            <ul class="filter__list">
                <li class="filter__item">
                    <input type="checkbox" id="noi-com" class="filter__checkbox">
                    <label for="noi-com" class="filter__label-text">Nồi cơm điện</label>
                </li>
                <li class="filter__item">
                    <input type="checkbox" id="may-xay" class="filter__checkbox">
                    <label for="may-xay" class="filter__label-text">Máy xay sinh tố</label>
                </li>
                <li class="filter__item">
                    <input type="checkbox" id="noi-chien" class="filter__checkbox">
                    <label for="noi-chien" class="filter__label-text">Nồi chiên không dầu</label>
                </li>
                <li class="filter__item">
                    <input type="checkbox" id="may-ep" class="filter__checkbox">
                    <label for="may-ep" class="filter__label-text">Máy ép hoa quả</label>
                </li>
                <li class="filter__item">
                    <input type="checkbox" id="noi-ap-suat" class="filter__checkbox">
                    <label for="noi-ap-suat" class="filter__label-text">Nồi áp suất điện</label>
                </li>
                <li class="filter__item">
                    <input type="checkbox" id="lo-vi-song" class="filter__checkbox">
                    <label for="lo-vi-song" class="filter__label-text">Lò vi sóng</label>
                </li>
            </ul>
        </div>
    </div>

    <!-- Bộ lọc mobile -->
    <input type="checkbox" class="filter__mobile-checked" id="filter__mobile-checkbox" hidden>
    
    <label for="filter__mobile-checkbox" class="filter__mobile-overlay"></label>  
    
    <div class="filter__mobile">
        <label for="filter__mobile-checkbox">
            <img src="<?= BASE_URL ?>assets/icon/icon-close.svg" alt="icon close">
        </label>

        <div class="filter__mobile-section">
            <div class="filter__label">Giá</div>
            <div class="filter__price">
                <input type="range" class="filter__range" min="0" max="2500000" value="1250000">
                <div class="filter__price-values">
                    <span class="filter__price-min">0đ</span>
                    <span>~</span>
                    <span class="filter__price-max">2.500.000đ</span>
                </div>
            </div>
        </div>
    
        <div class="filter__section">
            <div class="filter__label">Danh Mục Sản Phẩm</div>
            <ul class="filter__list">
                <li class="filter__item">
                    <input type="checkbox" id="chao" class="filter__checkbox" checked>
                    <label for="chao" class="filter__label-text">Chảo</label>
                </li>
                <li class="filter__item">
                    <input type="checkbox" id="noi" class="filter__checkbox">
                    <label for="noi" class="filter__label-text">Nồi</label>
                </li>
                <li class="filter__item">
                    <input type="checkbox" id="chen" class="filter__checkbox">
                    <label for="chen" class="filter__label-text">Chén</label>
                </li>
                <li class="filter__item">
                    <input type="checkbox" id="thot" class="filter__checkbox">
                    <label for="thot" class="filter__label-text">Thớt</label>
                </li>
                <li class="filter__item">
                    <input type="checkbox" id="do-dien" class="filter__checkbox">
                    <label for="do-dien" class="filter__label-text">Đồ điện</label>
                </li>
                <li class="filter__item">
                    <input type="checkbox" id="dao" class="filter__checkbox">
                    <label for="dao" class="filter__label-text">Dao</label>
                </li>
            </ul>
        </div>
    
        <div class="filter__section">
            <h3 class="filter__label">Đồ Điện Gia Dụng</h3>
            <ul class="filter__list">
                <li class="filter__item">
                    <input type="checkbox" id="noi-com" class="filter__checkbox">
                    <label for="noi-com" class="filter__label-text">Nồi cơm điện</label>
                </li>
                <li class="filter__item">
                    <input type="checkbox" id="may-xay" class="filter__checkbox">
                    <label for="may-xay" class="filter__label-text">Máy xay sinh tố</label>
                </li>
                <li class="filter__item">
                    <input type="checkbox" id="noi-chien" class="filter__checkbox">
                    <label for="noi-chien" class="filter__label-text">Nồi chiên không dầu</label>
                </li>
                <li class="filter__item">
                    <input type="checkbox" id="may-ep" class="filter__checkbox">
                    <label for="may-ep" class="filter__label-text">Máy ép hoa quả</label>
                </li>
                <li class="filter__item">
                    <input type="checkbox" id="noi-ap-suat" class="filter__checkbox">
                    <label for="noi-ap-suat" class="filter__label-text">Nồi áp suất điện</label>
                </li>
                <li class="filter__item">
                    <input type="checkbox" id="lo-vi-song" class="filter__checkbox">
                    <label for="lo-vi-song" class="filter__label-text">Lò vi sóng</label>
                </li>
            </ul>
        </div>
    </div>

    <!-- Sản phẩm (load từ DB) -->
    <div class="product">
        <div class="product__header">
            <span class="product__header-count">Hiển thị <?= $result->num_rows ?> sản phẩm</span>
            <button class="product__header-sort-btn">
                <img src="<?= BASE_URL ?>assets/icon/icon-sapxep.svg" alt="icon sắp xếp">
                <span class="product__header-sort-text">XẾP THEO</span>
            </button>
            <label for="filter__mobile-checkbox" class="filter__mobile-header">
                <img src="<?= BASE_URL ?>assets/icon/icon-boloc.svg" alt="icon bo loc">
            </label>
        </div> 
        
        <div class="product__list-items">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="product__list-item">
                        <a href="<?= BASE_URL ?>view/product/ChiTietSanPham.php?id=<?= $row['id'] ?>">
                            <img src="<?= BASE_URL ?>uploads/<?= htmlspecialchars($row['anh']) ?>" alt="<?= htmlspecialchars($row['ten_sp']) ?>" class="product__list-image">
                        </a>
                        <div class="product__list-text">
                            <p class="product__list-item-title">
                                <?= htmlspecialchars($row['ten_sp']) ?> <br>
                                <span class="product__list-price">
                                    <?= number_format($row['gia']) ?>đ 
                                    <?php if ($row['gia_cu'] > 0): ?>
                                        <span class="product__list-old-price"><?= number_format($row['gia_cu']) ?>đ</span>
                                    <?php endif; ?>
                                </span>
                            </p>
                            <a href="#" class="product__list-cart-button">
                                <img src="<?= BASE_URL ?>assets/icon/Icon-cart.svg" alt="button cart">
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Chưa có sản phẩm nào đang hiển thị.</p>
            <?php endif; ?>
        </div>
    
        <button class="more__btn">
            <div class="more__btn-text">XEM THÊM</div>
            <img class="more__btn-img" src="<?= BASE_URL ?>assets/icon/icon-down.svg" alt="icon right">
        </button>
    </div>
</div>

<!-- LỢI ÍCH (LABEL2) -->
<div class="benefits">
    <div class="benefits__list">
        <div class="benefits__item">
            <img src="<?= BASE_URL ?>assets/icon/icon-box.svg" alt="Giao hàng miễn phí" class="benefits__icon">
            <p class="benefits__text">Miễn Phí Giao Hàng Với Đơn Hàng Từ 900K</p>
        </div>
        <div class="benefits__item">
            <img src="<?= BASE_URL ?>assets/icon/icon-Truck.svg" alt="Giao hàng tận nơi" class="benefits__icon">
            <p class="benefits__text">Hỗ Trợ Giao Hàng Tận Nơi</p>
        </div>
        <div class="benefits__item">
            <img src="<?= BASE_URL ?>assets/icon/icon-medal.svg" alt="Bảo hành chính hãng" class="benefits__icon">
            <p class="benefits__text">Cam Kết Bảo Hành Chính Hãng</p>
        </div>
        <div class="benefits__item">
            <img src="<?= BASE_URL ?>assets/icon/icon-voucher.svg" alt="Ưu đãi voucher" class="benefits__icon">
            <p class="benefits__text">Ưu Đãi Voucher Lên Đến 500K</p>
        </div>
    </div>
</div>

<!-- Modal giỏ hàng (giữ nguyên script của bạn) -->
<div class="cart__modal js__cart-modal">
    <div class="cart__content js__cart-content">
        <div class="cart__header">
            <div class="cart__title">Giỏ Hàng (2)</div>
            <button class="cart__close-button js__cart-modal--close">
                <img src="<?= BASE_URL ?>assets/icon/icon-close.svg" alt="icon close">
            </button>
        </div>

        <ul class="cart__items">
            <li class="cart__item">
                <div class="cart__item-image-wrapper">
                    <img src="<?= BASE_URL ?>assets/img/img-chao.png" alt="Chảo Inox Impact" class="cart__item-image">
                </div>
                <div class="cart__item-details">
                    <div class="cart__item-name">Chảo Inox Impact</div>
                    <p class="cart__item-option">Màu bạc, 20cm</p>
                    <div class="cart__item-price">
                        <span class="cart__item-price--old">300.000đ</span>
                        <span class="cart__item-price--current">250.000đ</span>
                    </div>
                    <div class="cart__item-quantity">
                        <button class="cart__quantity-btn">−</button>
                        <span class="cart__quantity-value">1</span>
                        <button class="cart__quantity-btn">+</button>
                    </div>
                </div>
                <button class="cart__item-remove-button">
                    <img src="<?= BASE_URL ?>assets/icon/icon-bin.svg" alt="icon bin">
                </button>
            </li>
            <!-- Thêm item khác nếu cần -->
        </ul>

        <div class="cart__footer">
            <a href="<?= BASE_URL ?>view/order/ThanhToanDaDangNhap.php" class="cart__checkout-button">THANH TOÁN</a>
            <a href="<?= BASE_URL ?>view/product/DanhMucSanPham.php" class="cart__continue-shopping-button">TIẾP TỤC MUA HÀNG</a>
        </div>
    </div>
</div>

<!-- SCRIPT: Modal giỏ hàng -->
<script>
    const cartBtn = document.querySelector('.js__cart-btn') 
    const modalCart = document.querySelector('.js__cart-modal')
    const modalCartClose = document.querySelector('.js__cart-modal--close')
    const modalCartContent = document.querySelector('.js__cart-content')

    function showCartForm() {
        modalCart.classList.add('open')
    }

    function hideCartForm() {
        modalCart.classList.remove('open')
    }
    
    cartBtn.addEventListener('click', showCartForm)

    modalCart.addEventListener('click', hideCartForm )

    modalCartClose.addEventListener('click', hideCartForm)

    modalCartContent.addEventListener('click', function(event){
        event.stopPropagation()
    } )
</script>

<?php 
$conn->close(); 
require_once __DIR__ . '/../../includes/footer.php'; 
?>