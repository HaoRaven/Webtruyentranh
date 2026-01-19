<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="container my-5 text-center" style="min-height: 60vh; display: flex; align-items: center; justify-content: center;">
    <div class="card shadow-lg border-0 p-5" style="max-width: 600px; border-radius: 20px; background: #fff;">
        <div class="mb-4">
            <i class="fas fa-check-circle fa-5x" style="color: #d4af37;"></i>
        </div>
        <h1 class="fw-bold text-uppercase mb-3" style="color: #1a1a1a; letter-spacing: 2px;">Đặt hàng thành công!</h1>
        <p class="text-muted fs-5 mb-4">
            Cảm ơn bạn đã tin tưởng <strong>Truyện TQ</strong>. <br>
            Đơn hàng của bạn đã được tiếp nhận và đang trong quá trình xử lý.
        </p>
        <div class="py-3 px-4 mb-4 rounded-3" style="background: #fdfaf0; border: 1px dashed #d4af37;">
            <p class="mb-0 small text-dark">Hệ thống sẽ sớm gửi thông báo xác nhận qua tài khoản của bạn.</p>
        </div>
        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
            <a href="index.php?controller=story&action=list" class="btn btn-dark btn-lg rounded-0 px-4">TIẾP TỤC MUA SẮM</a>
            <a href="index.php" class="btn btn-outline-dark btn-lg rounded-0 px-4">TRANG CHỦ</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>