<?php
$isEdit = (int) ($product['id'] ?? 0) > 0;
$title = $isEdit ? 'Sửa sản phẩm' : 'Thêm sản phẩm';
$errors = $errors ?? [];
require './views/admin/layout/header.php';

$currentImage = $product['image'] ?? null;
$hasImage = !empty($currentImage)
    && (str_starts_with($currentImage, 'http') || file_exists(PATH_ROOT . $currentImage));
?>

<div class="admin-toolbar">
    <div>
        <span class="eyebrow"><?= $isEdit ? 'Cập nhật' : 'Tạo mới' ?></span>
        <h2 class="admin-toolbar-title"><?= $isEdit ? 'Sửa sản phẩm' : 'Thêm sản phẩm' ?></h2>
    </div>
    <div class="d-flex gap-2">
        <?php if ($isEdit): ?>
            <a class="btn btn-outline-dark" target="_blank" rel="noopener"
               href="<?= e(BASE_URL) ?>?act=san-pham-chi-tiet&id=<?= (int) $product['id'] ?>">
                <i class="bi bi-box-arrow-up-right"></i> Xem trên shop
            </a>
        <?php endif; ?>
        <a class="btn btn-outline-dark" href="<?= e(BASE_URL) ?>?act=admin-san-pham">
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
            <h3 class="admin-panel-title">Thông tin cơ bản</h3>

            <div class="mb-3">
                <label class="form-label" for="pName">Tên sản phẩm <span class="text-danger">*</span></label>
                <input type="text" id="pName" name="name" class="form-control" maxlength="150" required
                       value="<?= e($product['name'] ?? '') ?>">
            </div>

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label class="form-label" for="pBrand">Thương hiệu <span class="text-danger">*</span></label>
                    <input type="text" id="pBrand" name="brand" class="form-control" maxlength="100" required
                           value="<?= e($product['brand'] ?? '') ?>">
                </div>
                <div class="col-sm-6">
                    <label class="form-label" for="pCategory">Danh mục <span class="text-danger">*</span></label>
                    <select id="pCategory" name="category_id" class="form-select" required>
                        <option value="">— Chọn danh mục —</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int) $category['id'] ?>"
                                <?= (int) ($product['category_id'] ?? 0) === (int) $category['id'] ? 'selected' : '' ?>>
                                <?= e($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-sm-4">
                    <label class="form-label" for="pPrice">Giá bán (đ) <span class="text-danger">*</span></label>
                    <input type="number" id="pPrice" name="price" class="form-control" min="0" step="1000" required
                           value="<?= e($product['price'] ?? '') ?>">
                </div>
                <div class="col-sm-4">
                    <label class="form-label" for="pVolume">Dung tích (ml)</label>
                    <input type="number" id="pVolume" name="volume_ml" class="form-control" min="1" step="1"
                           value="<?= e($product['volume_ml'] ?? 50) ?>">
                </div>
                <div class="col-sm-4">
                    <label class="form-label" for="pStock">Tồn kho</label>
                    <input type="number" id="pStock" name="stock" class="form-control" min="0" step="1"
                           value="<?= e($product['stock'] ?? 0) ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="pDescription">Mô tả</label>
                <textarea id="pDescription" name="description" class="form-control" rows="6"
                          placeholder="Nhóm hương, độ lưu hương, phong cách..."><?= e($product['description'] ?? '') ?></textarea>
            </div>

            <div class="mb-0">
                <label class="form-label" for="pStatus">Trạng thái</label>
                <select id="pStatus" name="status" class="form-select">
                    <option value="1" <?= (int) ($product['status'] ?? 1) === 1 ? 'selected' : '' ?>>Đang bán</option>
                    <option value="0" <?= (int) ($product['status'] ?? 1) === 0 ? 'selected' : '' ?>>Ẩn khỏi cửa hàng</option>
                </select>
            </div>
        </section>

        <aside class="admin-panel">
            <h3 class="admin-panel-title">Ảnh sản phẩm</h3>

            <div class="admin-image-preview <?= $hasImage ? 'has-image' : '' ?>">
                <?php if ($hasImage): ?>
                    <img src="<?= e(str_starts_with($currentImage, 'http') ? $currentImage : BASE_URL . $currentImage) ?>" alt="">
                <?php else: ?>
                    <i class="bi bi-image"></i>
                    <span>Chưa có ảnh</span>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label" for="pImage">Tải ảnh lên</label>
                <input type="file" id="pImage" name="image" class="form-control" accept="image/*">
                <div class="form-text">JPG, PNG, GIF, WEBP · tối đa 4MB.</div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="pImageUrl">Hoặc dán URL ảnh</label>
                <input type="url" id="pImageUrl" name="image_url" class="form-control"
                       placeholder="https://..." value="">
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
        <button type="submit" class="btn btn-dark"><?= $isEdit ? 'Lưu thay đổi' : 'Thêm sản phẩm' ?></button>
        <a class="btn btn-link" href="<?= e(BASE_URL) ?>?act=admin-san-pham">Hủy</a>
    </div>
</form>

<?php require './views/admin/layout/footer.php'; ?>
