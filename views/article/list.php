<?php
$title = $title ?? 'Bài viết';
require './views/layout/header.php';
?>

<div class="page-head">
    <span class="eyebrow">Sổ tay hương thơm</span>
    <h1>Bài viết</h1>
    <p class="page-head-sub">Chuyện về nước hoa, cách chọn hương và giữ hương theo thời gian.</p>
</div>

<?php if (empty($articles)): ?>
    <div class="empty-state">
        <h3>Chưa có bài viết nào</h3>
        <p>Chúng tôi đang chuẩn bị những câu chuyện đầu tiên. Ghé lại sớm nhé.</p>
        <a href="<?= e(BASE_URL) ?>?act=san-pham" class="btn btn-dark">Xem bộ sưu tập</a>
    </div>
<?php else: ?>
    <div class="article-grid pb-4">
        <?php foreach ($articles as $article): ?>
            <?php
            $hasImage = !empty($article['image']) && file_exists(PATH_ROOT . $article['image']);
            $url = BASE_URL . '?act=bai-viet-chi-tiet&slug=' . urlencode($article['slug']);
            ?>
            <article class="article-card">
                <a class="article-thumb" href="<?= e($url) ?>" aria-label="Đọc <?= e($article['title']) ?>">
                    <?php if ($hasImage): ?>
                        <img src="<?= e(BASE_URL . $article['image']) ?>" alt="<?= e($article['title']) ?>" loading="lazy">
                    <?php else: ?>
                        <span class="article-thumb-fallback" aria-hidden="true">
                            <i class="bi bi-journal-text"></i>
                        </span>
                    <?php endif; ?>
                </a>
                <div class="article-body">
                    <span class="article-meta"><?= e(date('d/m/Y', strtotime($article['created_at']))) ?></span>
                    <h2 class="article-title">
                        <a href="<?= e($url) ?>"><?= e($article['title']) ?></a>
                    </h2>
                    <?php if (!empty($article['excerpt'])): ?>
                        <p class="article-excerpt"><?= e($article['excerpt']) ?></p>
                    <?php endif; ?>
                    <a class="article-more" href="<?= e($url) ?>">Đọc tiếp <i class="bi bi-arrow-right"></i></a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <?php if ($pagination['total_pages'] > 1): ?>
        <div class="pb-5"><?php renderPagination($pagination, 'bai-viet'); ?></div>
    <?php endif; ?>
<?php endif; ?>

<?php require './views/layout/footer.php'; ?>
