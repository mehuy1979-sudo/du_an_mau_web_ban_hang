<?php
$title = 'Đơn hàng #' . (int) $order['id'];
require './views/admin/layout/header.php';
[$label, $tone] = orderStatus($order['status']);

$statusFlow = ['pending', 'confirmed', 'shipping', 'completed'];
$flowIndex  = array_flip($statusFlow);
$currentIdx = $flowIndex[$order['status']] ?? -1;
?>

<div class="admin-toolbar">
    <div>
        <a class="admin-count-link" href="<?= e(BASE_URL) ?>?act=admin-don-hang">
            <i class="bi bi-arrow-left"></i> Danh sách đơn
        </a>
        <h2 class="admin-toolbar-title">Đơn hàng #<?= (int) $order['id'] ?></h2>
        <span class="status-pill <?= e($tone) ?>"><?= e($label) ?></span>
    </div>
</div>

<div class="admin-form-grid">
    <div>
        <section class="admin-panel">
            <h3 class="admin-panel-title">Sản phẩm</h3>
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Đơn giá</th>
                            <th>SL</th>
                            <th class="text-end">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['items'] as $item): ?>
                            <tr>
                                <td><?= e($item['name']) ?></td>
                                <td><?= e(formatPrice($item['price'])) ?></td>
                                <td><?= (int) $item['quantity'] ?></td>
                                <td class="text-end"><?= e(formatPrice((int) $item['price'] * (int) $item['quantity'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <?php if ((float) ($order['discount'] ?? 0) > 0): ?>
                            <?php $adminSubtotal = 0; foreach ($order['items'] as $item) { $adminSubtotal += (int) $item['price'] * (int) $item['quantity']; } ?>
                            <tr>
                                <th colspan="3" class="text-end">Tạm tính</th>
                                <th class="text-end"><?= e(formatPrice($adminSubtotal)) ?></th>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end">
                                    Giảm giá<?php if (!empty($order['coupon_code'])): ?> (<?= e($order['coupon_code']) ?>)<?php endif; ?>
                                </th>
                                <th class="text-end text-success">-<?= e(formatPrice($order['discount'])) ?></th>
                            </tr>
                        <?php endif; ?>
                        <tr>
                            <th colspan="3" class="text-end">Tổng cộng</th>
                            <th class="text-end"><?= e(formatPrice($order['total'])) ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>

        <section class="admin-panel">
            <h3 class="admin-panel-title">Thông tin giao hàng</h3>
            <dl class="admin-detail-list">
                <div><dt>Khách hàng</dt><dd><?= e($order['user_name'] ?? '—') ?> <?php if (!empty($order['user_email'])): ?><span class="text-muted">(<?= e($order['user_email']) ?>)</span><?php endif; ?></dd></div>
                <div><dt>Người nhận</dt><dd><?= e($order['receiver_name']) ?></dd></div>
                <div><dt>Số điện thoại</dt><dd><?= e($order['phone']) ?></dd></div>
                <div><dt>Địa chỉ</dt><dd><?= e($order['address']) ?></dd></div>
                <?php if (!empty($order['note'])): ?>
                    <div><dt>Ghi chú</dt><dd><?= e($order['note']) ?></dd></div>
                <?php endif; ?>
                <div><dt>Thanh toán</dt><dd><?= e($order['payment_method'] === 'COD' ? 'Khi nhận hàng (COD)' : $order['payment_method']) ?></dd></div>
                <div><dt>Ngày đặt</dt><dd><?= e(date('d/m/Y H:i', strtotime($order['created_at']))) ?></dd></div>
            </dl>
        </section>
    </div>

    <aside>
        <section class="admin-panel">
            <h3 class="admin-panel-title">Tiến trình</h3>
            <ol class="admin-order-steps">
                <?php foreach ($statusFlow as $i => $key): ?>
                    <?php
                    $state = $order['status'] === 'cancelled'
                        ? 'is-muted'
                        : ($i < $currentIdx ? 'is-done' : ($i === $currentIdx ? 'is-current' : ''));
                    ?>
                    <li class="admin-order-step <?= $state ?>">
                        <span class="admin-order-step-dot"></span>
                        <span><?= e($statusLabels[$key]) ?></span>
                    </li>
                <?php endforeach; ?>
            </ol>
            <?php if ($order['status'] === 'cancelled'): ?>
                <p class="text-danger small mb-0"><i class="bi bi-x-circle"></i> Đơn hàng đã bị hủy.</p>
            <?php endif; ?>
        </section>

        <section class="admin-panel">
            <h3 class="admin-panel-title">Cập nhật trạng thái</h3>
            <?php if (empty($nextStatuses)): ?>
                <p class="text-muted small mb-0">Đơn hàng đã ở trạng thái cuối, không thể thay đổi.</p>
            <?php else: ?>
                <form action="<?= e(BASE_URL) ?>?act=admin-don-hang-cap-nhat&id=<?= (int) $order['id'] ?>" method="post"
                      class="admin-status-form" onsubmit="return confirm('Cập nhật trạng thái đơn hàng này?');">
                    <?= csrfField() ?>
                    <select name="status" class="form-select mb-3">
                        <?php foreach ($nextStatuses as $key): ?>
                            <option value="<?= e($key) ?>"><?= e($statusLabels[$key]) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-dark w-100">Lưu trạng thái</button>
                </form>
            <?php endif; ?>
        </section>
    </aside>
</div>

<?php require './views/admin/layout/footer.php'; ?>
