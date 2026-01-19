<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="container my-5" style="min-height: 70vh;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-uppercase border-start border-4 border-warning ps-3">
            Chi tiết đơn hàng #<?= htmlspecialchars($order['id'] ?? $_GET['id']) ?>
        </h2>
        <a href="index.php?controller=order&action=history" class="btn btn-outline-secondary">
            <i class="fas fa-reply me-1"></i> Quay lại lịch sử
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4 py-3">Sản phẩm</th>
                                    <th>Giá</th>
                                    <th class="text-center">Số lượng</th>
                                    <th class="text-end pe-4">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $subtotalOrder = 0;
                                foreach ($orderDetails as $item): 
                                    $itemTotal = $item['price'] * $item['quantity'];
                                    $subtotalOrder += $itemTotal;
                                ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center py-2">
                                            <img src="/Webtruyentranh/public/images/<?= $item['image'] ?>" 
                                                 width="70" class="rounded shadow-sm me-3 border">
                                            <div>
                                                <span class="fw-bold d-block"><?= htmlspecialchars($item['title']) ?></span>
                                                <small class="text-muted">Mã SP: #<?= $item['product_id'] ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= number_format($item['price'], 0, ',', '.') ?>đ</td>
                                    <td class="text-center"><?= $item['quantity'] ?></td>
                                    <td class="text-end pe-4 fw-bold">
                                        <?= number_format($itemTotal, 0, ',', '.') ?>đ
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 fw-bold">
                    <i class="fas fa-info-circle me-2 text-warning"></i>Thông tin đơn hàng
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Ngày đặt:</span>
                        <span class="fw-bold"><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Trạng thái:</span>
                        <?php 
                            $status_class = [
                                'pending' => 'bg-warning text-dark',
                                'completed' => 'bg-success',
                                'cancelled' => 'bg-danger'
                            ];
                            $status_text = [
                                'pending' => 'Chờ duyệt',
                                'completed' => 'Hoàn thành',
                                'cancelled' => 'Đã hủy'
                            ];
                        ?>
                        <span class="badge <?= $status_class[$order['status']] ?? 'bg-secondary' ?>">
                            <?= $status_text[$order['status']] ?? $order['status'] ?>
                        </span>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 bg-light">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tạm tính:</span>
                        <span><?= number_format($subtotalOrder, 0, ',', '.') ?>đ</span>
                    </div>
                    
                    <?php if (isset($order['discount']) && $order['discount'] > 0): ?>
                    <div class="d-flex justify-content-between mb-2 text-danger fw-bold">
                        <span>Giảm giá (Coupon):</span>
                        <span>- <?= number_format($order['discount'], 0, ',', '.') ?>đ</span>
                    </div>
                    <?php endif; ?>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold fs-5">TỔNG CỘNG:</span>
                        <span class="fw-bold text-primary fs-4">
                            <?= number_format($order['total'] ?? $subtotalOrder, 0, ',', '.') ?>đ
                        </span>
                    </div>
                </div>
            </div>

            <button class="btn btn-dark w-100 mt-3 py-2 rounded-3 shadow-sm" onclick="window.print()">
                <i class="fas fa-print me-2"></i> In hóa đơn
            </button>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>