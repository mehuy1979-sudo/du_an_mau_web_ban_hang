<?php
startSession();
$currentUser = currentUser();
$currentAct = $_GET['act'] ?? '/';
$isHome = $currentAct === '/' || $currentAct === '';
$isProducts = in_array($currentAct, ['san-pham', 'san-pham-chi-tiet'], true);
$isArticles = in_array($currentAct, ['bai-viet', 'bai-viet-chi-tiet'], true);
$isOrders = in_array($currentAct, ['don-hang', 'don-hang-chi-tiet'], true);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(isset($title) ? $title . ' — Perfume Shop' : 'Perfume Shop — Nước hoa chính hãng') ?></title>
    <meta name="description" content="Perfume Shop — tuyển chọn nước hoa chính hãng từ những nhà nước hoa lâu đời. Thanh toán khi nhận hàng trên toàn quốc.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700&family=Spectral:ital,wght@0,300;0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(BASE_URL) ?>assets/css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg site-nav">
    <div class="container">
        <a class="navbar-brand" href="<?= e(BASE_URL) ?>?act=/">
            Perfume Shop <span class="brand-mark">TP. Hồ Chí Minh</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Mở menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-lg-4 ms-lg-4">
                <li class="nav-item">
                    <a class="nav-link <?= $isHome ? 'active' : '' ?>" href="<?= e(BASE_URL) ?>?act=/">Trang chủ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $isProducts ? 'active' : '' ?>" href="<?= e(BASE_URL) ?>?act=san-pham">Bộ sưu tập</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $isArticles ? 'active' : '' ?>" href="<?= e(BASE_URL) ?>?act=bai-viet">Bài viết</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $isOrders ? 'active' : '' ?>" href="<?= e(BASE_URL) ?>?act=don-hang">Đơn hàng</a>
                </li>
            </ul>

            <form class="nav-search ms-lg-auto me-lg-4 my-2 my-lg-0" role="search" action="<?= e(BASE_URL) ?>" method="get">
                <input type="hidden" name="act" value="san-pham">
                <label class="visually-hidden" for="navKeyword">Tìm sản phẩm</label>
                <input id="navKeyword" type="search" name="keyword"
                       placeholder="Tìm nước hoa"
                       value="<?= e($_GET['keyword'] ?? '') ?>">
                <button type="submit" aria-label="Tìm kiếm"><i class="bi bi-search"></i></button>
            </form>

            <ul class="navbar-nav align-items-lg-center">
                <?php $navCartCount = cartCount(); ?>
                <li class="nav-item">
                    <a class="nav-cart" href="<?= e(BASE_URL) ?>?act=gio-hang" aria-label="Giỏ hàng">
                        <i class="bi bi-bag"></i>
                        <?php if ($navCartCount > 0): ?>
                            <span class="nav-cart-count"><?= (int) $navCartCount ?></span>
                        <?php endif; ?>
                    </a>
                </li>

                <?php if ($currentUser): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link nav-account dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?= e($currentUser['name']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= e(BASE_URL) ?>?act=thong-tin">Thông tin cá nhân</a></li>
                            <li><a class="dropdown-item" href="<?= e(BASE_URL) ?>?act=don-hang">Đơn hàng của tôi</a></li>
                            <li><a class="dropdown-item" href="<?= e(BASE_URL) ?>?act=gio-hang">Giỏ hàng</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="<?= e(BASE_URL) ?>?act=dang-xuat" method="post">
                                    <?= csrfField() ?>
                                    <button class="dropdown-item" type="submit">Đăng xuất</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link nav-account" href="<?= e(BASE_URL) ?>?act=dang-nhap">Đăng nhập</a></li>
                    <li class="nav-item ms-lg-2 mt-1 mt-lg-0">
                        <a class="btn btn-dark btn-sm w-100" href="<?= e(BASE_URL) ?>?act=dang-ky">Đăng ký</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="flex-grow-1">
    <?php renderFlash(); ?>
    <div class="container">
