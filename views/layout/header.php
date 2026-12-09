<?php
startSession();
$currentUser = currentUser();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Nước Hoa Chính Hãng') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(BASE_URL) ?>assets/css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= e(BASE_URL) ?>?act=/">
            <i class="bi bi-droplet-half"></i> Perfume Shop
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= e(BASE_URL) ?>?act=/">Trang chủ</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(BASE_URL) ?>?act=san-pham">Sản phẩm</a></li>
            </ul>

            <form class="d-flex me-lg-3 my-2 my-lg-0" role="search" action="<?= e(BASE_URL) ?>" method="get">
                <input type="hidden" name="act" value="san-pham">
                <div class="input-group input-group-sm">
                    <input class="form-control" type="search" name="keyword"
                           placeholder="Tìm nước hoa, thương hiệu..." value="<?= e($_GET['keyword'] ?? '') ?>">
                    <button class="btn btn-outline-light" type="submit"><i class="bi bi-search"></i></button>
                </div>
            </form>

            <ul class="navbar-nav align-items-lg-center">
                <?php if ($currentUser): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?= e($currentUser['name']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= e(BASE_URL) ?>?act=thong-tin">Thông tin cá nhân</a></li>
                            <li><a class="dropdown-item" href="<?= e(BASE_URL) ?>?act=don-hang">Đơn hàng của tôi</a></li>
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
                    <li class="nav-item"><a class="nav-link" href="<?= e(BASE_URL) ?>?act=dang-nhap">Đăng nhập</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= e(BASE_URL) ?>?act=dang-ky">Đăng ký</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="flex-grow-1">
    <div class="container py-4">
        <?php renderFlash(); ?>
