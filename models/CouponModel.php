<?php
// Mã giảm giá dùng ở bước thanh toán
class CouponModel
{
    public $conn;

    public function __construct()
    {
        $this->conn = connectDB();
    }

    // ===================== ADMIN =====================

    public function getAll(): array
    {
        return $this->conn->query("SELECT * FROM coupons ORDER BY created_at DESC, id DESC")->fetchAll();
    }

    public function find(int $id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM coupons WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function findById(int $id)
    {
        return $this->find($id);
    }

    public function findByCode(string $code)
    {
        $stmt = $this->conn->prepare("SELECT * FROM coupons WHERE code = :code LIMIT 1");
        $stmt->execute([':code' => strtoupper(trim($code))]);
        return $stmt->fetch();
    }

    public function codeExists(string $code, int $exceptId = 0): bool
    {
        $sql = "SELECT COUNT(*) FROM coupons WHERE code = :code AND id <> :except_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':code' => strtoupper(trim($code)), ':except_id' => $exceptId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO coupons
                    (code, type, value, min_order, max_discount, usage_limit, used_count, starts_at, ends_at, status)
                VALUES
                    (:code, :type, :value, :min_order, :max_discount, :usage_limit, 0, :starts_at, :ends_at, :status)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':code'         => $data['code'],
            ':type'         => $data['type'],
            ':value'        => $data['value'],
            ':min_order'    => $data['min_order'],
            ':max_discount' => $data['max_discount'],
            ':usage_limit'  => $data['usage_limit'],
            ':starts_at'    => $data['starts_at'],
            ':ends_at'      => $data['ends_at'],
            ':status'       => $data['status'],
        ]);
        return (int) $this->conn->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE coupons SET
                    code = :code,
                    type = :type,
                    value = :value,
                    min_order = :min_order,
                    max_discount = :max_discount,
                    usage_limit = :usage_limit,
                    starts_at = :starts_at,
                    ends_at = :ends_at,
                    status = :status
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':code'         => $data['code'],
            ':type'         => $data['type'],
            ':value'        => $data['value'],
            ':min_order'    => $data['min_order'],
            ':max_discount' => $data['max_discount'],
            ':usage_limit'  => $data['usage_limit'],
            ':starts_at'    => $data['starts_at'],
            ':ends_at'      => $data['ends_at'],
            ':status'       => $data['status'],
            ':id'           => $id,
        ]);
    }

    public function setStatus(int $id, int $status): bool
    {
        $stmt = $this->conn->prepare("UPDATE coupons SET status = :status WHERE id = :id");
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM coupons WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // ===================== THANH TOÁN =====================

    /**
     * Kiểm tra mã theo đơn hiện tại.
     * Trả về ['coupon' => ?array, 'discount' => float, 'error' => string].
     */
    public function validateForOrder(string $code, float $subtotal): array
    {
        $code = strtoupper(trim($code));
        $empty = ['coupon' => null, 'discount' => 0.0, 'error' => ''];

        if ($code === '') {
            return array_merge($empty, ['error' => 'Vui lòng nhập mã giảm giá.']);
        }

        $sql = "SELECT *,
                       (starts_at IS NULL OR starts_at <= NOW()) AS is_started,
                       (ends_at IS NULL OR ends_at >= NOW()) AS is_time_valid
                FROM coupons
                WHERE code = :code
                LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':code' => $code]);
        $coupon = $stmt->fetch();

        if (!$coupon) {
            return array_merge($empty, ['error' => 'Mã giảm giá không tồn tại.']);
        }
        if ((int) $coupon['status'] !== 1) {
            return array_merge($empty, ['error' => 'Mã giảm giá đang tạm dừng.']);
        }
        if (!(int) $coupon['is_started']) {
            return array_merge($empty, ['error' => 'Mã giảm giá chưa đến thời gian sử dụng.']);
        }
        if (!(int) $coupon['is_time_valid']) {
            return array_merge($empty, ['error' => 'Mã giảm giá đã hết hạn.']);
        }
        if ($coupon['usage_limit'] !== null && (int) $coupon['used_count'] >= (int) $coupon['usage_limit']) {
            return array_merge($empty, ['error' => 'Mã giảm giá đã hết lượt sử dụng.']);
        }
        if ($subtotal < (float) $coupon['min_order']) {
            return array_merge($empty, [
                'error' => 'Mã chỉ áp dụng cho đơn từ ' . formatPrice($coupon['min_order']) . '.',
            ]);
        }

        return ['coupon' => $coupon, 'discount' => $this->calculateDiscount($coupon, $subtotal), 'error' => ''];
    }

    // Tính số tiền giảm (làm tròn xuống, không vượt quá giá trị đơn)
    public function calculateDiscount(array $coupon, float $subtotal): float
    {
        $subtotal = max(0, $subtotal);

        if (($coupon['type'] ?? '') === 'fixed') {
            $discount = (float) $coupon['value'];
        } else {
            $discount = $subtotal * (float) $coupon['value'] / 100;
            if (!empty($coupon['max_discount'])) {
                $discount = min($discount, (float) $coupon['max_discount']);
            }
        }

        return (float) max(0, floor(min($discount, $subtotal)));
    }

    /**
     * Tăng lượt dùng nguyên tử: chỉ thành công khi mã còn lượt.
     * Gọi bên trong transaction tạo đơn.
     */
    public function incrementUsage(int $couponId): bool
    {
        $sql = "UPDATE coupons
                SET used_count = used_count + 1
                WHERE id = :id AND (usage_limit IS NULL OR used_count < usage_limit)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $couponId]);
        return $stmt->rowCount() > 0;
    }

    // Hoàn lại lượt dùng khi đơn bị hủy
    public function decrementUsage(?string $code): void
    {
        if ($code === null || trim($code) === '') {
            return;
        }
        $stmt = $this->conn->prepare(
            "UPDATE coupons SET used_count = GREATEST(used_count - 1, 0) WHERE code = :code"
        );
        $stmt->execute([':code' => strtoupper(trim($code))]);
    }
}
