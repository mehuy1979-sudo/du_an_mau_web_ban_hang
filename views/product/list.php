<?php
$title = $title ?? 'Bộ sưu tập';
$activeCategory = $category['id'] ?? 0;
require './views/layout/header.php';
?>

<div class="page-head">
    <span class="eyebrow">Bộ sưu tập</span>
    <h1><?= e($title) ?></h1>
</div>

<div class="row g-5">
    <aside class="col-lg-3">
        <div class="filter-panel">
            <h6>Tìm kiếm</h6>
            <form class="filter-search" action="<?= e(BASE_URL) ?>" method="get">
                <input type="hidden" name="act" value="san-pham">
                <?php if ($activeCategory): ?>
                    <input type="hidden" name="category" value="<?= (int) $activeCategory ?>">
                <?php endif; ?>
                <label class="visually-hidden" for="listKeyword">Từ khóa</label>
                <input id="listKeyword" type="search" name="keyword"
                       placeholder="Tên hoặc thương hiệu..."
                       value="<?= e($keyword ?? '') ?>">
            </form>

            <h6>Nhóm hương</h6>
            <ul class="filter-list">
                <li>
                    <a href="<?= e(BASE_URL) ?>?act=san-pham" class="<?= $activeCategory === 0 ? 'active' : '' ?>">
                        <span>Tất cả sản phẩm</span>
                    </a>
                </li>
                <?php foreach ($categories as $cat): ?>
                    <li>
                        <a href="<?= e(BASE_URL) ?>?act=san-pham&category=<?= (int) $cat['id'] ?>"
                           class="<?= $activeCategory === (int) $cat['id'] ? 'active' : '' ?>">
                            <span><?= e($cat['name']) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <?php if (!empty($keyword)): ?>
                <a href="<?= e(BASE_URL) ?>?act=san-pham" class="btn btn-outline-secondary btn-sm w-100 mt-4">Xóa bộ lọc</a>
            <?php endif; ?>
        </div>
    </aside>

    <div class="col-lg-9">
        <div class="results-bar">
            <h2 style="font-size: 1.5rem;" class="mb-0">
                <?= e($category['name'] ?? ($keyword !== '' ? 'Kết quả tìm kiếm' : 'Tất cả sản phẩm')) ?>
            </h2>
            <span class="count"><?= (int) $pagination['total'] ?> sản phẩm</span>
        </div>

        <?php if (empty($products)): ?>
            <div class="border p-5 text-center" style="border-color: var(--line) !important;">
                <h3 class="mb-2">Không tìm thấy sản phẩm</h3>
                <p class="mb-4">Thử từ khóa khác hoặc xem toàn bộ bộ sưu tập.</p>
                <a href="<?= e(BASE_URL) ?>?act=san-pham" class="btn btn-dark">Xem tất cả</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($products as $product): ?>
                    <?php require './views/layout/product-card.php'; ?>
                <?php endforeach; ?>
            </div>

            <div class="mt-5 d-flex justify-content-center">
                <?php renderPagination($pagination, 'san-pham'); ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require './views/layout/footer.php'; ?>
