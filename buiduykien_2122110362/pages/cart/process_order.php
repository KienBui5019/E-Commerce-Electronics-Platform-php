<?php
// pages/cart/process_order.php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Kiểm tra đăng nhập & giỏ hàng
    $user_id = $_SESSION['user']['id'] ?? 0;
    if ($user_id == 0 || empty($_SESSION['cart'])) {
        echo "<script>alert('Giỏ hàng trống hoặc chưa đăng nhập!'); window.location.href='index.php';</script>";
        exit;
    }

    $address = $_POST['address'] ?? '';
    $order_code = 'ORD-' . strtoupper(substr(md5(uniqid()), 0, 8));
    $order_date = date('Y-m-d H:i:s');

    // 2. Tính tổng tiền và chuẩn bị dữ liệu chi tiết
    $total_all = 0;
    $order_items = [];
    foreach ($_SESSION['cart'] as $key => $id) {
        $product = $f->getOne("SELECT id, price FROM product WHERE id = ?", [$id]);
        if ($product) {
            $qty = $_SESSION['amount'][$key] ?? 1;
            $total_all += $product['price'] * $qty;
            $order_items[] = [
                'product_id' => $id,
                'price'      => $product['price'],
                'quantity'   => $qty
            ];
        }
    }

    // 3. Chèn vào bảng 'orders'
    $sql_order = "INSERT INTO orders (order_code, user_id, order_date, address, total, delivery) VALUES (?, ?, ?, ?, ?, 0)";
    $f->setQuery($sql_order, [$order_code, $user_id, $order_date, $address, $total_all]);

    // 4. Lấy ID đơn hàng vừa tạo (Lấy cái mới nhất của User này)
    $get_order = $f->getOne("SELECT id FROM orders WHERE user_id = ? ORDER BY id DESC LIMIT 1", [$user_id]);
    
    if ($get_order) {
        $order_id = $get_order['id'];

        // 5. Chèn vào bảng 'order_detail'
        foreach ($order_items as $item) {
            $sql_detail = "INSERT INTO order_detail (order_id, product_id, price, quantity, trash, status) 
                           VALUES (?, ?, ?, ?, 0, 1)";
            $f->setQuery($sql_detail, [$order_id, $item['product_id'], $item['price'], $item['quantity']]);
        }

        // 6. Xóa giỏ hàng và QUAY VỀ TRANG CHỦ
        unset($_SESSION['cart']);
        unset($_SESSION['amount']);
        
        echo "<script>
                alert('Đặt hàng thành công!'); 
                window.location.href='index.php';
              </script>";
        exit;
    } else {
        // Trường hợp xấu nhất nếu không lưu được
        echo "<script>alert('Có lỗi xảy ra, vui lòng thử lại!'); window.history.back();</script>";
    }
}