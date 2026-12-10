<?php
// Thao tác CSDL cho người dùng
class UserModel
{
    public $conn;

    public function __construct()
    {
        $this->conn = connectDB();
    }

    // Đếm toàn bộ người dùng - dùng cho admin
    public function countAll(): int
    {
        return (int) $this->conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
    }

    public function findByEmail(string $email)
    {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }

    public function findById(int $id)
    {
        $sql = "SELECT * FROM users WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create(string $name, string $email, string $passwordHash, ?string $phone = null, ?string $address = null, string $role = 'user'): int
    {
        $sql = "INSERT INTO users (name, email, password, phone, address, role, status)
                VALUES (:name, :email, :password, :phone, :address, :role, 1)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':name'     => $name,
            ':email'    => $email,
            ':password' => $passwordHash,
            ':phone'    => $phone,
            ':address'  => $address,
            ':role'     => $role,
        ]);
        return (int) $this->conn->lastInsertId();
    }

    public function updateProfile(int $id, string $name, ?string $phone, ?string $address): bool
    {
        $sql = "UPDATE users SET name = :name, phone = :phone, address = :address WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':name'    => $name,
            ':phone'   => $phone,
            ':address' => $address,
            ':id'      => $id,
        ]);
    }

    public function updatePassword(int $id, string $passwordHash): bool
    {
        $sql = "UPDATE users SET password = :password WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':password' => $passwordHash, ':id' => $id]);
    }
}
