<?php
$title = 'Sản phẩm';
require './views/admin/layout/header.php';
?>

<div class="admin-toolbar">
    <div>
        <span class="eyebrow">Kho hàng</span>
        <h2 class="admin-toolbar-title">Sản phẩm</h2>
    </div>
    <a class="btn btn-dark" href="<?= e(BASE_URL) ?>?act=admin-san-pham-them">
        <i class="bi bi-plus-lg"></i> Thêm sản phẩm
    </a>
</div>

<section class="admin-panel">
    <form class="admin-filter" action="<?= e(BASE_URL) ?>" method="get">
        <input type="hidden" name="act" value="admin-san-pham">
        <div class="admin-filter-row">
            <input type="search" name="keyword" class="form-control"
                   placeholder="Tìm theo tên hoặc thương hiệu" value="<?= e($filters['keyword']) ?>">

            <select name="category" class="form-select">
                <option value="0">Tất cả danh mục</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category['id'] ?>"
                        <?= (int) $filters['category'] === (int) $category['id'] ? 'selected' : '' ?>>
                        <?= e($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="status" class="form-select">
                <option value="">Mọi trạng thái</option>
                <option value="1" <?= $filters['status'] === '1' ? 'selected' : '' ?>>Đang bán</option>
                <option value="0" <?= $filters['status'] === '0' ? 'selected' : '' ?>>Đang ẩn</option>
            </select>

            <button type="submit" class="btn btn-dark">Lọc</button>
            <?php if ($filters['keyword'] !== '' || $filters['category'] > 0 || $filters['status'] !== ''): ?>
                <a class="btn btn-link" href="<?= e(BASE_URL) ?>?act=admin-san-pham">Xóa lọc</a>
            <?php endif; ?>
        </div>
    </form>

    <p class="admin-result-count"><?= (int) $pagination['total'] ?> sản phẩm</p>

    <?php if (empty($products)): ?>
        <div class="admin-empty">
            <i class="bi bi-bag-x"></i>
            <p class="mb-0">Không tìm thấy sản phẩm phù hợp.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 4rem;">Ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Danh mục</th>
                        <th>Giá</th>
                        <th>Tồn</th>
                        <th>Trạng thái</th>
                        <th style="width: 11rem;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <?php
                        $hasImage = !empty($product['image'])
                            && (str_starts_with($product['image'], 'http') || file_exists(PATH_ROOT . $product['image']));
                        $isOn = (int) $product['status'] === 1;
                        ?>
                        <tr>
                            <td>
                                <span class="admin-thumb">
                                    <?php if ($hasImage): ?>
                                        <img src="<?= e(str_starts_with($product['image'], 'http') ? $product['image'] : BASE_URL . $product['image']) ?>"
                                             alt="" loading="lazy">
                                    <?php else: ?>
                                        <i class="bi bi-image"></i>
                                    <?php endif; ?>
                                </span>
                            </td>
                            <td>
                                <a class="admin-product-name" href="<?= e(BASE_URL) ?>?act=admin-san-pham-sua&id=<?= (int) $product['id'] ?>">
                                    <?= e($product['name']) ?>
                                </a>
                                <span class="admin-product-brand"><?= e($product['brand']) ?></span>
                            </td>
                            <td class="text-muted"><?= e($product['category_name']) ?></td>
                            <td><?= e(formatPrice($product['price'])) ?></td>
                            <td>
                                <?php if ((int) $product['stock'] > 0): ?>
                                    <?= (int) $product['stock'] ?>
                                <?php else: ?>
                                    <span class="text-danger">Hết</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="admin-badge <?= $isOn ? 'is-on' : 'is-off' ?>">
                                    <?= $isOn ? 'Đang bán' : 'Đang ẩn' ?>
                                </span>
                            </td>
                            <td>
                                <div class="admin-row-actions">
                                    <a class="btn-icon" title="Sửa"
                                       href="<?= e(BASE_URL) ?>?act=admin-san-pham-sua&id=<?= (int) $product['id'] ?>">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?= e(BASE_URL) ?>?act=admin-san-pham-an-hien&id=<?= (int) $product['id'] ?><?= $filters['category'] > 0 ? '&category=' . (int) $filters['category'] : '' ?><?= $filters['keyword'] !== '' ? '&keyword=' . urlencode($filters['keyword']) : '' ?><?= $filters['status'] !== '' ? '&status=' . e($filters['status']) : '' ?><?= (int) $pagination['current_page'] > 1 ? '&page=' . (int) $pagination['current_page'] : '' ?>"
                                          method="post">
                                        <?= csrfField() ?>
                                        <button class="btn-icon" type="submit" title="<?= $isOn ? 'Ẩn sản phẩm' : 'Hiện sản phẩm' ?>">
                                            <i class="bi <?= $isOn ? 'bi-eye-slash' : 'bi-eye' ?>"></i>
                                        </button>
                                    </form>
                                    <form action="<?= e(BASE_URL) ?>?act=admin-san-pham-xoa&id=<?= (int) $product['id'] ?>"
                                          method="post" onsubmit="return confirm('Xóa vĩnh viễn sản phẩm này?');">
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

        <?php if ($pagination['total_pages'] > 1): ?>
            <div class="admin-pagination">
                <?php renderPagination($pagination, 'admin-san-pham'); ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>

<?php require './views/admin/layout/footer.php'; ?>
