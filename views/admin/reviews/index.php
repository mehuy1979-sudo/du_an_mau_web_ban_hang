<?php
$title = 'Đánh giá';
require './views/admin/layout/header.php';
?>

<div class="admin-toolbar">
    <div>
        <span class="eyebrow">Kiểm duyệt</span>
        <h2 class="admin-toolbar-title">Đánh giá</h2>
    </div>
</div>

<section class="admin-panel">
    <form class="admin-filter" action="<?= e(BASE_URL) ?>" method="get">
        <input type="hidden" name="act" value="admin-danh-gia">
        <div class="admin-filter-row">
            <input type="search" name="keyword" class="form-control"
                   placeholder="Tìm theo người dùng, sản phẩm, nội dung" value="<?= e($filters['keyword']) ?>">

            <select name="rating" class="form-select">
                <option value="0">Mọi mức sao</option>
                <?php for ($star = 5; $star >= 1; $star--): ?>
                    <option value="<?= $star ?>" <?= (int) $filters['rating'] === $star ? 'selected' : '' ?>>
                        <?= $star ?> sao
                    </option>
                <?php endfor; ?>
            </select>

            <select name="status" class="form-select">
                <option value="">Mọi trạng thái</option>
                <option value="1" <?= $filters['status'] === '1' ? 'selected' : '' ?>>Đang hiển thị</option>
                <option value="0" <?= $filters['status'] === '0' ? 'selected' : '' ?>>Đã ẩn</option>
            </select>

            <button type="submit" class="btn btn-dark">Lọc</button>
            <?php if ($filters['keyword'] !== '' || $filters['status'] !== '' || $filters['rating'] > 0): ?>
                <a class="btn btn-link" href="<?= e(BASE_URL) ?>?act=admin-danh-gia">Xóa lọc</a>
            <?php endif; ?>
        </div>
    </form>

    <p class="admin-result-count"><?= (int) $pagination['total'] ?> đánh giá</p>

    <?php if (empty($reviews)): ?>
        <div class="admin-empty">
            <i class="bi bi-star"></i>
            <p class="mb-0">Không có đánh giá phù hợp.</p>
        </div>
    <?php else: ?>
        <div class="admin-review-list">
            <?php foreach ($reviews as $review): ?>
                <?php $isVisible = (int) $review['status'] === 1; ?>
                <article class="admin-review-item">
                    <div class="admin-review-head">
                        <div>
                            <span class="admin-product-name"><?= e($review['user_name']) ?></span>
                            <span class="admin-product-brand"><?= e($review['user_email']) ?></span>
                        </div>
                        <div class="admin-review-stars" aria-label="<?= (int) $review['rating'] ?> sao">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="bi <?= $i <= (int) $review['rating'] ? 'bi-star-fill' : 'bi-star' ?>"></i>
                            <?php endfor; ?>
                        </div>
                    </div>

                    <p class="admin-review-product">
                        <a class="admin-count-link" href="<?= e(BASE_URL) ?>?act=san-pham-chi-tiet&id=<?= (int) $review['product_id'] ?>" target="_blank" rel="noopener">
                            <?= e($review['product_name']) ?>
                        </a>
                    </p>

                    <?php if (!empty($review['content'])): ?>
                        <p class="admin-review-content"><?= nl2br(e($review['content'])) ?></p>
                    <?php else: ?>
                        <p class="admin-review-content text-muted fst-italic">Không có nội dung.</p>
                    <?php endif; ?>

                    <footer class="admin-review-foot">
                        <span class="text-muted small"><?= e(date('d/m/Y H:i', strtotime($review['created_at']))) ?></span>
                        <span class="admin-badge <?= $isVisible ? 'is-on' : 'is-off' ?>">
                            <?= $isVisible ? 'Đang hiển thị' : 'Đã ẩn' ?>
                        </span>
                        <div class="admin-row-actions">
                            <form action="<?= e(BASE_URL) ?>?act=admin-danh-gia-an-hien&id=<?= (int) $review['id'] ?>"
                                  method="post">
                                <?= csrfField() ?>
                                <button class="btn-icon" type="submit" title="<?= $isVisible ? 'Ẩn đánh giá' : 'Hiện đánh giá' ?>">
                                    <i class="bi <?= $isVisible ? 'bi-eye-slash' : 'bi-eye' ?>"></i>
                                </button>
                            </form>
                            <form action="<?= e(BASE_URL) ?>?act=admin-danh-gia-xoa&id=<?= (int) $review['id'] ?>"
                                  method="post" onsubmit="return confirm('Xóa vĩnh viễn đánh giá này?');">
                                <?= csrfField() ?>
                                <button class="btn-icon btn-icon-danger" type="submit" title="Xóa đánh giá">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </footer>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if ($pagination['total_pages'] > 1): ?>
            <div class="admin-pagination">
                <?php renderPagination($pagination, 'admin-danh-gia'); ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>

<?php require './views/admin/layout/footer.php'; ?>
