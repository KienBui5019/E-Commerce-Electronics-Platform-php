<div class="container mt-4" style="max-width: 500px;">
    <h3 class="text-center mb-3">Đăng nhập</h3>
   
<?php if (!empty($_SESSION['login_error'])): ?>
    <div class="alert alert-danger">
        <?= $_SESSION['login_error'] ?>
    </div>
    <?php unset($_SESSION['login_error']); ?>
<?php endif; ?>

    <form action="index.php?page=doLogin" method="post">
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Mật khẩu</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Đăng nhập
        </button>
    </form>
</div>

