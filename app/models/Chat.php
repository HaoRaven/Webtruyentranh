<?php
require_once __DIR__ . '/Database.php';

class Chat {
    private $db;
    public function __construct() { $this->db = Database::connect(); }

    public function getOrCreateAdminRoom($userId, $fullname) {
        $sql = "SELECT * FROM chat_rooms WHERE user_id = ? AND type = 'admin' LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        $room = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$room) {
            $roomName = "Hỗ trợ mua hàng: " . $fullname;
            $this->db->prepare("INSERT INTO chat_rooms (name, type, user_id) VALUES (?, 'admin', ?)")
                     ->execute([$roomName, $userId]);
            return $this->getOrCreateAdminRoom($userId, $fullname);
        }
        return $room;
    }

    public function getAllAdminRooms() {
        return $this->db->query("SELECT * FROM chat_rooms WHERE type = 'admin' ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getGroupRooms() {
        return $this->db->query("SELECT * FROM chat_rooms WHERE type = 'group' ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createGroup($name) {
        $stmt = $this->db->prepare("INSERT INTO chat_rooms (name, type) VALUES (?, 'group')");
        return $stmt->execute([$name]);
    }

    public function getMessages($roomId) {
        $sql = "SELECT m.*, u.fullname FROM chat_messages m JOIN users u ON m.user_id = u.id 
                WHERE m.room_id = ? ORDER BY m.created_at ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$roomId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function sendMessage($roomId, $userId, $message) {
        return $this->db->prepare("INSERT INTO chat_messages (room_id, user_id, message) VALUES (?, ?, ?)")
                        ->execute([$roomId, $userId, $message]);
    }
}