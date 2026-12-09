<?php
/**
 * Card hiển thị 1 sản phẩm.
 * Biến cần có: $product
 */
$detailUrl = BASE_URL . '?act=san-pham-chi-tiet&id=' . (int) $product['id'];
$hasImage = !empty($product['image']) && file_exists(PATH_ROOT . $product['image']);
$inStock = (int) $product['stock'] > 0;

// Tông màu "dung dịch" cho minh hoạ chai nước hoa (theo nhóm hương)
$liquidTones = [
    1 => '#b08d57', // nam — hổ phách
    2 => '#b9808a', // nữ — hồng khô
    3 => '#8b9a7f', // unisex — xô thơm
];
$liquid = $liquidTones[(int) $product['category_id']] ?? '#a89a83';
?>
<div class="col-6 col-lg-3 col-md-4">
    <article class="product-card">
        <div class="product-media">
            <?php if (!$inStock): ?>
                <span class="product-flag is-out">Hết hàng</span>
            <?php endif; ?>

            <a href="<?= e($detailUrl) ?>" aria-label="Xem <?= e($product['name']) ?>">
                <?php if ($hasImage): ?>
                    <img src="<?= e(BASE_URL . $product['image']) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
                <?php else: ?>
                    <span class="product-placeholder" style="--liquid: <?= e($liquid) ?>;" aria-hidden="true">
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
                    <a href="<?= e($detailUrl) ?>" class="small text-decoration-underline">Chọn</a>
                <?php else: ?>
                    <span class="small text-muted">Tạm hết</span>
                <?php endif; ?>
            </div>
        </div>
    </article>
</div>
