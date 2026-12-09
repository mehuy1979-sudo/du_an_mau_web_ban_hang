<?php
$title = $title ?? null;
require './views/layout/header.php';
?>

<section class="hero-editorial">
    <div class="row align-items-end g-5">
        <div class="col-lg-7">
            <span class="eyebrow">Bộ sưu tập 2026</span>
            <h1>Hương thơm<br>là <em>chữ ký</em><br>của riêng bạn.</h1>
            <p class="lead">
                Không phải mọi mùi hương đều dành cho bạn. Chúng tôi tuyển chọn những chai nước hoa
                chính hãng, có gu, để bạn tìm ra thứ mùi khiến người khác nhớ về mình.
            </p>
            <div class="d-flex flex-wrap gap-3">
                <a href="<?= e(BASE_URL) ?>?act=san-pham" class="btn btn-dark btn-lg">Khám phá bộ sưu tập</a>
                <a href="<?= e(BASE_URL) ?>?act=san-pham&category=2" class="btn btn-outline-dark btn-lg">Dành cho nữ</a>
            </div>

            <div class="hero-meta">
                <div>
                    <strong><?= (int) ($totalProducts ?? 12) ?></strong>
                    <span>Chai nước hoa</span>
                </div>
                <div>
                    <strong>03</strong>
                    <span>Nhóm hương</span>
                </div>
                <div>
                    <strong>COD</strong>
                    <span>Thanh toán</span>
                </div>
            </div>
        </div>

        <div class="col-lg-5 d-none d-lg-block text-end">
            <p class="mb-2" style="font-size: .68rem; letter-spacing: .18em; text-transform: uppercase; color: var(--ink-muted);">
                Ghi chú của người tuyển chọn
            </p>
            <p class="fst-italic mb-0" style="font-family: var(--font-display); font-size: 1.25rem; line-height: 1.45; max-width: 24rem; margin-left: auto; color: var(--ink-soft);">
                “Một chai nước hoa tốt không cần phải hét lên. Nó chỉ cần ở lại —
                trên cổ áo, trong ký ức của người đối diện.”
            </p>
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

<section class="section-block">
    <div class="row align-items-center g-4">
        <div class="col-lg-5">
            <span class="eyebrow">Cam kết</span>
            <h2>Chính hãng,<br>hoặc không là gì cả.</h2>
        </div>
        <div class="col-lg-7">
            <div class="row g-4">
                <div class="col-sm-6">
                    <h6 style="font-size: .68rem; letter-spacing: .16em; text-transform: uppercase; color: var(--brass-deep);">01 — Nguồn gốc</h6>
                    <p class="mb-0">Mỗi sản phẩm đều có thông tin nhà sản xuất, dung tích và mô tả hương rõ ràng.</p>
                </div>
                <div class="col-sm-6">
                    <h6 style="font-size: .68rem; letter-spacing: .16em; text-transform: uppercase; color: var(--brass-deep);">02 — Thanh toán</h6>
                    <p class="mb-0">Chỉ thanh toán khi nhận hàng — bạn kiểm tra trước, trả tiền sau.</p>
                </div>
                <div class="col-sm-6">
                    <h6 style="font-size: .68rem; letter-spacing: .16em; text-transform: uppercase; color: var(--brass-deep);">03 — Đổi trả</h6>
                    <p class="mb-0">Hỗ trợ đổi trả với sản phẩm còn nguyên tem, chưa sử dụng.</p>
                </div>
                <div class="col-sm-6">
                    <h6 style="font-size: .68rem; letter-spacing: .16em; text-transform: uppercase; color: var(--brass-deep);">04 — Tư vấn</h6>
                    <p class="mb-0">Liên hệ hotline để được gợi ý mùi hương phù hợp với bạn.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require './views/layout/footer.php'; ?>
