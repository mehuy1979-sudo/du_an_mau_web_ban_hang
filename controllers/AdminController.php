<?php
// Khu vực quản trị: dashboard (cửu vào sau đăng nhập admin)
class AdminController
{
    public $modelProduct;
    public $modelOrder;
    public $modelUser;
    public $modelReview;

    public function __construct()
    {
        $this->modelProduct = new ProductModel();
        $this->modelOrder   = new OrderModel();
        $this->modelUser    = new UserModel();
        $this->modelReview  = new ReviewModel();
    }

    // Tổng quan
    public function dashboard()
    {
        requireAdmin();

        $title = 'Bảng điều khiển';

        $statusCounts = $this->modelOrder->countByStatus();

        $stats = [
            'products' => $this->modelProduct->countAll(),
            'users'    => $this->modelUser->countAll(),
            'orders'   => $this->modelOrder->countAll(),
            'reviews'  => $this->modelReview->countAll(),
            'revenue'  => $this->modelOrder->revenue(),
            'pending'  => $statusCounts['pending'] ?? 0,
            'status_counts' => $statusCounts,
        ];

        require_once './views/admin/dashboard.php';
    }
}
