<?php
startSession();
$adminUser = $_SESSION['admin'] ?? null;
$adminAct = $_GET['act'] ?? '';
$adminInitial = mb_strtoupper(mb_substr($adminUser['name'] ?? '?', 0, 1));
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(isset($title) ? $title . ' — Quản trị' : 'Quản trị — Perfume Shop') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(BASE_URL) ?>assets/css/style.css" rel="stylesheet">
    <link href="<?= e(BASE_URL) ?>assets/css/admin.css" rel="stylesheet">
</head>
<body class="admin-body">
<div class="admin-shell">
    <?php require './views/admin/layout/sidebar.php'; ?>

    <div class="admin-main">
        <header class="admin-topbar">
            <button class="admin-menu-toggle" type="button" aria-label="Mở menu" data-admin-toggle>
                <i class="bi bi-list"></i>
            </button>
            <h1 class="admin-page-title"><?= e($title ?? 'Quản trị') ?></h1>

            <div class="admin-user">
                <a class="admin-store-link" href="<?= e(BASE_URL) ?>?act=/" target="_blank" rel="noopener">
                    <i class="bi bi-box-arrow-up-right"></i> Xem cửa hàng
                </a>
                <span class="admin-avatar" aria-hidden="true"><?= e($adminInitial) ?></span>
                <div class="dropdown">
                    <button class="admin-user-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?= e($adminUser['name'] ?? 'Quản trị') ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text small text-muted"><?= e($adminUser['email'] ?? '') ?></span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="<?= e(BASE_URL) ?>?act=admin-logout" method="post">
                                <?= csrfField() ?>
                                <button class="dropdown-item" type="submit">Đăng xuất</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="admin-content">
            <?php renderFlash(); ?>
