<?php
$isEdit = (int) ($article['id'] ?? 0) > 0;
$title = $isEdit ? 'Sửa bài viết' : 'Thêm bài viết';
$errors = $errors ?? [];
require './views/admin/layout/header.php';

$currentImage = $article['image'] ?? null;
$hasImage = !empty($currentImage)
    && (str_starts_with($currentImage, 'http') || file_exists(PATH_ROOT . $currentImage));
?>

<div class="admin-toolbar">
    <div>
        <span class="eyebrow"><?= $isEdit ? 'Cập nhật' : 'Tạo mới' ?></span>
        <h2 class="admin-toolbar-title"><?= $isEdit ? 'Sửa bài viết' : 'Thêm bài viết' ?></h2>
    </div>
    <div class="d-flex gap-2">
        <?php if ($isEdit && (int) $article['status'] === 1): ?>
            <a class="btn btn-outline-dark" target="_blank" rel="noopener"
               href="<?= e(BASE_URL) ?>?act=bai-viet-chi-tiet&slug=<?= urlencode($article['slug']) ?>">
                <i class="bi bi-box-arrow-up-right"></i> Xem trên shop
            </a>
        <?php endif; ?>
        <a class="btn btn-outline-dark" href="<?= e(BASE_URL) ?>?act=admin-bai-viet">
            <i class="bi bi-arrow-left"></i> Quay lại
        </a>
    </div>
</div>

<?php if ($errors): ?>
    <div class="form-errors admin-form-errors" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div><?= e(implode(' ', $errors)) ?></div>
    </div>
<?php endif; ?>

<form action="<?= e(BASE_URL) . e($action) ?>" method="post" enctype="multipart/form-data" novalidate>
    <?= csrfField() ?>

    <div class="admin-form-grid">
        <section class="admin-panel">
            <h3 class="admin-panel-title">Nội dung</h3>

            <div class="mb-3">
                <label class="form-label" for="aTitle">Tiêu đề <span class="text-danger">*</span></label>
                <input type="text" id="aTitle" name="title" class="form-control" maxlength="200" required
                       value="<?= e($article['title'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label class="form-label" for="aSlug">Đường dẫn (slug)</label>
                <input type="text" id="aSlug" name="slug" class="form-control" maxlength="220"
                       placeholder="Để trống để tự tạo từ tiêu đề"
                       value="<?= e($article['slug'] ?? '') ?>">
                <div class="form-text">Ví dụ: nuoc-hoa-mua-he. Để trống hệ thống sẽ tự tạo.</div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="aExcerpt">Mô tả ngắn</label>
                <textarea id="aExcerpt" name="excerpt" class="form-control" rows="2" maxlength="300"
                          placeholder="Một hai câu tóm tắt hiển thị ở danh sách bài viết"><?= e($article['excerpt'] ?? '') ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label" for="aContent">Nội dung <span class="text-danger">*</span></label>
                <textarea id="aContent" name="content" class="form-control" rows="16" required
                          placeholder="Viết nội dung bài viết..."><?= e($article['content'] ?? '') ?></textarea>
                <div class="form-text">
                    Hỗ trợ định dạng nhẹ: dòng bắt đầu bằng <code>## </code> là tiêu đề mục,
                    dòng bắt đầu bằng <code>- </code> là gạch đầu dòng.
                </div>
            </div>

            <div class="mb-0">
                <label class="form-label" for="aStatus">Trạng thái</label>
                <select id="aStatus" name="status" class="form-select">
                    <option value="1" <?= (int) ($article['status'] ?? 1) === 1 ? 'selected' : '' ?>>Xuất bản</option>
                    <option value="0" <?= (int) ($article['status'] ?? 1) === 0 ? 'selected' : '' ?>>Ẩn khỏi trang công khai</option>
                </select>
            </div>
        </section>

        <aside class="admin-panel">
            <h3 class="admin-panel-title">Ảnh bài viết</h3>

            <div class="admin-image-preview <?= $hasImage ? 'has-image' : '' ?>">
                <?php if ($hasImage): ?>
                    <img src="<?= e(str_starts_with($currentImage, 'http') ? $currentImage : BASE_URL . $currentImage) ?>" alt="">
                <?php else: ?>
                    <i class="bi bi-image"></i>
                    <span>Chưa có ảnh</span>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label" for="aImage">Tải ảnh lên</label>
                <input type="file" id="aImage" name="image" class="form-control" accept="image/*">
                <div class="form-text">JPG, PNG, GIF, WEBP · tối đa 4MB.</div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="aImageUrl">Hoặc dán URL ảnh</label>
                <input type="url" id="aImageUrl" name="image_url" class="form-control" placeholder="https://...">
            </div>

            <?php if ($hasImage): ?>
                <label class="admin-remove-image">
                    <input type="checkbox" name="remove_image" value="1">
                    Xóa ảnh hiện tại
                </label>
            <?php endif; ?>
        </aside>
    </div>

    <div class="admin-form-actions">
        <button type="submit" class="btn btn-dark"><?= $isEdit ? 'Lưu thay đổi' : 'Thêm bài viết' ?></button>
        <a class="btn btn-link" href="<?= e(BASE_URL) ?>?act=admin-bai-viet">Hủy</a>
    </div>
</form>

<?php require './views/admin/layout/footer.php'; ?>
