<?php
$title = $product['name'] ?? 'Chi tiết sản phẩm';
require './views/layout/header.php';

$detailUrl = BASE_URL . '?act=san-pham-chi-tiet&id=' . (int) $product['id'];
$hasImage = !empty($product['image']) && file_exists(PATH_ROOT . $product['image']);
$inStock = (int) $product['stock'] > 0;
$starCount = (int) round((float) $reviewSummary['avg']);

$liquidTones = [
    1 => '#b08d57',
    2 => '#b9808a',
    3 => '#8b9a7f',
];
$liquid = $liquidTones[(int) $product['category_id']] ?? '#a89a83';
?>

<div class="breadcrumb-line">
    <a href="<?= e(BASE_URL) ?>?act=/">Trang chủ</a>
    <span class="sep">/</span>
    <a href="<?= e(BASE_URL) ?>?act=san-pham">Bộ sưu tập</a>
    <span class="sep">/</span>
    <a href="<?= e(BASE_URL) ?>?act=san-pham&category=<?= (int) $product['category_id'] ?>"><?= e($product['category_name']) ?></a>
    <span class="sep">/</span>
    <span class="current"><?= e($product['name']) ?></span>
</div>

<div class="row g-5 pb-5">
    <div class="col-lg-6">
        <div class="detail-media">
            <?php if ($hasImage): ?>
                <img src="<?= e(BASE_URL . $product['image']) ?>" alt="<?= e($product['name']) ?>">
            <?php else: ?>
                <span class="product-placeholder is-large" style="--liquid: <?= e($liquid) ?>;" aria-hidden="true">
                    <span class="flacon">
                        <span class="flacon-cap"></span>
                        <span class="flacon-neck"></span>
                        <span class="flacon-body"></span>
                    </span>
                </span>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="detail-brand"><?= e($product['brand']) ?></div>
        <h1 class="detail-title"><?= e($product['name']) ?></h1>

        <div class="d-flex align-items-center gap-2">
            <span class="stars">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <?= $i <= $starCount ? '<i class="bi bi-star-fill"></i>' : '<i class="bi bi-star empty"></i>' ?>
                <?php endfor; ?>
            </span>
            <span class="text-muted" style="font-size: .78rem;">
                <?= $reviewSummary['total'] > 0
                    ? e($reviewSummary['avg']) . '/5 · ' . (int) $reviewSummary['total'] . ' đánh giá'
                    : 'Chưa có đánh giá' ?>
            </span>
        </div>

        <div class="detail-price"><?= formatPrice($product['price']) ?></div>

        <ul class="spec-list">
            <li>
                <span class="label">Nhóm hương</span>
                <span><?= e($product['category_name']) ?></span>
            </li>
            <li>
                <span class="label">Dung tích</span>
                <span><?= (int) $product['volume_ml'] ?> ml</span>
            </li>
            <li>
                <span class="label">Thương hiệu</span>
                <span><?= e($product['brand']) ?></span>
            </li>
            <li>
                <span class="label">Tình trạng</span>
                <span class="stock-note <?= $inStock ? '' : 'is-out' ?>">
                    <?= $inStock ? 'Còn ' . (int) $product['stock'] . ' sản phẩm' : 'Tạm hết hàng' ?>
                </span>
            </li>
        </ul>

        <div class="buy-row">
            <?php if ($inStock): ?>
                <button class="btn btn-dark btn-lg" disabled>Thêm vào giỏ hàng</button>
                <span class="text-muted" style="font-size: .74rem;">Giỏ hàng sẽ mở ở bước tiếp theo.</span>
            <?php else: ?>
                <button class="btn btn-outline-secondary btn-lg" disabled>Hết hàng</button>
            <?php endif; ?>
        </div>

        <div class="mt-4 pt-4" style="border-top: 1px solid var(--line);">
            <h2 style="font-size: 1.35rem;" class="mb-2">Mô tả</h2>
            <p class="description-body mb-0"><?= e($product['description'] ?? 'Đang cập nhật.') ?></p>
        </div>
    </div>
</div>

<?php if (!empty($relatedProducts)): ?>
    <section class="section-block">
        <div class="section-head">
            <div>
                <span class="eyebrow">Có thể bạn thích</span>
                <h2>Cùng nhóm hương</h2>
            </div>
            <a href="<?= e(BASE_URL) ?>?act=san-pham&category=<?= (int) $product['category_id'] ?>" class="section-link">Xem tất cả</a>
        </div>
        <div class="row g-4">
            <?php foreach ($relatedProducts as $product): ?>
                <?php require './views/layout/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php require './views/layout/footer.php'; ?>
