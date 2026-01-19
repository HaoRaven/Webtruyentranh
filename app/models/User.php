<?php
require_once __DIR__ . '/Database.php';

class User
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    /**
     * Tìm kiếm người dùng để Đăng nhập
     */
    public function findByFullnameOrEmail($login)
    {
        $sql = "SELECT * FROM users 
                WHERE fullname = :login OR email = :login 
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['login' => $login]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Đăng ký người dùng mới (Mặc định role là user)
     */
    public function create($fullname, $email, $password)
    {
        $sql = "INSERT INTO users (fullname, email, password, role)
                VALUES (:fullname, :email, :password, 'user')";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'fullname' => $fullname,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ]);
    }

    /**
     * Lấy 1 người dùng theo ID (Dùng cho trang Edit)
     */
    public function getUserById($id) {
        $conn = Database::connect();
        $stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Cập nhật thông tin người dùng (Có xử lý đổi mật khẩu)
     */
    public function update($data) {
        $conn = Database::connect();
        // Nếu có mật khẩu mới thì mã hóa, ngược lại giữ nguyên pass cũ
        if (!empty($data['password'])) {
            $sql = "UPDATE users SET fullname = :fullname, email = :email, password = :password, role = :role WHERE id = :id";
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            $sql = "UPDATE users SET fullname = :fullname, email = :email, role = :role WHERE id = :id";
            unset($data['password']); 
        }
        
        $stmt = $conn->prepare($sql);
        return $stmt->execute($data);
    }

    /**
     * Thêm người dùng mới từ trang quản trị (Admin thêm)
     */
    public function insert($data) {
        $conn = Database::connect();
        $sql = "INSERT INTO users (fullname, email, password, role) VALUES (:fullname, :email, :password, :role)";
        $stmt = $conn->prepare($sql);
        return $stmt->execute([
            'fullname' => $data['fullname'],
            'email'    => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role'     => $data['role']
        ]);
    }

    /**
     * Xóa người dùng
     */
    public function delete($id) {
        $conn = Database::connect();
        $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * HÀM QUAN TRỌNG: Phục vụ Tìm kiếm, Sắp xếp và Thống kê Dashboard
     */
    public function getAll($search = null) {
        $conn = Database::connect();
        $sql = "SELECT * FROM users WHERE 1=1";
        $params = [];

        // Lọc theo từ khóa tìm kiếm (Tên hoặc Email)
        if (!empty($search)) {
            $sql .= " AND (fullname LIKE :search OR email LIKE :search)";
            $params['search'] = "%$search%";
        }

        // Sắp xếp A-Z theo tên để quản lý chuyên nghiệp
        $sql .= " ORDER BY fullname ASC";

        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        
        // Trả về mảng dữ liệu để Controller đếm tổng số lượng
        return $stmt->fetchAll(PDO::FETCH_ASSOC); 
    }
}