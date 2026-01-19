<?php
require_once __DIR__ . '/Database.php';

class Category {
    // Lấy danh sách thể loại (Có hỗ trợ tìm kiếm và sắp xếp A-Z)
    public function getAll($keyword = null) {
        $conn = Database::connect();
        $sql = "SELECT * FROM categories";
        
        // Thêm điều kiện lọc nếu có từ khóa tìm kiếm
        if ($keyword) {
            $sql .= " WHERE name LIKE :keyword";
        }
        
        // Sắp xếp theo bảng chữ cái A-Z
        $sql .= " ORDER BY name ASC";
        
        $stmt = $conn->prepare($sql);
        
        if ($keyword) {
            $stmt->execute(['keyword' => "%$keyword%"]);
        } else {
            $stmt->execute();
        }
        
        // Luôn trả về dữ liệu để tránh lỗi "void" ở Controller
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Kiểm tra tên tồn tại (để chống trùng lặp dữ liệu)
    public function checkExists($name) {
        $conn = Database::connect();
        $sql = "SELECT COUNT(*) FROM categories WHERE name = :name";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['name' => $name]);
        return $stmt->fetchColumn() > 0;
    }

    // Thêm thể loại mới (Có kiểm tra trùng)
    public function insert($name) {
        if ($this->checkExists($name)) {
            return false;
        }

        $conn = Database::connect();
        $sql = "INSERT INTO categories (name) VALUES (:name)";
        $stmt = $conn->prepare($sql);
        return $stmt->execute(['name' => $name]);
    }

    // Xóa thể loại
    public function delete($id) {
        $conn = Database::connect();
        $sql = "DELETE FROM categories WHERE id = :id";
        $stmt = $conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    // Lấy 1 thể loại theo ID để sửa
    public function getById($id) {
        $conn = Database::connect();
        $sql = "SELECT * FROM categories WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Cập nhật thể loại
    public function update($id, $name) {
        $conn = Database::connect();
        $sql = "UPDATE categories SET name = :name WHERE id = :id";
        $stmt = $conn->prepare($sql);
        return $stmt->execute(['id' => $id, 'name' => $name]);
    }
}