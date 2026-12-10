<?php 
// Require toàn bộ các file khai báo môi trường, thực thi,...(không require view)

// Require file Common
require_once './commons/env.php'; // Khai báo biến môi trường
require_once './commons/function.php'; // Hàm hỗ trợ

startSession();

// Require toàn bộ file Controllers
require_once './controllers/ProductController.php';
require_once './controllers/AuthController.php';
require_once './controllers/ProfileController.php';
require_once './controllers/CartController.php';
require_once './controllers/OrderController.php';
require_once './controllers/ReviewController.php';
require_once './controllers/AdminAuthController.php';
require_once './controllers/AdminController.php';
require_once './controllers/AdminCategoryController.php';
require_once './controllers/AdminProductController.php';
require_once './controllers/AdminUserController.php';
require_once './controllers/AdminOrderController.php';
require_once './controllers/AdminReviewController.php';

// Require toàn bộ file Models
require_once './models/ProductModel.php';
require_once './models/UserModel.php';
require_once './models/CategoryModel.php';
require_once './models/ReviewModel.php';
require_once './models/CartModel.php';
require_once './models/OrderModel.php';

// Route
$act = $_GET['act'] ?? '/';


// Để bảo bảo tính chất chỉ gọi 1 hàm Controller để xử lý request thì mình sử dụng match

match ($act) {
    // Trang chủ
    '/'=>(new ProductController())->Home(),

    // Auth
    'dang-ky'      => (new AuthController())->registerForm(),
    'dang-ky-post' => (new AuthController())->register(),
    'dang-nhap'    => (new AuthController())->loginForm(),
    'dang-nhap-post' => (new AuthController())->login(),
    'dang-xuat'    => (new AuthController())->logout(),

    // Sản phẩm (public)
    'san-pham'              => (new ProductController())->Products(),
    'san-pham-chi-tiet'     => (new ProductController())->Detail(),

    // Đánh giá sản phẩm (yêu cầu đăng nhập)
    'danh-gia'              => (new ReviewController())->store(),

    // Hồ sơ cá nhân (yêu cầu đăng nhập)
    'thong-tin'                 => (new ProfileController())->index(),
    'thong-tin-cap-nhat'        => (new ProfileController())->update(),
    'thong-tin-doi-mat-khau'    => (new ProfileController())->changePassword(),

    // Giỏ hàng (yêu cầu đăng nhập)
    'gio-hang'              => (new CartController())->index(),
    'gio-hang-them'         => (new CartController())->add(),
    'gio-hang-cap-nhat'     => (new CartController())->update(),
    'gio-hang-xoa'          => (new CartController())->remove(),

    // Đặt hàng (yêu cầu đăng nhập)
    'thanh-toan'            => (new OrderController())->checkout(),
    'dang-dat-hang'         => (new OrderController())->place(),
    'don-hang'              => (new OrderController())->history(),
    'don-hang-chi-tiet'     => (new OrderController())->detail(),
    'huy-don'               => (new OrderController())->cancel(),

    // Quản trị
    'admin-login'           => (new AdminAuthController())->loginForm(),
    'admin-login-post'      => (new AdminAuthController())->login(),
    'admin-logout'          => (new AdminAuthController())->logout(),
    'admin'                 => (new AdminController())->dashboard(),
    'admin-thong-ke'        => (new AdminController())->statistics(),

    // Quản trị danh mục
    'admin-danh-muc'           => (new AdminCategoryController())->index(),
    'admin-danh-muc-them'      => (new AdminCategoryController())->create(),
    'admin-danh-muc-luu'       => (new AdminCategoryController())->store(),
    'admin-danh-muc-sua'       => (new AdminCategoryController())->edit(),
    'admin-danh-muc-cap-nhat'  => (new AdminCategoryController())->update(),
    'admin-danh-muc-xoa'       => (new AdminCategoryController())->destroy(),

    // Quản trị sản phẩm
    'admin-san-pham'            => (new AdminProductController())->index(),
    'admin-san-pham-them'       => (new AdminProductController())->create(),
    'admin-san-pham-luu'        => (new AdminProductController())->store(),
    'admin-san-pham-sua'        => (new AdminProductController())->edit(),
    'admin-san-pham-cap-nhat'   => (new AdminProductController())->update(),
    'admin-san-pham-an-hien'    => (new AdminProductController())->toggleStatus(),
    'admin-san-pham-xoa'        => (new AdminProductController())->destroy(),

    // Quản trị người dùng
    'admin-nguoi-dung'          => (new AdminUserController())->index(),
    'admin-nguoi-dung-khoa'     => (new AdminUserController())->toggleStatus(),
    'admin-nguoi-dung-vai-tro'  => (new AdminUserController())->toggleRole(),

    // Quản trị đơn hàng
    'admin-don-hang'            => (new AdminOrderController())->index(),
    'admin-don-hang-chi-tiet'   => (new AdminOrderController())->show(),
    'admin-don-hang-cap-nhat'   => (new AdminOrderController())->updateStatus(),

    // Quản trị đánh giá
    'admin-danh-gia'            => (new AdminReviewController())->index(),
    'admin-danh-gia-an-hien'    => (new AdminReviewController())->toggleStatus(),
    'admin-danh-gia-xoa'        => (new AdminReviewController())->destroy(),
};
