<?php
// Quản trị mã giảm giá: danh sách, thêm, sửa, bật/tắt, xóa
class AdminCouponController
{
    public $modelCoupon;
    public $errors = [];

    public function __construct()
    {
        $this->modelCoupon = new CouponModel();
    }

    public function index()
    {
        requireAdmin();

        $title   = 'Mã giảm giá';
        $coupons = $this->modelCoupon->getAll();

        require_once './views/admin/coupons/index.php';
    }

    public function create()
    {
        requireAdmin();

        $title  = 'Thêm mã giảm giá';
        $coupon = [
            'id' => 0, 'code' => '', 'type' => 'percent', 'value' => '',
            'min_order' => 0, 'max_discount' => '', 'usage_limit' => '',
            'used_count' => 0, 'starts_at' => null, 'ends_at' => null, 'status' => 1,
        ];
        $errors = $this->errors;
        $action = '?act=admin-ma-giam-gia-luu';

        require_once './views/admin/coupons/form.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=admin-ma-giam-gia');
        }
        requireAdmin();
        verifyCsrf();

        $data = $this->collectInput();
        $this->validate($data, 0);

        if ($this->errors) {
            $title = 'Thêm mã giảm giá';
            $coupon = array_merge($data, ['id' => 0, 'used_count' => 0]);
            $errors = $this->errors;
            $action = '?act=admin-ma-giam-gia-luu';
            require_once './views/admin/coupons/form.php';
            return;
        }

        $this->modelCoupon->create($data);
        setFlash('success', 'Đã thêm mã giảm giá "' . $data['code'] . '".');
        redirect('?act=admin-ma-giam-gia');
    }

    public function edit()
    {
        requireAdmin();

        $id = getInt('id', 0);
        $coupon = $this->modelCoupon->find($id);

        if (!$coupon) {
            setFlash('danger', 'Mã giảm giá không tồn tại.');
            redirect('?act=admin-ma-giam-gia');
        }

        $title = 'Sửa mã giảm giá';
        $errors = $this->errors;
        $action = '?act=admin-ma-giam-gia-cap-nhat&id=' . $id;

        require_once './views/admin/coupons/form.php';
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=admin-ma-giam-gia');
        }
        requireAdmin();
        verifyCsrf();

        $id = getInt('id', 0);
        $coupon = $this->modelCoupon->find($id);

        if (!$coupon) {
            setFlash('danger', 'Mã giảm giá không tồn tại.');
            redirect('?act=admin-ma-giam-gia');
        }

        $data = $this->collectInput();
        $this->validate($data, $id);

        if ($this->errors) {
            $title = 'Sửa mã giảm giá';
            $coupon = array_merge($data, ['id' => $id, 'used_count' => $coupon['used_count']]);
            $errors = $this->errors;
            $action = '?act=admin-ma-giam-gia-cap-nhat&id=' . $id;
            require_once './views/admin/coupons/form.php';
            return;
        }

        $this->modelCoupon->update($id, $data);
        setFlash('success', 'Đã cập nhật mã giảm giá "' . $data['code'] . '".');
        redirect('?act=admin-ma-giam-gia-sua&id=' . $id);
    }

    public function toggleStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=admin-ma-giam-gia');
        }
        requireAdmin();
        verifyCsrf();

        $id = getInt('id', 0);
        $coupon = $this->modelCoupon->find($id);

        if (!$coupon) {
            setFlash('danger', 'Mã giảm giá không tồn tại.');
            redirect('?act=admin-ma-giam-gia');
        }

        $newStatus = (int) $coupon['status'] === 1 ? 0 : 1;
        $this->modelCoupon->setStatus($id, $newStatus);
        setFlash('success', $newStatus === 1 ? 'Đã bật mã giảm giá.' : 'Đã tạm dừng mã giảm giá.');
        redirect('?act=admin-ma-giam-gia');
    }

    public function destroy()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?act=admin-ma-giam-gia');
        }
        requireAdmin();
        verifyCsrf();

        $id = getInt('id', 0);
        $coupon = $this->modelCoupon->find($id);

        if (!$coupon) {
            setFlash('danger', 'Mã giảm giá không tồn tại.');
            redirect('?act=admin-ma-giam-gia');
        }

        $this->modelCoupon->delete($id);
        setFlash('success', 'Đã xóa mã giảm giá "' . $coupon['code'] . '".');
        redirect('?act=admin-ma-giam-gia');
    }

    // ===================== helpers =====================

    private function collectInput(): array
    {
        $maxDiscount = postString('max_discount');
        $usageLimit  = postString('usage_limit');

        return [
            'code'         => strtoupper(postString('code')),
            'type'         => postString('type') === 'fixed' ? 'fixed' : 'percent',
            'value'        => (float) postString('value', '0'),
            'min_order'    => (float) postString('min_order', '0'),
            'max_discount' => $maxDiscount === '' ? null : (float) $maxDiscount,
            'usage_limit'  => $usageLimit === '' ? null : (int) $usageLimit,
            'starts_at'    => $this->parseDateTime(postString('starts_at')),
            'ends_at'      => $this->parseDateTime(postString('ends_at')),
            'status'       => postString('status', '1') === '0' ? 0 : 1,
        ];
    }

    private function validate(array $data, int $exceptId): void
    {
        if ($data['code'] === '') {
            $this->errors[] = 'Vui lòng nhập mã giảm giá.';
        } elseif (!preg_match('/^[A-Z0-9][A-Z0-9_-]{1,49}$/', $data['code'])) {
            $this->errors[] = 'Mã chỉ gồm chữ, số, gạch ngang hoặc gạch dưới (2-50 ký tự).';
        } elseif ($this->modelCoupon->codeExists($data['code'], $exceptId)) {
            $this->errors[] = 'Mã "' . $data['code'] . '" đã tồn tại.';
        }

        if ($data['value'] <= 0) {
            $this->errors[] = 'Giá trị giảm phải lớn hơn 0.';
        } elseif ($data['type'] === 'percent' && $data['value'] > 100) {
            $this->errors[] = 'Mức giảm theo % không được vượt quá 100.';
        }

        if ($data['min_order'] < 0) {
            $this->errors[] = 'Giá trị đơn tối thiểu không được âm.';
        }

        if ($data['max_discount'] !== null && $data['max_discount'] <= 0) {
            $this->errors[] = 'Mức giảm tối đa phải lớn hơn 0 (hoặc để trống).';
        }

        if ($data['usage_limit'] !== null && $data['usage_limit'] <= 0) {
            $this->errors[] = 'Số lượt sử dụng phải lớn hơn 0 (hoặc để trống).';
        }

        if ($data['starts_at'] !== null && $data['ends_at'] !== null
            && strtotime($data['ends_at']) <= strtotime($data['starts_at'])) {
            $this->errors[] = 'Thời gian kết thúc phải sau thời gian bắt đầu.';
        }
    }

    private function parseDateTime(string $value): ?string
    {
        $value = trim($value);
        if ($value === '') {
            return null;
        }
        $ts = strtotime(str_replace('T', ' ', $value));
        return $ts ? date('Y-m-d H:i:s', $ts) : null;
    }
}
