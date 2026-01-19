<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="container my-5" style="min-height: 60vh;">
    <h2 class="fw-bold mb-4 text-uppercase" style="border-left: 5px solid #d4af37; padding-left: 15px;">
        Giỏ hàng của bạn
    </h2>

    <?php if (!empty($cart)): ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 p-3 mb-4">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Giá</th>
                                <th style="width: 100px;">SL</th>
                                <th>Tổng</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $totalAll = 0;
                            foreach ($cart as $id => $item): 
                                $subtotal = $item['price'] * $item['quantity'];
                                $totalAll += $subtotal;
                            ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="/Webtruyentranh/public/images/<?= $item['image'] ?>" width="60" class="rounded me-3">
                                        <span class="fw-bold"><?= htmlspecialchars($item['title']) ?></span>
                                    </div>
                                </td>
                                <td><?= number_format($item['price'], 0, ',', '.') ?>đ</td>
                                <td><?= $item['quantity'] ?></td>
                                <td class="fw-bold text-danger"><?= number_format($subtotal, 0, ',', '.') ?>đ</td>
                                <td>
                                    <a href="index.php?controller=cart&action=delete&id=<?= $id ?>" class="text-muted">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="card shadow-sm border-0 p-3">
                    <h6 class="fw-bold mb-3"><i class="fas fa-ticket-alt me-2 text-danger"></i>Mã giảm giá ưu đãi</h6>
                    <div class="input-group mb-2">
                        <input type="text" id="coupon_code" class="form-control" placeholder="Nhập mã ưu đãi tại đây...">
                        <button class="btn btn-dark px-4" type="button" id="apply_coupon">ÁP DỤNG</button>
                    </div>
                    <div id="coupon_msg"></div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0 p-4 bg-dark text-white">
                    <h4 class="fw-bold mb-4 border-bottom pb-2" style="color: #d4af37;">Tạm tính</h4>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tiền hàng:</span>
                        <span class="fw-bold"><?= number_format($totalAll, 0, ',', '.') ?>đ</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2 text-danger">
                        <span>Giảm giá:</span>
                        <span id="discount_display">- 0đ</span>
                    </div>

                    <div class="d-flex justify-content-between mb-3 border-top pt-2">
                        <span class="fs-5">Tổng cộng:</span>
                        <span class="fs-4 fw-bold text-warning" id="final_total"><?= number_format($totalAll, 0, ',', '.') ?>đ</span>
                    </div>

                    <p class="small text-secondary italic">Phí vận chuyển sẽ được tính khi thanh toán.</p>
                    <hr>
                    <a href="index.php?controller=order&action=checkout" class="btn btn-warning w-100 fw-bold py-2 rounded-0 shadow-sm">
                        <i class="fas fa-check-circle me-2"></i>TIẾN HÀNH THANH TOÁN
                    </a>
                    <a href="index.php?controller=story&action=list" class="btn btn-link text-white text-decoration-none w-100 text-center small opacity-75 mt-2">
                        <i class="fas fa-reply me-2"></i>Tiếp tục mua sắm
                    </a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart fa-4x mb-3 text-muted"></i>
            <p class="fs-4 text-muted">Giỏ hàng đang trống!</p>
            <a href="index.php" class="btn btn-gold px-5 mt-3">QUAY LẠI TRANG CHỦ</a>
        </div>
    <?php endif; ?>
</div>

<script>
document.getElementById('apply_coupon').addEventListener('click', function() {
    const code = document.getElementById('coupon_code').value;
    const subtotal = <?= $totalAll ?>; 
    const msgDiv = document.getElementById('coupon_msg');

    if (!code) {
        msgDiv.innerHTML = '<small class="text-danger">Vui lòng nhập mã!</small>';
        return;
    }

    // Gọi trực tiếp đến file ở thư mục gốc
    fetch('apply_coupon.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `coupon_code=${encodeURIComponent(code)}&subtotal=${subtotal}`
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            msgDiv.innerHTML = `<small class="text-success fw-bold"><i class="fas fa-check me-1"></i>${data.message}</small>`;
            // Cập nhật hiển thị số tiền
            document.getElementById('discount_display').innerText = '- ' + data.discount.toLocaleString('vi-VN') + 'đ';
            document.getElementById('final_total').innerText = data.new_total.toLocaleString('vi-VN') + 'đ';
        } else {
            msgDiv.innerHTML = `<small class="text-danger"><i class="fas fa-exclamation-circle me-1"></i>${data.message}</small>`;
            document.getElementById('discount_display').innerText = '- 0đ';
            document.getElementById('final_total').innerText = subtotal.toLocaleString('vi-VN') + 'đ';
        }
    })
    .catch(err => {
        msgDiv.innerHTML = '<small class="text-danger">Lỗi kết nối!</small>';
    });
});
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>