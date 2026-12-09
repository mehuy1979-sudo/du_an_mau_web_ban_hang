<?php
// Đánh giá sản phẩm
class ReviewModel
{
    public $conn;

    public function __construct()
    {
        $this->conn = connectDB();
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
}
