<?php
// Bắt buộc khởi động session để lưu giá trị giảm giá cho trang thanh toán
session_start();

// Nạp Database và Model Coupon
require_once 'app/models/Database.php';
require_once 'app/models/Coupon.php';

// Thiết lập phản hồi dưới dạng JSON
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = trim($_POST['coupon_code'] ?? '');
    $subtotal = (float)($_POST['subtotal'] ?? 0);

    $couponModel = new Coupon();
    // Gọi hàm kiểm tra mã từ Model bạn đã viết
    $coupon = $couponModel->checkCoupon($code);

    if ($coupon) {
        $discount = 0;
        if ($coupon['discount_type'] === 'fixed') {
            $discount = $coupon['discount_value'];
        } else {
            // Tính % nếu loại giảm giá là percent
            $discount = ($subtotal * $coupon['discount_value']) / 100;
        }

        // Lưu vào Session để khi sang trang Checkout, hệ thống vẫn nhớ số tiền này
        $_SESSION['coupon'] = [
            'code' => $code,
            'discount' => $discount
        ];

        echo json_encode([
            'success' => true,
            'discount' => $discount,
            'new_total' => $subtotal - $discount,
            'message' => 'Áp dụng mã ' . $code . ' thành công!'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Mã giảm giá không hợp lệ hoặc đã hết hạn.'
        ]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Yêu cầu không hợp lệ.']);
}