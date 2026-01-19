<?php require_once __DIR__ . '/../layout/admin_header.php'; ?>

<style>
    .stat-card { transition: all 0.3s ease; border: none; }
    .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
    .bg-light-primary { background-color: #e7f1ff; color: #0d6efd; }
    .bg-light-success { background-color: #e9f7ef; color: #198754; }
    .bg-light-warning { background-color: #fff9e6; color: #ffc107; }
    .bg-light-info { background-color: #f0faff; color: #0dcaf0; }
    .icon-box { width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; border-radius: 12px; }
</style>

<div class="container-fluid px-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <div>
            <h2 class="fw-bold text-dark mb-0">
                <i class="fas fa-chart-pie me-2 text-primary"></i>Phân Tích Kinh Doanh
            </h2>
            <p class="text-muted mb-0 small">Theo dõi doanh thu và hoạt động hệ thống năm 2025</p>
        </div>
        <a href="index.php?controller=admin&action=overview" class="btn btn-outline-secondary shadow-sm rounded-pill px-4">
            <i class="fas fa-th-large me-1"></i> Quay lại Overview
        </a>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-light-primary">
                        <i class="fas fa-shopping-cart fa-lg"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0 small fw-bold text-uppercase">Lượt bán hàng</p>
                        <h3 class="fw-bold mb-0"><?= number_format($totalOrders) ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-light-warning">
                        <i class="fas fa-users fa-lg"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0 small fw-bold text-uppercase">Khách hàng</p>
                        <h3 class="fw-bold mb-0"><?= number_format($totalUsers) ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-light-success">
                        <i class="fas fa-book fa-lg"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0 small fw-bold text-uppercase">Tổng truyện</p>
                        <h3 class="fw-bold mb-0"><?= number_format($totalStories) ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-light-info">
                        <i class="fas fa-wallet fa-lg"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0 small fw-bold text-uppercase">Doanh thu năm</p>
                        <h3 class="fw-bold mb-0 text-success"><?= number_format(array_sum(explode(',', $chartData))) ?>đ</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-white py-3 border-0">
            <h5 class="mb-0 fw-bold"><i class="fas fa-chart-line me-2 text-primary"></i>Biểu đồ tăng trưởng doanh thu</h5>
        </div>
        <div class="card-body p-4">
            <canvas id="revenueChart" style="max-height: 400px; width: 100%;"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');
    
    // Tạo gradient cho biểu đồ
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(212, 175, 55, 0.4)');
    gradient.addColorStop(1, 'rgba(212, 175, 55, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'],
            datasets: [{
                label: 'Doanh thu (VNĐ)',
                data: [<?= $chartData ?>], 
                borderColor: '#D4AF37', 
                backgroundColor: gradient,
                borderWidth: 4,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#D4AF37',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1a1a1a',
                    padding: 12,
                    titleFont: { size: 14 },
                    callbacks: {
                        label: function(context) {
                            return 'Doanh thu: ' + context.parsed.y.toLocaleString('vi-VN') + ' đ';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f0f0f0' },
                    ticks: {
                        callback: function(value) {
                            if (value >= 1000000) return (value / 1000000) + 'M';
                            return value.toLocaleString('vi-VN');
                        }
                    }
                },
                x: { grid: { display: false } }
            }
        }
    });
</script>

<?php require_once __DIR__ . '/../layout/admin_footer.php'; ?>