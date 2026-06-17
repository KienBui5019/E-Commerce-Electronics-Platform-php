<!-- Product List Start -->
 
<div class="product-view">
    <!-- Tiêu đề cho Product List -->
        <!-- <div class="section-header">
            <h2>Danh sách sản phẩm</h2>
        </div> -->
        <div class="product-view">
    <div class="section-header">
        <h2>Danh sách sản phẩm</h2>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-9">
                <div class="row">
                    <?php
                    $sql = "SELECT * FROM product WHERE status = ? AND trash = ?";
                    $result = $f->getAll($sql, [1, 0]);
                    ?>

                    <?php foreach ($result as $row): ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="product-item">
                                <div class="product-image">
                                    <a href="<?= PATH ?>page=product_detail&slug=<?= $row['slug'] ?>">
                                        <img src="asset/image_product/<?= $row['image'] ?>" alt="<?= $row['product_name'] ?>">
                                    </a>

                                    <div class="product-action">
                                        <a href="javascript:void(0);" 
                                           class="btn-add-cart-ajax" 
                                           data-id="<?= $row['id'] ?>">
                                            <i class="fa fa-cart-plus"></i>
                                        </a>
                                      
                                        <a href="<?= PATH ?>page=product_detail&slug=<?= $row['slug'] ?>">
                                            <i class="fa fa-search"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="product-content">
                                    <div class="product_name">
                                        <a href="<?= PATH ?>page=product_detail&slug=<?= $row['slug'] ?>">
                                            <?= htmlspecialchars($row['product_name']) ?>
                                        </a>
                                    </div>

                                    <div class="ratting">
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                    </div>

                                    <div class="price">
                                        <?= number_format($row['price'], 0, ',', '.') ?>₫
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    </div>
            </div>

            </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const addCartButtons = document.querySelectorAll('.btn-add-cart-ajax');

    addCartButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault(); // Chặn chuyển trang
            
            const productId = this.getAttribute('data-id');

            // Gửi yêu cầu ẩn đến server
            fetch(`<?= PATH ?>page=add_cart&id=${productId}`)
                .then(response => {
                    // Thông báo thành công
                    Swal.fire({
                        icon: 'success',
                        title: 'Đã thêm vào giỏ!',
                        text: 'Sản phẩm đã được cập nhật vào giỏ hàng.',
                        showConfirmButton: false,
                        timer: 1000,
                        position: 'center'
                    });
                })
                .catch(error => {
                    Swal.fire('Lỗi!', 'Không thể thêm sản phẩm.', 'error');
                });
        });
    });
});
</script>
    <!-- <div class="container">
        <div class="row">

          
            <div class="col-md-9">
                <div class="row">

                    <?php
                    $sql = "SELECT * FROM product WHERE status = ? AND trash = ?";
                    $result = $f->getAll($sql, [1, 0]);
                    ?>

                    <?php foreach ($result as $row): ?>


                        
                        <div class="col-lg-4 col-md-6">
                            <div class="product-item">
                                <div class="product-image">
                                    <a href="product_detail.php?id=<?= $row['slug'] ?>">
                                        <img src="asset/image_product/<?= $row['image'] ?>" alt="">
                                    </a>

                                    <div class="product-action">
                                        <a href="<?= PATH?>page=add_cart&id=<?= $row['id'] ?>"><i class="fa fa-cart-plus"></i></a>
                                      
                                      <a href="<?= PATH ?>page=product_detail&slug=<?= $row['slug'] ?>">

                                    <i class="fa fa-search"></i>
                                </a>

                                    </div>
                                </div>

                                <div class="product-content">
                                    <div class="product_name">
                                        <a href="product_detail.php?slug=<?= $row['slug'] ?>">
                                            <?= $row['product_name'] ?>
                                        </a>
                                    </div>

                                    <div class="ratting">
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                    </div>

                                    <div class="price">
                                        <?= number_format($row['price'], 0, ',', '.') ?>₫
                                    </div>
                                </div>

                            </div>
                        </div>
                    <?php endforeach; ?>

                   
                    <div class="col-lg-12">
                        <nav aria-label="Page navigation example">
                            <ul class="pagination justify-content-center">
                                <li class="page-item disabled">
                                    <a class="page-link" href="#" tabindex="-1">Previous</a>
                                </li>
                                <li class="page-item active">
                                    <a class="page-link" href="#">1</a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" href="#">2</a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" href="#">3</a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" href="#">Next</a>
                                </li>
                            </ul>
                        </nav>
                    </div>

                </div>
            </div>

            
            <div class="col-md-3">
                <div class="sidebar-widget category">
                    <h2 class="title">Category</h2>
                    <ul>
                        <li><a href="#">Lorem Ipsum</a><span>(83)</span></li>
                        <li><a href="#">Cras sagittis</a><span>(198)</span></li>
                        <li><a href="#">Vivamus</a><span>(95)</span></li>
                        <li><a href="#">Fusce vitae</a><span>(48)</span></li>
                        <li><a href="#">Vestibulum</a><span>(210)</span></li>
                        <li><a href="#">Proin phar</a><span>(78)</span></li>
                    </ul>
                </div>

                <div class="sidebar-widget image">
                    <h2 class="title">Featured Product</h2>
                    <a href="#">
                        <img src="asset/image_product/mt_gaming.jpg" alt="Image">
                    </a>
                </div>

                <div class="sidebar-widget brands">
                    <h2 class="title">Our Brands</h2>
                    <ul>
                        <li><a href="#">Nulla</a><span>(45)</span></li>
                        <li><a href="#">Curabitur</a><span>(34)</span></li>
                        <li><a href="#">Nunc</a><span>(67)</span></li>
                        <li><a href="#">Ullamcorper</a><span>(74)</span></li>
                        <li><a href="#">Fusce</a><span>(89)</span></li>
                        <li><a href="#">Sagittis</a><span>(28)</span></li>
                    </ul>
                </div>

                <div class="sidebar-widget tag">
                    <h2 class="title">Tags Cloud</h2>
                    <a href="#">Lorem ipsum</a>
                    <a href="#">Vivamus</a>
                    <a href="#">Phasellus</a>
                    <a href="#">Pulvinar</a>
                    <a href="#">Curabitur</a>
                    <a href="#">Fusce</a>
                    <a href="#">Sem quis</a>
                    <a href="#">Mollis metus</a>
                    <a href="#">Sit amet</a>
                    <a href="#">Vel posuere</a>
                    <a href="#">Orci luctus</a>
                    <a href="#">Nam lorem</a>
                </div>

            </div>

        </div>
    </div> -->
</div>
<!-- Product List End -->
