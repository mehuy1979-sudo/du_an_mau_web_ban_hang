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
        array $items
    ): int {
        $this->conn->beginTransaction();

        try {
            $total = 0;
            foreach ($items as $item) {
                $total += (int) $item['price'] * (int) $item['quantity'];
            }

            $sql = "INSERT INTO orders
                        (user_id, receiver_name, phone, address, note, payment_method, total, status)
                    VALUES
                        (:user_id, :receiver_name, :phone, :address, :note, 'COD', :total, 'pending')";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':user_id'       => $userId,
                ':receiver_name' => $receiverName,
                ':phone'         => $phone,
                ':address'       => $address,
                ':note'          => $note,
                ':total'         => $total,
            ]);
            $orderId = (int) $this->conn->lastInsertId();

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
            "SELECT oi.*, p.image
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
            $stmt = $this->conn->prepare("SELECT status FROM orders WHERE id = :id FOR UPDATE");
            $stmt->execute([':id' => $orderId]);
            $current = $stmt->fetchColumn();

            if ($current === false) {
                $this->conn->rollBack();
                return [false, 'Đơn hàng không tồn tại.'];
            }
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
                "SELECT status FROM orders WHERE id = :id AND user_id = :user_id FOR UPDATE"
            );
            $stmt->execute([':id' => $orderId, ':user_id' => $userId]);
            $status = $stmt->fetchColumn();

            if ($status !== 'pending') {
                $this->conn->rollBack();
                return false;
            }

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

            $this->conn->commit();
            return true;
        } catch (Throwable $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }
}
