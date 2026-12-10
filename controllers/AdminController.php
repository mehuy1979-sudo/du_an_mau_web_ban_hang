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

    // Thống kê chi tiết: doanh thu theo ngày/tháng, top sản phẩm, theo danh mục
    public function statistics()
    {
        requireAdmin();

        $title = 'Thống kê';

        $range  = getString('range', 'day') === 'month' ? 'month' : 'day';
        $days   = max(7, min(90, getInt('days', 30)));
        $months = max(3, min(24, getInt('months', 12)));

        $summary = $this->modelOrder->revenueSummary();
        $daily   = $this->modelOrder->revenueByDay($days);
        $monthly = $this->modelOrder->revenueByMonth($months);
        $top     = $this->modelOrder->topProducts(8);
        $byCat   = $this->modelOrder->revenueByCategory();
        $statusCounts = $this->modelOrder->countByStatus();
        $statusLabels = $this->modelOrder->statusLabels();

        $chart = $range === 'month' ? $monthly : $daily;

        // Chuẩn bị dữ liệu cho chart (đơn vị triệu đồng cho dễ đọc)
        $chartLabels  = array_column($chart, 'label');
        $chartRevenue = array_map(fn($row) => round($row['revenue'] / 1000000, 2), $chart);
        $chartOrders  = array_column($chart, 'orders');

        require_once './views/admin/statistics.php';
    }
}
