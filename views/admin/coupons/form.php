<?php
$isEdit = (int) ($coupon['id'] ?? 0) > 0;
$title = $isEdit ? 'Sửa mã giảm giá' : 'Thêm mã giảm giá';
$errors = $errors ?? [];
require './views/admin/layout/header.php';

// datetime-local cần định dạng Y-m-d\TH:i
$toLocal = static function ($value): string {
    if (empty($value)) {
        return '';
    }
    $ts = strtotime($value);
    return $ts ? date('Y-m-d\TH:i', $ts) : '';
};
?>

<div class="admin-toolbar">
    <div>
        <span class="eyebrow"><?= $isEdit ? 'Cập nhật' : 'Tạo mới' ?></span>
        <h2 class="admin-toolbar-title"><?= $isEdit ? 'Sửa mã giảm giá' : 'Thêm mã giảm giá' ?></h2>
    </div>
    <a class="btn btn-outline-dark" href="<?= e(BASE_URL) ?>?act=admin-ma-giam-gia">
        <i class="bi bi-arrow-left"></i> Quay lại
    </a>
</div>

<?php if ($errors): ?>
    <div class="form-errors admin-form-errors" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div><?= e(implode(' ', $errors)) ?></div>
    </div>
<?php endif; ?>

<form action="<?= e(BASE_URL) . e($action) ?>" method="post" novalidate>
    <?= csrfField() ?>

    <div class="admin-form-grid">
        <section class="admin-panel">
            <h3 class="admin-panel-title">Thông tin mã</h3>

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label class="form-label" for="cCode">Mã giảm giá <span class="text-danger">*</span></label>
                    <input type="text" id="cCode" name="code" class="form-control text-uppercase" maxlength="50" required
                           placeholder="WELCOME10" value="<?= e($coupon['code'] ?? '') ?>">
                    <div class="form-text">Chỉ chữ, số, gạch ngang hoặc gạch dưới.</div>
                </div>
                <div class="col-sm-6">
                    <label class="form-label" for="cStatus">Trạng thái</label>
                    <select id="cStatus" name="status" class="form-select">
                        <option value="1" <?= (int) ($coupon['status'] ?? 1) === 1 ? 'selected' : '' ?>>Đang bật</option>
                        <option value="0" <?= (int) ($coupon['status'] ?? 1) === 0 ? 'selected' : '' ?>>Tạm dừng</option>
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-sm-4">
                    <label class="form-label" for="cType">Loại giảm</label>
                    <select id="cType" name="type" class="form-select">
                        <option value="percent" <?= ($coupon['type'] ?? 'percent') === 'percent' ? 'selected' : '' ?>>Theo %</option>
                        <option value="fixed" <?= ($coupon['type'] ?? 'percent') === 'fixed' ? 'selected' : '' ?>>Số tiền cố định</option>
                    </select>
                </div>
                <div class="col-sm-4">
                    <label class="form-label" for="cValue">Giá trị <span class="text-danger">*</span></label>
                    <input type="number" id="cValue" name="value" class="form-control" min="0" step="1000" required
                           value="<?= e($coupon['value'] ?? '') ?>">
                    <div class="form-text">% hoặc số tiền (đ).</div>
                </div>
                <div class="col-sm-4">
                    <label class="form-label" for="cMaxDiscount">Giảm tối đa (đ)</label>
                    <input type="number" id="cMaxDiscount" name="max_discount" class="form-control" min="0" step="1000"
                           placeholder="Không giới hạn"
                           value="<?= e($coupon['max_discount'] ?? '') ?>">
                    <div class="form-text">Chỉ dùng cho loại %.</div>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label class="form-label" for="cMinOrder">Đơn tối thiểu (đ)</label>
                    <input type="number" id="cMinOrder" name="min_order" class="form-control" min="0" step="1000"
                           value="<?= e($coupon['min_order'] ?? 0) ?>">
                </div>
                <div class="col-sm-6">
                    <label class="form-label" for="cUsageLimit">Số lượt sử dụng</label>
                    <input type="number" id="cUsageLimit" name="usage_limit" class="form-control" min="1" step="1"
                           placeholder="Không giới hạn"
                           value="<?= e($coupon['usage_limit'] ?? '') ?>">
                    <div class="form-text">
                        Đã dùng: <?= (int) ($coupon['used_count'] ?? 0) ?> lượt.
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-0">
                <div class="col-sm-6">
                    <label class="form-label" for="cStartsAt">Bắt đầu</label>
                    <input type="datetime-local" id="cStartsAt" name="starts_at" class="form-control"
                           value="<?= e($toLocal($coupon['starts_at'] ?? null)) ?>">
                    <div class="form-text">Để trống là áp dụng ngay.</div>
                </div>
                <div class="col-sm-6">
                    <label class="form-label" for="cEndsAt">Kết thúc</label>
                    <input type="datetime-local" id="cEndsAt" name="ends_at" class="form-control"
                           value="<?= e($toLocal($coupon['ends_at'] ?? null)) ?>">
                    <div class="form-text">Để trống là không hết hạn.</div>
                </div>
            </div>
        </section>

        <aside class="admin-panel">
            <h3 class="admin-panel-title">Xem trước</h3>
            <p class="text-muted small">
                Mã sẽ được kiểm tra lại ở bước thanh toán: trạng thái, thời gian, đơn tối thiểu và số lượt còn lại.
            </p>
            <div class="coupon-preview" aria-hidden="true">
                <span class="coupon-preview-code"><?= e($coupon['code'] ?? 'MÃ CỦA BẠN') ?></span>
                <span class="coupon-preview-value"><?= e(couponLabel($coupon)) ?></span>
            </div>
        </aside>
    </div>

    <div class="admin-form-actions">
        <button type="submit" class="btn btn-dark"><?= $isEdit ? 'Lưu thay đổi' : 'Thêm mã' ?></button>
        <a class="btn btn-link" href="<?= e(BASE_URL) ?>?act=admin-ma-giam-gia">Hủy</a>
    </div>
</form>

<?php require './views/admin/layout/footer.php'; ?>
