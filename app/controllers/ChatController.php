<?php
require_once 'app/models/Chat.php';

class ChatController {
    private $model;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->model = new Chat();
    }

    public function index() {
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?controller=auth&action=login");
            exit();
        }

        $user = $_SESSION['user'];
        $groupRooms = $this->model->getGroupRooms();
        $adminRoomsList = [];
        $adminRoom = null;

        if ($user['role'] === 'admin') {
            // Lấy tất cả phòng Admin nhưng lọc bỏ phòng của chính Admin hiện tại
            $allRooms = $this->model->getAllAdminRooms();
            foreach ($allRooms as $room) {
                if ($room['user_id'] != $user['id']) {
                    $adminRoomsList[] = $room;
                }
            }
        } else {
            // Người dùng thường: Lấy hoặc tạo phòng hỗ trợ duy nhất
            $adminRoom = $this->model->getOrCreateAdminRoom($user['id'], $user['fullname']);
        }

        $roomId = $_GET['room_id'] ?? ($adminRoom ? $adminRoom['id'] : ($adminRoomsList[0]['id'] ?? null));
        $messages = $roomId ? $this->model->getMessages($roomId) : [];

        require_once 'app/views/home/chat.php';
    }

    public function send() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user'])) {
            $roomId = $_POST['room_id'];
            $userId = $_SESSION['user']['id'];
            $message = trim($_POST['message']);

            if (!empty($message)) {
                $this->model->sendMessage($roomId, $userId, htmlspecialchars($message));
            }

            header("Location: index.php?controller=chat&action=index&room_id=" . $roomId);
            exit(); 
        }
    }

    public function createGroup() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['group_name'])) {
            $groupName = htmlspecialchars(trim($_POST['group_name']));
            $this->model->createGroup($groupName);
            header("Location: index.php?controller=chat&action=index");
            exit();
        }
    }
}