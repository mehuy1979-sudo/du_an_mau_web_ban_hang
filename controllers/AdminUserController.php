<?php
// Quản trị người dùng: danh sách, khóa/mở khóa, đổi vai trò
class AdminUserController
{
    public $modelUser;

    public function __construct()
    {
        $this->modelUser = new UserModel();
    }

    // Danh sách người dùng
    public function index()
    {
        requireAdmin();

        $title   = 'Người dùng';
        $perPage = 10;
        $keyword = getString('keyword');
        $role    = getString('role');
        $status  = getString('status');

        if ($role !== 'admin' && $role !== 'user') {
            $role = '';
        }
        if ($status !== '0' && $status !== '1') {
            $status = '';
        }

        $total      = $this->modelUser->countAdmin($keyword, $role, $status);
        $pagination = paginate($total, $perPage, getInt('page', 1));
        $users      = $this->modelUser->getAdminPaginated(
            $pagination['per_page'],
            $pagination['offset'],
            $keyword,
            $role,
            $status
        );

        $filters = ['keyword' => $keyword, 'role' => $role, 'status' => $status];

        require_once './views/admin/users/index.php';
    }

    // Khóa / mở khóa tài khoản
    public function toggleStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=admin-nguoi-dung');
        }
        requireAdmin();
        verifyCsrf();

        $id   = getInt('id', 0);
        $user = $this->modelUser->findById($id);

        if (!$user) {
            setFlash('danger', 'Người dùng không tồn tại.');
            redirect('?act=admin-nguoi-dung');
        }

        if ($id === (int) currentAdminId()) {
            setFlash('warning', 'Bạn không thể tự khóa tài khoản của mình.');
            redirect($this->backUrl());
        }

        $newStatus = (int) $user['status'] === 1 ? 0 : 1;

        // Không cho khóa quản trị viên đang hoạt động cuối cùng
        if ($newStatus === 0 && $user['role'] === 'admin' && $this->modelUser->countActiveAdmins($id) === 0) {
            setFlash('warning', 'Không thể khóa quản trị viên duy nhất còn hoạt động.');
            redirect($this->backUrl());
        }

        $this->modelUser->setStatus($id, $newStatus);
        setFlash('success', $newStatus === 1 ? 'Đã mở khóa tài khoản.' : 'Đã khóa tài khoản.');
        redirect($this->backUrl());
    }

    // Đổi vai trò (user <-> admin)
    public function toggleRole()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=admin-nguoi-dung');
        }
        requireAdmin();
        verifyCsrf();

        $id   = getInt('id', 0);
        $user = $this->modelUser->findById($id);

        if (!$user) {
            setFlash('danger', 'Người dùng không tồn tại.');
            redirect('?act=admin-nguoi-dung');
        }

        if ($id === (int) currentAdminId()) {
            setFlash('warning', 'Bạn không thể tự thay đổi vai trò của mình.');
            redirect($this->backUrl());
        }

        $newRole = $user['role'] === 'admin' ? 'user' : 'admin';

        // Không giáng cấp quản trị viên đang hoạt động cuối cùng
        if ($newRole === 'user' && $user['role'] === 'admin'
            && (int) $user['status'] === 1
            && $this->modelUser->countActiveAdmins($id) === 0) {
            setFlash('warning', 'Không thể giáng cấp quản trị viên duy nhất còn hoạt động.');
            redirect($this->backUrl());
        }

        $this->modelUser->setRole($id, $newRole);
        setFlash('success', $newRole === 'admin' ? 'Đã cấp quyền quản trị viên.' : 'Đã thu hồi quyền quản trị viên.');
        redirect($this->backUrl());
    }

    // Giữ lại bộ lọc khi điều hướng về danh sách
    private function backUrl(): string
    {
        $query = array_filter([
            'act'     => 'admin-nguoi-dung',
            'keyword' => getString('keyword') ?: null,
            'role'    => in_array(getString('role'), ['admin', 'user'], true) ? getString('role') : null,
            'status'  => in_array(getString('status'), ['0', '1'], true) ? getString('status') : null,
            'page'    => getInt('page', 1) > 1 ? getInt('page', 1) : null,
        ], fn($v) => $v !== null);

        return '?' . http_build_query($query);
    }
}
