<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Xóa 2 mảng lưu trữ giỏ hàng
if (isset($_SESSION['cart'])) {
    unset($_SESSION['cart']);
}

if (isset($_SESSION['amount'])) {
    unset($_SESSION['amount']);
}

// Trả về kết quả cho AJAX
echo "success";
exit;
?>