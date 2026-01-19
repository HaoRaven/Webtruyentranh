<?php
require_once 'app/models/Category.php';

class CategoryController {
    private $model;

    public function __construct() {
        $this->model = new Category();
    }

    // Hiển thị danh sách thể loại
    public function index() {
        // 1. Lấy từ khóa tìm kiếm từ thanh công cụ
        $search = $_GET['search'] ?? null;
        
        // 2. Khởi tạo model và gọi hàm getAll với tham số tìm kiếm
        $categoryModel = new Category();
        $categories = $categoryModel->getAll($search);
        
        // 3. Truyền dữ liệu sang View
        require_once 'app/views/admin/categories/index.php';
    }
    // Xử lý thêm mới
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $this->model->insert($name);
            header("Location: index.php?controller=category&action=index");
        }
    }

    // Xử lý xóa
    public function delete() {
        $id = $_GET['id'];
        $this->model->delete($id);
        header("Location: index.php?controller=category&action=index");
    }

    // Xử lý cập nhật
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update($_POST['id'], $_POST['name']);
            header("Location: index.php?controller=category&action=index");
        }
    }
}