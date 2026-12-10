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

    // ===================== ADMIN =====================

    // Điều kiện WHERE dùng chung (tìm theo tên/email, lọc vai trò, trạng thái)
    private function buildAdminFilter(string $keyword = '', string $role = '', string $status = ''): array
    {
        $where = "1 = 1";
        $params = [];

        if ($keyword !== '') {
            $where .= " AND (name LIKE :keyword OR email LIKE :keyword OR phone LIKE :keyword)";
            $params[':keyword'] = '%' . $keyword . '%';
        }
        if ($role === 'admin' || $role === 'user') {
            $where .= " AND role = :role";
            $params[':role'] = $role;
        }
        if ($status === '0' || $status === '1') {
            $where .= " AND status = :status";
            $params[':status'] = (int) $status;
        }

        return [$where, $params];
    }

    public function getAdminPaginated(int $limit, int $offset, string $keyword = '', string $role = '', string $status = ''): array
    {
        [$where, $params] = $this->buildAdminFilter($keyword, $role, $status);

        $sql = "SELECT id, name, email, phone, address, role, status, created_at
                FROM users
                WHERE {$where}
                ORDER BY id DESC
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

    public function countAdmin(string $keyword = '', string $role = '', string $status = ''): int
    {
        [$where, $params] = $this->buildAdminFilter($keyword, $role, $status);

        $sql = "SELECT COUNT(*) FROM users WHERE {$where}";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    // Số đơn hàng của một người dùng
    public function countOrders(int $id): int
    {
        $sql = "SELECT COUNT(*) FROM orders WHERE user_id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn();
    }

    public function setStatus(int $id, int $status): bool
    {
        $sql = "UPDATE users SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }

    public function setRole(int $id, string $role): bool
    {
        $sql = "UPDATE users SET role = :role WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':role' => $role, ':id' => $id]);
    }

    // Tổng số quản trị viên đang hoạt động (để không khóa/giáng cấp admin cuối cùng)
    public function countActiveAdmins(int $exceptId = 0): int
    {
        $sql = "SELECT COUNT(*) FROM users WHERE role = 'admin' AND status = 1 AND id <> :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $exceptId]);
        return (int) $stmt->fetchColumn();
    }
}
