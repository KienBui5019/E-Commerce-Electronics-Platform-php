            <?php
if (isset($_SESSION['success'])) {
    echo '<div class="alert alert-success text-center">'
        . $_SESSION['success'] .
        '</div>';
    unset($_SESSION['success']);
}

if (isset($_SESSION['login_error'])) {
    echo '<div class="alert alert-danger text-center">'
        . $_SESSION['login_error'] .
        '</div>';
    unset($_SESSION['login_error']);
}
?>
        <!-- Top Header Start -->
        <div class="top-header">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <div class="logo">
                            <a href="">
                                <img src="/buiduykien_2122110362/asset/img/logo.png" alt="Logo">
                            </a>
                        </div>
                    </div>
                  <div class="col-md-4 pt-3">
				<form action="<?= PATH ?>" method="get">
					<div class="input-group">
						<input type="hidden" name="page" value="search">
						<input type="text" class="form-control"  placeholder="Search products" name="product">
						<input type="submit" class="btn btn-success" value="Search"  />	
					</div>
				</form>
			</div>
                    <div class="col-md-3">
                        <div class="user">
                         <div class="dropdown">
    <a href="#" class="dropdown-toggle d-flex align-items-center" data-toggle="dropdown">
        <?php if (isset($_SESSION['user'])): ?>
            <img 
                src="/buiduykien_2122110362/asset/img_avatar/<?= $_SESSION['user']['avatar'] ?? 'default.png' ?>"
                alt="avatar"
                width="32"
                height="32"
                class="rounded-circle mr-2"
            >
            <span><?= htmlspecialchars($_SESSION['user']['user_name']) ?></span>
        <?php else: ?>
            My Account
        <?php endif; ?>
    </a>


    <div class="dropdown-menu">
        <?php if (!isset($_SESSION['user'])): ?>
            <a href="<?= PATH ?>page=login" class="dropdown-item">Login</a>
            <a href="<?= PATH ?>page=registration" class="dropdown-item">Register</a>
        <?php else: ?>
            <a href="<?= PATH ?>page=profile&id=<?= $_SESSION['user']['id'] ?>" class="dropdown-item">
    Profile
</a>
            <a href="<?= PATH ?>page=logout" class="dropdown-item">Logout</a>
        <?php endif; ?>
    </div>
</div>

<?php 
$count = 0;
// Kiểm tra nếu tồn tại mảng amount và nó thực sự là mảng
if(isset($_SESSION['amount']) && is_array($_SESSION['amount'])) {
    // Cộng tổng tất cả các giá trị trong mảng amount (chứa số lượng từng món)
    $count = array_sum($_SESSION['amount']);
}
?>
<a href="index.php?page=list_cart" class="position-relative">
    <i class="fa fa-shopping-cart fa-2x"></i>
    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
        <?= $count ?>
    </span>
</a>

                            <!-- <div class="cart">
                                <i class="fa fa-cart-plus"></i>
                                <span>(0)</span>
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Top Header End -->
		  <!-- Header Start -->
        <div class="header">
            <div class="container">
                <nav class="navbar navbar-expand-md bg-dark navbar-dark">
                    <a href="#" class="navbar-brand">MENU</a>
                    <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                        <div class="navbar-nav m-auto">
                            <a href="<?= PATH ?>" class="nav-item nav-link active">Home</a>
                          <div class="nav-item dropdown products-menu">
                                <a href="<?= PATH ?>page=product" class="nav-link">Products</a>

                                <div class="dropdown-menu rounded-0">
                                   <?php
                                        $parents = $f->getAll(
                                            "SELECT * FROM category WHERE status = 1 AND trash = 0 AND parent = 0"
                                        );

                                        foreach ($parents as $p):
                                    ?>
                                        <div class="dropdown-submenu">
                                            <a class="dropdown-item" href="<?= PATH ?>page=category&slug=<?= $p['slug'] ?>">
                                                <?= $p['category_name'] ?>
                                            </a>

                                            <?php
                                            $sql_child = "SELECT * FROM category WHERE status = ? AND trash = ? AND parent = ?";
                                            $children = $f->getAll($sql_child, [1, 0, $p['id']]);

                                            if (!empty($children)):
                                            ?>
                                                <ul class="submenu">
                                                    <?php foreach ($children as $c): ?>
                                                        <li>
                                                            <a href="<?= PATH ?>page=category&slug=<?= $c['slug'] ?>">
                                                                <?= $c['category_name'] ?>
                                                            </a>
                                                        </li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>


                            <a href="<?= PATH ?>page=list_cart" class="nav-item nav-link">Product Cart</a>
                            <!-- <a href="<?= PATH ?>page=checkout" class="nav-item nav-link">Checkout</a> -->
                            <a href="<?= PATH ?>page=contact" class="nav-item nav-link">Contact Us</a>

                        </div>
                    </div>
                </nav>
            </div>
        </div>
        <!-- Header End -->