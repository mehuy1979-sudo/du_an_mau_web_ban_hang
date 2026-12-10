<?php
$title = $title ?? 'Đăng nhập';
require './views/layout/header.php';
?>
<div class="auth-wrap my-5">
    <aside class="auth-aside">
        <span class="eyebrow">Perfume Shop</span>
        <div>
            <h2>Khám phá<br>hương thơm<br>của riêng mình.</h2>
            <p class="mt-3 mb-0">
                Đăng nhập để theo dõi đơn hàng, lưu sản phẩm yêu thích và nhận gợi ý
                mùi hương phù hợp.
            </p>
        </div>
        <p class="mb-0" style="font-size: .68rem; letter-spacing: .16em; text-transform: uppercase; opacity: .5;">
            Chính hãng · COD · Toàn quốc
        </p>
    </aside>

    <div class="auth-body">
        <h1>Đăng nhập</h1>

        <?php if (!empty($errors)): ?>
            <div class="form-errors mb-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div><?= e(implode(' ', $errors)) ?></div>
            </div>
        <?php endif; ?>

        <form action="<?= e(BASE_URL) ?>?act=dang-nhap-post" method="post" novalidate>
            <?= csrfField() ?>
            <div class="mb-3">
                <label class="form-label" for="loginEmail">Email</label>
                <input type="email" id="loginEmail" name="email" class="form-control" required
                       autocomplete="email" value="<?= e($_POST['email'] ?? '') ?>">
            </div>
            <div class="mb-4">
                <label class="form-label" for="loginPassword">Mật khẩu</label>
                <input type="password" id="loginPassword" name="password" class="form-control" required
                       autocomplete="current-password">
            </div>
            <button type="submit" class="btn btn-dark w-100">Đăng nhập</button>
        </form>

        <p class="auth-switch mb-0">
            Chưa có tài khoản? <a href="<?= e(BASE_URL) ?>?act=dang-ky">Đăng ký ngay</a>
        </p>
    </div>
</div>
<?php require './views/layout/footer.php'; ?>
