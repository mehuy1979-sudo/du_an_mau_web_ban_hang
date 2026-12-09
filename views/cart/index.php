<?php
$title = $title ?? 'Giỏ hàng';
$cartCount = $cartCount ?? 0;
$total = $total ?? 0;
$hasInvalid = false;
foreach ($items as $item) {
    if ((int) $item['status'] !== 1) {
        $hasInvalid = true;
    }
}
require './views/layout/header.php';
?>

<div class="page-head">
    <span class="eyebrow">Giỏ hàng</span>
    <h1>Giỏ hàng của bạn</h1>
</div>

<?php if (empty($items)): ?>
    <div class="empty-state my-5">
        <h3>Giỏ hàng đang trống</h3>
        <p>Hãy thêm vài chai nước hoa bạn thích vào giỏ trước khi thanh toán.</p>
        <a href="<?= e(BASE_URL) ?>?act=san-pham" class="btn btn-dark">Khám phá bộ sưu tập</a>
    </div>
<?php else: ?>
    <div class="row g-4 g-lg-5 pb-5">
        <div class="col-lg-8">
            <div class="cart-list">
                <?php foreach ($items as $item): ?>
                    <?php
                    $isAvailable = (int) $item['status'] === 1 && (int) $item['stock'] > 0;
                    $lineTotal = (int) $item['price'] * (int) $item['quantity'];
                    $tone = categoryTone((int) ($item['category_id'] ?? 0));
                    ?>
                    <div class="cart-row <?= $isAvailable ? '' : 'is-disabled' ?>">
                        <a class="cart-thumb" href="<?= e(BASE_URL) ?>?act=san-pham-chi-tiet&id=<?= (int) $item['product_id'] ?>"
                           style="--tone-bg: <?= e($tone['bg']) ?>;
                                  --liquid: <?= e($tone['liquid']) ?>;">
                            <span class="product-placeholder" aria-hidden="true">
                                <span class="flacon">
                                    <span class="flacon-cap"></span>
                                    <span class="flacon-neck"></span>
                                    <span class="flacon-body"></span>
                                </span>
                            </span>
                        </a>

                        <div class="cart-main">
                            <div class="product-brand"><?= e($item['brand']) ?></div>
                            <h3 class="cart-name">
                                <a href="<?= e(BASE_URL) ?>?act=san-pham-chi-tiet&id=<?= (int) $item['product_id'] ?>">
                                    <?= e($item['name']) ?>
                                </a>
                            </h3>
                            <p class="cart-meta">
                                <?= formatPrice($item['price']) ?> / chai
                                <?php if (!$isAvailable): ?>
                                    · <span class="text-danger">Ngừng bán</span>
                                <?php endif; ?>
                            </p>

                            <?php if ($isAvailable): ?>
                                <form class="cart-qty" action="<?= e(BASE_URL) ?>?act=gio-hang-cap-nhat" method="post">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="product_id" value="<?= (int) $item['product_id'] ?>">
                                    <label class="visually-hidden" for="qty<?= (int) $item['product_id'] ?>">Số lượng</label>
                                    <input id="qty<?= (int) $item['product_id'] ?>" type="number" name="quantity"
                                           value="<?= (int) $item['quantity'] ?>" min="1" max="<?= (int) $item['stock'] ?>">
                                    <button type="submit" class="cart-link">Cập nhật</button>
                                </form>
                            <?php endif; ?>
                        </div>

                        <div class="cart-side">
                            <span class="cart-line-total"><?= formatPrice($lineTotal) ?></span>
                            <form action="<?= e(BASE_URL) ?>?act=gio-hang-xoa" method="post">
                                <?= csrfField() ?>
                                <input type="hidden" name="product_id" value="<?= (int) $item['product_id'] ?>">
                                <button type="submit" class="cart-link is-danger">Xóa</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <a href="<?= e(BASE_URL) ?>?act=san-pham" class="cart-continue">
                <i class="bi bi-arrow-left"></i> Tiếp tục mua sắm
            </a>
        </div>

        <aside class="col-lg-4">
            <div class="cart-summary">
                <h2 class="cart-summary-title">Tóm tắt đơn</h2>

                <div class="cart-summary-row">
                    <span>Số lượng</span>
                    <span><?= (int) $cartCount ?> sản phẩm</span>
                </div>
                <div class="cart-summary-row">
                    <span>Tạm tính</span>
                    <span><?= formatPrice($total) ?></span>
                </div>
                <div class="cart-summary-row">
                    <span>Vận chuyển</span>
                    <span>Miễn phí</span>
                </div>
                <div class="cart-summary-row is-total">
                    <span>Tổng cộng</span>
                    <strong><?= formatPrice($total) ?></strong>
                </div>

                <a href="<?= e(BASE_URL) ?>?act=thanh-toan"
                   class="btn btn-dark w-100 mt-4 <?= $hasInvalid ? 'disabled pe-none' : '' ?>">
                    Thanh toán
                </a>
                <p class="cart-note">Thanh toán khi nhận hàng (COD) — kiểm tra trước khi trả tiền.</p>
            </div>
        </aside>
    </div>
<?php endif; ?>

<?php require './views/layout/footer.php'; ?>
