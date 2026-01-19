<?php
class Database
{
    private $conn;

    // Sửa lỗi cho User.php (Database::connect)
    public static function connect()
    {
        try {
            $conn = new PDO(
                "mysql:host=localhost;dbname=webtruyentranh;charset=utf8",
                "root",
                ""
            );
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conn;
        } catch (PDOException $e) {
            die("Lỗi kết nối DB: " . $e->getMessage());
        }
    }

    public function __construct()
    {
        $this->conn = self::connect();
    }

    // Sửa lỗi cho Story.php ($this->db->query)
    public function query($sql)
    {
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}