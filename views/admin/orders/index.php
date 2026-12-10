<?php
$title = 'Đơn hàng';
require './views/admin/layout/header.php';
$totalAll = array_sum($statusCounts);
?>

<div class="admin-toolbar">
    <div>
        <span class="eyebrow">Bán hàng</span>
        <h2 class="admin-toolbar-title">Đơn hàng</h2>
    </div>
</div>

<div class="admin-tabs">
    <a class="admin-tab <?= $filters['status'] === '' ? 'active' : '' ?>"
       href="<?= e(BASE_URL) ?>?act=admin-don-hang">
        Tất cả <span class="admin-tab-count"><?= $totalAll ?></span>
    </a>
    <?php foreach ($statusLabels as $key => $label): ?>
        <a class="admin-tab <?= $filters['status'] === $key ? 'active' : '' ?>"
           href="<?= e(BASE_URL) ?>?act=admin-don-hang&status=<?= e($key) ?>">
            <?= e($label) ?> <span class="admin-tab-count"><?= (int) ($statusCounts[$key] ?? 0) ?></span>
        </a>
    <?php endforeach; ?>
</div>

<section class="admin-panel">
    <form class="admin-filter" action="<?= e(BASE_URL) ?>" method="get">
        <input type="hidden" name="act" value="admin-don-hang">
        <?php if ($filters['status'] !== ''): ?>
            <input type="hidden" name="status" value="<?= e($filters['status']) ?>">
        <?php endif; ?>
        <div class="admin-filter-row">
            <input type="search" name="keyword" class="form-control"
                   placeholder="Tìm theo mã đơn, người nhận hoặc SĐT" value="<?= e($filters['keyword']) ?>">
            <button type="submit" class="btn btn-dark">Tìm</button>
            <?php if ($filters['keyword'] !== '' || $filters['status'] !== ''): ?>
                <a class="btn btn-link" href="<?= e(BASE_URL) ?>?act=admin-don-hang">Xóa lọc</a>
            <?php endif; ?>
        </div>
    </form>

    <p class="admin-result-count"><?= (int) $pagination['total'] ?> đơn hàng</p>

    <?php if (empty($orders)): ?>
        <div class="admin-empty">
            <i class="bi bi-receipt"></i>
            <p class="mb-0">Không có đơn hàng phù hợp.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Người nhận</th>
                        <th>SL</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Ngày đặt</th>
                        <th style="width: 5rem;">Xem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <?php [$label, $tone] = orderStatus($order['status']); ?>
                        <tr>
                            <td><a class="admin-product-name" href="<?= e(BASE_URL) ?>?act=admin-don-hang-chi-tiet&id=<?= (int) $order['id'] ?>">#<?= (int) $order['id'] ?></a></td>
                            <td>
                                <span class="admin-product-name"><?= e($order['user_name'] ?? '—') ?></span>
                                <?php if (!empty($order['user_email'])): ?>
                                    <span class="admin-product-brand"><?= e($order['user_email']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="admin-product-name"><?= e($order['receiver_name']) ?></span>
                                <span class="admin-product-brand"><?= e($order['phone']) ?></span>
                            </td>
                            <td><?= (int) $order['item_count'] ?></td>
                            <td><?= e(formatPrice($order['total'])) ?></td>
                            <td><span class="status-pill <?= e($tone) ?>"><?= e($label) ?></span></td>
                            <td class="text-muted"><?= e(date('d/m/Y H:i', strtotime($order['created_at']))) ?></td>
                            <td>
                                <a class="btn-icon" title="Xem chi tiết"
                                   href="<?= e(BASE_URL) ?>?act=admin-don-hang-chi-tiet&id=<?= (int) $order['id'] ?>">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($pagination['total_pages'] > 1): ?>
            <div class="admin-pagination">
                <?php renderPagination($pagination, 'admin-don-hang'); ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>

<?php require './views/admin/layout/footer.php'; ?>
