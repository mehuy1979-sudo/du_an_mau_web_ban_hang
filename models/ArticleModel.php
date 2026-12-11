<?php
// Bài viết / tin tức của cửa hàng
class ArticleModel
{
    public $conn;

    public function __construct()
    {
        $this->conn = connectDB();
    }

    // ===================== PUBLIC =====================

    // Danh sách bài đã xuất bản, có phân trang
    public function getPublishedPaginated(int $limit, int $offset): array
    {
        $sql = "SELECT id, title, slug, excerpt, image, created_at
                FROM articles
                WHERE status = 1
                ORDER BY created_at DESC, id DESC
                LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countPublished(): int
    {
        return (int) $this->conn->query("SELECT COUNT(*) FROM articles WHERE status = 1")->fetchColumn();
    }

    // Bài mới nhất để gợi ý ở trang chi tiết
    public function getLatestPublished(int $limit = 3, int $excludeId = 0): array
    {
        $sql = "SELECT id, title, slug, excerpt, image, created_at
                FROM articles
                WHERE status = 1 AND id <> :exclude_id
                ORDER BY created_at DESC, id DESC
                LIMIT :limit";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':exclude_id', $excludeId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', max(1, min(20, $limit)), PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findPublishedBySlug(string $slug)
    {
        $sql = "SELECT * FROM articles WHERE slug = :slug AND status = 1 LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':slug' => $slug]);
        return $stmt->fetch();
    }

    public function findPublished(int $id)
    {
        $sql = "SELECT * FROM articles WHERE id = :id AND status = 1 LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // ===================== ADMIN =====================

    private function buildAdminFilter(string $keyword = '', string $status = ''): array
    {
        $where  = "1 = 1";
        $params = [];

        if ($keyword !== '') {
            $where .= " AND (title LIKE :keyword OR excerpt LIKE :keyword)";
            $params[':keyword'] = '%' . $keyword . '%';
        }
        if ($status === '0' || $status === '1') {
            $where .= " AND status = :status";
            $params[':status'] = (int) $status;
        }

        return [$where, $params];
    }

    public function getAdminPaginated(int $limit, int $offset, string $keyword = '', string $status = ''): array
    {
        [$where, $params] = $this->buildAdminFilter($keyword, $status);

        $sql = "SELECT id, title, slug, excerpt, image, status, created_at, updated_at
                FROM articles
                WHERE {$where}
                ORDER BY created_at DESC, id DESC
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

        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM articles WHERE {$where}");
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    // Lấy bài cho form sửa, không lọc trạng thái
    public function find(int $id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM articles WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function slugExists(string $slug, int $exceptId = 0): bool
    {
        $sql = "SELECT COUNT(*) FROM articles WHERE slug = :slug AND id <> :except_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':slug' => $slug, ':except_id' => $exceptId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO articles (title, slug, excerpt, content, image, status)
                VALUES (:title, :slug, :excerpt, :content, :image, :status)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':title'   => $data['title'],
            ':slug'    => $data['slug'],
            ':excerpt' => $data['excerpt'] !== '' ? $data['excerpt'] : null,
            ':content' => $data['content'],
            ':image'   => $data['image'],
            ':status'  => $data['status'],
        ]);
        return (int) $this->conn->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE articles SET
                    title = :title,
                    slug = :slug,
                    excerpt = :excerpt,
                    content = :content,
                    image = :image,
                    status = :status,
                    updated_at = NOW()
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':title'   => $data['title'],
            ':slug'    => $data['slug'],
            ':excerpt' => $data['excerpt'] !== '' ? $data['excerpt'] : null,
            ':content' => $data['content'],
            ':image'   => $data['image'],
            ':status'  => $data['status'],
            ':id'      => $id,
        ]);
    }

    public function setStatus(int $id, int $status): bool
    {
        $stmt = $this->conn->prepare("UPDATE articles SET status = :status, updated_at = NOW() WHERE id = :id");
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM articles WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
