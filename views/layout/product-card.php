<?php
/**
 * Card hiển thị 1 sản phẩm.
 * Biến cần có: $product
 */
?>
<div class="col-6 col-md-4 col-lg-3">
    <div class="card h-100 border-0 shadow-sm product-card">
        <div class="card-img-wrap">
            <a href="<?= e(BASE_URL) ?>?act=san-pham-chi-tiet&id=<?= (int) $product['id'] ?>">
                <?php if (!empty($product['image']) && file_exists(PATH_ROOT . $product['image'])): ?>
                    <img src="<?= e(BASE_URL . $product['image']) ?>" class="w-100 product-thumb" alt="<?= e($product['name']) ?>">
                <?php else: ?>
                    <div class="product-thumb-placeholder"><i class="bi bi-droplet-half"></i></div>
                <?php endif; ?>
            </a>
        </div>
        <div class="card-body d-flex flex-column">
            <div class="text-muted small mb-1"><?= e($product['brand']) ?></div>
            <h6 class="card-title mb-2">
                <a class="text-dark text-decoration-none" href="<?= e(BASE_URL) ?>?act=san-pham-chi-tiet&id=<?= (int) $product['id'] ?>">
                    <?= e($product['name']) ?>
                </a>
            </h6>
            <div class="mb-2 small text-secondary">
                <i class="bi bi-droplet"></i> <?= (int) $product['volume_ml'] ?> ml
                <span class="mx-1">|</span>
                <?= e($product['category_name'] ?? '') ?>
            </div>
            <?php if (!empty($product['avg_rating'])): ?>
                <div class="mb-2 small text-warning">
                    <?php
                    $starCount = (int) round((float) $product['avg_rating']);
                    for ($i = 1; $i <= 5; $i++) {
                        echo $i <= $starCount ? '<i class="bi bi-star-fill"></i>' : '<i class="bi bi-star"></i>';
                    }
                    ?>
                    <span class="text-muted">(<?= (int) $product['review_count'] ?>)</span>
                </div>
            <?php endif; ?>
            <div class="mt-auto d-flex justify-content-between align-items-center">
                <span class="price-text"><?= formatPrice($product['price']) ?></span>
                <?php if ((int) $product['stock'] > 0): ?>
                    <a href="<?= e(BASE_URL) ?>?act=san-pham-chi-tiet&id=<?= (int) $product['id'] ?>"
                       class="btn btn-sm btn-outline-dark">
                        <i class="bi bi-eye"></i>
                    </a>
                <?php else: ?>
                    <span class="badge bg-secondary">Hết hàng</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
