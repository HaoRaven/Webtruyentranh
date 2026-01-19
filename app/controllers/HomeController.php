<?php
require_once 'app/models/Story.php';

class HomeController {
    private $storyModel;

    public function __construct() {
        // Khởi tạo model một lần duy nhất
        $this->storyModel = new Story();
    }

    public function index() {
        // Lấy category_id từ URL nếu người dùng nhấn vào các nút thể loại
        $categoryId = $_GET['category_id'] ?? null;
        
        if ($categoryId) {
            // Gọi phương thức vừa mới bổ sung ở bước 1
            $stories = $this->storyModel->getStoriesByCategory($categoryId);
        } else {
            // Mặc định hiển thị tất cả truyện
            $stories = $this->storyModel->getAllStories();
        }

        require_once 'app/views/home/index.php';
    }
}