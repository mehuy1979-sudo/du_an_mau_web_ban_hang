<?php
$title = $title ?? 'Chi tiết đơn hàng';
require './views/layout/header.php';

[$label, $tone] = orderStatus($order['status']);
$canCancel = $order['status'] === 'pending';
?>

<div class="breadcrumb-line">
    <a href="<?= e(BASE_URL) ?>?act=don-hang">Đơn hàng</a>
    <span class="sep">/</span>
    <span class="current">#<?= (int) $order['id'] ?></span>
</div>

<div class="page-head order-detail-head">
    <div>
        <span class="eyebrow">Đơn hàng #<?= (int) $order['id'] ?></span>
        <h1>Chi tiết đơn hàng</h1>
    </div>
    <span class="status-pill <?= e($tone) ?>"><?= e($label) ?></span>
</div>

<div class="row g-4 g-lg-5 pb-5">
    <div class="col-lg-7">
        <section class="profile-panel">
            <h2 class="profile-panel-title">Sản phẩm</h2>
            <ul class="order-items">
                <?php foreach ($order['items'] as $item): ?>
                    <?php $toneItem = categoryTone((int) ($item['category_id'] ?? 0)); ?>
                    <li class="order-item">
                        <span class="checkout-thumb" style="--tone-bg: <?= e($toneItem['bg']) ?>;" aria-hidden="true">
                            <?= productThumbInner($item) ?>
                        </span>
                        <span class="order-item-main">
                            <span class="checkout-item-name">
                            <?php if (!empty($item['product_id'])): ?>
                                <a href="<?= e(BASE_URL) ?>?act=san-pham-chi-tiet&id=<?= (int) $item['product_id'] ?>"><?= e($item['name']) ?></a>
                            <?php else: ?>
                                <?= e($item['name']) ?>
                            <?php endif; ?>
                        </span>
                            <span class="checkout-item-meta">SL <?= (int) $item['quantity'] ?> · <?= formatPrice($item['price']) ?></span>
                        </span>
                        <span class="checkout-item-total"><?= formatPrice((int) $item['price'] * (int) $item['quantity']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>

            <?php $orderSubtotal = 0; foreach ($order['items'] as $item) { $orderSubtotal += (int) $item['price'] * (int) $item['quantity']; } ?>
            <?php if ((float) ($order['discount'] ?? 0) > 0): ?>
                <div class="cart-summary-row">
                    <span>Tạm tính</span>
                    <span><?= formatPrice($orderSubtotal) ?></span>
                </div>
                <div class="cart-summary-row is-discount">
                    <span>Giảm giá <?php if (!empty($order['coupon_code'])): ?>(<?= e($order['coupon_code']) ?>)<?php endif; ?></span>
                    <span>-<?= formatPrice($order['discount']) ?></span>
                </div>
            <?php endif; ?>
            <div class="cart-summary-row is-total">
                <span>Tổng cộng</span>
                <strong><?= formatPrice($order['total']) ?></strong>
            </div>
        </section>

        <section class="profile-panel">
            <h2 class="profile-panel-title">Thông tin giao hàng</h2>
            <dl class="order-meta">
                <div>
                    <dt>Người nhận</dt>
                    <dd><?= e($order['receiver_name']) ?></dd>
                </div>
                <div>
                    <dt>Số điện thoại</dt>
                    <dd><?= e($order['phone']) ?></dd>
                </div>
                <div>
                    <dt>Địa chỉ</dt>
                    <dd><?= e($order['address']) ?></dd>
                </div>
                <?php if (!empty($order['note'])): ?>
                    <div>
                        <dt>Ghi chú</dt>
                        <dd><?= e($order['note']) ?></dd>
                    </div>
                <?php endif; ?>
                <div>
                    <dt>Thanh toán</dt>
                    <dd>Khi nhận hàng (COD)</dd>
                </div>
                <div>
                    <dt>Ngày đặt</dt>
                    <dd><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></dd>
                </div>
            </dl>
        </section>
    </div>

    <aside class="col-lg-5">
        <div class="cart-summary">
            <h2 class="cart-summary-title">Trạng thái</h2>
            <ol class="order-timeline">
                <?php
                $steps = [
                    'pending'   => 'Chờ xử lý',
                    'confirmed' => 'Đã xác nhận',
                    'shipping'  => 'Đang giao hàng',
                    'completed' => 'Hoàn tất',
                ];
                $stepIndex = ['pending' => 0, 'confirmed' => 1, 'shipping' => 2, 'completed' => 3];
                $current = $stepIndex[$order['status']] ?? -1;
                ?>
                <?php foreach ($steps as $key => $text): ?>
                    <?php
                    $index = $stepIndex[$key];
                    $state = $order['status'] === 'cancelled'
                        ? 'is-muted'
                        : ($index < $current ? 'is-done' : ($index === $current ? 'is-current' : ''));
                    ?>
                    <li class="order-step <?= $state ?>">
                        <span class="order-step-dot"></span>
                        <span><?= e($text) ?></span>
                    </li>
                <?php endforeach; ?>
            </ol>

            <?php if ($order['status'] === 'cancelled'): ?>
                <p class="order-cancelled-note"><i class="bi bi-x-circle"></i> Đơn hàng đã được hủy.</p>
            <?php endif; ?>

            <?php if ($canCancel): ?>
                <form action="<?= e(BASE_URL) ?>?act=huy-don&id=<?= (int) $order['id'] ?>" method="post"
                      onsubmit="return confirm('Bạn chắc chắn muốn hủy đơn hàng này?');">
                    <?= csrfField() ?>
                    <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                    <button type="submit" class="btn btn-outline-dark w-100 mt-3">Hủy đơn hàng</button>
                </form>
            <?php endif; ?>

            <a href="<?= e(BASE_URL) ?>?act=don-hang" class="cart-continue justify-content-center w-100">
                <i class="bi bi-arrow-left"></i> Về danh sách đơn
            </a>
        </div>
    </aside>
</div>

<?php require './views/layout/footer.php'; ?>
