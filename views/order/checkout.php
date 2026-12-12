<?php
$title = $title ?? 'Đặt hàng';
$errors = $errors ?? [];
require './views/layout/header.php';
?>

<div class="page-head">
    <span class="eyebrow">Bước cuối</span>
    <h1>Đặt hàng</h1>
</div>

<?php if ($errors): ?>
    <div class="form-errors" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div><?= e(implode(' ', $errors)) ?></div>
    </div>
<?php endif; ?>

<?php if (!empty($hasInvalid)): ?>
    <div class="form-errors" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>Một số sản phẩm đã thay đổi tồn kho. Vui lòng kiểm tra lại giỏ hàng trước khi đặt.</div>
    </div>
<?php endif; ?>

<form action="<?= e(BASE_URL) ?>?act=dang-dat-hang" method="post" novalidate>
    <?= csrfField() ?>
    <div class="row g-4 g-lg-5 pb-5">
        <div class="col-lg-7">
            <section class="profile-panel">
                <h2 class="profile-panel-title">Thông tin nhận hàng</h2>
                <p class="profile-panel-sub">Điền sẵn từ hồ sơ — chỉnh lại nếu giao cho người khác.</p>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="receiverName">Tên người nhận</label>
                        <input type="text" id="receiverName" name="receiver_name" class="form-control"
                               required autocomplete="name" value="<?= e($receiverName) ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="receiverPhone">Số điện thoại</label>
                        <input type="tel" id="receiverPhone" name="receiver_phone" class="form-control"
                               required autocomplete="tel" placeholder="0912 345 678"
                               value="<?= e($receiverPhone) ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="receiverAddress">Địa chỉ giao hàng</label>
                    <input type="text" id="receiverAddress" name="receiver_address" class="form-control"
                           required autocomplete="street-address"
                           placeholder="Số nhà, đường, phường, quận, thành phố"
                           value="<?= e($receiverAddress) ?>">
                </div>
                <div class="mb-0">
                    <label class="form-label" for="orderNote">Ghi chú (không bắt buộc)</label>
                    <textarea id="orderNote" name="note" class="form-control" rows="2"
                              placeholder="Ví dụ: giao ngoài giờ hành chính, gọi trước khi giao..."><?= e($note) ?></textarea>
                </div>
            </section>

            <section class="profile-panel checkout-pay">
                <div class="d-flex align-items-start gap-3">
                    <span class="checkout-pay-icon" aria-hidden="true"><i class="bi bi-cash-coin"></i></span>
                    <div>
                        <h2 class="profile-panel-title">Thanh toán khi nhận hàng</h2>
                        <p class="profile-panel-sub mb-0">
                            Bạn chỉ thanh toán bằng tiền mặt cho nhân viên giao hàng sau khi đã kiểm tra sản phẩm.
                        </p>
                    </div>
                </div>
            </section>
        </div>

        <aside class="col-lg-5">
            <div class="cart-summary">
                <h2 class="cart-summary-title">Đơn hàng của bạn</h2>

                <ul class="checkout-items">
                    <?php foreach ($items as $item): ?>
                        <?php
                        $tone = categoryTone((int) $item['category_id']);
                        $lineTotal = (int) $item['price'] * (int) $item['quantity'];
                        ?>
                        <li class="checkout-item">
                            <span class="checkout-thumb" style="--tone-bg: <?= e($tone['bg']) ?>;" aria-hidden="true">
                                <?= productThumbInner($item) ?>
                            </span>
                            <span class="checkout-item-main">
                                <span class="checkout-item-name"><?= e($item['name']) ?></span>
                                <span class="checkout-item-meta">SL <?= (int) $item['quantity'] ?> · <?= formatPrice($item['price']) ?></span>
                            </span>
                            <span class="checkout-item-total"><?= formatPrice($lineTotal) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="coupon-box">
                    <label class="form-label" for="couponCode">Mã giảm giá</label>
                    <?php if (!empty($coupon)): ?>
                        <div class="coupon-applied">
                            <span>
                                <i class="bi bi-ticket-perforated"></i>
                                <strong><?= e($couponCode) ?></strong>
                                <small><?= e(couponLabel($coupon)) ?></small>
                            </span>
                            <button type="submit" class="coupon-remove" name="coupon_action" value="remove"
                                    formaction="<?= e(BASE_URL) ?>?act=xoa-ma-giam-gia"
                                    formnovalidate title="Bỏ mã giảm giá">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                    <?php else: ?>
                        <div class="coupon-input">
                            <input type="text" id="couponCode" name="coupon_code" class="form-control text-uppercase"
                                   placeholder="Nhập mã giảm giá" autocomplete="off"
                                   value="<?= e($couponCode ?? '') ?>">
                            <button type="submit" class="btn btn-outline-dark"
                                    formaction="<?= e(BASE_URL) ?>?act=ap-dung-ma-giam-gia"
                                    formnovalidate>Áp dụng</button>
                        </div>
                        <?php if (!empty($couponError)): ?>
                            <p class="coupon-error"><i class="bi bi-exclamation-circle"></i> <?= e($couponError) ?></p>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <div class="cart-summary-row">
                    <span>Tạm tính</span>
                    <span><?= formatPrice($total) ?></span>
                </div>
                <?php if (!empty($discount) && $discount > 0): ?>
                    <div class="cart-summary-row is-discount">
                        <span>Giảm giá <?php if (!empty($couponCode)): ?>(<?= e($couponCode) ?>)<?php endif; ?></span>
                        <span>-<?= formatPrice($discount) ?></span>
                    </div>
                <?php endif; ?>
                <div class="cart-summary-row is-total">
                    <span>Tổng cộng</span>
                    <strong><?= formatPrice($grandTotal ?? $total) ?></strong>
                </div>

                <button type="submit" class="btn btn-dark w-100 mt-4">
                    Xác nhận đặt hàng
                </button>
                <a href="<?= e(BASE_URL) ?>?act=gio-hang" class="cart-continue justify-content-center w-100">
                    <i class="bi bi-arrow-left"></i> Sửa giỏ hàng
                </a>
            </div>
        </aside>
    </div>
</form>

<?php require './views/layout/footer.php'; ?>
