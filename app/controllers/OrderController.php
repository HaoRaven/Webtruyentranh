<?php
require_once 'app/models/Order.php';
require_once 'app/models/Coupon.php';

class OrderController {
    private $model;
    private $couponModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->model = new Order();
        $this->couponModel = new Coupon();
    }

    /**
     * Xử lý thanh toán và tạo đơn hàng
     * Cập nhật: Đã tối ưu việc kiểm tra mã giảm giá và dọn dẹp bộ nhớ
     */
    public function checkout() {
        // Kiểm tra quyền truy cập
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?controller=auth&action=login");
            exit();
        }

        // Kiểm tra giỏ hàng
        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            header("Location: index.php?controller=story&action=list");
            exit();
        }

        // 1. Tính toán số tiền
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        // 2. Xử lý giảm giá từ Session
        $couponCode = $_SESSION['coupon']['code'] ?? null;
        $discount = (float)($_SESSION['coupon']['discount'] ?? 0);
        
        $finalTotal = $subtotal - $discount;
        if ($finalTotal < 0) $finalTotal = 0;

        $userId = $_SESSION['user']['id'];

        try {
            // 3. Lưu đơn hàng chính (Lưu ý: Bạn phải chạy lệnh SQL ALTER TABLE orders ADD discount...)
            $orderId = $this->model->create($userId, $finalTotal, $discount);
            
            if ($orderId) {
                // 4. Lưu chi tiết từng sản phẩm
                foreach ($cart as $productId => $item) {
                    $this->model->createDetail($orderId, $productId, $item['quantity'], $item['price']);
                }

                // 5. Cập nhật lượt dùng Coupon nếu có sử dụng
                if (!empty($couponCode)) {
                    $this->couponModel->updateUsedCount($couponCode);
                }
                
                // 6. Dọn dẹp dữ liệu tạm sau khi đặt hàng thành công
                unset($_SESSION['cart']);
                unset($_SESSION['coupon']);
                
                require_once 'app/views/home/thanks.php';
                exit();
            }
        } catch (Exception $e) {
            // Hiển thị lỗi Database một cách thân thiện hơn
            die("Hệ thống đang gặp sự cố: " . $e->getMessage());
        }
    }

    /**
     * Lịch sử đơn hàng của người dùng
     */
    public function history() {
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?controller=auth&action=login");
            exit();
        }
        $orders = $this->model->getOrdersByUserId($_SESSION['user']['id']);
        require_once 'app/views/home/order_history.php';
    }

    /**
     * Quản lý đơn hàng (Dành cho Admin)
     */
    public function adminIndex() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header("Location: index.php");
            exit();
        }

        // Xử lý cập nhật trạng thái đơn hàng
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
            $orderId = (int)$_POST['order_id'];
            $newStatus = $_POST['status'];
            if ($this->model->updateStatus($orderId, $newStatus)) {
                header("Location: index.php?controller=order&action=adminIndex&message=success");
                exit();
            }
        }

        $search = $_GET['search'] ?? null;
        $status = $_GET['status'] ?? null;
        $orders = $this->model->getAll($search, $status);
        
        require_once 'app/views/admin/orders/index.php';
    }

    /**
     * Xem chi tiết hóa đơn
     */
    public function details() {
        $orderId = $_GET['id'] ?? null;
        if (!$orderId) {
            header("Location: index.php");
            exit();
        }

        // Lấy thông tin đơn hàng và chi tiết các món hàng
        $order = $this->model->getOrderById($orderId);
        $orderDetails = $this->model->getOrderDetails($orderId);
        
        if (!$order) {
            die("Không tìm thấy dữ liệu cho đơn hàng này.");
        }

        require_once 'app/views/home/order_details.php';
    }
}