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
require_once './controllers/ArticleController.php';
require_once './controllers/AdminAuthController.php';
require_once './controllers/AdminController.php';
require_once './controllers/AdminCategoryController.php';
require_once './controllers/AdminProductController.php';
require_once './controllers/AdminUserController.php';
require_once './controllers/AdminOrderController.php';
require_once './controllers/AdminReviewController.php';
require_once './controllers/AdminArticleController.php';
require_once './controllers/AdminCouponController.php';

// Require toàn bộ file Models
require_once './models/ProductModel.php';
require_once './models/UserModel.php';
require_once './models/CategoryModel.php';
require_once './models/ReviewModel.php';
require_once './models/CartModel.php';
require_once './models/OrderModel.php';
require_once './models/ArticleModel.php';
require_once './models/CouponModel.php';

// Route
$act = $_GET['act'] ?? '/';

// Lưới an toàn: nếu có exception/error không lường trước (lỗi CSDL, route lạ,
// dữ liệu bất thường...) thì hiện thông báo cho người dùng thay vì trang trắng.
set_exception_handler(function (Throwable $e) use ($act): void {
    error_log('[perfume-shop] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());

    // Route admin quay về dashboard, route client quay về trang chủ để tránh lặp lỗi.
    $fallback = str_starts_with((string) $act, 'admin') ? '?act=admin' : '?act=/';
    $message  = 'Có lỗi xảy ra khi xử lý yêu cầu. Vui lòng thử lại.';

    if (!headers_sent()) {
        setFlash('danger', $message);
        redirect($fallback);
    }

    // Trường hợp đã in ra một phần trang: vẫn cố gắng hiện thông báo.
    echo '<div class="form-errors m-3" role="alert">'
        . '<i class="bi bi-exclamation-triangle-fill"></i>'
        . '<div>' . e($message) . '</div></div>';
});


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

    // Bài viết (public)
    'bai-viet'              => (new ArticleController())->index(),
    'bai-viet-chi-tiet'     => (new ArticleController())->detail(),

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
    'ap-dung-ma-giam-gia'   => (new OrderController())->applyCoupon(),
    'xoa-ma-giam-gia'       => (new OrderController())->removeCoupon(),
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

    // Quản trị bài viết
    'admin-bai-viet'            => (new AdminArticleController())->index(),
    'admin-bai-viet-them'       => (new AdminArticleController())->create(),
    'admin-bai-viet-luu'        => (new AdminArticleController())->store(),
    'admin-bai-viet-sua'        => (new AdminArticleController())->edit(),
    'admin-bai-viet-cap-nhat'   => (new AdminArticleController())->update(),
    'admin-bai-viet-an-hien'    => (new AdminArticleController())->toggleStatus(),
    'admin-bai-viet-xoa'        => (new AdminArticleController())->destroy(),

    // Quản trị mã giảm giá
    'admin-ma-giam-gia'         => (new AdminCouponController())->index(),
    'admin-ma-giam-gia-them'    => (new AdminCouponController())->create(),
    'admin-ma-giam-gia-luu'     => (new AdminCouponController())->store(),
    'admin-ma-giam-gia-sua'     => (new AdminCouponController())->edit(),
    'admin-ma-giam-gia-cap-nhat' => (new AdminCouponController())->update(),
    'admin-ma-giam-gia-an-hien' => (new AdminCouponController())->toggleStatus(),
    'admin-ma-giam-gia-xoa'     => (new AdminCouponController())->destroy(),

    // Route không tồn tại: báo cho người dùng thay vì trang lỗi/trắng
    default => (function () use ($act) {
        setFlash('warning', 'Trang bạn tìm không tồn tại hoặc đã bị xóa.');
        redirect(str_starts_with((string) $act, 'admin') ? '?act=admin' : '?act=/');
    })(),
};
