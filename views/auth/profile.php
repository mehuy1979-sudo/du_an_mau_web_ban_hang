<?php
$title = $title ?? 'Thông tin cá nhân';
$errors = $errors ?? [];
require './views/layout/header.php';

$initial = mb_strtoupper(mb_substr($user['name'] ?? '?', 0, 1));
$joined = !empty($user['created_at']) ? date('d/m/Y', strtotime($user['created_at'])) : null;
?>

<div class="page-head">
    <span class="eyebrow">Tài khoản</span>
    <h1>Thông tin cá nhân</h1>
</div>

<div class="row g-4 g-lg-5 pb-5">
    <aside class="col-lg-4">
        <div class="profile-card">
            <div class="profile-avatar" aria-hidden="true"><?= e($initial) ?></div>
            <h2 class="profile-name"><?= e($user['name']) ?></h2>
            <p class="profile-email"><?= e($user['email']) ?></p>
            <?php if ($joined): ?>
                <p class="profile-since">Thành viên từ <?= e($joined) ?></p>
            <?php endif; ?>

            <dl class="profile-facts">
                <div>
                    <dt>Số điện thoại</dt>
                    <dd><?= e($user['phone'] ?: 'Chưa cập nhật') ?></dd>
                </div>
                <div>
                    <dt>Địa chỉ</dt>
                    <dd><?= e($user['address'] ?: 'Chưa cập nhật') ?></dd>
                </div>
            </dl>

            <a class="btn btn-outline-dark w-100 mt-4" href="<?= e(BASE_URL) ?>?act=don-hang">
                <i class="bi bi-receipt"></i> Đơn hàng của tôi
            </a>
        </div>
    </aside>

    <div class="col-lg-8">
        <?php if ($errors): ?>
            <div class="form-errors" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div><?= e(implode(' ', $errors)) ?></div>
            </div>
        <?php endif; ?>

        <section class="profile-panel">
            <h2 class="profile-panel-title">Thông tin liên hệ</h2>
            <p class="profile-panel-sub">Thông tin này được dùng để điền sẵn khi bạn đặt hàng.</p>

            <form action="<?= e(BASE_URL) ?>?act=thong-tin-cap-nhat" method="post" novalidate>
                <?= csrfField() ?>
                <div class="mb-3">
                    <label class="form-label" for="profileName">Họ tên</label>
                    <input type="text" id="profileName" name="name" class="form-control" required
                           autocomplete="name" value="<?= e($user['name']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="profileEmail">Email</label>
                    <input type="email" id="profileEmail" class="form-control" disabled
                           value="<?= e($user['email']) ?>">
                    <div class="form-hint">Email không thể thay đổi.</div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="profilePhone">Số điện thoại</label>
                        <input type="tel" id="profilePhone" name="phone" class="form-control"
                               autocomplete="tel" placeholder="0912 345 678"
                               value="<?= e($user['phone'] ?? '') ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="profileAddress">Địa chỉ</label>
                        <input type="text" id="profileAddress" name="address" class="form-control"
                               autocomplete="street-address" placeholder="Số nhà, đường, quận, thành phố"
                               value="<?= e($user['address'] ?? '') ?>">
                    </div>
                </div>
                <button type="submit" class="btn btn-dark">Lưu thay đổi</button>
            </form>
        </section>

        <section class="profile-panel">
            <h2 class="profile-panel-title">Đổi mật khẩu</h2>
            <p class="profile-panel-sub">Dùng mật khẩu mạnh, tối thiểu 6 ký tự.</p>

            <form action="<?= e(BASE_URL) ?>?act=thong-tin-doi-mat-khau" method="post" novalidate>
                <?= csrfField() ?>
                <div class="mb-3">
                    <label class="form-label" for="currentPassword">Mật khẩu hiện tại</label>
                    <input type="password" id="currentPassword" name="current_password" class="form-control"
                           required autocomplete="current-password">
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="newPassword">Mật khẩu mới</label>
                        <input type="password" id="newPassword" name="new_password" class="form-control"
                               required autocomplete="new-password">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="newPasswordConfirm">Xác nhận mật khẩu mới</label>
                        <input type="password" id="newPasswordConfirm" name="new_password_confirm" class="form-control"
                               required autocomplete="new-password">
                    </div>
                </div>
                <button type="submit" class="btn btn-outline-dark">Cập nhật mật khẩu</button>
            </form>
        </section>
    </div>
</div>

<?php require './views/layout/footer.php'; ?>
