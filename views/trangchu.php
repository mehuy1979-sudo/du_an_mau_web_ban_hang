<?php
$title = $title ?? null;
require './views/layout/header.php';
?>

<section class="hero">
    <div class="row align-items-center g-4 g-lg-5">
        <div class="col-lg-7">
            <span class="eyebrow">Bộ sưu tập 2026</span>
            <h1>Hương thơm là<br><em>chữ ký</em> của riêng bạn.</h1>
            <p class="hero-lead">
                Tuyển chọn nước hoa chính hãng từ những nhà nước hoa lâu đời.
                Mỗi chai là một câu chuyện — chúng tôi giúp bạn tìm đúng câu chuyện của mình.
            </p>
            <div class="d-flex flex-wrap gap-3">
                <a href="<?= e(BASE_URL) ?>?act=san-pham" class="btn btn-dark btn-lg">Khám phá bộ sưu tập</a>
                <a href="<?= e(BASE_URL) ?>?act=san-pham&category=2" class="btn btn-outline-dark btn-lg">Dành cho nữ</a>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="hero-art" aria-hidden="true">
                <span class="product-placeholder is-large" style="--liquid: #3f9c7c;">
                    <span class="flacon">
                        <span class="flacon-cap"></span>
                        <span class="flacon-neck"></span>
                        <span class="flacon-body"></span>
                    </span>
                </span>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($categories)): ?>
    <section class="section-block">
        <div class="section-head">
            <div>
                <span class="eyebrow">Chọn theo nhóm hương</span>
                <h2>Ba cách để bắt đầu</h2>
            </div>
            <a href="<?= e(BASE_URL) ?>?act=san-pham" class="section-link">Xem tất cả</a>
        </div>

        <div class="category-row">
            <?php foreach ($categories as $index => $category): ?>
                <a href="<?= e(BASE_URL) ?>?act=san-pham&category=<?= (int) $category['id'] ?>" class="category-item">
                    <span class="category-index">0<?= $index + 1 ?></span>
                    <span>
                        <h3><?= e($category['name']) ?></h3>
                        <p><?= e($category['description'] ?? '') ?></p>
                    </span>
                    <i class="bi bi-arrow-right category-arrow"></i>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php if (!empty($featuredProducts)): ?>
    <section class="section-block">
        <div class="section-head">
            <div>
                <span class="eyebrow">Được chọn nhiều nhất</span>
                <h2>Sản phẩm nổi bật</h2>
            </div>
            <a href="<?= e(BASE_URL) ?>?act=san-pham" class="section-link">Toàn bộ bộ sưu tập</a>
        </div>
        <div class="row g-4">
            <?php foreach ($featuredProducts as $product): ?>
                <?php require './views/layout/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php if (!empty($newProducts)): ?>
    <section class="section-block">
        <div class="section-head">
            <div>
                <span class="eyebrow">Vừa cập bến</span>
                <h2>Sản phẩm mới</h2>
            </div>
            <a href="<?= e(BASE_URL) ?>?act=san-pham" class="section-link">Xem thêm</a>
        </div>
        <div class="row g-4">
            <?php foreach ($newProducts as $product): ?>
                <?php require './views/layout/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<section class="promise-band">
    <div class="row g-4">
        <div class="col-sm-6 col-lg-3">
            <h6>Chính hãng</h6>
            <p>Thông tin nhà sản xuất, dung tích và mô tả hương rõ ràng.</p>
        </div>
        <div class="col-sm-6 col-lg-3">
            <h6>Thanh toán COD</h6>
            <p>Kiểm tra hàng trước khi trả tiền, giao toàn quốc.</p>
        </div>
        <div class="col-sm-6 col-lg-3">
            <h6>Đổi trả</h6>
            <p>Hỗ trợ đổi trả với sản phẩm còn nguyên tem, chưa sử dụng.</p>
        </div>
        <div class="col-sm-6 col-lg-3">
            <h6>Tư vấn</h6>
            <p>Hotline 1900 0000 để được gợi ý mùi hương phù hợp.</p>
        </div>
    </div>
</section>

<?php require './views/layout/footer.php'; ?>
