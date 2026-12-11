<?php
$title = 'Mã giảm giá';
require './views/admin/layout/header.php';
?>

<div class="admin-toolbar">
    <div>
        <span class="eyebrow">Khuyến mại</span>
        <h2 class="admin-toolbar-title">Mã giảm giá</h2>
    </div>
    <a class="btn btn-dark" href="<?= e(BASE_URL) ?>?act=admin-ma-giam-gia-them">
        <i class="bi bi-plus-lg"></i> Thêm mã giảm giá
    </a>
</div>

<section class="admin-panel">
    <p class="admin-result-count"><?= count($coupons) ?> mã giảm giá</p>

    <?php if (empty($coupons)): ?>
        <div class="admin-empty">
            <i class="bi bi-ticket-perforated"></i>
            <p class="mb-0">Chưa có mã giảm giá nào. Hãy tạo mã đầu tiên.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Mức giảm</th>
                        <th>Đơn tối thiểu</th>
                        <th>Lượt dùng</th>
                        <th>Thời gian</th>
                        <th>Trạng thái</th>
                        <th style="width: 11rem;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($coupons as $coupon): ?>
                        <?php $isOn = (int) $coupon['status'] === 1; ?>
                        <tr>
                            <td>
                                <a class="admin-product-name" href="<?= e(BASE_URL) ?>?act=admin-ma-giam-gia-sua&id=<?= (int) $coupon['id'] ?>">
                                    <code><?= e($coupon['code']) ?></code>
                                </a>
                                <span class="admin-product-brand"><?= e(couponLabel($coupon)) ?></span>
                            </td>
                            <td><?= e(couponLabel($coupon)) ?></td>
                            <td><?= (float) $coupon['min_order'] > 0 ? e(formatPrice($coupon['min_order'])) : '—' ?></td>
                            <td>
                                <?= (int) $coupon['used_count'] ?><?= $coupon['usage_limit'] !== null ? ' / ' . (int) $coupon['usage_limit'] : ' / ∞' ?>
                            </td>
                            <td class="text-muted" style="font-size: .82rem;">
                                <?php if (!empty($coupon['starts_at'])): ?>
                                    Từ <?= e(date('d/m/Y', strtotime($coupon['starts_at']))) ?><br>
                                <?php endif; ?>
                                <?php if (!empty($coupon['ends_at'])): ?>
                                    Đến <?= e(date('d/m/Y', strtotime($coupon['ends_at']))) ?>
                                <?php else: ?>
                                    Không giới hạn
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="admin-badge <?= $isOn ? 'is-on' : 'is-off' ?>">
                                    <?= $isOn ? 'Đang bật' : 'Tạm dừng' ?>
                                </span>
                            </td>
                            <td>
                                <div class="admin-row-actions">
                                    <a class="btn-icon" title="Sửa"
                                       href="<?= e(BASE_URL) ?>?act=admin-ma-giam-gia-sua&id=<?= (int) $coupon['id'] ?>">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?= e(BASE_URL) ?>?act=admin-ma-giam-gia-an-hien&id=<?= (int) $coupon['id'] ?>"
                                          method="post">
                                        <?= csrfField() ?>
                                        <button class="btn-icon" type="submit" title="<?= $isOn ? 'Tạm dừng mã' : 'Bật mã' ?>">
                                            <i class="bi <?= $isOn ? 'bi-pause-circle' : 'bi-play-circle' ?>"></i>
                                        </button>
                                    </form>
                                    <form action="<?= e(BASE_URL) ?>?act=admin-ma-giam-gia-xoa&id=<?= (int) $coupon['id'] ?>"
                                          method="post" onsubmit="return confirm('Xóa vĩnh viễn mã giảm giá này?');">
                                        <?= csrfField() ?>
                                        <button class="btn-icon btn-icon-danger" type="submit" title="Xóa">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require './views/admin/layout/footer.php'; ?>
