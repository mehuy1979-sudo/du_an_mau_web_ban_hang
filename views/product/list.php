<?php
$title = $title ?? 'Sản phẩm';
$activeCategory = $category['id'] ?? 0;
require './views/layout/header.php';
?>
<div class="row">
    <aside class="col-lg-3 mb-4">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">Danh mục</div>
            <div class="list-group list-group-flush">
                <a href="<?= e(BASE_URL) ?>?act=san-pham"
                   class="list-group-item list-group-item-action <?= $activeCategory === 0 ? 'active' : '' ?>">
                    Tất cả sản phẩm
                </a>
                <?php foreach ($categories as $cat): ?>
                    <a href="<?= e(BASE_URL) ?>?act=san-pham&category=<?= (int) $cat['id'] ?>"
                       class="list-group-item list-group-item-action <?= $activeCategory === (int) $cat['id'] ? 'active' : '' ?>">
                        <?= e($cat['name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </aside>

    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0"><?= e($title) ?></h4>
            <span class="text-muted small"><?= (int) $pagination['total'] ?> sản phẩm</span>
        </div>

        <?php if (empty($products)): ?>
            <div class="alert alert-info">Không tìm thấy sản phẩm nào.</div>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($products as $product): ?>
                    <?php require './views/layout/product-card.php'; ?>
                <?php endforeach; ?>
            </div>

            <div class="mt-4">
                <?php renderPagination($pagination, 'san-pham'); ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require './views/layout/footer.php'; ?>
