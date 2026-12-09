<?php
$title = $title ?? ($product['name'] ?? 'Chi tiết sản phẩm');
require './views/layout/header.php';
?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= e(BASE_URL) ?>?act=/">Trang chủ</a></li>
        <li class="breadcrumb-item"><a href="<?= e(BASE_URL) ?>?act=san-pham">Sản phẩm</a></li>
        <li class="breadcrumb-item"><a href="<?= e(BASE_URL) ?>?act=san-pham&category=<?= (int) $product['category_id'] ?>"><?= e($product['category_name']) ?></a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= e($product['name']) ?></li>
    </ol>
</nav>

<div class="row g-4 align-items-start">
    <div class="col-md-5">
        <?php if (!empty($product['image']) && file_exists(PATH_ROOT . $product['image'])): ?>
            <img src="<?= e(BASE_URL . $product['image']) ?>" alt="<?= e($product['name']) ?>" class="img-fluid w-100 product-detail-img">
        <?php else: ?>
            <div class="product-detail-img d-flex align-items-center justify-content-center text-secondary" style="height: 420px;">
                <i class="bi bi-droplet-half" style="font-size: 6rem; opacity: .4;"></i>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-md-7">
        <div class="text-muted mb-1"><?= e($product['brand']) ?></div>
        <h2 class="mb-3"><?= e($product['name']) ?></h2>

        <div class="mb-3 text-warning">
            <?php
            $starCount = (int) round((float) $reviewSummary['avg']);
            for ($i = 1; $i <= 5; $i++) {
                echo $i <= $starCount ? '<i class="bi bi-star-fill"></i>' : '<i class="bi bi-star"></i>';
            }
            ?>
            <span class="text-muted small ms-1">
                <?= $reviewSummary['total'] > 0 ? e($reviewSummary['avg']) . '/5 (' . (int) $reviewSummary['total'] . ' đánh giá)' : 'Chưa có đánh giá' ?>
            </span>
        </div>

        <h3 class="price-text mb-3"><?= formatPrice($product['price']) ?></h3>

        <ul class="list-unstyled mb-3">
            <li class="mb-1"><i class="bi bi-collection"></i> Danh mục: <?= e($product['category_name']) ?></li>
            <li class="mb-1"><i class="bi bi-droplet"></i> Dung tích: <?= (int) $product['volume_ml'] ?> ml</li>
            <li class="mb-1">
                <i class="bi bi-box-seam"></i> Tình trạng:
                <?php if ((int) $product['stock'] > 0): ?>
                    <span class="text-success">Còn <?= (int) $product['stock'] ?> sản phẩm</span>
                <?php else: ?>
                    <span class="text-danger">Hết hàng</span>
                <?php endif; ?>
            </li>
        </ul>

        <div class="mb-4">
            <h6 class="fw-bold">Mô tả sản phẩm</h6>
            <p class="text-secondary mb-0" style="white-space: pre-line;"><?= e($product['description'] ?? 'Đang cập nhật.') ?></p>
        </div>

        <?php if ((int) $product['stock'] > 0): ?>
            <button class="btn btn-dark btn-lg" disabled>
                <i class="bi bi-cart-plus"></i> Thêm vào giỏ hàng
            </button>
        <?php else: ?>
            <button class="btn btn-secondary btn-lg" disabled>Hết hàng</button>
        <?php endif; ?>
    </div>
</div>

<?php if (!empty($relatedProducts)): ?>
    <section class="mt-5">
        <h4 class="mb-3"><i class="bi bi-grid"></i> Sản phẩm cùng danh mục</h4>
        <div class="row g-3">
            <?php foreach ($relatedProducts as $product): ?>
                <?php require './views/layout/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php require './views/layout/footer.php'; ?>
