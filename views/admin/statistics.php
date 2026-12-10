<?php
$title = $title ?? 'Thống kê';
require './views/admin/layout/header.php';

$maxRevenue = 0;
foreach ($chartRevenue as $value) {
    if ($value > $maxRevenue) {
        $maxRevenue = $value;
    }
}

$totalCatRevenue = 0;
foreach ($byCat as $cat) {
    $totalCatRevenue += (float) $cat['revenue'];
}
?>

<div class="admin-toolbar">
    <div>
        <span class="eyebrow">Báo cáo</span>
        <h2 class="admin-toolbar-title">Thống kê bán hàng</h2>
    </div>
    <form class="admin-filter-row" action="<?= e(BASE_URL) ?>" method="get">
        <input type="hidden" name="act" value="admin-thong-ke">
        <select name="range" class="form-select" onchange="this.form.submit()">
            <option value="day" <?= $range === 'day' ? 'selected' : '' ?>>Theo ngày</option>
            <option value="month" <?= $range === 'month' ? 'selected' : '' ?>>Theo tháng</option>
        </select>
        <?php if ($range === 'day'): ?>
            <select name="days" class="form-select" onchange="this.form.submit()">
                <?php foreach ([7, 14, 30, 60, 90] as $option): ?>
                    <option value="<?= $option ?>" <?= $days === $option ? 'selected' : '' ?>>
                        <?= $option ?> ngày gần nhất
                    </option>
                <?php endforeach; ?>
            </select>
        <?php else: ?>
            <select name="months" class="form-select" onchange="this.form.submit()">
                <?php foreach ([3, 6, 12, 24] as $option): ?>
                    <option value="<?= $option ?>" <?= $months === $option ? 'selected' : '' ?>>
                        <?= $option ?> tháng gần nhất
                    </option>
                <?php endforeach; ?>
            </select>
        <?php endif; ?>
    </form>
</div>

<div class="admin-stat-grid">
    <div class="admin-stat admin-stat-jade">
        <span class="admin-stat-icon"><i class="bi bi-cash-coin"></i></span>
        <span class="admin-stat-value"><?= e(formatPrice($summary['today'])) ?></span>
        <span class="admin-stat-label">Doanh thu hôm nay</span>
    </div>
    <div class="admin-stat admin-stat-amber">
        <span class="admin-stat-icon"><i class="bi bi-calendar-month"></i></span>
        <span class="admin-stat-value"><?= e(formatPrice($summary['month'])) ?></span>
        <span class="admin-stat-label">Doanh thu tháng này</span>
    </div>
    <div class="admin-stat admin-stat-coral">
        <span class="admin-stat-icon"><i class="bi bi-calendar-range"></i></span>
        <span class="admin-stat-value"><?= e(formatPrice($summary['year'])) ?></span>
        <span class="admin-stat-label">Doanh thu năm nay</span>
    </div>
    <div class="admin-stat admin-stat-ink">
        <span class="admin-stat-icon"><i class="bi bi-graph-up-arrow"></i></span>
        <span class="admin-stat-value"><?= e(formatPrice($summary['total'])) ?></span>
        <span class="admin-stat-label">Tổng doanh thu</span>
    </div>
</div>

<div class="admin-stat-grid">
    <div class="admin-stat admin-stat-jade">
        <span class="admin-stat-icon"><i class="bi bi-receipt"></i></span>
        <span class="admin-stat-value"><?= (int) $summary['orders'] ?></span>
        <span class="admin-stat-label">Đơn hợp lệ</span>
    </div>
    <div class="admin-stat admin-stat-amber">
        <span class="admin-stat-icon"><i class="bi bi-check2-circle"></i></span>
        <span class="admin-stat-value"><?= (int) $summary['completed'] ?></span>
        <span class="admin-stat-label">Đơn hoàn tất</span>
    </div>
    <div class="admin-stat admin-stat-coral">
        <span class="admin-stat-icon"><i class="bi bi-x-circle"></i></span>
        <span class="admin-stat-value"><?= (int) $summary['cancelled'] ?></span>
        <span class="admin-stat-label">Đơn đã hủy</span>
    </div>
    <div class="admin-stat admin-stat-ink">
        <span class="admin-stat-icon"><i class="bi bi-wallet2"></i></span>
        <span class="admin-stat-value"><?= e(formatPrice($summary['avg'])) ?></span>
        <span class="admin-stat-label">Giá trị đơn trung bình</span>
    </div>
</div>

<section class="admin-panel">
    <h3 class="admin-panel-title">
        Doanh thu <?= $range === 'month' ? 'theo tháng' : 'theo ngày' ?>
        <span class="admin-chart-unit">(triệu đồng)</span>
    </h3>

    <?php if ($maxRevenue <= 0): ?>
        <div class="admin-empty">
            <i class="bi bi-bar-chart"></i>
            <p class="mb-0">Chưa có doanh thu trong khoảng thời gian này.</p>
        </div>
    <?php else: ?>
        <div class="admin-chart">
            <?php foreach ($chartRevenue as $index => $value): ?>
                <?php
                $height = $maxRevenue > 0 ? max(2, (int) round($value / $maxRevenue * 100)) : 0;
                $ordersCount = (int) ($chartOrders[$index] ?? 0);
                ?>
                <div class="admin-chart-col"
                     title="<?= e($chartLabels[$index]) ?>: <?= e(formatPrice($value * 1000000)) ?> (<?= $ordersCount ?> đơn)">
                    <span class="admin-chart-bar" style="height: <?= $height ?>%;"></span>
                    <span class="admin-chart-label"><?= e($chartLabels[$index]) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<div class="admin-form-grid">
    <section class="admin-panel">
        <h3 class="admin-panel-title">Sản phẩm bán chạy</h3>
        <?php if (empty($top)): ?>
            <p class="text-muted mb-0">Chưa có dữ liệu bán hàng.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th style="width: 2.5rem;">#</th>
                            <th>Sản phẩm</th>
                            <th>Đã bán</th>
                            <th>Doanh thu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($top as $i => $product): ?>
                            <tr>
                                <td class="text-muted"><?= $i + 1 ?></td>
                                <td>
                                    <?php if (!empty($product['product_id'])): ?>
                                        <a class="admin-product-name"
                                           href="<?= e(BASE_URL) ?>?act=san-pham-chi-tiet&id=<?= (int) $product['product_id'] ?>"
                                           target="_blank" rel="noopener">
                                            <?= e($product['name']) ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="admin-product-name"><?= e($product['name']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?= (int) $product['quantity'] ?></td>
                                <td><?= e(formatPrice($product['revenue'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="admin-panel">
        <h3 class="admin-panel-title">Doanh thu theo danh mục</h3>
        <?php if (empty($byCat)): ?>
            <p class="text-muted mb-0">Chưa có dữ liệu bán hàng.</p>
        <?php else: ?>
            <ul class="admin-cat-revenue">
                <?php foreach ($byCat as $cat): ?>
                    <?php
                    $percent = $totalCatRevenue > 0
                        ? (int) round((float) $cat['revenue'] / $totalCatRevenue * 100)
                        : 0;
                    ?>
                    <li>
                        <div class="admin-cat-revenue-head">
                            <span><?= e($cat['name']) ?></span>
                            <span><?= e(formatPrice($cat['revenue'])) ?> · <?= $percent ?>%</span>
                        </div>
                        <div class="admin-cat-revenue-bar">
                            <span style="width: <?= $percent ?>%;"></span>
                        </div>
                        <span class="admin-cat-revenue-qty"><?= (int) $cat['quantity'] ?> sản phẩm đã bán</span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</div>

<section class="admin-panel">
    <h3 class="admin-panel-title">Tình trạng đơn hàng</h3>
    <ul class="admin-status-overview">
        <?php foreach ($statusLabels as $key => $label):
            [$pillLabel, $tone] = orderStatus($key);
            ?>
            <li>
                <a href="<?= e(BASE_URL) ?>?act=admin-don-hang&status=<?= e($key) ?>">
                    <span class="status-pill <?= e($tone) ?>"><?= e($label) ?></span>
                    <span class="admin-status-count"><?= (int) ($statusCounts[$key] ?? 0) ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>

<?php require './views/admin/layout/footer.php'; ?>
