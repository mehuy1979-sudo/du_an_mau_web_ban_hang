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
}
