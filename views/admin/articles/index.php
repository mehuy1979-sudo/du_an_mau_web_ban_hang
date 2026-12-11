<?php
$title = 'Bài viết';
require './views/admin/layout/header.php';
?>

<div class="admin-toolbar">
    <div>
        <span class="eyebrow">Nội dung</span>
        <h2 class="admin-toolbar-title">Bài viết</h2>
    </div>
    <a class="btn btn-dark" href="<?= e(BASE_URL) ?>?act=admin-bai-viet-them">
        <i class="bi bi-plus-lg"></i> Thêm bài viết
    </a>
</div>

<section class="admin-panel">
    <form class="admin-filter" action="<?= e(BASE_URL) ?>" method="get">
        <input type="hidden" name="act" value="admin-bai-viet">
        <div class="admin-filter-row">
            <input type="search" name="keyword" class="form-control"
                   placeholder="Tìm theo tiêu đề hoặc mô tả" value="<?= e($filters['keyword']) ?>">
            <select name="status" class="form-select">
                <option value="">Mọi trạng thái</option>
                <option value="1" <?= $filters['status'] === '1' ? 'selected' : '' ?>>Đã xuất bản</option>
                <option value="0" <?= $filters['status'] === '0' ? 'selected' : '' ?>>Đang ẩn</option>
            </select>
            <button type="submit" class="btn btn-dark">Lọc</button>
            <?php if ($filters['keyword'] !== '' || $filters['status'] !== ''): ?>
                <a class="btn btn-link" href="<?= e(BASE_URL) ?>?act=admin-bai-viet">Xóa lọc</a>
            <?php endif; ?>
        </div>
    </form>

    <p class="admin-result-count"><?= (int) $pagination['total'] ?> bài viết</p>

    <?php if (empty($articles)): ?>
        <div class="admin-empty">
            <i class="bi bi-journal-x"></i>
            <p class="mb-0">Chưa có bài viết phù hợp.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 4rem;">Ảnh</th>
                        <th>Tiêu đề</th>
                        <th>Đường dẫn</th>
                        <th>Trạng thái</th>
                        <th>Ngày tạo</th>
                        <th style="width: 11rem;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($articles as $article): ?>
                        <?php
                        $hasImage = !empty($article['image'])
                            && (str_starts_with($article['image'], 'http') || file_exists(PATH_ROOT . $article['image']));
                        $isOn = (int) $article['status'] === 1;
                        ?>
                        <tr>
                            <td>
                                <span class="admin-thumb">
                                    <?php if ($hasImage): ?>
                                        <img src="<?= e(str_starts_with($article['image'], 'http') ? $article['image'] : BASE_URL . $article['image']) ?>"
                                             alt="" loading="lazy">
                                    <?php else: ?>
                                        <i class="bi bi-journal-text"></i>
                                    <?php endif; ?>
                                </span>
                            </td>
                            <td>
                                <a class="admin-product-name" href="<?= e(BASE_URL) ?>?act=admin-bai-viet-sua&id=<?= (int) $article['id'] ?>">
                                    <?= e($article['title']) ?>
                                </a>
                                <?php if (!empty($article['excerpt'])): ?>
                                    <span class="admin-product-brand"><?= e(mb_strimwidth($article['excerpt'], 0, 90, '…')) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted"><code><?= e($article['slug']) ?></code></td>
                            <td>
                                <span class="admin-badge <?= $isOn ? 'is-on' : 'is-off' ?>">
                                    <?= $isOn ? 'Đã xuất bản' : 'Đang ẩn' ?>
                                </span>
                            </td>
                            <td class="text-muted"><?= e(date('d/m/Y H:i', strtotime($article['created_at']))) ?></td>
                            <td>
                                <div class="admin-row-actions">
                                    <a class="btn-icon" title="Sửa"
                                       href="<?= e(BASE_URL) ?>?act=admin-bai-viet-sua&id=<?= (int) $article['id'] ?>">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?= e(BASE_URL) ?>?act=admin-bai-viet-an-hien&id=<?= (int) $article['id'] ?>"
                                          method="post">
                                        <?= csrfField() ?>
                                        <button class="btn-icon" type="submit" title="<?= $isOn ? 'Ẩn bài viết' : 'Xuất bản bài viết' ?>">
                                            <i class="bi <?= $isOn ? 'bi-eye-slash' : 'bi-eye' ?>"></i>
                                        </button>
                                    </form>
                                    <form action="<?= e(BASE_URL) ?>?act=admin-bai-viet-xoa&id=<?= (int) $article['id'] ?>"
                                          method="post" onsubmit="return confirm('Xóa vĩnh viễn bài viết này?');">
                                        <?= csrfField() ?>
                                        <button class="btn-icon btn-icon-danger" type="submit" title="Xóa">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($pagination['total_pages'] > 1): ?>
            <div class="admin-pagination">
                <?php renderPagination($pagination, 'admin-bai-viet'); ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>

<?php require './views/admin/layout/footer.php'; ?>
