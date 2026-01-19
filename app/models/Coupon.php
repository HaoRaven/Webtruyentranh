<?php
require_once __DIR__ . '/Database.php';

class Coupon {
    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    // Lấy toàn bộ danh sách mã giảm giá
    public function getAll() {
        $sql = "SELECT * FROM coupons ORDER BY id DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Kiểm tra mã giảm giá khi khách hàng nhập vào
    public function checkCoupon($code) {
        $sql = "SELECT * FROM coupons 
                WHERE code = :code 
                AND expiry_date >= CURDATE() 
                AND used_count < usage_limit 
                AND status = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['code' => $code]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Thêm mã giảm giá mới
    public function insert($data) {
        $sql = "INSERT INTO coupons (code, discount_value, discount_type, expiry_date, usage_limit, status) 
                VALUES (:code, :value, :type, :expiry, :limit, 1)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    // Cập nhật số lần sử dụng sau khi đơn hàng hoàn tất
    public function updateUsedCount($code) {
        $sql = "UPDATE coupons SET used_count = used_count + 1 WHERE code = :code";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['code' => $code]);
    }

    // Xóa mã giảm giá
    public function delete($id) {
        $sql = "DELETE FROM coupons WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}