<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="container my-5" style="min-height: 70vh;">
    <h2 class="fw-bold mb-4 text-uppercase" style="border-left: 5px solid #d4af37; padding-left: 15px;">
        Lịch sử đơn hàng
    </h2>
    
    <?php if (!empty($orders)): ?>
        <div class="table-responsive shadow-sm rounded">
            <table class="table table-hover align-middle border mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="py-3">Mã đơn</th>
                        <th class="py-3">Ngày đặt</th>
                        <th class="py-3">Tổng tiền</th>
                        <th class="py-3 text-center">Trạng thái</th>
                        <th class="py-3 text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td class="fw-bold text-primary">#<?= $order['id'] ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                        <td class="text-danger fw-bold">
                            <?= number_format($order['total'], 0, ',', '.') ?>đ
                        </td>
                        <td class="text-center">
                            <?php 
                            // Chuyển đổi trạng thái sang tiếng Việt và gán màu sắc
                            switch($order['status']) {
                                case 'pending':
                                    echo '<span class="badge bg-warning text-dark px-3 py-2">
                                            <i class="fas fa-clock me-1"></i> Chờ duyệt
                                          </span>';
                                    break;
                                case 'completed':
                                    echo '<span class="badge bg-success px-3 py-2">
                                            <i class="fas fa-check-circle me-1"></i> Hoàn thành
                                          </span>';
                                    break;
                                case 'cancelled':
                                    echo '<span class="badge bg-danger px-3 py-2">
                                            <i class="fas fa-times-circle me-1"></i> Đã hủy
                                          </span>';
                                    break;
                                default:
                                    echo '<span class="badge bg-secondary px-3 py-2">' . htmlspecialchars($order['status']) . '</span>';
                            }
                            ?>
                        </td>
                        <td class="text-center">
                            <a href="index.php?controller=order&action=details&id=<?= $order['id'] ?>" 
                               class="btn btn-sm btn-outline-primary px-3">
                                <i class="fas fa-eye me-1"></i> Xem chi tiết
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info py-4 text-center border-0 shadow-sm">
            <i class="fas fa-info-circle fa-2x mb-3"></i>
            <p class="mb-0">Bạn chưa có đơn hàng nào trong lịch sử mua sắm.</p>
            <a href="index.php?controller=story&action=list" class="btn btn-primary mt-3">Mua sắm ngay</a>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>