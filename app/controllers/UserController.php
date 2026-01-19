<?php
require_once 'app/models/User.php';

class UserController {
    // Thuộc tính model dùng chung cho class để tránh lỗi gạch chân vàng
    private $model;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        // Khởi tạo model một lần duy nhất
        $this->model = new User();
    }

    /**
     * Hiển thị danh sách quản lý (Có tìm kiếm và sắp xếp)
     */
    public function index() {
        // Lấy từ khóa tìm kiếm từ thanh công cụ
        $search = $_GET['search'] ?? null;
        
        // Gọi Model lấy dữ liệu đã được lọc và sắp xếp A-Z
        // Lưu ý: Đảm bảo hàm getAll($search) đã được viết trong Model User.php
        $users = $this->model->getAll($search);
        
        require_once 'app/views/admin/users/index.php';
    }

    /**
     * Thêm người dùng mới
     */
    public function create() {
        require_once 'app/views/admin/users/create.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'fullname' => $_POST['fullname'],
                'email'    => $_POST['email'],
                'password' => $_POST['password'], // Password sẽ được mã hóa trong Model
                'role'     => $_POST['role']
            ];

            if ($this->model->insert($data)) {
                header("Location: index.php?controller=user&action=index");
                exit(); // Dừng thực thi sau khi chuyển hướng
            } else {
                echo "Lỗi khi thêm người dùng!";
            }
        }
    }

    /**
     * Chỉnh sửa người dùng
     */
    public function edit() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $user = $this->model->getUserById($id);
            require_once 'app/views/admin/users/edit.php';
        }
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'id'       => $_POST['id'],
                'fullname' => $_POST['fullname'],
                'email'    => $_POST['email'],
                'role'     => $_POST['role'],
                'password' => $_POST['password'] // Có thể trống nếu không muốn đổi pass
            ];

            if ($this->model->update($data)) {
                header("Location: index.php?controller=user&action=index");
                exit();
            } else {
                echo "Lỗi khi cập nhật người dùng!";
            }
        }
    }

    /**
     * Xóa người dùng
     */
    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id && $this->model->delete($id)) {
            header("Location: index.php?controller=user&action=index");
            exit();
        }
    }
}