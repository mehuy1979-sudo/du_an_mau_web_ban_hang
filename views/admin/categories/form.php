<?php
$isEdit = (int) ($category['id'] ?? 0) > 0;
$title = $isEdit ? 'Sửa danh mục' : 'Thêm danh mục';
$errors = $errors ?? [];
require './views/admin/layout/header.php';
?>

<div class="admin-toolbar">
    <div>
        <span class="eyebrow"><?= $isEdit ? 'Cập nhật' : 'Tạo mới' ?></span>
        <h2 class="admin-toolbar-title"><?= $isEdit ? 'Sửa danh mục' : 'Thêm danh mục' ?></h2>
    </div>
    <a class="btn btn-outline-dark" href="<?= e(BASE_URL) ?>?act=admin-danh-muc">
        <i class="bi bi-arrow-left"></i> Quay lại
    </a>
</div>

<section class="admin-panel admin-form-panel">
    <?php if ($errors): ?>
        <div class="form-errors" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div><?= e(implode(' ', $errors)) ?></div>
        </div>
    <?php endif; ?>

    <form action="<?= e(BASE_URL) . e($action) ?>" method="post" novalidate>
        <?= csrfField() ?>

        <div class="mb-3">
            <label class="form-label" for="catName">Tên danh mục <span class="text-danger">*</span></label>
            <input type="text" id="catName" name="name" class="form-control" maxlength="100" required
                   value="<?= e($category['name'] ?? '') ?>" placeholder="Ví dụ: Nước hoa nam">
        </div>

        <div class="mb-4">
            <label class="form-label" for="catDescription">Mô tả</label>
            <textarea id="catDescription" name="description" class="form-control" rows="4"
                      placeholder="Giới thiệu ngắn về nhóm hương này..."><?= e($category['description'] ?? '') ?></textarea>
        </div>

        <div class="admin-form-actions">
            <button type="submit" class="btn btn-dark"><?= $isEdit ? 'Lưu thay đổi' : 'Thêm danh mục' ?></button>
            <a class="btn btn-link" href="<?= e(BASE_URL) ?>?act=admin-danh-muc">Hủy</a>
        </div>
    </form>
</section>

<?php require './views/admin/layout/footer.php'; ?>
