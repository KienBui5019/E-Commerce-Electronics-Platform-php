<!-- Main Slider Start -->
        <div class="home-slider">
            <div class="main-slider">
                <div class="main-slider-item"><img src="/buiduykien_2122110362/asset/img/banner-4.png" alt="Slider Image" /></div>
                <div class="main-slider-item"><img src="/buiduykien_2122110362/asset/img/banner-2.png" alt="Slider Image" /></div>
                <div class="main-slider-item"><img src="/buiduykien_2122110362/asset/img/banner-3.png" alt="Slider Image" /></div>
            </div>
        </div>
        <!-- Main Slider End -->
          <!-- Feature Start-->
        <div class="feature">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-3 col-md-6 feature-col">
                        <div class="feature-content">
                            <i class="fa fa-shield"></i>
                            <h2>Trusted Shopping</h2>
                            <p>
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 feature-col">
                        <div class="feature-content">
                            <i class="fa fa-shopping-bag"></i>
                            <h2>Quality Product</h2>
                            <p>
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 feature-col">
                        <div class="feature-content">
                            <i class="fa fa-truck"></i>
                            <h2>Worldwide Delivery</h2>
                            <p>
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 feature-col">
                        <div class="feature-content">
                            <i class="fa fa-phone"></i>
                            <h2>Telephone Support</h2>
                            <p>
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Feature End-->
        
        
        <?php
        // Lấy 4 sản phẩm mới nhất
        $sql_new = "SELECT * FROM product WHERE status = ? AND trash = 0 ORDER BY create_at DESC LIMIT 4";
        $new_products = $f->getAll($sql_new, [1]); 
        ?>

        <?php
        // Lấy 4 sản phẩm khuyến mãi
        $sql_sale = "SELECT * FROM product WHERE status = ? AND trash = 0 AND price IS NOT NULL ORDER BY sale_price DESC LIMIT 4";
        $sale_products = $f->getAll($sql_sale, [1]);
        ?>


        <?php
         // Lấy 4 sản phẩm được xem nhiều nhất
        $sql_views = "SELECT * FROM product WHERE status = ? AND trash = 0 ORDER BY views DESC LIMIT 4";
        $views_products = $f->getAll($sql_views, [1]);
        ?>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="product-section product-new">
    <div class="ps-header"><h3>Sản phẩm mới nhất</h3></div>
    <div class="ps-slider">
        <?php foreach($new_products as $row): ?>
        <div class="ps-item">
            <div class="ps-image">
                <a href="<?= PATH ?>page=product_detail&slug=<?= $row['slug'] ?>">
                    <img src="asset/image_product/<?= $row['image'] ?>" alt="">
                </a>
                <div class="ps-action">
                    <a href="javascript:void(0);" class="add-to-cart-ajax" data-id="<?= $row['id'] ?>">
                        <i class="fa fa-cart-plus"></i>
                    </a>
                    <a href="<?= PATH ?>page=product_detail&slug=<?= $row['slug'] ?>"><i class="fa fa-search"></i></a>
                </div>
            </div>
            <div class="ps-content">
                <div class="ps-name"><a href="<?= PATH ?>page=product_detail&slug=<?= $row['slug'] ?>"><?= $row['product_name'] ?></a></div>
                <div class="ps-price"><?= number_format($row['price']) ?>đ</div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="product-section product-sale">
    <div class="ps-header"><h3>Sản phẩm khuyến mãi</h3></div>
    <div class="ps-slider">
        <?php foreach($sale_products as $row): ?>
        <div class="ps-item">
            <div class="ps-image">
                <a href="<?= PATH ?>page=product_detail&slug=<?= $row['slug'] ?>">
                    <img src="asset/image_product/<?= $row['image'] ?>" alt="">
                </a>
                <div class="ps-action">
                    <a href="javascript:void(0);" class="add-to-cart-ajax" data-id="<?= $row['id'] ?>">
                        <i class="fa fa-cart-plus"></i>
                    </a>
                    <a href="<?= PATH ?>page=product_detail&slug=<?= $row['slug'] ?>"><i class="fa fa-search"></i></a>
                </div>
            </div>
            <div class="ps-content">
                <div class="ps-name"><a href="<?= PATH ?>page=product_detail&slug=<?= $row['slug'] ?>"><?= $row['product_name'] ?></a></div>
                <div class="ps-price">
                    <?= number_format($row['sale_price']) ?>đ 
                    <span style="text-decoration: line-through; color: #999; font-size: 0.8em; ml-2"><?= number_format($row['price']) ?>đ</span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="product-section product-popular">
    <div class="ps-header"><h3>Sản phẩm được xem nhiều nhất</h3></div>
    <div class="ps-slider">
        <?php foreach($views_products as $row): ?>
        <div class="ps-item">
            <div class="ps-image">
                <a href="<?= PATH ?>page=product_detail&slug=<?= $row['slug'] ?>">
                    <img src="asset/image_product/<?= $row['image'] ?>" alt="">
                </a>
                <div class="ps-action">
                    <a href="javascript:void(0);" class="add-to-cart-ajax" data-id="<?= $row['id'] ?>">
                        <i class="fa fa-cart-plus"></i>
                    </a>
                    <a href="<?= PATH ?>page=product_detail&slug=<?= $row['slug'] ?>"><i class="fa fa-search"></i></a>
                </div>
            </div>
            <div class="ps-content">
                <div class="ps-name"><a href="<?= PATH ?>page=product_detail&slug=<?= $row['slug'] ?>"><?= $row['product_name'] ?></a></div>
                <div class="ps-price"><?= number_format($row['price']) ?>đ</div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
document.querySelectorAll('.add-to-cart-ajax').forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault();
        const id = this.getAttribute('data-id');
        
        fetch('<?= PATH ?>page=add_cart&id=' + id)
            .then(res => {
                Swal.fire({
                    icon: 'success',
                    title: 'Đã thêm vào giỏ!',
                    showConfirmButton: false,
                    timer: 1000,
                    toast: true,
                    position: 'top-end'
                });
            })
            .catch(err => console.log(err));
    });
});
</script>

        <!-- Brand Start -->
        <div class="brand">
            <div class="container">
                <div class="section-header">
                    <h3>Our Brands</h3>
                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec viverra at massa sit amet ultricies. Nullam consequat, mauris non interdum cursus
                    </p>
                </div>
                <div class="brand-slider">
                    <div class="brand-item"><img src="/buiduykien_2122110362/asset/img/logo_iphone.png" alt=""></div>
                    <div class="brand-item"><img src="/buiduykien_2122110362/asset/img/logo_samsung.png" alt=""></div>
                    <div class="brand-item"><img src="/buiduykien_2122110362/asset/img/logo_lenovo.png" alt=""></div>
                </div>
            </div>
        </div>
        <!-- Brand End -->
