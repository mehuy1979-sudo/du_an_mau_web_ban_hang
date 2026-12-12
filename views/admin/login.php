<?php
$title = $title ?? 'Đăng nhập quản trị';
$errors = $errors ?? [];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> — Perfume Shop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(BASE_URL) ?>assets/css/style.css" rel="stylesheet">
    <link href="<?= e(BASE_URL) ?>assets/css/admin.css" rel="stylesheet">
</head>
<body class="admin-login-body">
<?php renderFlash(); ?>

<div class="admin-login-card">
    <div class="admin-login-brand">
        Perfume<span>Admin</span>
    </div>
    <p class="admin-login-sub">Khu vực quản trị nội dung và đơn hàng.</p>

    <?php if ($errors): ?>
        <div class="form-errors" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div><?= e(implode(' ', $errors)) ?></div>
        </div>
    <?php endif; ?>

    <form action="<?= e(BASE_URL) ?>?act=admin-login-post" method="post" novalidate>
        <?= csrfField() ?>
        <div class="mb-3">
            <label class="form-label" for="adminEmail">Email</label>
            <input type="email" id="adminEmail" name="email" class="form-control" required
                   autocomplete="email" value="<?= e($_POST['email'] ?? '') ?>">
        </div>
        <div class="mb-4">
            <label class="form-label" for="adminPassword">Mật khẩu</label>
            <input type="password" id="adminPassword" name="password" class="form-control" required
                   autocomplete="current-password">
        </div>
        <button type="submit" class="btn btn-dark w-100">Đăng nhập</button>
    </form>

    <a class="admin-login-back" href="<?= e(BASE_URL) ?>?act=/">
        <i class="bi bi-arrow-left"></i> Về cửa hàng
    </a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(BASE_URL) ?>assets/js/app.js?v=<?= (int) @filemtime(PATH_ROOT . 'assets/js/app.js') ?>"></script>
</body>
</html>
