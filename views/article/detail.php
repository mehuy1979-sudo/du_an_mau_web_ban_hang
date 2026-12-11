<?php
$title = $title ?? $article['title'];
require './views/layout/header.php';

$hasImage = !empty($article['image']) && file_exists(PATH_ROOT . $article['image']);
?>

<div class="breadcrumb-line">
    <a href="<?= e(BASE_URL) ?>?act=bai-viet">Bài viết</a>
    <span class="sep">/</span>
    <span class="current"><?= e($article['title']) ?></span>
</div>

<article class="article-detail">
    <header class="article-detail-head">
        <span class="eyebrow"><?= e(date('d/m/Y', strtotime($article['created_at']))) ?></span>
        <h1><?= e($article['title']) ?></h1>
        <?php if (!empty($article['excerpt'])): ?>
            <p class="article-lead"><?= e($article['excerpt']) ?></p>
        <?php endif; ?>
    </header>

    <?php if ($hasImage): ?>
        <figure class="article-hero">
            <img src="<?= e(BASE_URL . $article['image']) ?>" alt="<?= e($article['title']) ?>">
        </figure>
    <?php endif; ?>

    <div class="article-content">
        <?= renderArticleContent($article['content']) ?>
    </div>

    <div class="article-cta">
        <div>
            <h2>Tìm chai hương hợp với bạn?</h2>
            <p class="mb-0">Bộ sưu tập chính hãng đang chờ bạn khám phá.</p>
        </div>
        <a href="<?= e(BASE_URL) ?>?act=san-pham" class="btn btn-dark">Xem bộ sưu tập</a>
    </div>
</article>

<?php if (!empty($related)): ?>
    <section class="article-related">
        <div class="section-head">
            <div>
                <span class="eyebrow">Đọc thêm</span>
                <h2>Bài viết khác</h2>
            </div>
            <a class="section-link" href="<?= e(BASE_URL) ?>?act=bai-viet">Tất cả bài viết <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="article-grid">
            <?php foreach ($related as $item): ?>
                <?php
                $itemHasImage = !empty($item['image']) && file_exists(PATH_ROOT . $item['image']);
                $itemUrl = BASE_URL . '?act=bai-viet-chi-tiet&slug=' . urlencode($item['slug']);
                ?>
                <article class="article-card is-compact">
                    <a class="article-thumb" href="<?= e($itemUrl) ?>">
                        <?php if ($itemHasImage): ?>
                            <img src="<?= e(BASE_URL . $item['image']) ?>" alt="<?= e($item['title']) ?>" loading="lazy">
                        <?php else: ?>
                            <span class="article-thumb-fallback" aria-hidden="true"><i class="bi bi-journal-text"></i></span>
                        <?php endif; ?>
                    </a>
                    <div class="article-body">
                        <span class="article-meta"><?= e(date('d/m/Y', strtotime($item['created_at']))) ?></span>
                        <h3 class="article-title"><a href="<?= e($itemUrl) ?>"><?= e($item['title']) ?></a></h3>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php require './views/layout/footer.php'; ?>
