<?php
$adminAct = $_GET['act'] ?? '';
$navItems = [
    ['act' => 'admin',          'label' => 'Tổng quan',    'icon' => 'bi-speedometer2'],
    ['act' => 'admin-thong-ke', 'label' => 'Thống kê',     'icon' => 'bi-bar-chart'],
    ['act' => 'admin-nguoi-dung', 'label' => 'Người dùng',  'icon' => 'bi-people'],
    ['act' => 'admin-danh-muc', 'label' => 'Danh mục',     'icon' => 'bi-tags'],
    ['act' => 'admin-san-pham', 'label' => 'Sản phẩm',     'icon' => 'bi-bag'],
    ['act' => 'admin-don-hang', 'label' => 'Đơn hàng',     'icon' => 'bi-receipt'],
    ['act' => 'admin-danh-gia', 'label' => 'Đánh giá',     'icon' => 'bi-star'],
    ['act' => 'admin-bai-viet', 'label' => 'Bài viết',     'icon' => 'bi-journal-text'],
    ['act' => 'admin-ma-giam-gia', 'label' => 'Mã giảm giá', 'icon' => 'bi-ticket-perforated'],
];
?>
<aside class="admin-sidebar">
    <div class="admin-brand">
        <a href="<?= e(BASE_URL) ?>?act=admin">
            Perfume<span>Admin</span>
        </a>
    </div>

    <nav class="admin-nav">
        <span class="admin-nav-label">Quản lý</span>
        <ul>
            <?php foreach ($navItems as $item): ?>
                <li>
                    <a href="<?= e(BASE_URL) ?>?act=<?= e($item['act']) ?>"
                       class="<?= $adminAct === $item['act'] ? 'active' : '' ?>">
                        <i class="bi <?= e($item['icon']) ?>"></i>
                        <span><?= e($item['label']) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <div class="admin-sidebar-foot">
        <a href="<?= e(BASE_URL) ?>?act=/"><i class="bi bi-arrow-left"></i> Về cửa hàng</a>
    </div>
</aside>
