<?php
// Kiểm tra nếu có dữ liệu POST gửi lên
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Lấy dữ liệu từ form
    $order_id = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
    $status = isset($_POST['delivery_status']) ? (int)$_POST['delivery_status'] : 0;

    if ($order_id > 0) {
        // Cập nhật cột 'delivery' trong bảng 'orders'
        $sql = "UPDATE orders SET delivery = ? WHERE id = ?";
        $result = $f->setQuery($sql, [$status, $order_id]);

        if ($result) {
            echo "<script>alert('Cập nhật trạng thái thành công!'); window.location.href='index.php?page=order_detail&id=$order_id';</script>";
        } else {
            echo "<script>alert('Có lỗi xảy ra trong quá trình cập nhật!'); window.history.back();</script>";
        }
    }
}
?>