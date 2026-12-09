<?php
// Hồ sơ cá nhân: cập nhật thông tin, đổi mật khẩu
class ProfileController
{
    public $modelUser;
    public $errors = [];

    public function __construct()
    {
        $this->modelUser = new UserModel();
    }

    // Trang hồ sơ
    public function index()
    {
        requireLogin();

        $user = $this->modelUser->findById((int) currentUser()['id']);

        $title = 'Thông tin cá nhân';
        require_once './views/auth/profile.php';
    }

    // Cập nhật họ tên, số điện thoại, địa chỉ
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=thong-tin');
        }
        verifyCsrf();
        requireLogin();

        $userId = (int) currentUser()['id'];
        $name    = postString('name');
        $phone   = postString('phone');
        $address = postString('address');

        if ($name === '') {
            $this->errors[] = 'Vui lòng nhập họ tên.';
        }
        if ($phone !== '' && !preg_match('/^0\d{8,10}$/', $phone)) {
            $this->errors[] = 'Số điện thoại không hợp lệ.';
        }

        if (!$this->errors) {
            $this->modelUser->updateProfile($userId, $name, $phone ?: null, $address ?: null);

            // Đồng bộ tên hiển thị trên navbar
            $_SESSION['user']['name'] = $name;

            setFlash('success', 'Đã cập nhật thông tin cá nhân.');
            redirect('?act=thong-tin');
        }

        $user = $this->modelUser->findById($userId);
        $errors = $this->errors;
        $title = 'Thông tin cá nhân';
        require_once './views/auth/profile.php';
    }

    // Đổi mật khẩu
    public function changePassword()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=thong-tin');
        }
        verifyCsrf();
        requireLogin();

        $userId      = (int) currentUser()['id'];
        $current     = (string) ($_POST['current_password'] ?? '');
        $new         = (string) ($_POST['new_password'] ?? '');
        $confirm     = (string) ($_POST['new_password_confirm'] ?? '');

        $user = $this->modelUser->findById($userId);

        if (!$user || !password_verify($current, $user['password'])) {
            $this->errors[] = 'Mật khẩu hiện tại không đúng.';
        }
        if (mb_strlen($new) < 6) {
            $this->errors[] = 'Mật khẩu mới phải có ít nhất 6 ký tự.';
        }
        if ($new !== $confirm) {
            $this->errors[] = 'Xác nhận mật khẩu không khớp.';
        }
        if ($new !== '' && password_verify($new, $user['password'])) {
            $this->errors[] = 'Mật khẩu mới phải khác mật khẩu hiện tại.';
        }

        if (!$this->errors) {
            $this->modelUser->updatePassword($userId, password_hash($new, PASSWORD_DEFAULT));
            setFlash('success', 'Đã đổi mật khẩu.');
            redirect('?act=thong-tin');
        }

        $user = $this->modelUser->findById($userId);
        $errors = $this->errors;
        $title = 'Thông tin cá nhân';
        require_once './views/auth/profile.php';
    }
}
