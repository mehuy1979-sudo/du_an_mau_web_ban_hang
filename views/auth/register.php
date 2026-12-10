<?php
$title = $title ?? 'Đăng ký';
require './views/layout/header.php';
?>
<div class="auth-wrap my-5">
    <aside class="auth-aside">
        <span class="eyebrow">Thành viên mới</span>
        <div>
            <h2>Một tài khoản,<br>một mùi hương<br>để nhớ.</h2>
            <p class="mt-3 mb-0">
                Tạo tài khoản miễn phí để đặt hàng nhanh hơn, xem lại lịch sử đơn
                và nhận ưu đãi dành riêng cho thành viên.
            </p>
        </div>
        <p class="mb-0" style="font-size: .68rem; letter-spacing: .16em; text-transform: uppercase; opacity: .5;">
            Miễn phí · Không spam
        </p>
    </aside>

    <div class="auth-body">
        <h1>Đăng ký</h1>

        <?php if (!empty($errors)): ?>
            <div class="form-errors mb-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div><?= e(implode(' ', $errors)) ?></div>
            </div>
        <?php endif; ?>

        <form action="<?= e(BASE_URL) ?>?act=dang-ky-post" method="post" novalidate>
            <?= csrfField() ?>
            <div class="mb-3">
                <label class="form-label" for="regName">Họ tên</label>
                <input type="text" id="regName" name="name" class="form-control" required
                       autocomplete="name" value="<?= e($_POST['name'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label" for="regEmail">Email</label>
                <input type="email" id="regEmail" name="email" class="form-control" required
                       autocomplete="email" value="<?= e($_POST['email'] ?? '') ?>">
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="regPassword">Mật khẩu</label>
                    <input type="password" id="regPassword" name="password" class="form-control" required
                           autocomplete="new-password">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="regPasswordConfirm">Xác nhận</label>
                    <input type="password" id="regPasswordConfirm" name="password_confirm" class="form-control" required
                           autocomplete="new-password">
                </div>
            </div>
            <button type="submit" class="btn btn-dark w-100 mt-2">Tạo tài khoản</button>
        </form>

        <p class="auth-switch mb-0">
            Đã có tài khoản? <a href="<?= e(BASE_URL) ?>?act=dang-nhap">Đăng nhập</a>
        </p>
    </div>
</div>
<?php require './views/layout/footer.php'; ?>
