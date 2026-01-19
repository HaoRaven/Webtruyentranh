<?php require_once __DIR__ . '/../../layout/admin_header.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-uppercase mb-0" style="border-left: 5px solid #198754; padding-left: 15px;">
            Danh sách đơn hàng
        </h2>

        <div class="col-md-7">
            <form action="index.php" method="GET" class="row g-2 justify-content-end">
                <input type="hidden" name="controller" value="order">
                <input type="hidden" name="action" value="adminIndex">

                <div class="col-md-4">
                    <select name="status" class="form-select shadow-sm">
                        <option value="">Tất cả trạng thái</option>
                        <option value="pending" <?= (isset($_GET['status']) && $_GET['status'] === 'pending') ? 'selected' : '' ?>>CHỜ DUYỆT</option>
                        <option value="completed" <?= (isset($_GET['status']) && $_GET['status'] === 'completed') ? 'selected' : '' ?>>HOÀN THÀNH</option>
                        <option value="cancelled" <?= (isset($_GET['status']) && $_GET['status'] === 'cancelled') ? 'selected' : '' ?>>ĐÃ HỦY</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <div class="input-group shadow-sm">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Mã đơn hoặc tên khách..." 
                               value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                        <a href="index.php?controller=order&action=adminIndex" class="btn btn-outline-secondary">
                            <i class="fas fa-undo"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0 text-center">
                <thead class="table-success" style="background-color: #198754; color: white;">
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Tổng tiền</th>
                        <th>Ngày đặt</th>
                        <th style="width: 250px;">Trạng thái</th> 
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($orders)): ?>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><strong>#<?= $order['id'] ?></strong></td>
                            <td><?= htmlspecialchars($order['fullname']) ?></td>
                            <td class="text-danger fw-bold"><?= number_format($order['total'], 0, ',', '.') ?>đ</td>
                            <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                            <td>
                                <form action="index.php?controller=order&action=adminIndex" method="POST" class="d-flex gap-2 justify-content-center">
                                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                    <select name="status" class="form-select form-select-sm shadow-none">
                                        <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : '' ?>>CHỜ DUYỆT</option>
                                        <option value="completed" <?= $order['status'] == 'completed' ? 'selected' : '' ?>>HOÀN THÀNH</option>
                                        <option value="cancelled" <?= $order['status'] == 'cancelled' ? 'selected' : '' ?>>ĐÃ HỦY</option>
                                    </select>
                                    <button type="submit" name="update_status" class="btn btn-sm btn-success">Lưu</button>
                                </form>
                            </td>
                            <td>
                                <a href="index.php?controller=order&action=details&id=<?= $order['id'] ?>" class="btn btn-sm btn-outline-primary shadow-none">
                                    <i class="fas fa-eye"></i> Chi tiết
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Không tìm thấy đơn hàng nào phù hợp.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layout/admin_footer.php'; ?>