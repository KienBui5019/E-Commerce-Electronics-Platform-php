<?php
if (empty($_SESSION['cart'])) {
    echo "<script>alert('Giỏ hàng trống!'); window.location.href='index.php';</script>";
    exit;
}

// 1. Tính tổng tiền (Sửa lỗi dòng 10)
$total_all = 0;
foreach ($_SESSION['cart'] as $key => $id) {
    // Truy vấn lấy giá sản phẩm từ database vì Session chỉ lưu ID
    $product = $f->getOne("SELECT price FROM product WHERE id = ?", [$id]);
    if ($product) {
        $qty = $_SESSION['amount'][$key] ?? 1;
        $total_all += $product['price'] * $qty;
    }
}
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-7">
            <h3>Thông tin giao hàng</h3>
            <form action="<?= PATH ?>page=process_order" method="POST">
               <div class="form-group mb-3">
    <label>Họ và tên:</label>
    <input type="text" name="fullname" class="form-control" 
           value="<?= $_SESSION['user']['user_name'] ?? '' ?>" required>
</div>

<div class="form-group mb-3">
    <label>Số điện thoại:</label>
    <input type="tel" name="phone" class="form-control" 
           value="<?= $_SESSION['user']['phone'] ?? '' ?>" required>
</div>

<div class="form-group mb-3">
    <label>Địa chỉ nhận hàng:</label>
    <textarea name="address" class="form-control" rows="3" required><?= $_SESSION['user']['address'] ?? '' ?></textarea>
</div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">XÁC NHẬN ĐẶT HÀNG</button>
            </form>
        </div>

        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4>Đơn hàng của bạn</h4>
                    <hr>
                    <?php 
                    foreach ($_SESSION['cart'] as $key => $id): 
                        $product = $f->getOne("SELECT product_name, price FROM product WHERE id = ?", [$id]);
                        if ($product):
                            $qty = $_SESSION['amount'][$key];
                    ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span><?= htmlspecialchars($product['product_name']) ?> (x<?= $qty ?>)</span>
                            <span><?= number_format($product['price'] * $qty, 0, ',', '.') ?>đ</span>
                        </div>
                    <?php 
                        endif; 
                    endforeach; 
                    ?>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Tổng cộng:</strong>
                        <strong class="text-danger h4"><?= number_format($total_all, 0, ',', '.') ?>đ</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>