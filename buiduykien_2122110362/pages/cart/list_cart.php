<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    echo "<div class='container my-5 text-center'><div class='alert alert-warning'>Vui lòng đăng nhập để xem giỏ hàng.</div><a href='index.php?page=login' class='btn btn-primary'>Đăng nhập ngay</a></div>";
    exit;
}
?>

<div class="container my-5">
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Giỏ hàng của bạn</h2>
    <?php if (!empty($_SESSION['cart'])): ?>
        <button class="btn btn-outline-danger btn-sm" id="clear-all-cart">
            <i class="fa fa-trash-o"></i> Xóa tất cả giỏ hàng
        </button>
    <?php endif; ?>
</div>
    <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
    <div class="row">
        <div class="col-lg-8">
            <div class="table-responsive shadow-sm bg-white p-3">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Giá</th>
                            <th style="width: 150px;">Số lượng</th>
                            <th>Thành tiền</th>
                            <th>Xóa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total = 0;
                        foreach ($_SESSION['cart'] as $key => $id): 
                            $product = $f->getOne("SELECT * FROM product WHERE id = ?", [$id]);
                            if ($product):
                                $qty = $_SESSION['amount'][$key] ?? 1;
                                $subtotal = $product['price'] * $qty;
                                $total += $subtotal;
                        ?>
                        <tr id="cart-item-<?= $id ?>">
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="asset/image_product/<?= $product['image'] ?>" class="rounded me-3" width="60">
                                    <span class="fw-bold"><?= htmlspecialchars($product['product_name']) ?></span>
                                </div>
                            </td>
                            <td><span class="price-val" data-price="<?= $product['price'] ?>"><?= number_format($product['price'], 0, ',', '.') ?></span>đ</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="number" value="<?= $qty ?>" min="1" 
                                           class="form-control text-center qty-input" 
                                           id="qty-<?= $id ?>" 
                                           style="width: 70px;">
                                    <button type="button" class="btn btn-sm btn-outline-success btn-update" data-id="<?= $id ?>" title="Cập nhật số lượng">
                                        <i class="fa fa-refresh"></i> 
                                    </button>
                                </div>
                            </td>
                            <td class="text-primary fw-bold"><span class="subtotal-val"><?= number_format($subtotal, 0, ',', '.') ?></span>đ</td>
                            <td>
                                <a href="javascript:void(0)" class="text-danger delete-item" data-id="<?= $id ?>">
                                    <i class="fa fa-trash"></i>
                                </a>
                                
                            </td>
                            
                        </tr>
                        <?php endif; endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5>Tóm tắt đơn hàng</h5>
                    <div class="d-flex justify-content-between mb-3"><span>Tạm tính:</span><span class="total-temp"><?= number_format($total, 0, ',', '.') ?>đ</span></div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4"><span class="h5">Tổng cộng:</span><span class="h5 text-danger total-final"><?= number_format($total, 0, ',', '.') ?>đ</span></div>
<?php if (!empty($_SESSION['cart'])): ?>
    <div class="text-right mt-3">
        <a href="index.php?page=checkout" class="btn btn-success btn-lg">
            Tiến hành thanh toán <i class="fa fa-chevron-right"></i>
        </a>
    </div>
<?php endif; ?>                </div>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="text-center py-5 shadow-sm bg-white rounded"><p class="lead">Giỏ hàng của bạn đang trống!</p><a href="index.php" class="btn btn-primary px-5">MUA NGAY</a></div>
    <?php endif; ?>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // 1. Hàm tính tổng tiền (Sửa lại logic xử lý dấu chấm ngăn cách)
    function updateCartTotal() {
        let total = 0;
        $('.subtotal-val').each(function() {
            // Loại bỏ tất cả ký tự không phải số trước khi cộng dồn
            let valText = $(this).text().replace(/\./g, '').replace(/,/g, '');
            let val = parseInt(valText);
            if (!isNaN(val)) total += val;
        });
        let formattedTotal = total.toLocaleString('vi-VN') + 'đ';
        $('.total-final').text(formattedTotal);
        $('.total-temp').text(formattedTotal);
    }

    // 2. Xử lý Xóa sản phẩm
    $('.delete-item').click(function(e) {
        if (confirm('Bạn có chắc muốn xóa sản phẩm này?')) {
            let id = $(this).data('id');
            let row = $('#cart-item-' + id);

            $.post('pages/cart/delete_cart.php', { id: id }, function(response) {
                if(response.trim() === "success") {
                    row.fadeOut(300, function() {
                        $(this).remove();
                        updateCartTotal();
                        if ($('tbody tr').length === 0) {
                            window.location.href = "index.php?page=list_cart";
                        }
                    });
                }
            });
        }
    });

    // 3. Xử lý Cập nhật số lượng
    $('.btn-update').click(function() {
        let id = $(this).data('id');
        let qtyInput = $('#qty-' + id);
        let qty = parseInt(qtyInput.val());
        let row = $(this).closest('tr');
        let price = parseInt(row.find('.price-val').data('price'));

        if (isNaN(qty) || qty < 1) {
            alert("Số lượng phải lớn hơn hoặc bằng 1");
            qtyInput.val(1);
            return;
        }

        $.post('pages/cart/update_cart.php', { id: id, qty: qty }, function(response) {
            if(response.trim() === "success") {
                // Tính toán lại thành tiền dòng hiện tại
                let subtotal = price * qty;
                row.find('.subtotal-val').text(subtotal.toLocaleString('vi-VN'));
                
                // Cập nhật lại tổng tiền toàn giỏ hàng
                updateCartTotal();
                
                // Hiệu ứng đổi màu nút tạm thời để báo thành công
                let btn = row.find('.btn-update');
                btn.removeClass('btn-outline-success').addClass('btn-success');
                setTimeout(function() {
                    btn.removeClass('btn-success').addClass('btn-outline-success');
                }, 500);
            } else {
                alert("Lỗi cập nhật giỏ hàng!");
            }
        });
    });
    // Xử lý Xóa toàn bộ giỏ hàng
$('#clear-all-cart').click(function() {
    if (confirm('Bạn có chắc chắn muốn xóa toàn bộ sản phẩm khỏi giỏ hàng?')) {
        $.post('pages/cart/clear_cart.php', function(response) {
            if(response.trim() === "success") {
                // Tải lại trang để hiển thị trạng thái giỏ hàng trống
                window.location.reload();
            } else {
                alert("Có lỗi xảy ra, vui lòng thử lại!");
            }
        });
    }
});
});
</script>