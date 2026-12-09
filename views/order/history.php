<?php
$title = $title ?? 'Đơn hàng của tôi';
require './views/layout/header.php';
?>

<div class="page-head">
    <span class="eyebrow">Lịch sử</span>
    <h1>Đơn hàng của tôi</h1>
</div>

<?php if (empty($orders)): ?>
    <div class="empty-state my-5">
        <h3>Chưa có đơn hàng nào</h3>
        <p>Khi bạn đặt chai nước hoa đầu tiên, đơn sẽ xuất hiện ở đây để theo dõi.</p>
        <a href="<?= e(BASE_URL) ?>?act=san-pham" class="btn btn-dark">Khám phá bộ sưu tập</a>
    </div>
<?php else: ?>
    <div class="order-list pb-5">
        <?php foreach ($orders as $order): ?>
            <?php [$label, $tone] = orderStatus($order['status']); ?>
            <article class="order-card">
                <header class="order-card-head">
                    <div>
                        <span class="order-code">Đơn #<?= (int) $order['id'] ?></span>
                        <span class="order-date"><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></span>
                    </div>
                    <span class="status-pill <?= e($tone) ?>"><?= e($label) ?></span>
                </header>

                <div class="order-card-body">
                    <div class="order-facts">
                        <div>
                            <span class="label">Người nhận</span>
                            <span><?= e($order['receiver_name']) ?></span>
                        </div>
                        <div>
                            <span class="label">Số lượng</span>
                            <span><?= (int) $order['item_count'] ?> sản phẩm</span>
                        </div>
                        <div>
                            <span class="label">Tổng tiền</span>
                            <span class="order-total"><?= formatPrice($order['total']) ?></span>
                        </div>
                    </div>

                    <a href="<?= e(BASE_URL) ?>?act=don-hang-chi-tiet&id=<?= (int) $order['id'] ?>" class="btn btn-outline-dark btn-sm">
                        Xem chi tiết
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require './views/layout/footer.php'; ?>
