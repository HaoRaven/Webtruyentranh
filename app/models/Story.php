<?php
require_once __DIR__ . '/Database.php';

class Story {
    private $db;

    public function __construct() {
        $this->db = new Database(); 
    }   

    /**
     * Lấy danh sách truyện cho trang quản trị (Admin)
     * Hỗ trợ tìm kiếm và sắp xếp theo bảng chữ cái A-Z
     */
    public function getAll($search = null) {
        $conn = Database::connect();
        // Sử dụng bảng 'products' theo database của bạn
        $sql = "SELECT s.*, c.name as category_name 
                FROM products s 
                LEFT JOIN categories c ON s.category_id = c.id";
        
        $params = [];
        if (!empty($search)) {
            $sql .= " WHERE s.title LIKE :search OR s.description LIKE :search";
            $params['search'] = "%$search%";
        }
        
        // Sắp xếp theo bảng chữ cái A-Z
        $sql .= " ORDER BY s.title ASC";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy toàn bộ danh sách truyện cho trang chủ (Client)
     */
    public function getAllStories() {
        try {
            $conn = Database::connect();
            $sql = "SELECT s.*, c.name as category_name 
                    FROM products s 
                    LEFT JOIN categories c ON s.category_id = c.id 
                    ORDER BY s.id DESC";
            $stmt = $conn->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Tìm kiếm truyện cho trang Client
     */
    public function searchStories($keyword) {
        $conn = Database::connect();
        $sql = "SELECT * FROM products WHERE title LIKE :keyword ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['keyword' => '%' . $keyword . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Thêm truyện mới
     */
    public function insert($data) {
        $conn = Database::connect();
        $sql = "INSERT INTO products (title, price, image, description, category_id) 
                VALUES (:title, :price, :image, :description, :category_id)";
        
        $stmt = $conn->prepare($sql);
        return $stmt->execute([
            'title'       => $data['title'],
            'price'       => $data['price'],
            'image'       => $data['image'],
            'description' => $data['description'],
            'category_id' => $data['category_id']
        ]);
    }

    /**
     * Lấy thông tin 1 truyện theo ID để sửa hoặc xem chi tiết
     */
    public function getStoryById($id) {
        $conn = Database::connect();
        $sql = "SELECT * FROM products WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Cập nhật thông tin truyện
     */
    public function update($data) {
        $conn = Database::connect();
        $sql = "UPDATE products SET 
                title = :title, 
                price = :price, 
                image = :image, 
                description = :description, 
                category_id = :category_id 
                WHERE id = :id";
        
        $stmt = $conn->prepare($sql);
        return $stmt->execute($data);
    }

    /**
     * Xóa truyện
     */
    public function delete($id) {
        $conn = Database::connect();
        $sql = "DELETE FROM products WHERE id = :id";
        $stmt = $conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
    
    /**
 * Lấy danh sách truyện theo ID thể loại
 */
    public function getStoriesByCategory($categoryId) {
        try {
            $conn = Database::connect();
            // Đảm bảo sử dụng bảng 'products' để tránh lỗi Table not found
            $sql = "SELECT s.*, c.name as category_name 
                    FROM products s 
                    LEFT JOIN categories c ON s.category_id = c.id 
                    WHERE s.category_id = :category_id 
                    ORDER BY s.id DESC";
                    
            $stmt = $conn->prepare($sql);
            $stmt->execute(['category_id' => $categoryId]);
            
            // Trả về kết quả dưới dạng mảng
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function getById($id) {
        $conn = Database::connect();
        $sql = "SELECT s.*, c.name as category_name 
                FROM products s 
                LEFT JOIN categories c ON s.category_id = c.id 
                WHERE s.id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}