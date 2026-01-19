<?php
require_once __DIR__ . '/Database.php';

class Review {
    private $db;

    public function __construct() { 
        $this->db = Database::connect(); 
    }

    /**
     * Lưu đánh giá mới vào bảng reviews
     */
    public function create($pId, $uId, $rating, $comment) {
        $sql = "INSERT INTO reviews (product_id, user_id, rating, comment, created_at) 
                VALUES (?, ?, ?, ?, NOW())";
        $stmt = $this->db->prepare($sql);
        // Bảo vệ dữ liệu comment bằng htmlspecialchars trước khi lưu nếu cần, 
        // hoặc xử lý ở Controller
        return $stmt->execute([$pId, $uId, $rating, $comment]);
    }

    /**
     * Lấy danh sách đánh giá kèm tên người dùng để hiển thị ở trang chi tiết
     */
    public function getByProductId($pId) {
        $sql = "SELECT r.*, u.fullname FROM reviews r 
                JOIN users u ON r.user_id = u.id 
                WHERE r.product_id = ? 
                ORDER BY r.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$pId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * TÍNH NĂNG MỚI: Tính điểm trung bình và tổng lượt đánh giá
     * Giúp hiển thị số sao tổng quát cho bộ truyện
     */
    public function getRatingStats($pId) {
        $sql = "SELECT AVG(rating) as avg_rating, COUNT(id) as total_reviews 
                FROM reviews 
                WHERE product_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$pId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}