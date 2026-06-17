<?php
$slug = isset($_GET['slug']) ? $_GET['slug'] : '';

$sql = "SELECT * FROM product WHERE status = ? AND trash = ? AND slug = ?";
$result = $f->getOne($sql, [1,0, $slug]);

if ($result) {
    // Tăng view
    $sql_view = "UPDATE product SET views = views + 1 WHERE id = ?";
    $f->setQuery($sql_view, [$result['id']]);
}
?>

<?php if ($result): ?>

<div class="product-detail-wrapper">

    <div class="product-detail-img">
        <img src="asset/image_product/<?= htmlspecialchars($result['image']) ?>" alt="">
    </div>

    <div class="product-detail-info">
        <h2><?= htmlspecialchars($result['product_name']) ?></h2>
        <p class="product-price"><?= number_format($result['price']) ?> VND</p>

        <p><?= nl2br(htmlspecialchars($result['description'])) ?></p>

        <form action="cart.php" method="POST">
            <input type="hidden" name="product_id" value="<?= $result['id'] ?>">
            <input type="number" name="quantity" value="1" min="1">

            <!-- <a href="<?= PATH?>page=add_cart&id=<?= $result['id'] ?>" class="btn btn-primary mt-3">Thêm vào giỏ hàng</a> -->
<button type="button" class="btn btn-primary mt-3 btn-add-cart" data-id="<?= $result['id'] ?>">
    Thêm vào giỏ hàng
</button>

<script>
document.querySelector('.btn-add-cart').addEventListener('click', function() {
    const productId = this.getAttribute('data-id');
    const quantity = document.querySelector('input[name="quantity"]').value;

    // Gửi yêu cầu ngầm bằng Fetch API (AJAX)
    fetch(`<?= PATH ?>page=add_cart&id=${productId}&qty=${quantity}`)
        .then(response => {
            Swal.fire({
                title: 'Thành công!',
                text: 'Sản phẩm đã được thêm vào giỏ hàng',
                icon: 'success',
                timer: 1500, // Tự đóng sau 1.5 giây
                showConfirmButton: false
            });
        })
        .catch(err => {
            Swal.fire('Lỗi!', 'Không thể thêm vào giỏ hàng', 'error');
        });
});
</script>        </form>
    </div>

</div>

<?php else: ?>
<p class="not-found">Sản phẩm không tồn tại.</p>
<?php endif; ?>
