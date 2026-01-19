<?php
require_once 'app/models/Coupon.php';

class CouponController {
    private $model;

    public function __construct() {
        $this->model = new Coupon();
    }

    // Hiển thị danh sách mã giảm giá
    public function index() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        // Cần có hàm checkAdmin() tương tự AdminController để bảo mật
        $coupons = $this->model->getAll();
        require_once 'app/views/admin/coupons/index.php';
    }

    // Xử lý lưu mã giảm giá mới
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'code'   => trim($_POST['code']),
                'value'  => $_POST['discount_value'],
                'type'   => $_POST['discount_type'],
                'expiry' => $_POST['expiry_date'],
                'limit'  => $_POST['usage_limit']
            ];
            $this->model->insert($data);
            header("Location: index.php?controller=coupon&action=index");
            exit();
        }
    }

    // Xử lý xóa mã giảm giá
    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->model->delete($id);
        }
        header("Location: index.php?controller=coupon&action=index");
        exit();
    }

    // Trong file app/controllers/CouponController.php
    public function adminIndex() {
        // 1. Kiểm tra quyền Admin (bảo mật)
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header("Location: index.php");
            exit();
        }

        // 2. Gọi Model để lấy danh sách mã
        $coupons = $this->model->getAll();

        // 3. Nạp view hiển thị danh sách
        require_once 'app/views/admin/coupons/index.php';
    }
}