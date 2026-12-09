<?php
// Giỏ hàng lưu theo từng tài khoản (yêu cầu đăng nhập)
class CartModel
{
    public $conn;

    public function __construct()
    {
        $this->conn = connectDB();
    }

    // Các sản phẩm trong giỏ kèm thông tin sản phẩm hiện tại
    public function getItems(int $userId): array
    {
        $sql = "SELECT ci.id, ci.product_id, ci.quantity,
                       p.name, p.brand, p.price, p.stock, p.image, p.status,
                       p.category_id,
                       c.name AS category_name
                FROM cart_items ci
                JOIN products p ON p.id = ci.product_id
                JOIN categories c ON c.id = p.category_id
                WHERE ci.user_id = :user_id
                ORDER BY ci.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function findItem(int $userId, int $productId)
    {
        $sql = "SELECT * FROM cart_items WHERE user_id = :user_id AND product_id = :product_id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':user_id' => $userId, ':product_id' => $productId]);
        return $stmt->fetch();
    }

    // Thêm vào giỏ: nếu đã có thì cộng dồn số lượng
    public function add(int $userId, int $productId, int $quantity): bool
    {
        $existing = $this->findItem($userId, $productId);

        if ($existing) {
            $sql = "UPDATE cart_items SET quantity = quantity + :quantity
                    WHERE user_id = :user_id AND product_id = :product_id";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ':quantity'   => $quantity,
                ':user_id'    => $userId,
                ':product_id' => $productId,
            ]);
        }

        $sql = "INSERT INTO cart_items (user_id, product_id, quantity)
                VALUES (:user_id, :product_id, :quantity)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':user_id'    => $userId,
            ':product_id' => $productId,
            ':quantity'   => $quantity,
        ]);
    }

    public function updateQuantity(int $userId, int $productId, int $quantity): bool
    {
        $sql = "UPDATE cart_items SET quantity = :quantity
                WHERE user_id = :user_id AND product_id = :product_id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':quantity'   => $quantity,
            ':user_id'    => $userId,
            ':product_id' => $productId,
        ]);
    }

    public function remove(int $userId, int $productId): bool
    {
        $sql = "DELETE FROM cart_items WHERE user_id = :user_id AND product_id = :product_id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':user_id'    => $userId,
            ':product_id' => $productId,
        ]);
    }

    public function clear(int $userId): bool
    {
        $sql = "DELETE FROM cart_items WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':user_id' => $userId]);
    }

    // Tổng số lượng (cộng dồn quantity) để hiển thị trên navbar
    public function count(int $userId): int
    {
        $sql = "SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return (int) $stmt->fetchColumn();
    }
}
