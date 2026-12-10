<?php
// Quản trị đơn hàng: danh sách, lọc trạng thái, chi tiết, cập nhật trạng thái
class AdminOrderController
{
    public $modelOrder;

    public function __construct()
    {
        $this->modelOrder = new OrderModel();
    }

    // Danh sách đơn hàng
    public function index()
    {
        requireAdmin();

        $title   = 'Đơn hàng';
        $perPage = 10;
        $keyword = getString('keyword');
        $status  = getString('status');

        if (!array_key_exists($status, $this->modelOrder->statusLabels())) {
            $status = '';
        }

        $total      = $this->modelOrder->countAdmin($keyword, $status);
        $pagination = paginate($total, $perPage, getInt('page', 1));
        $orders     = $this->modelOrder->getAdminPaginated(
            $pagination['per_page'],
            $pagination['offset'],
            $keyword,
            $status
        );

        $statusLabels = $this->modelOrder->statusLabels();
        $statusCounts = $this->modelOrder->countByStatus();
        $filters      = ['keyword' => $keyword, 'status' => $status];

        require_once './views/admin/orders/index.php';
    }

    // Chi tiết đơn
    public function show()
    {
        requireAdmin();

        $id    = getInt('id', 0);
        $order = $this->modelOrder->findForAdmin($id);

        if (!$order) {
            setFlash('danger', 'Đơn hàng không tồn tại.');
            redirect('?act=admin-don-hang');
        }

        $title        = 'Đơn hàng #' . (int) $order['id'];
        $statusLabels = $this->modelOrder->statusLabels();

        require_once './views/admin/orders/show.php';
    }
}
