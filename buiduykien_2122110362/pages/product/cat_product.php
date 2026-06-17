<?php


$slug = $_GET['slug'];

//  Lấy danh mục từ slug
$sql_cat = "SELECT id, category_name FROM category  WHERE slug = ? AND status = ? AND trash = ?";
$category = $f->getOne($sql_cat, [$slug,1,0]);
$catId = $category['id'];

// Lấy sản phẩm 
$sql_product = "SELECT * FROM product WHERE cat_id = ?  AND status = ? AND trash = ?";
$products = $f->getAll($sql_product, [$catId,1,0]);
?>

<!-- <div class="container my-5">
    <h1 class="text-center fw-bold mb-4" style="font-family:'Lobster', cursive;">
        <?= htmlspecialchars($category['category_name']) ?>
    </h1>

    <div class="row">
        <?php if ($products): ?>
            <?php foreach ($products as $p): ?>
                <div class="col-md-3 col-sm-6 mb-4 d-flex">
                    <div class="card w-100">
                        <img src="asset/image_product/<?= htmlspecialchars($p['image']) ?>"
                             class="card-img-top img-fluid"
                             alt="<?= htmlspecialchars($p['product_name']) ?>">

                        <div class="card-body text-center d-flex flex-column">
                            <h5 class="card-title" style="min-height:3rem;">
                                <?= htmlspecialchars($p['product_name']) ?>
                            </h5>

                            <p class="text-danger fw-bold fs-4">
                                <?= number_format($p['price']) ?> đ
                            </p>

                            <div class="mt-auto">
                                <a href="<?= PATH ?>page=product_detail&slug=<?= $p['slug'] ?>"
                                   class="btn btn-success w-100 mb-2">
                                    Chi tiết
                                </a>
                                            <a href="<?= PATH?>page=add_cart&id=<?= $p['id'] ?>" class="btn btn-success w-100 mb-2">Thêm vào giỏ hàng</a>


                                

                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center text-muted">
                Danh mục này chưa có sản phẩm.
            </p>
        <?php endif; ?>
    </div>
</div> -->
<div class="container my-5">
    <h1 class="text-center fw-bold mb-4" style="font-family:'Lobster', cursive;">
        <?= htmlspecialchars($category['category_name'] ?? 'Danh mục') ?>
    </h1>

    <div class="row">
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $p): ?>
                <div class="col-md-3 col-sm-6 mb-4 d-flex">
                    <div class="card w-100 shadow-sm">
                        <img src="asset/image_product/<?= htmlspecialchars($p['image']) ?>"
                             class="card-img-top img-fluid"
                             alt="<?= htmlspecialchars($p['product_name']) ?>"
                             style="height: 200px; object-fit: cover;">

                        <div class="card-body text-center d-flex flex-column">
                            <h5 class="card-title" style="min-height:3rem;">
                                <?= htmlspecialchars($p['product_name']) ?>
                            </h5>

                            <p class="text-danger fw-bold fs-5">
                                <?= number_format($p['price']) ?> đ
                            </p>

                            <div class="mt-auto">
                                <a href="<?= PATH ?>page=product_detail&slug=<?= $p['slug'] ?>"
                                   class="btn btn-outline-success w-100 mb-2">
                                   Chi tiết
                                </a>
                                
                                <button type="button" 
                                        class="btn btn-success w-100 btn-add-cart" 
                                        data-id="<?= $p['id'] ?>">
                                    Thêm vào giỏ hàng
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center text-muted w-100">Danh mục này chưa có sản phẩm.</p>
        <?php endif; ?>
    </div>
</div>

<script>
// Xử lý click cho tất cả các nút "Thêm vào giỏ hàng"
document.querySelectorAll('.btn-add-cart').forEach(button => {
    button.addEventListener('click', function() {
        const productId = this.getAttribute('data-id');

        // Gửi yêu cầu AJAX
        fetch(`<?= PATH ?>page=add_cart&id=${productId}`)
            .then(response => {
                // Hiển thị thông báo đẹp mắt
                Swal.fire({
                    title: 'Đã thêm!',
                    text: 'Sản phẩm đã nằm trong giỏ hàng của bạn',
                    icon: 'success',
                    timer: 1200,
                    showConfirmButton: false,
                    position: 'center'
                });
            })
            .catch(err => {
                Swal.fire('Lỗi!', 'Không thể kết nối máy chủ', 'error');
            });
    });
});
</script>
