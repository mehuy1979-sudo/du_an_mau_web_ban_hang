<?php
// Đơn hàng của khách
class OrderModel
{
    public $conn;

    public function __construct()
    {
        $this->conn = connectDB();
    }

    /**
     * Tạo đơn từ giỏ hàng trong 1 transaction: ghi orders + order_items,
     * trừ tồn kho và xóa giỏ.
     *
     * @throws RuntimeException khi 1 sản phẩm không đủ tồn kho.
     */
    public function createFromCart(
        int $userId,
        string $receiverName,
        string $phone,
        string $address,
        ?string $note,
        array $items,
        ?string $couponCode = null,
        float $discount = 0,
        ?int $couponId = null
    ): int {
        $this->conn->beginTransaction();

        try {
            $subtotal = 0;
            foreach ($items as $item) {
                $subtotal += (int) $item['price'] * (int) $item['quantity'];
            }

            $discount = (float) max(0, min($discount, $subtotal));
            $total    = (float) $subtotal - $discount;

            $sql = "INSERT INTO orders
                        (user_id, receiver_name, phone, address, note, payment_method,
                         total, coupon_code, discount, status)
                    VALUES
                        (:user_id, :receiver_name, :phone, :address, :note, 'COD',
                         :total, :coupon_code, :discount, 'pending')";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':user_id'       => $userId,
                ':receiver_name' => $receiverName,
                ':phone'         => $phone,
                ':address'       => $address,
                ':note'          => $note,
                ':total'         => $total,
                ':coupon_code'   => $couponCode,
                ':discount'      => $discount,
            ]);
            $orderId = (int) $this->conn->lastInsertId();

            // Tăng lượt dùng mã trong cùng transaction; nếu mã vừa hết lượt thì hủy cả đơn
            if ($couponId !== null) {
                $increment = $this->conn->prepare(
                    "UPDATE coupons SET used_count = used_count + 1
                     WHERE id = :id AND (usage_limit IS NULL OR used_count < usage_limit)"
                );
                $increment->execute([':id' => $couponId]);
                if ($increment->rowCount() === 0) {
                    throw new RuntimeException('Mã giảm giá đã hết lượt sử dụng. Vui lòng bỏ mã và đặt lại.');
                }
            }

            $insertItem = $this->conn->prepare(
                "INSERT INTO order_items (order_id, product_id, name, price, quantity)
                 VALUES (:order_id, :product_id, :name, :price, :quantity)"
            );

            // Trừ kho có điều kiện để tránh bán quá tồn kho khi có đơn đồng thời
            $decrement = $this->conn->prepare(
                "UPDATE products SET stock = stock - :quantity
                 WHERE id = :id AND stock >= :quantity"
            );

            foreach ($items as $item) {
                $decrement->execute([
                    ':quantity' => (int) $item['quantity'],
                    ':id'       => (int) $item['product_id'],
                ]);

                if ($decrement->rowCount() === 0) {
                    throw new RuntimeException(
                        'Sản phẩm "' . $item['name'] . '" không còn đủ số lượng trong kho.'
                    );
                }

                $insertItem->execute([
                    ':order_id'   => $orderId,
                    ':product_id' => (int) $item['product_id'],
                    ':name'       => $item['name'],
                    ':price'      => (int) $item['price'],
                    ':quantity'   => (int) $item['quantity'],
                ]);
            }

            $this->conn->prepare("DELETE FROM cart_items WHERE user_id = :user_id")
                ->execute([':user_id' => $userId]);

            $this->conn->commit();
            return $orderId;
        } catch (Throwable $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    // Đếm toàn bộ đơn - dùng cho admin
    public function countAll(): int
    {
        return (int) $this->conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    }

    // Danh sách trạng thái hợp lệ của đơn hàng
    public function statusLabels(): array
    {
        return [
            'pending'   => 'Chờ xử lý',
            'confirmed' => 'Đã xác nhận',
            'shipping'  => 'Đang giao',
            'completed' => 'Hoàn tất',
            'cancelled' => 'Đã hủy',
        ];
    }

    // Điều kiện WHERE dùng chung cho danh sách đơn của admin
    private function buildAdminFilter(string $keyword = '', string $status = ''): array
    {
        $where  = "1 = 1";
        $params = [];

        if ($keyword !== '') {
            $where .= " AND (o.id = :keyword_id OR o.receiver_name LIKE :keyword OR o.phone LIKE :keyword)";
            $params[':keyword']    = '%' . $keyword . '%';
            $params[':keyword_id'] = ctype_digit($keyword) ? (int) $keyword : 0;
        }
        if ($status !== '' && array_key_exists($status, $this->statusLabels())) {
            $where .= " AND o.status = :status";
            $params[':status'] = $status;
        }

        return [$where, $params];
    }

    // Danh sách đơn cho admin, kèm số sản phẩm và tên khách
    public function getAdminPaginated(int $limit, int $offset, string $keyword = '', string $status = ''): array
    {
        [$where, $params] = $this->buildAdminFilter($keyword, $status);

        $sql = "SELECT o.*, u.name AS user_name,
                       (SELECT COALESCE(SUM(oi.quantity), 0)
                          FROM order_items oi WHERE oi.order_id = o.id) AS item_count
                FROM orders o
                LEFT JOIN users u ON u.id = o.user_id
                WHERE {$where}
                ORDER BY o.created_at DESC, o.id DESC
                LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAdmin(string $keyword = '', string $status = ''): int
    {
        [$where, $params] = $this->buildAdminFilter($keyword, $status);

        $sql = "SELECT COUNT(*) FROM orders o WHERE {$where}";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    // Đếm số đơn theo từng trạng thái (dùng cho tab lọc + dashboard)
    public function countByStatus(): array
    {
        $counts = array_fill_keys(array_keys($this->statusLabels()), 0);
        foreach ($this->conn->query("SELECT status, COUNT(*) AS total FROM orders GROUP BY status") as $row) {
            if (isset($counts[$row['status']])) {
                $counts[$row['status']] = (int) $row['total'];
            }
        }
        return $counts;
    }

    // Tổng doanh thu của các đơn không bị hủy
    public function revenue(): float
    {
        return (float) $this->conn->query(
            "SELECT COALESCE(SUM(total), 0) FROM orders WHERE status <> 'cancelled'"
        )->fetchColumn();
    }

    // Doanh thu theo từng ngày trong N ngày gần nhất (đã bỏ đơn hủy)
    public function revenueByDay(int $days = 30): array
    {
        $days  = max(1, min(365, $days));
        $start = (new DateTimeImmutable('today'))->sub(new DateInterval('P' . ($days - 1) . 'D'));

        $stmt = $this->conn->prepare(
            "SELECT DATE(created_at) AS d,
                    COALESCE(SUM(total), 0) AS revenue,
                    COUNT(*) AS orders
             FROM orders
             WHERE status <> 'cancelled' AND created_at >= :start
             GROUP BY DATE(created_at)"
        );
        $stmt->execute([':start' => $start->format('Y-m-d') . ' 00:00:00']);

        $rows = [];
        foreach ($stmt->fetchAll() as $row) {
            $rows[$row['d']] = $row;
        }

        $series = [];
        for ($i = 0; $i < $days; $i++) {
            $day = $start->add(new DateInterval('P' . $i . 'D'));
            $key = $day->format('Y-m-d');
            $series[] = [
                'date'    => $key,
                'label'   => $day->format('d/m'),
                'revenue' => isset($rows[$key]) ? (float) $rows[$key]['revenue'] : 0.0,
                'orders'  => isset($rows[$key]) ? (int) $rows[$key]['orders'] : 0,
            ];
        }

        return $series;
    }

    // Doanh thu theo từng tháng trong N tháng gần nhất (đã bỏ đơn hủy)
    public function revenueByMonth(int $months = 12): array
    {
        $months = max(1, min(36, $months));
        $start  = (new DateTimeImmutable('first day of this month'))
            ->sub(new DateInterval('P' . ($months - 1) . 'M'));

        $stmt = $this->conn->prepare(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') AS m,
                    COALESCE(SUM(total), 0) AS revenue,
                    COUNT(*) AS orders
             FROM orders
             WHERE status <> 'cancelled' AND created_at >= :start
             GROUP BY DATE_FORMAT(created_at, '%Y-%m')"
        );
        $stmt->execute([':start' => $start->format('Y-m-d') . ' 00:00:00']);

        $rows = [];
        foreach ($stmt->fetchAll() as $row) {
            $rows[$row['m']] = $row;
        }

        $series = [];
        for ($i = 0; $i < $months; $i++) {
            $month = $start->add(new DateInterval('P' . $i . 'M'));
            $key   = $month->format('Y-m');
            $series[] = [
                'month'   => $key,
                'label'   => 'Th ' . $month->format('n/Y'),
                'revenue' => isset($rows[$key]) ? (float) $rows[$key]['revenue'] : 0.0,
                'orders'  => isset($rows[$key]) ? (int) $rows[$key]['orders'] : 0,
            ];
        }

        return $series;
    }

    // Các chỉ số tổng hợp phục vụ trang thống kê
    public function revenueSummary(): array
    {
        $sql = "SELECT
                    COALESCE(SUM(CASE WHEN status <> 'cancelled' AND DATE(created_at) = CURDATE() THEN total END), 0) AS today,
                    COALESCE(SUM(CASE WHEN status <> 'cancelled' AND created_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01') THEN total END), 0) AS month,
                    COALESCE(SUM(CASE WHEN status <> 'cancelled' AND created_at >= DATE_FORMAT(CURDATE(), '%Y-01-01') THEN total END), 0) AS year,
                    COALESCE(SUM(CASE WHEN status <> 'cancelled' THEN total END), 0) AS total,
                    COALESCE(SUM(CASE WHEN status <> 'cancelled' THEN 1 ELSE 0 END), 0) AS orders,
                    COALESCE(SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END), 0) AS completed,
                    COALESCE(SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END), 0) AS cancelled
                FROM orders";
        $summary = $this->conn->query($sql)->fetch();

        $orders = (int) $summary['orders'];
        $summary['avg'] = $orders > 0 ? (float) $summary['total'] / $orders : 0.0;

        return $summary;
    }

    // Sản phẩm bán chạy nhất (theo số lượng) - đã bỏ đơn hủy
    public function topProducts(int $limit = 8): array
    {
        $sql = "SELECT oi.product_id, oi.name,
                       SUM(oi.quantity) AS quantity,
                       SUM(oi.quantity * oi.price) AS revenue
                FROM order_items oi
                JOIN orders o ON o.id = oi.order_id
                WHERE o.status <> 'cancelled'
                GROUP BY oi.product_id, oi.name
                ORDER BY quantity DESC, revenue DESC
                LIMIT :limit";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':limit', max(1, min(50, $limit)), PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Doanh thu theo danh mục sản phẩm - đã bỏ đơn hủy
    public function revenueByCategory(): array
    {
        $sql = "SELECT c.id, c.name,
                       SUM(oi.quantity) AS quantity,
                       SUM(oi.quantity * oi.price) AS revenue
                FROM order_items oi
                JOIN orders o ON o.id = oi.order_id
                JOIN products p ON p.id = oi.product_id
                JOIN categories c ON c.id = p.category_id
                WHERE o.status <> 'cancelled'
                GROUP BY c.id, c.name
                ORDER BY revenue DESC";
        return $this->conn->query($sql)->fetchAll();
    }

    // 1 đơn kèm sản phẩm - dùng cho admin (không giới hạn chủ đơn)
    public function findForAdmin(int $orderId)
    {
        $stmt = $this->conn->prepare(
            "SELECT o.*, u.name AS user_name, u.email AS user_email
             FROM orders o
             LEFT JOIN users u ON u.id = o.user_id
             WHERE o.id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $orderId]);
        $order = $stmt->fetch();
        if (!$order) {
            return null;
        }

        $itemsStmt = $this->conn->prepare(
            "SELECT oi.*, p.image, p.category_id
             FROM order_items oi
             LEFT JOIN products p ON p.id = oi.product_id
             WHERE oi.order_id = :order_id
             ORDER BY oi.id ASC"
        );
        $itemsStmt->execute([':order_id' => $orderId]);
        $order['items'] = $itemsStmt->fetchAll();

        return $order;
    }

    // Các trạng thái có thể chuyển tới từ trạng thái hiện tại
    public function nextStatuses(string $status): array
    {
        return match ($status) {
            'pending'   => ['confirmed', 'cancelled'],
            'confirmed' => ['shipping', 'cancelled'],
            'shipping'  => ['completed'],
            default     => [],
        };
    }

    /**
     * Cập nhật trạng thái đơn kèm kiểm tra luồng hợp lệ.
     * Khi hủy đơn thì hoàn lại tồn kho (transaction).
     *
     * @return array{0: bool, 1: string} [thành công, thông báo lỗi]
     */
    public function updateStatus(int $orderId, string $newStatus): array
    {
        $this->conn->beginTransaction();
        try {
            $stmt = $this->conn->prepare("SELECT status, coupon_code FROM orders WHERE id = :id FOR UPDATE");
            $stmt->execute([':id' => $orderId]);
            $row = $stmt->fetch();

            if (!$row) {
                $this->conn->rollBack();
                return [false, 'Đơn hàng không tồn tại.'];
            }
            $current    = $row['status'];
            $couponCode = $row['coupon_code'] ?? null;

            if (!in_array($newStatus, $this->nextStatuses($current), true)) {
                $this->conn->rollBack();
                return [false, 'Không thể chuyển đơn sang trạng thái này.'];
            }

            if ($newStatus === 'cancelled') {
                $rows = $this->conn->prepare(
                    "SELECT product_id, quantity FROM order_items WHERE order_id = :order_id"
                );
                $rows->execute([':order_id' => $orderId]);
                $restore = $this->conn->prepare(
                    "UPDATE products SET stock = stock + :quantity WHERE id = :id"
                );
                foreach ($rows->fetchAll() as $row) {
                    $restore->execute([
                        ':quantity' => (int) $row['quantity'],
                        ':id'       => (int) $row['product_id'],
                    ]);
                }
            }

            $update = $this->conn->prepare("UPDATE orders SET status = :status WHERE id = :id");
            $update->execute([':status' => $newStatus, ':id' => $orderId]);

            // Hủy đơn thì trả lại lượt dùng của mã giảm giá
            if ($newStatus === 'cancelled' && !empty($couponCode)) {
                $this->conn->prepare(
                    "UPDATE coupons SET used_count = GREATEST(used_count - 1, 0) WHERE code = :code"
                )->execute([':code' => $couponCode]);
            }

            $this->conn->commit();
            return [true, ''];
        } catch (Throwable $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    // Danh sách đơn của 1 khách (mới nhất trước)
    public function getByUser(int $userId): array
    {
        $sql = "SELECT o.*,
                       (SELECT COALESCE(SUM(oi.quantity), 0)
                          FROM order_items oi WHERE oi.order_id = o.id) AS item_count
                FROM orders o
                WHERE o.user_id = :user_id
                ORDER BY o.created_at DESC, o.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    // 1 đơn kèm danh sách sản phẩm; chỉ trả về khi đúng chủ đơn
    public function findForUser(int $orderId, int $userId)
    {
        $sql = "SELECT * FROM orders WHERE id = :id AND user_id = :user_id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $orderId, ':user_id' => $userId]);
        $order = $stmt->fetch();

        if (!$order) {
            return null;
        }

        $itemsSql = "SELECT oi.*, p.image, p.category_id
                     FROM order_items oi
                     LEFT JOIN products p ON p.id = oi.product_id
                     WHERE oi.order_id = :order_id
                     ORDER BY oi.id ASC";
        $itemsStmt = $this->conn->prepare($itemsSql);
        $itemsStmt->execute([':order_id' => $orderId]);
        $order['items'] = $itemsStmt->fetchAll();

        return $order;
    }

    /**
     * Hủy đơn đang chờ xử lý và hoàn lại tồn kho (transaction).
     * Trả về true nếu đơn thực sự bị hủy ở lần gọi này.
     */
    public function cancel(int $orderId, int $userId): bool
    {
        $this->conn->beginTransaction();

        try {
            // Khóa dòng đơn để 2 request hủy đồng thời không hoàn kho 2 lần
            $stmt = $this->conn->prepare(
                "SELECT status, coupon_code FROM orders WHERE id = :id AND user_id = :user_id FOR UPDATE"
            );
            $stmt->execute([':id' => $orderId, ':user_id' => $userId]);
            $row = $stmt->fetch();

            if (!$row || $row['status'] !== 'pending') {
                $this->conn->rollBack();
                return false;
            }
            $couponCode = $row['coupon_code'] ?? null;

            $items = $this->conn->prepare(
                "SELECT product_id, quantity FROM order_items WHERE order_id = :order_id"
            );
            $items->execute([':order_id' => $orderId]);
            $rows = $items->fetchAll();

            $restore = $this->conn->prepare(
                "UPDATE products SET stock = stock + :quantity WHERE id = :id"
            );
            foreach ($rows as $row) {
                $restore->execute([
                    ':quantity' => (int) $row['quantity'],
                    ':id'       => (int) $row['product_id'],
                ]);
            }

            $update = $this->conn->prepare(
                "UPDATE orders SET status = 'cancelled' WHERE id = :id AND user_id = :user_id"
            );
            $update->execute([':id' => $orderId, ':user_id' => $userId]);

            if (!empty($couponCode)) {
                $this->conn->prepare(
                    "UPDATE coupons SET used_count = GREATEST(used_count - 1, 0) WHERE code = :code"
                )->execute([':code' => $couponCode]);
            }

            $this->conn->commit();
            return true;
        } catch (Throwable $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }
}
