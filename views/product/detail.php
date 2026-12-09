<?php
$title = $product['name'] ?? 'Chi tiết sản phẩm';
require './views/layout/header.php';

$hasImage = !empty($product['image']) && file_exists(PATH_ROOT . $product['image']);
$inStock = (int) $product['stock'] > 0;
$starCount = (int) round((float) $reviewSummary['avg']);

$toneMap = [
    1 => ['liquid' => '#e0a94a', 'bg' => '#fdf3de'],
    2 => ['liquid' => '#e8827a', 'bg' => '#fdece8'],
    3 => ['liquid' => '#3f9c7c', 'bg' => '#e6f3ec'],
];
$tone = $toneMap[(int) $product['category_id']] ?? ['liquid' => '#9aa79f', 'bg' => '#f1f4f2'];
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

<div class="row g-4 g-lg-5 pb-4 pb-lg-5">
    <div class="col-lg-6">
        <div class="detail-media" style="--tone-bg: <?= e($tone['bg']) ?>;">
            <?php if ($hasImage): ?>
                <img src="<?= e(BASE_URL . $product['image']) ?>" alt="<?= e($product['name']) ?>">
            <?php else: ?>
                <span class="product-placeholder is-large" style="--liquid: <?= e($tone['liquid']) ?>;" aria-hidden="true">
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
                <form class="buy-form" action="<?= e(BASE_URL) ?>?act=gio-hang-them" method="post">
                    <?= csrfField() ?>
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                    <div class="buy-qty">
                        <label class="visually-hidden" for="detailQty">Số lượng</label>
                        <input id="detailQty" type="number" name="quantity" value="1" min="1"
                               max="<?= (int) $product['stock'] ?>">
                    </div>
                    <button type="submit" class="btn btn-dark btn-lg">Thêm vào giỏ hàng</button>
                </form>
            <?php else: ?>
                <button class="btn btn-outline-secondary btn-lg" disabled>Hết hàng</button>
            <?php endif; ?>
        </div>
        <p class="order-note">Thanh toán khi nhận hàng (COD) · Giao toàn quốc · Kiểm tra trước khi trả tiền.</p>
    </div>
</div>

<section class="detail-description">
    <span class="eyebrow">Về sản phẩm</span>
    <h2>Mô tả</h2>
    <p class="description-body mb-0"><?= e($product['description'] ?? 'Đang cập nhật.') ?></p>
</section>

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
