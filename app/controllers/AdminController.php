<?php
// Nạp các Model cần thiết để lấy dữ liệu thực tế
require_once 'app/models/Order.php';
require_once 'app/models/Story.php';
require_once 'app/models/User.php';

class AdminController
{
    /**
     * 1. Trang Tổng quan (Overview)
     * Hiển thị các nút bấm điều hướng nhanh
     */
    public function overview()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->checkAdmin(); // Kiểm tra quyền truy cập

        require_once __DIR__ . '/../views/admin/overview.php';
    }

    /**
     * 2. Trang Số liệu (Dashboard)
     * Hiển thị biểu đồ doanh thu và các con số thống kê
     */
    public function dashboard()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->checkAdmin();

        $orderModel = new Order();
        $storyModel = new Story();
        $userModel  = new User();

        // Lấy dữ liệu biểu đồ doanh thu theo tháng
        $revenueData = $orderModel->getRevenueByMonth();
        $months = array_fill(1, 12, 0);
        foreach ($revenueData as $data) {
            $months[(int)$data['month']] = (float)$data['total'];
        }
        $chartData = implode(',', $months);

        // Lấy các con số tổng quát để hiển thị lên các thẻ (Cards)
        $totalOrders  = count($orderModel->getAll()); 
        $totalStories = count($storyModel->getAllStories());
        $totalUsers   = count($userModel->getAll());

        require_once __DIR__ . '/../views/admin/dashboard.php';
    }

    /**
     * Hàm dùng chung để kiểm tra quyền Admin
     */
    private function checkAdmin()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header("Location: index.php?controller=auth&action=login");
            exit;
        }
    }
}