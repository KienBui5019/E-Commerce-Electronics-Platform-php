<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id = $_POST['id'] ?? null;
$qty = $_POST['qty'] ?? 1;

if ($id !== null && isset($_SESSION['cart'])) {
    // Tìm vị trí của sản phẩm trong mảng cart
    $key = array_search($id, $_SESSION['cart']);
    
    if ($key !== false) {
        // Cập nhật số lượng mới tại đúng vị trí đó
        $_SESSION['amount'][$key] = (int)$qty;
        echo "success";
        exit;
    }
}
echo "error";
?>