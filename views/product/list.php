<?php
$title = $title ?? 'Sản phẩm';
require './views/layout/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0"><?= e($title) ?></h3>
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

<?php require './views/layout/footer.php'; ?>
