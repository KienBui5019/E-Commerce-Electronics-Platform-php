<?php
$products = [];

if (isset($_GET['product']) && $_GET['product'] !== '') {
    $keyword = trim($_GET['product']);
    $like = "%$keyword%";

    $sql = "SELECT * FROM product 
            WHERE status = 1 
              AND trash = 0 
              AND product_name LIKE ?";

    $products = $f->getAll($sql, [$like]);
}
?>

<div class="container my-5">
    <h1 class="text-center fw-bold mb-4" style="font-family:'Lobster', cursive;">
        Sản phẩm tìm kiếm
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
                                <?php if (!empty($p['sale_price'])): ?>
                                    <?= number_format($p['sale_price']) ?> đ
                                    <span class="text-muted text-decoration-line-through fs-6">
                                        <?= number_format($p['price']) ?> đ
                                    </span>
                                <?php else: ?>
                                    <?= number_format($p['price']) ?> đ
                                <?php endif; ?>
                            </p>

                            <div class="mt-auto">
                                <a href="<?= PATH ?>page=product_detail&slug=<?= $p['slug'] ?>"
                                   class="btn btn-success w-100 mb-2">
                                    Chi tiết
                                </a>

                                <button class="btn btn-outline-success w-100">
                                    Thêm vào giỏ
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center text-muted">
                Không tìm thấy sản phẩm phù hợp.
            </p>
        <?php endif; ?>
    </div>
</div>
