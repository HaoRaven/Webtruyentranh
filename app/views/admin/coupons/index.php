<?php require_once __DIR__ . '/../../layout/admin_header.php'; ?>

<div class="container-fluid px-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <h2 class="fw-bold"><i class="fas fa-ticket-alt me-2 text-danger"></i>Quản lý Mã giảm giá</h2>
        <a href="index.php?controller=admin&action=overview" class="btn btn-outline-secondary">
            <i class="fas fa-undo me-1"></i>Tổng quan
        </a>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-danger text-white py-3 fw-bold">Tạo mã ưu đãi mới</div>
                <div class="card-body p-4">
                    <form action="index.php?controller=coupon&action=store" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Mã Code</label>
                            <input type="text" name="code" class="form-control" placeholder="VÍ DỤ: GIAM50K" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Loại giảm giá</label>
                            <select name="discount_type" class="form-select">
                                <option value="fixed">Số tiền cố định (VNĐ)</option>
                                <option value="percent">Phần trăm (%)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Giá trị giảm</label>
                            <input type="number" name="discount_value" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Ngày hết hạn</label>
                            <input type="date" name="expiry_date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Giới hạn sử dụng (Lượt)</label>
                            <input type="number" name="usage_limit" class="form-control" value="100" required>
                        </div>
                        <button type="submit" class="btn btn-danger w-100 py-2 shadow-sm">
                            <i class="fas fa-plus-circle me-1"></i> PHÁT HÀNH MÃ
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="ps-3">Mã</th>
                                <th>Giá trị giảm</th>
                                <th>Ngày hết hạn</th>
                                <th>Lượt dùng</th>
                                <th class="text-end pe-3">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($coupons as $cp): ?>
                            <tr>
                                <td class="ps-3"><span class="badge bg-light text-danger border border-danger px-3 py-2 fw-bold"><?= $cp['code'] ?></span></td>
                                <td>
                                    <strong><?= number_format($cp['discount_value']) ?></strong>
                                    <?= $cp['discount_type'] == 'percent' ? '%' : 'đ' ?>
                                </td>
                                <td><span class="small text-muted"><i class="far fa-clock me-1"></i><?= $cp['expiry_date'] ?></span></td>
                                <td>
                                    <div class="progress" style="height: 10px; width: 100px;">
                                        <?php $percent = ($cp['used_count'] / $cp['usage_limit']) * 100; ?>
                                        <div class="progress-bar bg-success" style="width: <?= $percent ?>%"></div>
                                    </div>
                                    <small class="text-muted"><?= $cp['used_count'] ?>/<?= $cp['usage_limit'] ?></small>
                                </td>
                                <td class="text-end pe-3">
                                    <a href="index.php?controller=coupon&action=delete&id=<?= $cp['id'] ?>" 
                                       class="btn btn-sm btn-outline-danger" 
                                       onclick="return confirm('Bạn có chắc chắn muốn hủy bỏ mã ưu đãi này?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layout/admin_footer.php'; ?>