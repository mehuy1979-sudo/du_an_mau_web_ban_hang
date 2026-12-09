<?php
$title = $title ?? 'Trang chủ';
require './views/layout/header.php';
?>

<div class="hero-banner p-5 mb-4 text-center text-lg-start">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <h1 class="display-5 mb-3">Hương thơm đẳng cấp<br>cho phong cách của bạn</h1>
            <p class="lead mb-4">
                Khám phá bộ sưu tập nước hoa chính hãng từ những thương hiệu nổi tiếng thế giới.
                Thanh toán khi nhận hàng (COD) trên toàn quốc.
            </p>
            <a href="<?= e(BASE_URL) ?>?act=san-pham" class="btn btn-light btn-lg px-4">
                Mua sắm ngay <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="col-lg-4 text-center d-none d-lg-block">
            <i class="bi bi-droplet-half" style="font-size: 9rem; opacity: .35;"></i>
        </div>
    </div>
</div>

<?php if (!empty($categories)): ?>
    <section class="mb-5">
        <h4 class="mb-3"><i class="bi bi-grid"></i> Danh mục sản phẩm</h4>
        <div class="row g-3">
            <?php foreach ($categories as $category): ?>
                <div class="col-6 col-md-4">
                    <a href="<?= e(BASE_URL) ?>?act=san-pham&category=<?= (int) $category['id'] ?>"
                       class="text-decoration-none">
                        <div class="card border-0 shadow-sm category-card h-100">
                            <div class="card-body text-center py-4">
                                <i class="bi bi-collection fs-1 text-secondary"></i>
                                <h5 class="mt-2 mb-1 text-dark"><?= e($category['name']) ?></h5>
                                <p class="text-muted small mb-0"><?= e($category['description'] ?? '') ?></p>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php if (!empty($featuredProducts)): ?>
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0"><i class="bi bi-star"></i> Sản phẩm nổi bật</h4>
            <a href="<?= e(BASE_URL) ?>?act=san-pham" class="btn btn-sm btn-outline-dark">Xem tất cả</a>
        </div>
        <div class="row g-3">
            <?php foreach ($featuredProducts as $product): ?>
                <?php require './views/layout/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php if (!empty($newProducts)): ?>
    <section class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0"><i class="bi bi-stars"></i> Sản phẩm mới</h4>
            <a href="<?= e(BASE_URL) ?>?act=san-pham" class="btn btn-sm btn-outline-dark">Xem tất cả</a>
        </div>
        <div class="row g-3">
            <?php foreach ($newProducts as $product): ?>
                <?php require './views/layout/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php require './views/layout/footer.php'; ?>
