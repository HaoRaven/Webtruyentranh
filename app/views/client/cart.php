<div class="row mt-4 px-3">
    <div class="col-md-6">
        <div class="input-group mb-3 shadow-sm">
            <input type="text" id="coupon_code" class="form-control" placeholder="Nhập mã giảm giá (Vd: GIAM50K)">
            <button class="btn btn-danger" type="button" id="apply_coupon">Áp dụng</button>
        </div>
        <div id="coupon_msg"></div>
    </div>
    
    <div class="col-md-6 text-end">
        <p class="mb-1">Tạm tính: <span id="subtotal_display"><?= number_format($totalAll) ?></span>đ</p>
        <p class="text-danger mb-1">Giảm giá: -<span id="discount_amount">0</span>đ</p>
        <h4 class="fw-bold">Tổng cộng: <span id="final_total" class="text-primary"><?= number_format($totalAll) ?></span>đ</h4>
        
        <a href="index.php?controller=order&action=checkout" class="btn btn-success btn-lg px-5 mt-2 shadow-sm">
            <i class="fas fa-check-circle me-1"></i> Thanh toán ngay
        </a>
    </div>
</div>

<script>
document.getElementById('apply_coupon').addEventListener('click', function() {
    const code = document.getElementById('coupon_code').value;
    // Sử dụng đúng tên biến $totalAll từ file cart.php của bạn
    const subtotal = <?= $totalAll ?>; 

    // Gọi trực tiếp đến file apply_coupon.php ở thư mục gốc
    fetch('apply_coupon.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `coupon_code=${encodeURIComponent(code)}&subtotal=${subtotal}`
    })
    .then(res => res.json())
    .then(data => {
        const msgDiv = document.getElementById('coupon_msg');
        if(data.success) {
            msgDiv.innerHTML = `<small class="text-success fw-bold"><i class="fas fa-check me-1"></i>${data.message}</small>`;
            // Định dạng lại số tiền sang kiểu Việt Nam (toLocaleString)
            document.getElementById('discount_amount').innerText = data.discount.toLocaleString('vi-VN');
            document.getElementById('final_total').innerText = data.new_total.toLocaleString('vi-VN');
        } else {
            msgDiv.innerHTML = `<small class="text-danger"><i class="fas fa-exclamation-circle me-1"></i>${data.message}</small>`;
        }
    })
    .catch(err => {
        console.error('Lỗi:', err);
        document.getElementById('coupon_msg').innerHTML = `<small class="text-danger">Lỗi kết nối máy chủ!</small>`;
    });
});
</script>