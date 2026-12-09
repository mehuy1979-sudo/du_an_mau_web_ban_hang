<?php
// Đặt hàng (COD): form thông tin nhận hàng -> xác nhận -> tạo đơn
class OrderController
{
    public $modelCart;
    public $modelUser;
    public $modelProduct;
    public $errors = [];

    public function __construct()
    {
        $this->modelCart    = new CartModel();
        $this->modelUser    = new UserModel();
        $this->modelProduct = new ProductModel();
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
}
