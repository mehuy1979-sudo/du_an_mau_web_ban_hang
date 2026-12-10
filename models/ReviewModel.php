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

    // ===================== ADMIN =====================

    // Điều kiện WHERE dùng chung cho danh sách đánh giá của admin
    private function buildAdminFilter(string $keyword = '', string $status = '', int $rating = 0): array
    {
        $where  = "1 = 1";
        $params = [];

        if ($keyword !== '') {
            $where .= " AND (u.name LIKE :keyword OR p.name LIKE :keyword OR r.content LIKE :keyword)";
            $params[':keyword'] = '%' . $keyword . '%';
        }
        if ($status === '0' || $status === '1') {
            $where .= " AND r.status = :status";
            $params[':status'] = (int) $status;
        }
        if ($rating >= 1 && $rating <= 5) {
            $where .= " AND r.rating = :rating";
            $params[':rating'] = $rating;
        }

        return [$where, $params];
    }

    // Danh sách đánh giá cho admin, kèm tên người dùng và sản phẩm
    public function getAdminPaginated(int $limit, int $offset, string $keyword = '', string $status = '', int $rating = 0): array
    {
        [$where, $params] = $this->buildAdminFilter($keyword, $status, $rating);

        $sql = "SELECT r.*, u.name AS user_name, u.email AS user_email,
                       p.name AS product_name, p.image AS product_image
                FROM reviews r
                JOIN users u ON u.id = r.user_id
                JOIN products p ON p.id = r.product_id
                WHERE {$where}
                ORDER BY r.created_at DESC, r.id DESC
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

    public function countAdmin(string $keyword = '', string $status = '', int $rating = 0): int
    {
        [$where, $params] = $this->buildAdminFilter($keyword, $status, $rating);

        $sql = "SELECT COUNT(*)
                FROM reviews r
                JOIN users u ON u.id = r.user_id
                JOIN products p ON p.id = r.product_id
                WHERE {$where}";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function findById(int $id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM reviews WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Ẩn (0) hoặc hiện (1) đánh giá
    public function setStatus(int $id, int $status): bool
    {
        $stmt = $this->conn->prepare("UPDATE reviews SET status = :status WHERE id = :id");
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM reviews WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
