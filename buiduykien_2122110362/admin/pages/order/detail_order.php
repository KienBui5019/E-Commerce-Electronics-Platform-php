<?php
$id = $_GET['id'] ?? 0;

// 1. Xử lý cập nhật trạng thái khi nhấn nút "Cập nhật"
if (isset($_POST['update_status'])) {
    $new_status = $_POST['delivery_status'];
    $sql_update = "UPDATE orders SET delivery = ? WHERE id = ?";
    $f->setQuery($sql_update, [$new_status, $id]);
    echo "<script>alert('Cập nhật trạng thái thành công!');</script>";
}

// 2. Lấy thông tin đơn hàng
$sql_order = "SELECT o.*, u.user_name, u.email, u.phone 
              FROM orders o JOIN user u ON o.user_id = u.id WHERE o.id = ?";
$order = $f->getOne($sql_order, [$id]);

if (!$order) {
    echo "<script>alert('Không tìm thấy đơn hàng!'); window.location.href='index.php?page=list_order';</script>";
    exit;
}

// 3. Lấy danh sách sản phẩm
$sql_items = "SELECT od.*, p.product_name, p.image 
              FROM order_detail od JOIN product p ON od.product_id = p.id 
              WHERE od.order_id = ?";
$items = $f->getAll($sql_items, [$id]);
?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white font-weight-bold">THÔNG TIN KHÁCH HÀNG</div>
                <div class="card-body">
                    <p><strong>Khách hàng:</strong> <?= htmlspecialchars($order['user_name']) ?></p>
                    <p><strong>Điện thoại:</strong> <?= $order['phone'] ?></p>
                    <p><strong>Địa chỉ:</strong> <?= htmlspecialchars($order['address']) ?></p>
                    <hr>
                    
                    <form method="POST">
                        <div class="form-group">
                            <label class="font-weight-bold text-danger">TRẠNG THÁI ĐƠN HÀNG:</label>
                            <select name="delivery_status" class="form-control border-danger">
                                <option value="0" <?= $order['delivery'] == 0 ? 'selected' : '' ?>>Chờ xử lý</option>
                                <option value="1" <?= $order['delivery'] == 1 ? 'selected' : '' ?>>Đang giao hàng</option>
                                <option value="2" <?= $order['delivery'] == 2 ? 'selected' : '' ?>>Đã hoàn thành</option>
                                <option value="3" <?= $order['delivery'] == 3 ? 'selected' : '' ?>>Đã hủy</option>
                            </select>
                        </div>
                        <button type="submit" name="update_status" class="btn btn-danger btn-block mt-2">
                            XÁC NHẬN CẬP NHẬT
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white font-weight-bold">
                    CHI TIẾT ĐƠN HÀNG #<?= $order['order_code'] ?>
                </div>
                <div class="card-body">
                    <table class="table table-hover table-striped">
                        <thead class="thead-light">
                            <tr>
                                <th>Ảnh</th>
                                <th>Sản phẩm</th>
                                <th>Giá</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                            <tr>
                                <td><img src="../asset/image_product/<?= $item['image'] ?>" width="50" class="img-thumbnail"></td>
                                <td><?= htmlspecialchars($item['product_name']) ?></td>
                                <td><?= number_format($item['price']) ?>đ</td>
                                <td>x<?= $item['quantity'] ?></td>
                                <td class="font-weight-bold"><?= number_format($item['price'] * $item['quantity']) ?>đ</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="bg-light">
                            <tr>
                                <th colspan="4" class="text-right">TỔNG CỘNG:</th>
                                <th class="text-danger h4"><?= number_format($order['total']) ?>đ</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="mt-3 text-right">
                <a href="index.php?page=list_order" class="btn btn-secondary">Quay lại danh sách</a>
            </div>
        </div>
    </div>
</div>