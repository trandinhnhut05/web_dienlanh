<?php

//helpers
$base = defined('BASE_PATH') ? BASE_PATH : '';
function asset($path){
    $base = defined('BASE_PATH') ? BASE_PATH : '';
    return $base . '/assets/' . ltrim($path, '/');

}

function url_path($path){
    $base = defined('BASE_PATH') ? BASE_PATH : '';
    return $base . '/' . ltrim($path, '/');
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Web Điện Lạnh') ?></title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/app.css">
<script src="<?= BASE_PATH ?>/assets/js/app.js"></script>
</head>
<body>
    <header class="topbar">
        <div class="container topbar_row">

            <div class="search"></div>

            <div class="action"></div>
        </div>
        
        <nav class="nav">
            <div class="container nav_row">
                <a class="nav__item nav__item--bold" href="#"><span class="hamburger">☰</span> Danh mục sản phẩm</a>
                <a class="nav__item" href="#">⚡ Flash Sales</a>
                <a class="nav__item" href="#">Trả góp 0%</a>
                <a class="nav__item" href="#">Đặt lịch sửa chữa</a>
                <a class="nav__item" href="#">Tin khuyến mãi</a>
                <div class="nav__spacer"></div>
                <a class="nav__item" href="#">Hệ thống cửa hàng</a>
                <a class="nav__item" href="#"><b>Hotline:</b> 099999998</a>
                <div class="nav__space"></div>
                <a class="nav__item" href="#">Hệ thống cửa hàng</a>
                <a class="nav__item" href="#"><b>Hotline:</b> 099999998</a>
            </div>
        </nav>
    </header>

    <main>
        <?= $content ?>
    </main>

    <footer class="footer">
        <div class="container footer__grid">
            <div>
                <div class="footer__title">Điện lạnh</div>
                <p class="muted">chuyên máy lạnh - tủ lạnh - máy giặt - bình nóng lạnh - sửa chữa tại nhà</p>
                <div class="footer__pill">Hỗ trợ 24/7</div>
            </div>

            <div>
                <div class="footer__title">Chính sách</div>
                <a href="#" class="footer__link">Bảo hành</a>
                <a href="#" class="footer__link">Đổi trả</a>
                <a href="#" class="footer__link">Thanh toán</a>

            </div>
            <div>
                <div class="footer__title">Danh mụch</div>
                <a href="#" class="footer__link">Máy lạnh</a>
                <a href="#" class="footer__link">Máy giặt</a>
                <a href="#" class="footer__link">Tử lạnh</a>
                <a href="#" class="footer__link">Thiết bị gia dụng</a>
            </div>
            <div>
                <div class="footer__title">Liên hệ</div>
                <p class="muted">Đà Nẵng, Việt Nam</p>
                <p class="muted">Email: nhut@gmail.com</p>
                <p class="muted">Hotline: 0338737328</p>
            </div>

        </div>

        <div class="container footer__bottom">
            <span class="muted">© <?= date('Y') ?> Điện lạnh</span>
            <span class="muted">Build by PHP MVC</span>

        </div>
    </footer>

    <script src="<?= asset('js/app.js') ?>"></script>

    

    
</body>
</html>