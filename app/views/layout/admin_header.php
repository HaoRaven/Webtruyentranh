<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Hệ thống quản lý</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { 
            min-height: 100vh; 
            background: #212529; 
            color: white; 
            padding-top: 20px;
            position: fixed; /* Giữ sidebar cố định khi cuộn trang */
            width: inherit;
        }
        .sidebar a { 
            color: rgba(255,255,255,0.8); 
            text-decoration: none; 
            padding: 12px 20px; 
            display: block; 
            transition: 0.3s;
        }
        .sidebar a:hover { 
            background: #343a40; 
            color: #D4AF37; /* Màu vàng Gold khi hover */
        }
        /* Class active để đánh dấu trang hiện tại */
        .sidebar a.active { 
            background: #D4AF37; 
            color: #000 !important; 
            font-weight: bold; 
        }
        .main-content { padding: 20px; }
        .home-link { border-bottom: 1px solid #444; margin-bottom: 10px; }
    </style>
</head>
<body>
<?php 
// Lấy controller hiện tại để active menu tự động
$current_controller = $_GET['controller'] ?? 'admin';
$current_action = $_GET['action'] ?? '';
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 d-none d-md-block sidebar px-0">
            <h4 class="text-center mb-4 fw-bold" style="color: #D4AF37;">Truyện TQ</h4>
            
            <a href="index.php" class="home-link">
                <i class="fas fa-home me-2"></i> Trang chủ Web
            </a>
            
            <a href="index.php?controller=admin&action=overview" class="<?= ($current_action == 'overview') ? 'active' : '' ?>">
                <i class="fas fa-th-large me-2"></i> Tổng Quan
            </a>
            
            <a href="index.php?controller=admin&action=dashboard" class="<?= ($current_action == 'dashboard') ? 'active' : '' ?>">
                <i class="fas fa-chart-line me-2"></i> Dashboard
            </a>
            
            <a href="index.php?controller=story&action=index" class="<?= ($current_controller == 'story') ? 'active' : '' ?>">
                <i class="fas fa-book me-2"></i> Quản lý truyện
            </a>
            
            <a href="index.php?controller=category&action=index" class="<?= ($current_controller == 'category') ? 'active' : '' ?>">
                <i class="fas fa-list me-2"></i> Quản lý thể loại
            </a>
            
            <a href="index.php?controller=order&action=adminIndex" class="<?= ($current_controller == 'order') ? 'active' : '' ?>">
                 <i class="fas fa-shopping-cart me-2"></i> Đơn hàng
            </a>
            
            <a href="index.php?controller=coupon&action=adminIndex" class="<?= ($current_controller == 'coupon') ? 'active' : '' ?>">
                <i class="fas fa-ticket-alt me-2"></i> Mã Giảm Giá
            </a>
            
            <a href="index.php?controller=user&action=index" class="<?= ($current_controller == 'user') ? 'active' : '' ?>">
                <i class="fas fa-users me-2"></i> Người dùng
            </a>

            <a href="index.php?controller=chat&action=index" class="<?= ($current_controller == 'chat') ? 'active' : '' ?>">
                <i class="fas fa-comments me-2"></i> Cộng đồng
            </a>

            <hr class="mx-3 bg-secondary">
            
            <a href="index.php?controller=auth&action=logout" class="text-danger">
                <i class="fas fa-sign-out-alt me-2"></i> Đăng xuất
            </a>
        </div>

        <div class="col-md-10 offset-md-2 main-content">