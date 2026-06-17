<?php
session_start();

if (isset($_POST['id'])) {
    $id_to_delete = $_POST['id'];

    if (isset($_SESSION['cart'])) {
        // Tìm vị trí của ID trong mảng cart
        $key = array_search($id_to_delete, $_SESSION['cart']);

        if ($key !== false) {
            // Xóa ở cả 2 mảng dựa trên cùng 1 key
            unset($_SESSION['cart'][$key]);
            unset($_SESSION['amount'][$key]);

            // QUAN TRỌNG: Reset lại chỉ số mảng (0, 1, 2...)
            $_SESSION['cart'] = array_values($_SESSION['cart']);
            $_SESSION['amount'] = array_values($_SESSION['amount']);

            echo "success";
        } else {
            echo "not_found";
        }
    }
} else {
    echo "error";
}
?>