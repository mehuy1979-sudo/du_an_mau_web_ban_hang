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
        $nextStatuses = $this->modelOrder->nextStatuses($order['status']);

        require_once './views/admin/orders/show.php';
    }

    // Cập nhật trạng thái đơn
    public function updateStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=admin-don-hang');
        }
        requireAdmin();
        verifyCsrf();

        $id     = getInt('id', 0);
        $status = postString('status');

        $order = $this->modelOrder->findForAdmin($id);
        if (!$order) {
            setFlash('danger', 'Đơn hàng không tồn tại.');
            redirect('?act=admin-don-hang');
        }

        [$ok, $error] = $this->modelOrder->updateStatus($id, $status);

        if (!$ok) {
            setFlash('danger', $error);
        } else {
            $labels = $this->modelOrder->statusLabels();
            setFlash('success', 'Đã chuyển đơn sang "' . ($labels[$status] ?? $status) . '".');
        }

        redirect($this->backUrl($id));
    }

    // Giữ lại bộ lọc khi quay về danh sách
    private function backUrl(int $id): string
    {
        $query = array_filter([
            'act'     => 'admin-don-hang',
            'keyword' => getString('keyword') ?: null,
            'status'  => array_key_exists(getString('status'), $this->modelOrder->statusLabels())
                ? getString('status') : null,
            'page'    => getInt('page', 1) > 1 ? getInt('page', 1) : null,
        ], fn($v) => $v !== null);

        return '?' . http_build_query($query);
    }
}
