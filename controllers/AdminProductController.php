<?php
// Quản trị sản phẩm: danh sách, thêm, sửa, ẩn/hiện, xóa
class AdminProductController
{
    public $modelProduct;
    public $modelCategory;
    public $errors = [];

    public function __construct()
    {
        $this->modelProduct  = new ProductModel();
        $this->modelCategory = new CategoryModel();
    }

    // Danh sách sản phẩm (gồm cả sản phẩm ẩn)
    public function index()
    {
        requireAdmin();

        $title      = 'Sản phẩm';
        $perPage    = 10;
        $categoryId = getInt('category', 0);
        $keyword    = getString('keyword');
        $status     = getString('status');
        if ($status !== '0' && $status !== '1') {
            $status = '';
        }

        $total = $this->modelProduct->countAdmin($categoryId, $keyword, $status);
        $pagination = paginate($total, $perPage, getInt('page', 1));
        $products = $this->modelProduct->getAdminPaginated(
            $pagination['per_page'],
            $pagination['offset'],
            $categoryId,
            $keyword,
            $status
        );

        $categories = $this->modelCategory->getAll();
        $filters = ['category' => $categoryId, 'keyword' => $keyword, 'status' => $status];

        require_once './views/admin/products/index.php';
    }

    // Form thêm mới
    public function create()
    {
        requireAdmin();

        $title = 'Thêm sản phẩm';
        $product = [
            'id' => 0, 'category_id' => 0, 'name' => '', 'brand' => '', 'price' => '',
            'volume_ml' => 50, 'stock' => 0, 'image' => null, 'description' => '', 'status' => 1,
        ];
        $categories = $this->modelCategory->getAll();
        $errors = $this->errors;
        $action = '?act=admin-san-pham-luu';

        require_once './views/admin/products/form.php';
    }

    // Lưu sản phẩm mới
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=admin-san-pham');
        }
        requireAdmin();
        verifyCsrf();

        $data = $this->collectInput();
        $this->validate($data, 0);

        // Xử lý ảnh: ưu tiên file tải lên, sau đó tới URL dán vào
        $image = $this->resolveImage(null);

        if ($this->errors) {
            $title = 'Thêm sản phẩm';
            $product = array_merge($data, ['id' => 0, 'image' => $image]);
            $categories = $this->modelCategory->getAll();
            $errors = $this->errors;
            $action = '?act=admin-san-pham-luu';
            require_once './views/admin/products/form.php';
            return;
        }

        $data['image'] = $image;
        $id = $this->modelProduct->create($data);
        setFlash('success', 'Đã thêm sản phẩm "' . $data['name'] . '".');
        redirect('?act=admin-san-pham-sua&id=' . $id);
    }

    // Form sửa
    public function edit()
    {
        requireAdmin();

        $id = getInt('id', 0);
        $product = $this->modelProduct->findForAdmin($id);

        if (!$product) {
            setFlash('danger', 'Sản phẩm không tồn tại.');
            redirect('?act=admin-san-pham');
        }

        $title = 'Sửa sản phẩm';
        $categories = $this->modelCategory->getAll();
        $errors = $this->errors;
        $action = '?act=admin-san-pham-cap-nhat&id=' . $id;

        require_once './views/admin/products/form.php';
    }

    // Cập nhật sản phẩm
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=admin-san-pham');
        }
        requireAdmin();
        verifyCsrf();

        $id = getInt('id', 0);
        $product = $this->modelProduct->findForAdmin($id);

        if (!$product) {
            setFlash('danger', 'Sản phẩm không tồn tại.');
            redirect('?act=admin-san-pham');
        }

        $data = $this->collectInput();
        $this->validate($data, $id);

        $image = $this->resolveImage($product['image'] ?? null);

        if ($this->errors) {
            $title = 'Sửa sản phẩm';
            $product = array_merge($data, ['id' => $id, 'image' => $image]);
            $categories = $this->modelCategory->getAll();
            $errors = $this->errors;
            $action = '?act=admin-san-pham-cap-nhat&id=' . $id;
            require_once './views/admin/products/form.php';
            return;
        }

        // Đổi ảnh mới thì xóa file cũ (chỉ khi là file trong uploads/)
        if ($image !== ($product['image'] ?? null)) {
            $this->removeUploadedImage($product['image'] ?? null);
        }

        $data['image'] = $image;
        $this->modelProduct->update($id, $data);
        setFlash('success', 'Đã cập nhật sản phẩm "' . $data['name'] . '".');
        redirect('?act=admin-san-pham-sua&id=' . $id);
    }

    // Ẩn / hiện sản phẩm
    public function toggleStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=admin-san-pham');
        }
        requireAdmin();
        verifyCsrf();

        $id = getInt('id', 0);
        $product = $this->modelProduct->findForAdmin($id);

        if (!$product) {
            setFlash('danger', 'Sản phẩm không tồn tại.');
            redirect('?act=admin-san-pham');
        }

        $newStatus = (int) $product['status'] === 1 ? 0 : 1;
        $this->modelProduct->setStatus($id, $newStatus);
        setFlash('success', $newStatus === 1 ? 'Đã hiện sản phẩm trên cửa hàng.' : 'Đã ẩn sản phẩm khỏi cửa hàng.');
        redirect($this->backUrl());
    }

    // Xóa sản phẩm
    public function destroy()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=admin-san-pham');
        }
        requireAdmin();
        verifyCsrf();

        $id = getInt('id', 0);
        $product = $this->modelProduct->findForAdmin($id);

        if (!$product) {
            setFlash('danger', 'Sản phẩm không tồn tại.');
            redirect('?act=admin-san-pham');
        }

        // Đã phát sinh đơn hàng thì không xóa cứng để giữ lịch sử; gợi ý ẩn thay thế
        if ($this->modelProduct->hasOrderHistory($id)) {
            setFlash('warning', 'Sản phẩm đã có trong đơn hàng nên không thể xóa. Hãy ẩn sản phẩm thay vì xóa.');
            redirect('?act=admin-san-pham');
        }

        $this->removeUploadedImage($product['image'] ?? null);
        $this->modelProduct->delete($id);
        setFlash('success', 'Đã xóa sản phẩm "' . $product['name'] . '".');
        redirect('?act=admin-san-pham');
    }

    // ===================== helpers =====================

    // Đọc + ép kiểu dữ liệu từ form
    private function collectInput(): array
    {
        return [
            'category_id' => (int) postString('category_id', '0'),
            'name'        => postString('name'),
            'brand'       => postString('brand'),
            'price'       => (float) str_replace(['.', ','], '', postString('price', '0')),
            'volume_ml'   => (int) postString('volume_ml', '50'),
            'stock'       => (int) postString('stock', '0'),
            'description' => postString('description'),
            'status'      => postString('status', '1') === '0' ? 0 : 1,
        ];
    }

    private function validate(array $data, int $exceptId): void
    {
        if ($data['name'] === '') {
            $this->errors[] = 'Vui lòng nhập tên sản phẩm.';
        } elseif (mb_strlen($data['name']) > 150) {
            $this->errors[] = 'Tên sản phẩm tối đa 150 ký tự.';
        }

        if ($data['brand'] === '') {
            $this->errors[] = 'Vui lòng nhập thương hiệu.';
        } elseif (mb_strlen($data['brand']) > 100) {
            $this->errors[] = 'Thương hiệu tối đa 100 ký tự.';
        }

        if (!$this->modelCategory->find((int) $data['category_id'])) {
            $this->errors[] = 'Vui lòng chọn danh mục hợp lệ.';
        }

        if ($data['price'] <= 0) {
            $this->errors[] = 'Giá bán phải lớn hơn 0.';
        }

        if ($data['volume_ml'] <= 0) {
            $this->errors[] = 'Dung tích phải lớn hơn 0.';
        }

        if ($data['stock'] < 0) {
            $this->errors[] = 'Số lượng tồn không được âm.';
        }
    }

    /**
     * Chọn ảnh sản phẩm: file tải lên > URL dán vào > giữ ảnh cũ.
     * Trả về đường dẫn tương đối (hoặc URL) để lưu DB.
     */
    private function resolveImage(?string $current): ?string
    {
        // 1) File tải lên
        if (!empty($_FILES['image']['name'])) {
            if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                $this->errors[] = 'Tải ảnh thất bại, vui lòng thử lại.';
                return $current;
            }

            $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allow = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array($extension, $allow, true)) {
                $this->errors[] = 'Ảnh chỉ chấp nhận định dạng JPG, PNG, GIF hoặc WEBP.';
                return $current;
            }

            if ((int) $_FILES['image']['size'] > 4 * 1024 * 1024) {
                $this->errors[] = 'Ảnh tối đa 4MB.';
                return $current;
            }

            $path = uploadFile($_FILES['image'], 'uploads/');
            if ($path === null) {
                $this->errors[] = 'Không lưu được ảnh tải lên.';
                return $current;
            }
            return $path;
        }

        // 2) URL ảnh
        $imageUrl = postString('image_url');
        if ($imageUrl !== '') {
            if (!filter_var($imageUrl, FILTER_VALIDATE_URL)) {
                $this->errors[] = 'Đường dẫn ảnh không hợp lệ.';
                return $current;
            }
            return $imageUrl;
        }

        // 3) Yêu cầu xóa ảnh hiện tại
        if (postString('remove_image') === '1') {
            $this->removeUploadedImage($current);
            return null;
        }

        // 4) Giữ ảnh cũ
        return $current;
    }

    // Chỉ xóa file nằm trong uploads/ (không đụng ảnh ngoài)
    private function removeUploadedImage(?string $image): void
    {
        if (!$image) {
            return;
        }
        if (str_starts_with($image, 'uploads/')) {
            deleteFile($image);
        }
    }

    private function backUrl(): string
    {
        $query = array_filter([
            'act'      => 'admin-san-pham',
            'category' => getInt('category', 0) ?: null,
            'keyword'  => getString('keyword') ?: null,
            'status'   => getString('status') !== '' ? getString('status') : null,
            'page'     => getInt('page', 1) > 1 ? getInt('page', 1) : null,
        ], fn($v) => $v !== null);

        return '?' . http_build_query($query);
    }
}
