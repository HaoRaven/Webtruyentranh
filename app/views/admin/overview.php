<?php require_once __DIR__ . '/../layout/admin_header.php'; ?>

<style>
    /* Làm cho card có độ cao bằng nhau và thêm hiệu ứng hover */
    .admin-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 15px !important;
        overflow: hidden;
    }
    .admin-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
    }
    .bg-purple { background-color: #6f42c1 !important; color: white !important; }
    
    /* Màu Gradient cho Dashboard Thống kê */
    .bg-gradient-custom { 
        background: linear-gradient(45deg, #20c997, #0dcaf0) !important; 
        color: white !important; 
    }

    /* MÀU GRADIENT MỚI CHO Ô CỘNG ĐỒNG */
    .bg-gradient-community { 
        background: linear-gradient(45deg, #f093fb 0%, #f5576c 100%) !important; 
        color: white !important; 
    }

    /* Đảm bảo icon không bị méo */
    .card-body i { min-width: 60px; text-align: center; }
</style>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2 fw-bold"><i class="fas fa-th-large me-2"></i>Tổng quan quản trị</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <span class="badge bg-dark p-2 rounded-pill">Admin: <?= htmlspecialchars($_SESSION['user']['fullname']) ?></span>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-4 mb-4">
        <div class="card admin-card bg-primary text-white shadow border-0 h-100">
            <div class="card-body d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="card-title fw-bold">Truyện Tranh</h5>
                        <p class="card-text small opacity-75">Quản lý nội dung và danh mục truyện tranh hệ thống.</p>
                    </div>
                    <i class="fas fa-book fa-3x opacity-50"></i>
                </div>
            </div>
            <a href="index.php?controller=story&action=index" class="card-footer text-white d-flex align-items-center justify-content-between small text-decoration-none">
                <span>Xem danh sách truyện</span> <i class="fas fa-angle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card admin-card bg-success text-white shadow border-0 h-100">
            <div class="card-body d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="card-title fw-bold">Đơn hàng</h5>
                        <p class="card-text small opacity-75">Theo dõi và xử lý các giao dịch từ khách hàng.</p>
                    </div>
                    <i class="fas fa-shopping-basket fa-3x opacity-50"></i>
                </div>
            </div>
            <a href="index.php?controller=order&action=adminIndex" class="card-footer text-white d-flex align-items-center justify-content-between small text-decoration-none">
                <span>Xem tất cả người đặt hàng</span> <i class="fas fa-angle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card admin-card bg-warning text-dark shadow border-0 h-100">
            <div class="card-body d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="card-title fw-bold text-dark">Người dùng</h5>
                        <p class="card-text small text-dark opacity-75">Quản lý và phân quyền thành viên hệ thống.</p>
                    </div>
                    <i class="fas fa-user-shield fa-3x opacity-50 text-dark"></i>
                </div>
            </div>
            <a href="index.php?controller=user&action=index" class="card-footer text-dark d-flex align-items-center justify-content-between small text-decoration-none border-top border-dark border-opacity-10">
                <span>Quản lý thành viên</span> <i class="fas fa-angle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card admin-card bg-purple text-white shadow border-0 h-100">
            <div class="card-body d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="card-title fw-bold text-white">Thể Loại</h5>
                        <p class="card-text small text-white opacity-75">Quản lý các danh mục phân loại truyện.</p>
                    </div>
                    <i class="fas fa-list fa-3x opacity-50 text-white"></i>
                </div>
            </div>
            <a href="index.php?controller=category&action=index" class="card-footer text-white d-flex align-items-center justify-content-between small text-decoration-none">
                <span>Quản lý thể loại</span> <i class="fas fa-angle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card admin-card bg-danger text-white shadow border-0 h-100">
            <div class="card-body d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="card-title fw-bold">Mã Giảm Giá</h5>
                        <p class="card-text small opacity-75">Tạo và quản lý các chương trình ưu đãi.</p>
                    </div>
                    <i class="fas fa-ticket-alt fa-3x opacity-50"></i>
                </div>
            </div>
            <a href="index.php?controller=coupon&action=adminIndex" class="card-footer text-white d-flex align-items-center justify-content-between small text-decoration-none">
                <span>Thiết lập ưu đãi</span> <i class="fas fa-angle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card admin-card bg-gradient-custom text-white shadow border-0 h-100">
            <div class="card-body d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="card-title fw-bold">Báo cáo & Thống kê</h5>
                        <p class="card-text small opacity-75">Xem doanh thu và biểu đồ hoạt động hệ thống.</p>
                    </div>
                    <i class="fas fa-chart-line fa-3x opacity-50"></i>
                </div>
            </div>
            <a href="index.php?controller=admin&action=dashboard" class="card-footer text-white d-flex align-items-center justify-content-between small text-decoration-none border-top border-white border-opacity-10">
                <span>Xem chi tiết báo cáo</span> <i class="fas fa-angle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card admin-card bg-gradient-community text-white shadow border-0 h-100">
            <div class="card-body d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="card-title fw-bold">Cộng đồng</h5>
                        <p class="card-text small opacity-75">Quản lý các phòng chat và hỗ trợ khách hàng.</p>
                    </div>
                    <i class="fas fa-users fa-3x opacity-50"></i>
                </div>
            </div>
            <a href="index.php?controller=chat&action=index" class="card-footer text-white d-flex align-items-center justify-content-between small text-decoration-none border-top border-white border-opacity-10">
                <span>Quản lý kênh thảo luận</span> <i class="fas fa-angle-right"></i>
            </a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/admin_footer.php'; ?>