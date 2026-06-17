<?php
$userId = $_SESSION['user']['id'];

// lấy dữ liệu hiển thị form
$sql    = "SELECT * FROM user WHERE id = ?";
$user = $f->getOne($sql, [$userId]);

     
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user_edit = [
        'name'      => $_POST['name'],
        'email'     => $_POST['email'],
        'user_name' => $_POST['user_name'],
        'phone'     => $_POST['phone'],
        'address'   => $_POST['address'],
        'gender'    => $_POST['gender'],
    ];

    // Upload avatar
    if (!empty($_FILES['avatar']['name'])) {
        $avatarName = time() . '_' . $_FILES['avatar']['name'];
        move_uploaded_file(
            $_FILES['avatar']['tmp_name'],
            'asset/img_avatar/' . $avatarName
        );
        $user_edit['avatar'] = $avatarName;
    }

    // Đổi mật khẩu nếu có
    if (!empty($_POST['password'])) {
        $user_edit['password'] = sha1($_POST['password']);
    }

    // Update DB
    $f->editRecord('user', $userId, $user_edit);

    // Cập nhật lại session để header đổi ngay
    foreach ($user_edit as $key => $value) {
        $_SESSION['user'][$key] = $value;
    }

    $_SESSION['success'] = 'Cập nhật thông tin thành công';

    header('Location: index.php?page=profile');
    exit;
}

?>

<div class="row px-5">
    <div class="col-md-3">
        <ul class="list-group">
            <!-- <li class="list-group-item active">Cập nhật tài khoản</li>
            <li class="list-group-item">Quản lý đơn hàng</li> -->
        </ul>
    </div>

    <div class="col-md-9">
        <h2 class="text-success">Cập nhật tài khoản</h2>

        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?= $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">

  <div class="form-group">
    <label>Họ tên:</label>
    <input type="text" name="name"
           value="<?= htmlspecialchars($user['name'] ?? '') ?>"
           required>
  </div>

  <div class="form-group">
    <label>Avatar:</label>
    <input type="file" name="avatar" class="form-control">
   <img src="/buiduykien_2122110362/asset/img_avatar/<?= htmlspecialchars($user['avatar']) ?>"
     alt="Avatar"
     style="width:80px;margin-top:10px">

  </div>

  <div class="form-group">
    <label>Email:</label>
    <input type="email" name="email"
           value="<?= htmlspecialchars($user['email'] ?? '') ?>"
           required>
  </div>

  <div class="form-group">
    <label>Username:</label>
    <input type="text" name="user_name"
           value="<?= htmlspecialchars($user['user_name'] ?? '') ?>"
           required>
  </div>

  <div class="form-group">
    <label>SĐT:</label>
    <input type="text" name="phone"
           value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
  </div>

  <div class="form-group">
    <label>Địa chỉ:</label>
    <input type="text" name="address"
           value="<?= htmlspecialchars($user['address'] ?? '') ?>">
  </div>

  <div class="form-group gender-group">
    <label>Giới tính:</label><br>
    <label>
      <input type="radio" name="gender" value="Nam"
        <?= ($user['gender'] ?? '') === 'Nam' ? 'checked' : '' ?>>
      Nam
    </label>
    <label style="margin-left:15px">
      <input type="radio" name="gender" value="Nữ"
        <?= ($user['gender'] ?? '') === 'Nữ' ? 'checked' : '' ?>>
      Nữ
    </label>
  </div>

  <div class="form-group">
    <label>Ngày sinh:</label>
    <input type="date" name="birthday"
           value="<?= htmlspecialchars($user['birthday'] ?? '') ?>">
  </div>

  <div class="form-group">
    <label>Mật khẩu mới:</label>
    <input type="password" name="password">
    <small>Để trống nếu không đổi</small>
  </div>

  <div class="form-group">
    <button type="submit" class="btn btn-primary">
      Cập nhật thông tin
    </button>
  </div>

</form>

    </div>
</div>
