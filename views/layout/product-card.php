<?php
/**
 * Card hiển thị 1 sản phẩm.
 * Biến cần có: $product
 */
$detailUrl = BASE_URL . '?act=san-pham-chi-tiet&id=' . (int) $product['id'];
$hasImage = !empty($product['image']) && file_exists(PATH_ROOT . $product['image']);
$inStock = (int) $product['stock'] > 0;

// Bảng màu tươi theo nhóm hương: hổ phách · san hô · ngọc bích
$toneMap = [
    1 => ['liquid' => '#e0a94a', 'bg' => '#fdf3de'],
    2 => ['liquid' => '#e8827a', 'bg' => '#fdece8'],
    3 => ['liquid' => '#3f9c7c', 'bg' => '#e6f3ec'],
];
$tone = $toneMap[(int) $product['category_id']] ?? ['liquid' => '#9aa79f', 'bg' => '#f1f4f2'];
?>
<div class="col-6 col-lg-3 col-md-4">
    <article class="product-card">
        <div class="product-media" style="--tone-bg: <?= e($tone['bg']) ?>;">
            <?php if (!$inStock): ?>
                <span class="product-flag is-out">Hết hàng</span>
            <?php endif; ?>

            <a href="<?= e($detailUrl) ?>" aria-label="Xem <?= e($product['name']) ?>">
                <?php if ($hasImage): ?>
                    <img src="<?= e(BASE_URL . $product['image']) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
                <?php else: ?>
                    <span class="product-placeholder" style="--liquid: <?= e($tone['liquid']) ?>;" aria-hidden="true">
                        <span class="flacon">
                            <span class="flacon-cap"></span>
                            <span class="flacon-neck"></span>
                            <span class="flacon-body"></span>
                        </span>
                    </span>
                <?php endif; ?>
            </a>

            <div class="product-hover">
                <a href="<?= e($detailUrl) ?>" class="btn btn-light btn-sm">Xem chi tiết</a>
            </div>
        </div>

        <div class="product-info">
            <div class="product-brand"><?= e($product['brand']) ?></div>
            <h3 class="product-name">
                <a href="<?= e($detailUrl) ?>"><?= e($product['name']) ?></a>
            </h3>
            <div class="product-note">
                <?= (int) $product['volume_ml'] ?> ml &middot; <?= e($product['category_name'] ?? '') ?>
            </div>

            <?php if (!empty($product['avg_rating'])): ?>
                <div class="stars mb-2">
                    <?php
                    $starCount = (int) round((float) $product['avg_rating']);
                    for ($i = 1; $i <= 5; $i++) {
                        echo $i <= $starCount
                            ? '<i class="bi bi-star-fill"></i>'
                            : '<i class="bi bi-star empty"></i>';
                    }
                    ?>
                    <span class="text-muted ms-1">(<?= (int) $product['review_count'] ?>)</span>
                </div>
            <?php endif; ?>

            <div class="product-bottom">
                <span class="price-text"><?= formatPrice($product['price']) ?></span>
                <?php if ($inStock): ?>
                    <a href="<?= e($detailUrl) ?>" class="product-cta">Chi tiết</a>
                <?php else: ?>
                    <span class="product-cta is-out">Tạm hết</span>
                <?php endif; ?>
            </div>
        </div>
    </article>
</div>
