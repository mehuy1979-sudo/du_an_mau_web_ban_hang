<?php
// Giỏ hàng: xem, thêm, cập nhật số lượng, xóa (yêu cầu đăng nhập)
class CartController
{
    public $modelCart;
    public $modelProduct;

    public function __construct()
    {
        $this->modelCart = new CartModel();
        $this->modelProduct = new ProductModel();
    }

    // Trang giỏ hàng
    public function index()
    {
        requireLogin();

        $userId = (int) currentUser()['id'];
        $items = $this->modelCart->getItems($userId);

        $total = 0;
        $cartCount = 0;
        foreach ($items as $item) {
            if ((int) $item['status'] === 1) {
                $total += (int) $item['price'] * (int) $item['quantity'];
                $cartCount += (int) $item['quantity'];
            }
        }

        $title = 'Giỏ hàng';
        require_once './views/cart/index.php';
    }

    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=gio-hang');
        }
        verifyCsrf();
        requireLogin();

        $userId = (int) currentUser()['id'];
        $productId = (int) postString('product_id');
        $quantity = max(1, (int) postString('quantity', '1'));

        $product = $this->modelProduct->find($productId);
        if (!$product) {
            setFlash('danger', 'Sản phẩm không tồn tại hoặc đã ngừng bán.');
            redirect('?act=san-pham');
        }

        $existing = $this->modelCart->findItem($userId, $productId);
        $current = $existing ? (int) $existing['quantity'] : 0;
        $stock = (int) $product['stock'];

        if ($current + $quantity > $stock) {
            setFlash('warning', 'Chỉ còn ' . $stock . ' sản phẩm trong kho.');
            redirect('?act=san-pham-chi-tiet&id=' . $productId);
        }

        $this->modelCart->add($userId, $productId, $quantity);

        setFlash('success', 'Đã thêm "' . $product['name'] . '" vào giỏ hàng.');
        redirect('?act=gio-hang');
    }

    // Cập nhật số lượng 1 dòng trong giỏ
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=gio-hang');
        }
        verifyCsrf();
        requireLogin();

        $userId = (int) currentUser()['id'];
        $productId = (int) postString('product_id');
        $quantity = (int) postString('quantity', '1');

        $product = $this->modelProduct->find($productId);
        if (!$product || !$this->modelCart->findItem($userId, $productId)) {
            setFlash('danger', 'Sản phẩm không có trong giỏ hàng.');
            redirect('?act=gio-hang');
        }

        if ($quantity < 1) {
            $this->modelCart->remove($userId, $productId);
            setFlash('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
            redirect('?act=gio-hang');
        }

        $stock = (int) $product['stock'];
        if ($quantity > $stock) {
            setFlash('warning', 'Chỉ còn ' . $stock . ' sản phẩm trong kho.');
            redirect('?act=gio-hang');
        }

        $this->modelCart->updateQuantity($userId, $productId, $quantity);
        setFlash('success', 'Đã cập nhật số lượng.');
        redirect('?act=gio-hang');
    }

    public function remove()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=gio-hang');
        }
        verifyCsrf();
        requireLogin();

        $userId = (int) currentUser()['id'];
        $productId = (int) postString('product_id');

        if ($this->modelCart->findItem($userId, $productId)) {
            $this->modelCart->remove($userId, $productId);
            setFlash('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
        } else {
            setFlash('warning', 'Sản phẩm không có trong giỏ hàng.');
        }

        redirect('?act=gio-hang');
    }
}
