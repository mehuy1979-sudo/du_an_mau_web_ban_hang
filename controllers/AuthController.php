<?php
// Đăng ký / đăng nhập / đăng xuất cho khách hàng
class AuthController
{
    public $modelUser;
    public $errors = [];

    public function __construct()
    {
        $this->modelUser = new UserModel();
    }

    public function registerForm()
    {
        if (isLoggedIn()) {
            redirect('?act=/');
        }
        $errors = $this->errors;
        $title = 'Đăng ký tài khoản';
        require_once './views/auth/register.php';
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=dang-ky');
        }
        verifyCsrf();

        $name     = postString('name');
        $email    = strtolower(postString('email'));
        $password = (string) ($_POST['password'] ?? '');
        $confirm  = (string) ($_POST['password_confirm'] ?? '');

        if ($name === '') {
            $this->errors[] = 'Vui lòng nhập họ tên.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errors[] = 'Email không hợp lệ.';
        }
        if (strlen($password) < 6) {
            $this->errors[] = 'Mật khẩu phải có ít nhất 6 ký tự.';
        }
        if ($password !== $confirm) {
            $this->errors[] = 'Mật khẩu xác nhận không khớp.';
        }
        if (!$this->errors && $this->modelUser->findByEmail($email)) {
            $this->errors[] = 'Email này đã được đăng ký.';
        }

        if ($this->errors) {
            $this->registerForm();
            return;
        }

        $id = $this->modelUser->create($name, $email, password_hash($password, PASSWORD_DEFAULT));

        $_SESSION['user'] = [
            'id'    => $id,
            'name'  => $name,
            'email' => $email,
            'role'  => 'user',
        ];

        setFlash('success', 'Đăng ký thành công. Chào mừng ' . $name . '!');
        redirect('?act=/');
    }

    public function loginForm()
    {
        if (isLoggedIn()) {
            redirect('?act=/');
        }
        $errors = $this->errors;
        $title = 'Đăng nhập';
        require_once './views/auth/login.php';
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=dang-nhap');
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

        if (!$this->errors && (int) $user['status'] !== 1) {
            $this->errors[] = 'Tài khoản của bạn đã bị khóa.';
        }

        if ($this->errors) {
            $this->loginForm();
            return;
        }

        $_SESSION['user'] = [
            'id'    => (int) $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ];

        setFlash('success', 'Đăng nhập thành công. Xin chào ' . $user['name'] . '!');
        redirect('?act=/');
    }

    public function logout()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=/');
        }
        verifyCsrf();

        unset($_SESSION['user']);
        setFlash('success', 'Đã đăng xuất.');
        redirect('?act=/');
    }
}
