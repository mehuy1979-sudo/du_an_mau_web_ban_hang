<?php
// Đặt hàng (COD): form thông tin nhận hàng -> xác nhận -> tạo đơn
class OrderController
{
    public $modelCart;
    public $modelUser;
    public $modelProduct;
    public $modelOrder;
    public $errors = [];

    public function __construct()
    {
        $this->modelCart    = new CartModel();
        $this->modelUser    = new UserModel();
        $this->modelProduct = new ProductModel();
        $this->modelOrder   = new OrderModel();
    }

    // Bước 1: hiển thị form, điền sẵn từ hồ sơ
    public function checkout()
    {
        requireLogin();

        $userId = (int) currentUser()['id'];
        $items  = $this->modelCart->getItems($userId);

        if (!$items) {
            setFlash('warning', 'Giỏ hàng đang trống. Hãy chọn vài chai nước hoa trước.');
            redirect('?act=gio-hang');
        }

        $total = 0;
        $hasInvalid = false;
        foreach ($items as $item) {
            if ((int) $item['status'] !== 1 || (int) $item['stock'] < (int) $item['quantity']) {
                $hasInvalid = true;
            }
            $total += (int) $item['price'] * (int) $item['quantity'];
        }

        $user = $this->modelUser->findById($userId);

        $receiverName    = postString('receiver_name', $user['name'] ?? '');
        $receiverPhone   = postString('receiver_phone', $user['phone'] ?? '');
        $receiverAddress = postString('receiver_address', $user['address'] ?? '');
        $note            = postString('note');

        $validItems = [];
        foreach ($items as $item) {
            if ((int) $item['status'] === 1 && (int) $item['stock'] >= (int) $item['quantity']) {
                $validItems[] = $item;
            }
        }

        $title = 'Đặt hàng';
        require_once './views/order/checkout.php';
    }

    // Bước 2: tạo đơn
    public function place()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=thanh-toan');
        }
        verifyCsrf();
        requireLogin();

        $userId = (int) currentUser()['id'];
        $items  = $this->modelCart->getItems($userId);

        if (!$items) {
            setFlash('warning', 'Giỏ hàng đang trống.');
            redirect('?act=gio-hang');
        }

        $receiverName    = postString('receiver_name');
        $receiverPhone   = postString('receiver_phone');
        $receiverAddress = postString('receiver_address');
        $note            = postString('note');

        if ($receiverName === '') {
            $this->errors[] = 'Vui lòng nhập tên người nhận.';
        }
        if (!preg_match('/^0\d{8,10}$/', $receiverPhone)) {
            $this->errors[] = 'Số điện thoại không hợp lệ.';
        }
        if (mb_strlen($receiverAddress) < 8) {
            $this->errors[] = 'Vui lòng nhập địa chỉ giao hàng rõ ràng hơn.';
        }

        // Kiểm tra lại tồn kho theo dữ liệu mới nhất
        $validItems = [];
        foreach ($items as $item) {
            $product = $this->modelProduct->find((int) $item['product_id']);
            if (!$product || (int) $product['stock'] < (int) $item['quantity']) {
                $this->errors[] = 'Sản phẩm "' . $item['name'] . '" không còn đủ số lượng.';
                continue;
            }
            $validItems[] = $item;
        }

        if ($this->errors) {
            $total = 0;
            foreach ($items as $item) {
                $total += (int) $item['price'] * (int) $item['quantity'];
            }
            $user = $this->modelUser->findById($userId);
            $hasInvalid = true;
            $title = 'Đặt hàng';
            require_once './views/order/checkout.php';
            return;
        }

        try {
            $orderId = $this->modelOrder->createFromCart(
                $userId,
                $receiverName,
                $receiverPhone,
                $receiverAddress,
                $note !== '' ? $note : null,
                $validItems
            );
        } catch (Throwable $e) {
            setFlash('danger', $e->getMessage());
            redirect('?act=thanh-toan');
        }

        setFlash('success', 'Đặt hàng thành công. Chúng tôi sẽ liên hệ xác nhận đơn #' . $orderId . '.');
        redirect('?act=don-hang-chi-tiet&id=' . $orderId);
    }

    // Lịch sử đơn hàng của khách
    public function history()
    {
        requireLogin();

        $userId = (int) currentUser()['id'];
        $orders = $this->modelOrder->getByUser($userId);

        $title = 'Đơn hàng của tôi';
        require_once './views/order/history.php';
    }

    // Chi tiết 1 đơn của chính khách
    public function detail()
    {
        requireLogin();

        $userId  = (int) currentUser()['id'];
        $orderId = getInt('id', 0);
        $order   = $this->modelOrder->findForUser($orderId, $userId);

        if (!$order) {
            setFlash('danger', 'Đơn hàng không tồn tại.');
            redirect('?act=don-hang');
        }

        $title = 'Đơn hàng #' . (int) $order['id'];
        require_once './views/order/detail.php';
    }

    // Hủy đơn đang chờ xử lý
    public function cancel()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=don-hang');
        }
        verifyCsrf();
        requireLogin();

        $userId  = (int) currentUser()['id'];
        $orderId = getInt('id', (int) postString('order_id'));

        if ($this->modelOrder->cancel($orderId, $userId)) {
            setFlash('success', 'Đã hủy đơn hàng #' . $orderId . '.');
        } else {
            setFlash('warning', 'Đơn hàng này không thể hủy.');
        }

        redirect('?act=don-hang-chi-tiet&id=' . $orderId);
    }
}
