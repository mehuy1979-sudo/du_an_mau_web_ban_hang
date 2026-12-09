<?php
// Thao tác CSDL cho danh mục
class CategoryModel
{
    public $conn;

    public function __construct()
    {
        $this->conn = connectDB();
    }

    public function getAll()
    {
        $sql = "SELECT * FROM categories ORDER BY id ASC";
        return $this->conn->query($sql)->fetchAll();
    }

    public function findById(int $id)
    {
        $sql = "SELECT * FROM categories WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function countProducts(int $categoryId): int
    {
        $sql = "SELECT COUNT(*) FROM products WHERE category_id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $categoryId]);
        return (int) $stmt->fetchColumn();
    }
}
