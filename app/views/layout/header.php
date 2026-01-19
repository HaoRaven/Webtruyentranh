<?php 
// Đảm bảo session luôn được khởi tạo để lấy số lượng giỏ hàng
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Đếm số lượng loại sản phẩm trong giỏ hàng
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Truyện TQ - Thế giới truyện tranh Trung Quốc</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --nav-bg: #1a1a1a;
            --gold-accent: #d4af37;
            --hover-red: #8b0000;
        }

        .navbar-custom {
            background-color: var(--nav-bg);
            border-bottom: 2px solid var(--gold-accent);
            padding: 12px 0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5);
        }

        .navbar-brand {
            font-family: 'Georgia', serif;
            font-weight: bold;
            font-size: 1.6rem;
            color: var(--gold-accent) !important;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
        }

        .nav-link {
            color: #ffffff !important;
            font-weight: 500;
            margin: 0 10px;
            transition: all 0.3s ease;
            position: relative;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background-color: var(--gold-accent);
            transition: width 0.3s ease;
        }

        .nav-link:hover {
            color: var(--gold-accent) !important;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .btn-auth {
            background-color: transparent;
            border: 1px solid var(--gold-accent);
            color: var(--gold-accent) !important;
            border-radius: 0;
            padding: 6px 20px;
            transition: 0.3s;
        }

        .btn-auth:hover {
            background-color: var(--gold-accent);
            color: #000 !important;
        }

        .cart-icon {
            position: relative;
            display: inline-block;
        }

        .cart-badge {
            position: absolute;
            top: -8px;
            right: -10px;
            background-color: var(--hover-red);
            color: white;
            font-size: 0.7rem;
            border-radius: 50%;
            padding: 2px 6px;
            font-weight: bold;
            line-height: 1;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <span class="fs-3 me-2">❄️</span> TRUYỆN TQ
        </a>

        <button class="navbar-toggler btn-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
        <li class="nav-item">
            <a class="nav-link" href="index.php"><i class="fas fa-home me-1"></i> Trang chủ</a>
        </li>
        
        <li class="nav-item">
            <a class="nav-link" href="index.php?controller=story&action=list">
                <i class="fas fa-book-open me-1"></i> Sản phẩm
            </a>
        </li>

        <?php if(isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
            <li class="nav-item">
                <a class="nav-link text-warning fw-bold" href="index.php?controller=admin&action=overview">
                    <i class="fas fa-tasks me-1"></i> QUẢN TRỊ TRUYỆN
                </a>
            </li>
        <?php endif; ?>

        

        <li class="nav-item">
            <a class="nav-link" href="index.php?controller=chat&action=index">
                <i class="fas fa-users me-1"></i> CỘNG ĐỒNG
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#"><i class="fas fa-user-friends me-1"></i> Hội viên</a>
        </li>
    </ul>

            <div class="d-flex align-items-center">
                <a href="index.php?controller=cart&action=index" class="nav-link cart-icon me-4">
                    <i class="fas fa-shopping-basket fs-5"></i>
                    <span class="cart-badge"><?= $cart_count ?></span>
                </a>
                
                <?php if(isset($_SESSION['user'])): ?>
                    <div class="dropdown">
                        <a class="btn-auth dropdown-toggle text-decoration-none" href="#" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i> <?= htmlspecialchars($_SESSION['user']['fullname']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark shadow">
                            
                            <?php if($_SESSION['user']['role'] == 'admin'): ?>
                                <li><a class="dropdown-item" href="index.php?controller=admin&action=dashboard">
                                    <i class="fas fa-user-shield me-2"></i>Quản trị
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                            <?php endif; ?>

                            <li>
                                <a class="dropdown-item py-2" href="index.php?controller=order&action=history">
                                    <i class="fas fa-history me-2 text-warning"></i> Lịch sử mua
                                </a>
                            </li>
                            <li><a class="dropdown-item" href="index.php?controller=auth&action=logout">
                                <i class="fas fa-sign-out-alt me-2"></i>Đăng xuất
                            </a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="index.php?controller=auth&action=login" class="btn btn-auth">
                        <i class="fas fa-sign-in-alt me-1"></i> Đăng nhập
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
