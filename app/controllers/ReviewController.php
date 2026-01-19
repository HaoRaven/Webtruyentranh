<?php
require_once 'app/models/Review.php';

class ReviewController {
    /**
     * Xử lý gửi đánh giá từ khách hàng
     */
    public function submit() {
        // Đảm bảo session đã được khởi tạo để kiểm tra người dùng
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Kiểm tra phương thức POST và trạng thái đăng nhập của người dùng
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user'])) {
            // Thu thập và làm sạch dữ liệu đầu vào
            $productId = $_POST['product_id'];
            $userId    = $_SESSION['user']['id'];
            $rating    = (int)$_POST['rating'];
            // Sử dụng htmlspecialchars để ngăn chặn tấn công XSS
            $comment   = htmlspecialchars($_POST['comment']);

            // Khởi tạo model và thực hiện lưu dữ liệu vào bảng reviews
            $model = new Review();
            $result = $model->create($productId, $userId, $rating, $comment);

            if ($result) {
                // Điều hướng về trang chi tiết truyện với đúng ID sản phẩm
                header("Location: index.php?controller=story&action=detail&id=" . $productId);
                exit();
            } else {
                die("Lỗi: Không thể lưu đánh giá.");
            }
        } else {
            // Nếu chưa đăng nhập, chuyển hướng về trang đăng nhập
            header("Location: index.php?controller=auth&action=login");
            exit();
        }
    }
}