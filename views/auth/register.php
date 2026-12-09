<?php
$title = $title ?? 'Đăng ký';
require './views/layout/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h3 class="text-center mb-4">Đăng ký tài khoản</h3>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $error): ?>
                                <li><?= e($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= e(BASE_URL) ?>?act=dang-ky-post" method="post" novalidate>
                    <?= csrfField() ?>
                    <div class="mb-3">
                        <label class="form-label">Họ tên</label>
                        <input type="text" name="name" class="form-control" required
                               value="<?= e($_POST['name'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required
                               value="<?= e($_POST['email'] ?? '') ?>">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mật khẩu</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Xác nhận mật khẩu</label>
                            <input type="password" name="password_confirm" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-dark w-100">Đăng ký</button>
                </form>

                <p class="text-center mt-3 mb-0 small">
                    Đã có tài khoản?
                    <a href="<?= e(BASE_URL) ?>?act=dang-nhap">Đăng nhập</a>
                </p>
            </div>
        </div>
    </div>
</div>
<?php require './views/layout/footer.php'; ?>
