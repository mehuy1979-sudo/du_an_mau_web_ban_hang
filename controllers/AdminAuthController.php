<?php
// Đăng nhập / đăng xuất riêng cho khu vực quản trị (session key $_SESSION['admin'])
class AdminAuthController
{
    public $modelUser;
    public $errors = [];

    public function __construct()
    {
        $this->modelUser = new UserModel();
    }

    public function loginForm()
    {
        if (isset($_SESSION['admin'])) {
            redirect('?act=admin');
        }
        $errors = $this->errors;
        $title = 'Đăng nhập quản trị';
        require_once './views/admin/login.php';
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=admin-login');
        }
        verifyCsrf();

        $email    = strtolower(postString('email'));
        $password = (string) ($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            $this->errors[] = 'Vui lòng nhập email và mật khẩu.';
        }

        $user = $email !== '' ? $this->modelUser->findByEmail($email) : null;

        if (!$this->errors && (!$user || !password_verify($password, $user['password']))) {
            $this->errors[] = 'Email hoặc mật khẩu không đúng.';
        }

        if (!$this->errors && $user['role'] !== 'admin') {
            $this->errors[] = 'Tài khoản này không có quyền quản trị.';
        }

        if (!$this->errors && (int) $user['status'] !== 1) {
            $this->errors[] = 'Tài khoản đã bị khóa.';
        }

        if ($this->errors) {
            $this->loginForm();
            return;
        }

        $_SESSION['admin'] = [
            'id'    => (int) $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
        ];

        setFlash('success', 'Đăng nhập quản trị thành công.');
        redirect('?act=admin');
    }

    public function logout()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=admin');
        }
        verifyCsrf();

        unset($_SESSION['admin']);
        setFlash('success', 'Đã đăng xuất khỏi khu vực quản trị.');
        redirect('?act=admin-login');
    }
}
