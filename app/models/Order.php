<?php
require_once __DIR__ . '/Database.php';

class Order {
    /**
     * Tạo đơn hàng mới
     * Lưu tổng tiền thực tế (total) và số tiền đã giảm (discount)
     */
    public function create($userId, $total, $discount = 0) {
        try {
            $conn = Database::connect();
            // Đã cập nhật: Thêm cột 'discount' và sử dụng 'total' thay cho 'total_money'
            $sql = "INSERT INTO orders (user_id, total, discount, created_at, status) 
                    VALUES (:user_id, :total, :discount, NOW(), 'pending')";
            
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                'user_id'  => $userId,
                'total'    => $total,    // Tiền khách thực trả
                'discount' => $discount  // Tiền được giảm từ coupon
            ]);
            
            return $conn->lastInsertId();
        } catch (PDOException $e) {
            throw new Exception("Lỗi khi tạo đơn hàng: " . $e->getMessage());
        }
    }

    /**
     * Lưu chi tiết từng sản phẩm trong đơn hàng
     */
    public function createDetail($orderId, $productId, $quantity, $price) {
        try {
            $conn = Database::connect();
            $sql = "INSERT INTO order_details (order_id, product_id, quantity, price) 
                    VALUES (:order_id, :product_id, :quantity, :price)";
            $stmt = $conn->prepare($sql);
            return $stmt->execute([
                'order_id'   => $orderId,
                'product_id' => $productId,
                'quantity'   => $quantity,
                'price'      => $price
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Lấy thông tin chung của 1 đơn hàng theo ID (Dùng cho trang Order Detail)
     */
    public function getOrderById($id) {
        try {
            $conn = Database::connect();
            $stmt = $conn->prepare("SELECT * FROM orders WHERE id = :id");
            $stmt->execute(['id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }

    /**
     * Lấy danh sách sản phẩm trong một đơn hàng cụ thể
     */
    public function getOrderDetails($orderId) {
        try {
            $conn = Database::connect();
            $sql = "SELECT d.*, p.title, p.image 
                    FROM order_details d 
                    JOIN products p ON d.product_id = p.id 
                    WHERE d.order_id = :order_id";
            $stmt = $conn->prepare($sql);
            $stmt->execute(['order_id' => $orderId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Lấy danh sách đơn hàng cho Admin (Có tìm kiếm và lọc trạng thái)
     */
    public function getAll($search = null, $status = null) {
        try {
            $conn = Database::connect();
            $sql = "SELECT o.*, u.fullname 
                    FROM orders o 
                    JOIN users u ON o.user_id = u.id 
                    WHERE 1=1";
            $params = [];

            if (!empty($search)) {
                $sql .= " AND (o.id LIKE :search OR u.fullname LIKE :search)";
                $params['search'] = "%$search%";
            }

            if (!empty($status)) {
                $sql .= " AND o.status = :status";
                $params['status'] = $status;
            }

            $sql .= " ORDER BY o.created_at DESC";
            
            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Lấy lịch sử mua hàng của khách hàng thành viên
     */
    public function getOrdersByUserId($userId) {
        try {
            $conn = Database::connect();
            $sql = "SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC";
            $stmt = $conn->prepare($sql);
            $stmt->execute(['user_id' => $userId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Cập nhật trạng thái đơn hàng (Duyệt/Hủy/Hoàn thành)
     */
    public function updateStatus($orderId, $status) {
        try {
            $conn = Database::connect();
            $sql = "UPDATE orders SET status = :status WHERE id = :id";
            $stmt = $conn->prepare($sql);
            return $stmt->execute([
                'status' => $status,
                'id'     => $orderId
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * QUAN TRỌNG: Lấy doanh thu theo tháng phục vụ biểu đồ Dashboard
     * Tính toán dựa trên cột 'total' thực thu sau khi đã trừ giảm giá
     */
    public function getRevenueByMonth() {
        try {
            $conn = Database::connect();
            $sql = "SELECT MONTH(created_at) as month, SUM(total) as total 
                    FROM orders 
                    WHERE YEAR(created_at) = YEAR(CURDATE()) 
                    AND status = 'completed' 
                    GROUP BY MONTH(created_at) 
                    ORDER BY month ASC";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
}