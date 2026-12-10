<?php
// Đánh giá sản phẩm
class ReviewModel
{
    public $conn;

    public function __construct()
    {
        $this->conn = connectDB();
    }

    // Đếm toàn bộ đánh giá - dùng cho admin
    public function countAll(): int
    {
        return (int) $this->conn->query("SELECT COUNT(*) FROM reviews")->fetchColumn();
    }

    // Đánh giá đang hiển thị của 1 sản phẩm
    public function getByProduct(int $productId): array
    {
        $sql = "SELECT r.*, u.name AS user_name
                FROM reviews r
                JOIN users u ON u.id = r.user_id
                WHERE r.product_id = :product_id AND r.status = 1
                ORDER BY r.created_at DESC, r.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':product_id' => $productId]);
        return $stmt->fetchAll();
    }

    // Điểm trung bình + số lượng đánh giá của 1 sản phẩm
    public function getSummary(int $productId): array
    {
        $sql = "SELECT COALESCE(AVG(rating), 0) AS avg_rating, COUNT(*) AS total
                FROM reviews
                WHERE product_id = :product_id AND status = 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':product_id' => $productId]);
        $row = $stmt->fetch();
        return [
            'avg'   => round((float) $row['avg_rating'], 1),
            'total' => (int) $row['total'],
        ];
    }

    // Số lượng đánh giá theo từng mức sao 5..1 (để vẽ thanh phân bố)
    public function getBreakdown(int $productId): array
    {
        $sql = "SELECT rating, COUNT(*) AS total
                FROM reviews
                WHERE product_id = :product_id AND status = 1
                GROUP BY rating";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':product_id' => $productId]);

        $breakdown = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        foreach ($stmt->fetchAll() as $row) {
            $rating = (int) $row['rating'];
            if (isset($breakdown[$rating])) {
                $breakdown[$rating] = (int) $row['total'];
            }
        }
        return $breakdown;
    }

    // Đánh giá của 1 người dùng cho 1 sản phẩm (để cho phép sửa thay vì trùng)
    public function findByUserAndProduct(int $productId, int $userId)
    {
        $sql = "SELECT * FROM reviews
                WHERE product_id = :product_id AND user_id = :user_id
                LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':product_id' => $productId, ':user_id' => $userId]);
        return $stmt->fetch();
    }

    // Gửi đánh giá: đã có thì cập nhật, chưa có thì thêm mới
    public function save(int $productId, int $userId, int $rating, ?string $content): bool
    {
        $existing = $this->findByUserAndProduct($productId, $userId);

        if ($existing) {
            $sql = "UPDATE reviews
                    SET rating = :rating, content = :content, status = 1, created_at = NOW()
                    WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ':rating'  => $rating,
                ':content' => $content,
                ':id'      => (int) $existing['id'],
            ]);
        }

        $sql = "INSERT INTO reviews (product_id, user_id, rating, content, status)
                VALUES (:product_id, :user_id, :rating, :content, 1)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':product_id' => $productId,
            ':user_id'    => $userId,
            ':rating'     => $rating,
            ':content'    => $content,
        ]);
    }
}
