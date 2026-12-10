<?php
$title = 'Người dùng';
require './views/admin/layout/header.php';
?>

<div class="admin-toolbar">
    <div>
        <span class="eyebrow">Thành viên</span>
        <h2 class="admin-toolbar-title">Người dùng</h2>
    </div>
</div>

<section class="admin-panel">
    <form class="admin-filter" action="<?= e(BASE_URL) ?>" method="get">
        <input type="hidden" name="act" value="admin-nguoi-dung">
        <div class="admin-filter-row">
            <input type="search" name="keyword" class="form-control"
                   placeholder="Tìm theo tên, email hoặc số điện thoại" value="<?= e($filters['keyword']) ?>">

            <select name="role" class="form-select">
                <option value="">Mọi vai trò</option>
                <option value="admin" <?= $filters['role'] === 'admin' ? 'selected' : '' ?>>Quản trị viên</option>
                <option value="user" <?= $filters['role'] === 'user' ? 'selected' : '' ?>>Khách hàng</option>
            </select>

            <select name="status" class="form-select">
                <option value="">Mọi trạng thái</option>
                <option value="1" <?= $filters['status'] === '1' ? 'selected' : '' ?>>Đang hoạt động</option>
                <option value="0" <?= $filters['status'] === '0' ? 'selected' : '' ?>>Đã khóa</option>
            </select>

            <button type="submit" class="btn btn-dark">Lọc</button>
            <?php if ($filters['keyword'] !== '' || $filters['role'] !== '' || $filters['status'] !== ''): ?>
                <a class="btn btn-link" href="<?= e(BASE_URL) ?>?act=admin-nguoi-dung">Xóa lọc</a>
            <?php endif; ?>
        </div>
    </form>

    <p class="admin-result-count"><?= (int) $pagination['total'] ?> người dùng</p>

    <?php if (empty($users)): ?>
        <div class="admin-empty">
            <i class="bi bi-people"></i>
            <p class="mb-0">Không tìm thấy người dùng phù hợp.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 3.5rem;">ID</th>
                        <th>Khách hàng</th>
                        <th>Liên hệ</th>
                        <th>Vai trò</th>
                        <th>Trạng thái</th>
                        <th>Ngày tạo</th>
                        <th style="width: 11rem;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <?php
                        $isSelf   = (int) $user['id'] === currentAdminId();
                        $isAdmin  = $user['role'] === 'admin';
                        $isActive = (int) $user['status'] === 1;
                        ?>
                        <tr>
                            <td class="text-muted">#<?= (int) $user['id'] ?></td>
                            <td>
                                <span class="admin-product-name"><?= e($user['name']) ?></span>
                                <?php if ($isSelf): ?>
                                    <span class="admin-self-badge">Bạn</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="admin-product-name"><?= e($user['email']) ?></span>
                                <?php if (!empty($user['phone'])): ?>
                                    <span class="admin-product-brand"><?= e($user['phone']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="admin-badge <?= $isAdmin ? 'is-admin' : 'is-off' ?>">
                                    <?= $isAdmin ? 'Quản trị' : 'Khách hàng' ?>
                                </span>
                            </td>
                            <td>
                                <span class="admin-badge <?= $isActive ? 'is-on' : 'is-off' ?>">
                                    <?= $isActive ? 'Hoạt động' : 'Đã khóa' ?>
                                </span>
                            </td>
                            <td class="text-muted"><?= e(date('d/m/Y', strtotime($user['created_at']))) ?></td>
                            <td>
                                <div class="admin-row-actions">
                                    <form action="<?= e(BASE_URL) ?>?act=admin-nguoi-dung-khoa&id=<?= (int) $user['id'] ?>"
                                          method="post" onsubmit="return confirm('<?= $isActive ? 'Khóa' : 'Mở khóa' ?> tài khoản này?');">
                                        <?= csrfField() ?>
                                        <button class="btn-icon" type="submit" title="<?= $isActive ? 'Khóa tài khoản' : 'Mở khóa tài khoản' ?>"
                                                <?= $isSelf ? 'disabled' : '' ?>>
                                            <i class="bi <?= $isActive ? 'bi-lock' : 'bi-unlock' ?>"></i>
                                        </button>
                                    </form>
                                    <form action="<?= e(BASE_URL) ?>?act=admin-nguoi-dung-vai-tro&id=<?= (int) $user['id'] ?>"
                                          method="post" onsubmit="return confirm('<?= $isAdmin ? 'Thu hồi quyền quản trị' : 'Cấp quyền quản trị' ?> cho tài khoản này?');">
                                        <?= csrfField() ?>
                                        <button class="btn-icon" type="submit" title="<?= $isAdmin ? 'Thu hồi quyền quản trị' : 'Cấp quyền quản trị' ?>"
                                                <?= $isSelf ? 'disabled' : '' ?>>
                                            <i class="bi <?= $isAdmin ? 'bi-person-dash' : 'bi-person-check' ?>"></i>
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
                <?php renderPagination($pagination, 'admin-nguoi-dung'); ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>

<?php require './views/admin/layout/footer.php'; ?>
