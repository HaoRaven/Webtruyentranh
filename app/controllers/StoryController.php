<?php
require_once 'app/models/Story.php';
require_once 'app/models/Review.php'; // Đã nạp để xử lý đánh giá người dùng

class StoryController {
    // Thuộc tính model dùng chung cho class
    private $model;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        // Khởi tạo model Story để sử dụng xuyên suốt các phương thức
        $this->model = new Story();
    }

    /**
     * ==========================================
     * TRANG QUẢN TRỊ (ADMIN)
     * ==========================================
     */

    // Danh sách truyện cho Admin (Hỗ trợ tìm kiếm)
    public function index() {
        $search = $_GET['search'] ?? null;
        $stories = $this->model->getAll($search);
        require_once 'app/views/admin/stories/index.php';
    }

    // Hiển thị form tạo truyện mới với danh sách thể loại
    public function create() {
        $db = Database::connect();
        $sql = "SELECT * FROM categories ORDER BY name ASC"; 
        $categories = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        require_once 'app/views/admin/stories/create.php';
    }

    // Xử lý lưu truyện mới và upload ảnh bìa
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $imageName = $_FILES['image']['name'] ?? '';
            if ($imageName) {
                // Lưu ảnh vào thư mục public/images/
                move_uploaded_file($_FILES['image']['tmp_name'], "public/images/" . $imageName);
            }

            $data = [
                'title'       => $_POST['title'],
                'price'       => $_POST['price'],
                'image'       => $imageName,
                'description' => $_POST['description'],
                'category_id' => $_POST['category_id']
            ];

            if ($this->model->insert($data)) {
                header("Location: index.php?controller=story&action=index");
                exit();
            }
        }
    }

    // Hiển thị form chỉnh sửa truyện theo ID
    public function edit() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $story = $this->model->getStoryById($id);
            $db = Database::connect();
            $categories = $db->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
            require_once 'app/views/admin/stories/edit.php';
        }
    }

    // Cập nhật thông tin truyện và xử lý thay đổi ảnh bìa
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $oldStory = $this->model->getStoryById($id);
            $imageName = $oldStory['image']; // Giữ ảnh cũ nếu không upload ảnh mới

            if (!empty($_FILES['image']['name'])) {
                $imageName = $_FILES['image']['name'];
                move_uploaded_file($_FILES['image']['tmp_name'], "public/images/" . $imageName);
            }

            $data = [
                'id'          => $id,
                'title'       => $_POST['title'],
                'price'       => $_POST['price'],
                'image'       => $imageName,
                'description' => $_POST['description'],
                'category_id' => $_POST['category_id']
            ];

            if ($this->model->update($data)) {
                header("Location: index.php?controller=story&action=index");
                exit();
            }
        }
    }

    // Xóa truyện khỏi hệ thống
    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id && $this->model->delete($id)) {
            header("Location: index.php?controller=story&action=index");
            exit();
        }
    }

    /**
     * ==========================================
     * TRANG NGƯỜI DÙNG (CLIENT)
     * ==========================================
     */

    // Hiển thị danh sách truyện ngoài trang chủ (Hỗ trợ tìm kiếm theo keyword)
    public function list() {
        $keyword = $_GET['keyword'] ?? '';
        $stories = (!empty($keyword)) ? $this->model->searchStories($keyword) : $this->model->getAllStories();
        require_once 'app/views/home/products.php'; 
    }

    /**
     * Trang chi tiết truyện & Hiển thị đánh giá
     * Đã cập nhật: Lấy thêm thống kê sao trung bình
     */
    public function detail() {
        $id = $_GET['id'] ?? null;
        
        if ($id) {
            // 1. Lấy thông tin chi tiết bộ truyện từ Model Story
            $story = $this->model->getById($id);
            
            if ($story) {
                // 2. Khởi tạo Model Review để lấy dữ liệu đánh giá
                $reviewModel = new Review();
                
                // Lấy danh sách bình luận chi tiết
                $reviews = $reviewModel->getByProductId($id);
                
                // Lấy điểm trung bình và tổng lượt đánh giá (Rating Stats)
                $ratingStats = $reviewModel->getRatingStats($id);
                
                // 3. Nạp view hiển thị chi tiết truyện kèm các đánh giá
                require_once 'app/views/home/detail.php'; // Change from story_details.php to detail.php
            } else {
                echo "<div class='alert alert-danger'>Không tìm thấy bộ truyện yêu cầu!</div>";
            }
        } else {
            header("Location: index.php");
        }
    }
}