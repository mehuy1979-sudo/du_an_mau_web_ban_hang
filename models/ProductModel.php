<?php 
// Có class chứa các function thực thi tương tác với cơ sở dữ liệu 
class ProductModel 
{
    public $conn;
    public function __construct()
    {
        $this->conn = connectDB();
    }

    // Viết truy vấn danh sách sản phẩm 
    public function getAllProduct()
    {
        $sql = "SELECT p.*, c.name AS category_name
                FROM products p
                JOIN categories c ON c.id = p.category_id
                WHERE p.status = 1
                ORDER BY p.id DESC";
        return $this->conn->query($sql)->fetchAll();
    }

    // Sản phẩm mới nhất
    public function getNewProducts(int $limit = 6)
    {
        $sql = "SELECT p.*, c.name AS category_name
                FROM products p
                JOIN categories c ON c.id = p.category_id
                WHERE p.status = 1
                ORDER BY p.created_at DESC, p.id DESC
                LIMIT :limit";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Sản phẩm nổi bật: điểm đánh giá trung bình cao nhất
    public function getFeaturedProducts(int $limit = 6)
    {
        $sql = "SELECT p.*, c.name AS category_name,
                       COALESCE(AVG(r.rating), 0) AS avg_rating,
                       COUNT(r.id) AS review_count
                FROM products p
                JOIN categories c ON c.id = p.category_id
                LEFT JOIN reviews r ON r.product_id = p.id AND r.status = 1
                WHERE p.status = 1
                GROUP BY p.id
                ORDER BY avg_rating DESC, review_count DESC, p.id DESC
                LIMIT :limit";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Chi tiết sản phẩm đang bán
    public function find(int $id)
    {
        $sql = "SELECT p.*, c.name AS category_name
                FROM products p
                JOIN categories c ON c.id = p.category_id
                WHERE p.id = :id AND p.status = 1
                LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Sản phẩm cùng danh mục (trừ sản phẩm hiện tại)
    public function getRelated(int $categoryId, int $excludeId, int $limit = 4): array
    {
        $sql = "SELECT p.*, c.name AS category_name
                FROM products p
                JOIN categories c ON c.id = p.category_id
                WHERE p.status = 1 AND p.category_id = :category_id AND p.id <> :exclude_id
                ORDER BY p.id DESC
                LIMIT :limit";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':exclude_id', $excludeId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Xây dựng điều kiện WHERE chung cho danh sách sản phẩm.
     * @return array [string $where, array $params]
     */
    private function buildFilter(int $categoryId = 0, string $keyword = ''): array
    {
        $where = "p.status = 1";
        $params = [];

        if ($categoryId > 0) {
            $where .= " AND p.category_id = :category_id";
            $params[':category_id'] = $categoryId;
        }

        if ($keyword !== '') {
            $where .= " AND (p.name LIKE :keyword OR p.brand LIKE :keyword OR c.name LIKE :keyword)";
            $params[':keyword'] = '%' . $keyword . '%';
        }

        return [$where, $params];
    }

    // Danh sách sản phẩm có phân trang (lọc theo danh mục, tìm theo từ khóa)
    public function getProductsPaginated(int $limit, int $offset, int $categoryId = 0, string $keyword = '')
    {
        [$where, $params] = $this->buildFilter($categoryId, $keyword);

        $sql = "SELECT p.*, c.name AS category_name
                FROM products p
                JOIN categories c ON c.id = p.category_id
                WHERE {$where}
                ORDER BY p.id DESC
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

    // Đếm toàn bộ sản phẩm (mọi trạng thái) - dùng cho admin
    public function countAll(): int
    {
        return (int) $this->conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
    }

    // Đếm tổng số sản phẩm đang bán (lọc theo danh mục, tìm theo từ khóa)
    public function countProducts(int $categoryId = 0, string $keyword = ''): int
    {
        [$where, $params] = $this->buildFilter($categoryId, $keyword);

        $sql = "SELECT COUNT(*)
                FROM products p
                JOIN categories c ON c.id = p.category_id
                WHERE {$where}";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }
}
