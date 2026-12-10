<?php
$title = $title ?? 'Bảng điều khiển';
require './views/admin/layout/header.php';

$cards = [
    ['label' => 'Sản phẩm',  'value' => $stats['products'], 'icon' => 'bi-bag',       'tone' => 'jade',  'act' => 'admin-san-pham'],
    ['label' => 'Người dùng', 'value' => $stats['users'],   'icon' => 'bi-people',    'tone' => 'coral', 'act' => 'admin-nguoi-dung'],
    ['label' => 'Đơn hàng',  'value' => $stats['orders'],   'icon' => 'bi-receipt',   'tone' => 'amber', 'act' => 'admin-don-hang'],
    ['label' => 'Đánh giá',  'value' => $stats['reviews'],  'icon' => 'bi-star',      'tone' => 'ink',   'act' => 'admin-danh-gia'],
];
?>

<div class="admin-intro">
    <span class="eyebrow">Xin chào</span>
    <h2>Tổng quan cửa hàng</h2>
    <p class="mb-0">Chào <?= e($_SESSION['admin']['name'] ?? 'Quản trị') ?>, đây là tình hình hiện tại của cửa hàng.</p>
</div>

<div class="admin-stat-grid">
    <?php foreach ($cards as $card): ?>
        <a class="admin-stat admin-stat-<?= e($card['tone']) ?>" href="<?= e(BASE_URL) ?>?act=<?= e($card['act']) ?>">
            <span class="admin-stat-icon"><i class="bi <?= e($card['icon']) ?>"></i></span>
            <span class="admin-stat-value"><?= (int) $card['value'] ?></span>
            <span class="admin-stat-label"><?= e($card['label']) ?></span>
        </a>
    <?php endforeach; ?>
</div>

<div class="admin-form-grid">
    <section class="admin-panel">
        <h3 class="admin-panel-title">Doanh thu</h3>
        <p class="admin-revenue"><?= e(formatPrice($stats['revenue'])) ?></p>
        <p class="text-muted small mb-0">Không tính các đơn đã hủy.</p>
    </section>

    <section class="admin-panel">
        <h3 class="admin-panel-title">Đơn theo trạng thái</h3>
        <ul class="admin-status-overview">
            <?php
            $statusLabels = (new OrderModel())->statusLabels();
            foreach ($statusLabels as $key => $label):
                [$pillLabel, $tone] = orderStatus($key);
                ?>
                <li>
                    <a href="<?= e(BASE_URL) ?>?act=admin-don-hang&status=<?= e($key) ?>">
                        <span class="status-pill <?= e($tone) ?>"><?= e($label) ?></span>
                        <span class="admin-status-count"><?= (int) ($stats['status_counts'][$key] ?? 0) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
</div>

<section class="admin-panel">
    <h3 class="admin-panel-title">Bắt đầu nhanh</h3>
    <ul class="admin-quicklinks">
        <li><a href="<?= e(BASE_URL) ?>?act=admin-san-pham"><i class="bi bi-plus-lg"></i> Thêm sản phẩm mới</a></li>
        <li><a href="<?= e(BASE_URL) ?>?act=admin-danh-muc"><i class="bi bi-tags"></i> Quản lý danh mục</a></li>
        <li><a href="<?= e(BASE_URL) ?>?act=admin-don-hang"><i class="bi bi-receipt"></i> Xử lý đơn hàng</a></li>
        <li><a href="<?= e(BASE_URL) ?>?act=admin-danh-gia"><i class="bi bi-star"></i> Kiểm duyệt đánh giá</a></li>
    </ul>
</section>

<?php require './views/admin/layout/footer.php'; ?>
