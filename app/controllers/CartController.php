<?php
require_once 'app/models/Story.php';

class CartController {
    public function __construct() {
        // Khởi tạo session nếu chưa có
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Hiển thị giao diện giỏ hàng
     */
    public function index() {
        $cart = $_SESSION['cart'] ?? [];
        require_once 'app/views/home/cart.php';
    }

    /**
     * Thêm sản phẩm vào giỏ hàng
     */
    public function add() {
        $id = $_GET['id'] ?? null;
        
        if ($id) {
            $storyModel = new Story();
            $story = $storyModel->getStoryById($id);

            if ($story) {
                // Khởi tạo mảng giỏ hàng nếu chưa tồn tại
                if (!isset($_SESSION['cart'])) {
                    $_SESSION['cart'] = [];
                }

                // Nếu sản phẩm đã có trong giỏ, tăng số lượng thêm 1
                if (isset($_SESSION['cart'][$id])) {
                    $_SESSION['cart'][$id]['quantity']++;
                } else {
                    // Nếu sản phẩm chưa có, thêm mới với số lượng là 1
                    $_SESSION['cart'][$id] = [
                        'title'    => $story['title'],
                        'price'    => $story['price'],
                        'image'    => $story['image'],
                        'quantity' => 1
                    ];
                }
            }
        }
        
        // Chuyển hướng về trang giỏ hàng và ngắt thực thi ngay lập tức
        header("Location: index.php?controller=cart&action=index");
        exit(); 
    }

    /**
     * Xóa một sản phẩm khỏi giỏ hàng
     */
    public function delete() {
        $id = $_GET['id'] ?? null;
        
        if ($id && isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        
        // Chuyển hướng về trang giỏ hàng và ngắt thực thi ngay lập tức
        header("Location: index.php?controller=cart&action=index");
        exit();
    }

    /**
     * (Tùy chọn) Xóa toàn bộ giỏ hàng
     */
    public function clear() {
        if (isset($_SESSION['cart'])) {
            unset($_SESSION['cart']);
        }
        header("Location: index.php?controller=cart&action=index");
        exit();
    }
}