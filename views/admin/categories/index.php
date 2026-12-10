<?php
$title = 'Danh mục';
require './views/admin/layout/header.php';
?>

<div class="admin-toolbar">
    <div>
        <span class="eyebrow">Phân loại</span>
        <h2 class="admin-toolbar-title">Danh mục sản phẩm</h2>
    </div>
    <a class="btn btn-dark" href="<?= e(BASE_URL) ?>?act=admin-danh-muc-them">
        <i class="bi bi-plus-lg"></i> Thêm danh mục
    </a>
</div>

<section class="admin-panel">
    <?php if (empty($categories)): ?>
        <p class="text-muted mb-0">Chưa có danh mục nào. Hãy thêm danh mục đầu tiên.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 4rem;">ID</th>
                        <th>Tên danh mục</th>
                        <th>Mô tả</th>
                        <th style="width: 8rem;">Sản phẩm</th>
                        <th style="width: 9rem;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td class="text-muted">#<?= (int) $category['id'] ?></td>
                            <td><strong><?= e($category['name']) ?></strong></td>
                            <td class="text-muted"><?= e($category['description'] ?? '—') ?></td>
                            <td>
                                <a class="admin-count-link" href="<?= e(BASE_URL) ?>?act=san-pham&category=<?= (int) $category['id'] ?>">
                                    <?= (int) $category['product_count'] ?> sản phẩm
                                </a>
                            </td>
                            <td>
                                <div class="admin-row-actions">
                                    <a class="btn-icon" title="Sửa"
                                       href="<?= e(BASE_URL) ?>?act=admin-danh-muc-sua&id=<?= (int) $category['id'] ?>">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?= e(BASE_URL) ?>?act=admin-danh-muc-xoa&id=<?= (int) $category['id'] ?>"
                                          method="post" onsubmit="return confirm('Xóa danh mục này?');">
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
    <?php endif; ?>
</section>

<?php require './views/admin/layout/footer.php'; ?>
