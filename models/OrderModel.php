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
