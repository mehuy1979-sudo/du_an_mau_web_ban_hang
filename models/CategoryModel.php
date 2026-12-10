<?php
// Danh mục sản phẩm
class CategoryModel
{
    public $conn;

    public function __construct()
    {
        $this->conn = connectDB();
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM categories ORDER BY id ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function find(int $id)
    {
        $sql = "SELECT * FROM categories WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function existsByName(string $name): bool
    {
        $sql = "SELECT COUNT(*) FROM categories WHERE name = :name";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':name' => $name]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(string $name, ?string $description): bool
    {
        $sql = "INSERT INTO categories (name, description) VALUES (:name, :description)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':name' => $name,
            ':description' => $description,
        ]);
    }

    // Đếm sản phẩm trong 1 danh mục (để chặn xóa danh mục đang có sản phẩm)
    public function countProducts(int $id): int
    {
        $sql = "SELECT COUNT(*) FROM products WHERE category_id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn();
    }

    // Kiểm tra tên trùng, bỏ qua chính nó khi cập nhật
    public function existsByNameExcept(string $name, int $exceptId): bool
    {
        $sql = "SELECT COUNT(*) FROM categories WHERE name = :name AND id <> :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':name' => $name, ':id' => $exceptId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function update(int $id, string $name, ?string $description): bool
    {
        $sql = "UPDATE categories SET name = :name, description = :description WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':name' => $name,
            ':description' => $description,
            ':id' => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM categories WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
