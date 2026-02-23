<?php
// views/product/ChiTietSanPham.php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../config.php';  // Nếu header chưa include config thì include lại

// Giả sử controller đã truyền dữ liệu sản phẩm (sau này từ ProductModel)
// Ví dụ: $product = $productModel->getProductById($_GET['id']);
// Hiện tại giữ tĩnh như cũ để khớp giao diện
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
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/ChiTietSanPham.css">

    <!-- CSS riêng cho từng trang - chỉ include ở view cụ thể, không nên include hết ở header -->
    <!-- Ví dụ: nếu trang chủ cần CSS riêng, include ở TrangChu.php thay vì ở đây -->

    <!-- Font Awesome (cho icon save, user, v.v. nếu cần sau này) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<!-- BREADCRUMB -->
<ul class="breadcrumb">
    <li><a href="<?= BASE_URL ?>">Trang chủ</a></li>
    <li><img src="<?= BASE_URL ?>assets/icon/icon-next.svg" alt="icon next"></li>
    <li><a href="<?= BASE_URL ?>view/product/DanhMucSanPham.php">Sản phẩm</a></li>
    <li><img src="<?= BASE_URL ?>assets/icon/icon-next.svg" alt="icon next"></li>
    <li>Chi tiết sản phẩm</li>
</ul>

<!-- CONTENT -->
<div class="product">
    <!-- LEFT -->
    <div class="product__left">
        <!-- Gallery -->
        <div class="product__gallery">
            <div class="product__image">
                <img src="<?= BASE_URL ?>assets/img/img-chao-size3.png" alt="Chảo Inox Impact">
            </div>
            <div class="product__thumbnails">
                <img class="product__thumbnail product__thumbnail--active" src="<?= BASE_URL ?>assets/img/img-chao1.png" alt="Thumbnail 1">
                <img class="product__thumbnail" src="<?= BASE_URL ?>assets/img/img-chao2.png" alt="Thumbnail 2">
                <img class="product__thumbnail" src="<?= BASE_URL ?>assets/img/img-chao3.png" alt="Thumbnail 3">
            </div>
        </div>
    
        <!-- SIDEBAR__MOBILE --> 
        <div class="product__mobile-sidebar">
            <div class="product__mobile-title">Chảo Inox Impact</div>

            <div class="product__mobile-rating">
                <span class="product__mobile-score">4.8</span>
                <span class="product__mobile-stars">
                    <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="stars">
                    <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="stars">
                    <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="stars">
                    <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="stars">
                    <img src="<?= BASE_URL ?>assets/icon/icon-sao-0,5.svg" alt="stars">
                </span>
                <span class="product__mobile-reviews">5 đánh giá</span>
            </div>
        
            <div class="product__mobile-price">
                <span class="product__mobile-price-old">300.000đ</span>
                <span class="product__mobile-price-new">250.000đ</span>
                <span class="product__mobile-discount">-16%</span>
            </div>
        
            <div class="product__mobile-options">
                <div class="product__mobile-colors">
                    <p class="product__mobile-label">Màu</p>
                    <button class="product__mobile-color product__mobile-color--white"></button>
                    <button class="product__mobile-color product__mobile-color--green"></button>
                    <button class="product__mobile-color product__mobile-color--orange"></button>
                </div>
        
                <div class="product__mobile-sizes">
                    <p class="product__mobile-label">Kích thước</p>
                    <button class="product__mobile-size">20cm</button>
                    <button class="product__mobile-size">24cm</button>
                    <button class="product__mobile-size">28cm</button>
                </div>
        
                <div class="product__mobile-quantity">
                    <p class="product__mobile-label">Số lượng</p>
                    <button class="product__mobile-quantity-btn">−</button>
                    <span class="product__mobile-quantity-value">1</span>
                    <button class="product__mobile-quantity-btn">+</button>
                </div>
            </div>
        
            <div class="product__mobile-actions">
                <button class="product__mobile-buy">MUA NGAY</button>
                <button class="product__mobile-cart">
                    <img src="<?= BASE_URL ?>assets/icon/Icon-cart.svg" alt="button cart">
                </button>
            </div>
        </div>
    
        <!-- Mô Tả Sản Phẩm -->
        <div class="product__description">
            <div class="product__description-title">Mô Tả</div>
            <p class="product__description-text">
                Chảo Inox Impact là sản phẩm chảo Inox phù hợp với mọi căn bếp gia đình, được ứng dụng công nghệ dập đáy Impact Bonding hiện đại cho đáy phẳng hoàn hảo, không cong vênh hay lồi đáy và lớp chống dính vân đá bền bỉ. Có trong tay chiếc chảo Inox Impact sẽ giúp bạn “thiên biến vạn hóa” mọi món ăn cho bữa cơm gia đình. 
            </p>
            <div class="product__description-subtitle">• Thiết kế tiện dụng</div>
            <p class="product__description-text">
                Chảo Inox Impact có thiết kế tuy đơn giản nhưng tiện lợi và dễ sử dụng cho mọi gia đình. Với hình dáng chảo được thiết kế hơi lồi ở thân chảo giúp tối ưu lượng thức ăn và hạn chế thức ăn rơi vãi ra ngoài, cùng với đó là bề ngoài được phủ inox sáng bóng làm cho căn bếp thêm phần sang trọng
            </p>
            <div class="product__description-image">
                <img src="<?= BASE_URL ?>assets/img/img-thietketiendung.png" alt="Thiết kế tiện dụng">
            </div>
            <div class="product__description-subtitle">• Đa dạng kích thước, tha hồ nấu nướng</div>
            <p class="product__description-text">
                Ngoài chảo IN20M5, dòng chảo Inox Impact có tới 3 mã chảo với 3 kích thước khác nhau, đáp ứng đa dạng nhu cầu nấu nướng của gia đình.
            </p>
        </div>
    
        <!-- Đánh Giá -->
        <div class="review">
            <div class="review__title">Đánh Giá</div>   
        
            <div class="review__total">
                <div class="review__summary">
                    <div class="review__rating">
                        <span class="review__score">4.8</span>
                        <img class="review__stars" src="<?= BASE_URL ?>assets/icon/icon-sao-to.svg" alt="Big Review Stars">
                    </div>
                    <div class="review__count">(5 đánh giá)</div>
                    <button class="review__button js__rating-btn">VIẾT ĐÁNH GIÁ</button>
                </div>
        
                <div class="review__progress">
                    <div class="review__progress-item">
                        <span class="review__progress-stars">5</span>
                        <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="Review Stars">
                        <div class="review__progress-bar"><div class="review__progress-fill" style="width: 80%;"></div></div>
                        <span class="review__progress-count">4 đánh giá</span>
                    </div>
                    <div class="review__progress-item">
                        <span class="review__progress-stars">4</span>
                        <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="Review Stars">
                        <div class="review__progress-bar"><div class="review__progress-fill" style="width: 20%;"></div></div>
                        <span class="review__progress-count">1 đánh giá</span>
                    </div>
                    <div class="review__progress-item">
                        <span class="review__progress-stars">3</span>
                        <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="Review Stars">
                        <div class="review__progress-bar"><div class="review__progress-fill" style="width: 0%;"></div></div>
                        <span class="review__progress-count">0 đánh giá</span>
                    </div>
                    <div class="review__progress-item">
                        <span class="review__progress-stars">2</span>
                        <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="Review Stars">
                        <div class="review__progress-bar"><div class="review__progress-fill" style="width: 0%;"></div></div>
                        <span class="review__progress-count">0 đánh giá</span>
                    </div>
                    <div class="review__progress-item">
                        <span class="review__progress-stars">1</span>
                        <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="Review Stars">
                        <div class="review__progress-bar"><div class="review__progress-fill" style="width: 0%;"></div></div>
                        <span class="review__progress-count">0 đánh giá</span>
                    </div>
                </div>
            </div>
     
            <div class="review__list">
                <div class="review__item">
                    <div class="review__author">
                        <div class="review__avatar"> <img src="<?= BASE_URL ?>assets/icon/icon-user-black.svg" alt="user rating"></div> 
                        <div>
                            <p class="review__name">Trần Cao Minh</p>
                            <p class="review__date">12/12/2024</p>
                        </div>
                    </div>
                    <div class="review__content">
                        <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="stars">
                        <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="stars">
                        <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="stars">
                        <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="stars">
                        <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="stars">
                        <p class="review__text">Chảo chắc chắn, cầm nặng tay nhưng không quá nặng. Nấu ăn nhanh, không bị dính và dễ vệ sinh. Dùng bếp từ rất ổn định. Mình dùng hơn 3 tháng rồi mà chảo vẫn như mới.</p>
                    </div>
                </div>
        
                <div class="review__item">
                    <div class="review__author">
                        <div class="review__avatar"> <img src="<?= BASE_URL ?>assets/icon/icon-user-black.svg" alt="user rating"></div> 
                        <div>
                            <p class="review__name">Bùi Linh Chi</p>
                            <p class="review__date">12/12/2024</p>
                        </div>
                    </div>
                    <div class="review__content">
                        <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="stars">
                        <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="stars">
                        <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="stars">
                        <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="stars">
                        <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="stars">
                        <p class="review__text">Mua chảo này để thay cái cũ, phải nói là đúng như kỳ vọng. Chảo giữ nhiệt tốt, chiên rán đồ ăn rất đều màu. Đặc biệt là không cần dùng nhiều dầu. Rất đáng đầu tư.</p>
                    </div>
                </div>
        
                <div class="review__item">
                    <div class="review__author">
                        <div class="review__avatar"> <img src="<?= BASE_URL ?>assets/icon/icon-user-black.svg" alt="user rating"></div>
                        <div>
                            <p class="review__name">Bùi Linh Chi</p>
                            <p class="review__date">12/12/2024</p>
                        </div>
                    </div>
                    <div class="review__content">
                        <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="stars">
                        <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="stars">
                        <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="stars">
                        <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="stars">
                        <img src="<?= BASE_URL ?>assets/icon/icon-sao-off.svg" alt="stars">
                        <p class="review__text">Chảo tốt, nấu ăn không bị dính, nhưng khi rửa cần cẩn thận vì dễ để lại vết xước nếu dùng miếng chà quá cứng. Nếu cải thiện thêm về độ bền của bề mặt thì sẽ hoàn hảo.</p>
                    </div>
                </div>
            </div>
        
            <button class="review__more">
                XEM THÊM<img src="<?= BASE_URL ?>assets/icon/icon-down-green.svg" alt="icon down">
            </button>
        </div>
    </div>
    
    <!-- SIDEBAR --> 
    <div class="product__sidebar">
        <div class="product__title">Chảo Inox Impact</div>

        <div class="product__rating">
            <span class="product__score">4.8</span>
            <span class="product__stars">
                <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="stars">
                <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="stars">
                <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="stars">
                <img src="<?= BASE_URL ?>assets/icon/icon-sao.svg" alt="stars">
                <img src="<?= BASE_URL ?>assets/icon/icon-sao-0,5.svg" alt="stars">
            </span>
            <span class="product__reviews">5 đánh giá</span>
        </div>
    
        <div class="product__price">
            <span class="product__price-old">300.000đ</span>
            <span class="product__price-new">250.000đ</span>
            <span class="product__discount">-16%</span>
        </div>
    
        <div class="product__options">
            <div class="product__colors">
                <p class="product__label">Màu</p>
                <button class="product__color product__color--white"></button>
                <button class="product__color product__color--green"></button>
                <button class="product__color product__color--orange"></button>
            </div>
    
            <div class="product__sizes">
                <p class="product__label">Kích thước</p>
                <button class="product__size">20cm</button>
                <button class="product__size">24cm</button>
                <button class="product__size">28cm</button>
            </div>
    
            <div class="product__quantity">
                <p class="product__label">Số lượng</p>
                <button class="product__quantity-btn">−</button>
                <span class="product__quantity-value">1</span>
                <button class="product__quantity-btn">+</button>
            </div>
        </div>
    
        <div class="product__actions">
            <button class="product__buy">MUA NGAY</button>
            <button class="product__cart">
                <img src="<?= BASE_URL ?>assets/icon/Icon-cart.svg" alt="button cart">
            </button>
        </div>
    </div>
</div>

<!-- SẢN PHẨM TƯƠNG TỰ -->
<div class="product__similar">
    <div class="product__similar-title">Sản Phẩm Tương Tự</div> 
 
    <div class="product__cards">
        <div class="product__card">
            <a href="<?= BASE_URL ?>view/product/ChiTietSanPham.php">
                <img src="<?= BASE_URL ?>assets/img/img-chao.png" alt="Chảo Inox Impact" class="product__card-image">
            </a>
            <div class="product__card-text">
                <p class="product__card-name">
                    Chảo Inox Impact <br>
                    <span class="product__card-price">250.000đ <span class="product__card-old-price">250.000đ</span></span>
                </p>
                <a href="#" class="product__card-cart">
                    <img src="<?= BASE_URL ?>assets/icon/Icon-cart.svg" alt="button cart">
                </a>
            </div>
        </div>
        <div class="product__card">
            <a href="<?= BASE_URL ?>view/product/ChiTietSanPham.php">
                <img src="<?= BASE_URL ?>assets/img/img-noi.png" alt="Nồi Lẻ Anod" class="product__card-image">
            </a>
            <div class="product__card-text">
                <p class="product__card-name">
                    Nồi Lẻ Anod <br>
                    <span class="product__card-price">250.000đ <span class="product__card-old-price">250.000đ</span></span>
                </p>
                <a href="#" class="product__card-cart">
                    <img src="<?= BASE_URL ?>assets/icon/Icon-cart.svg" alt="button cart">
                </a>
            </div>
        </div>
        <div class="product__card">
            <a href="<?= BASE_URL ?>view/product/ChiTietSanPham.php">
                <img src="<?= BASE_URL ?>assets/img/img-mayxay.png" alt="Máy Xay Sinh Tố" class="product__card-image">
            </a>
            <div class="product__card-text">
                <p class="product__card-name">
                    Máy Xay Sinh Tố <br>
                    <span class="product__card-price">250.000đ <span class="product__card-old-price">250.000đ</span></span>
                </p>
                <a href="#" class="product__card-cart">
                    <img src="<?= BASE_URL ?>assets/icon/Icon-cart.svg" alt="button cart">
                </a>
            </div>
        </div>
        <div class="product__card">
            <a href="<?= BASE_URL ?>view/product/ChiTietSanPham.php">
                <img src="<?= BASE_URL ?>assets/img/img-noicomdien.png" alt="Nồi Cơm Điện" class="product__card-image">
            </a>
            <div class="product__card-text">
                <p class="product__card-name">
                    Nồi Cơm Điện <br>
                    <span class="product__card-price">250.000đ <span class="product__card-old-price">250.000đ</span></span>
                </p>
                <a href="#" class="product__card-cart">
                    <img src="<?= BASE_URL ?>assets/icon/Icon-cart.svg" alt="button cart">
                </a>
            </div>
        </div>
    </div>
</div>

<!-- LABEL2 -->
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

<!-- Form Modal Đánh Giá -->
<div class="review__modal js__rating-modal">
    <div class="review__modal-content js__rating-content">
        <div class="review__modal-title">Đánh Giá</div>

        <div class="review__modal-stars">
            <img class="review__modal-star" src="<?= BASE_URL ?>assets/icon/icon-sao-to.svg" alt="icon star-on">
            <img class="review__modal-star" src="<?= BASE_URL ?>assets/icon/icon-sao-to-off.svg" alt="icon star-off">
            <img class="review__modal-star" src="<?= BASE_URL ?>assets/icon/icon-sao-to-off.svg" alt="icon star-off">
            <img class="review__modal-star" src="<?= BASE_URL ?>assets/icon/icon-sao-to-off.svg" alt="icon star-off">
            <img class="review__modal-star" src="<?= BASE_URL ?>assets/icon/icon-sao-to-off.svg" alt="icon star-off">
        </div>

        <form class="review__modal-form">
            <input type="text" class="review__modal-input" placeholder="Họ và tên">
            <input type="tel" class="review__modal-input" placeholder="Số điện thoại">
            <textarea class="review__modal-textarea" placeholder="Nội dung"></textarea>

            <label class="review__modal-checkbox">
                <input type="checkbox" class="review__modal-checkbox-input">
                Đồng ý với <a href="#" class="review__modal-link">điều khoản</a> và 
                <a href="#" class="review__modal-link">điều kiện</a> của chúng tôi
            </label>

            <button type="submit" class="review__modal-button">GỬI</button>
        </form>
    </div>
</div>

<script>
    const ratingBtn = document.querySelector('.js__rating-btn') 
    const modalRating = document.querySelector('.js__rating-modal')
    const modalRatingContent = document.querySelector('.js__rating-content')

    function showRatingForm() {
        modalRating.classList.add('open')
    }

    function hideRatingForm() {
        modalRating.classList.remove('open')
    }
    
    ratingBtn.addEventListener('click', showRatingForm)

    modalRating.addEventListener('click', hideRatingForm )

    modalRatingContent.addEventListener('click', function(event){
        event.stopPropagation()
    } )
</script>

<!-- modal form giỏ hàng -->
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

            <li class="cart__item">
                <div class="cart__item-image-wrapper">
                    <img src="<?= BASE_URL ?>assets/img/img-chao.png" alt="Chảo Inox Impact" class="cart__item-image">
                </div>
                <div class="cart__item-details">
                    <div class="cart__item-name">Chảo Inox Impact</div>
                    <p class="cart__item-option">Màu bạc, 24cm</p>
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
        </ul>

        <div class="cart__footer">
            <a href="<?= BASE_URL ?>view/order/ThanhToanDaDangNhap.php" class="cart__checkout-button">THANH TOÁN</a>
            <a href="<?= BASE_URL ?>view/product/DanhMucSanPham.php" class="cart__continue-shopping-button">TIẾP TỤC MUA HÀNG</a>
        </div>
    </div>
</div>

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

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>