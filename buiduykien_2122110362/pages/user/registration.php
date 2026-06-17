<?php
$errors = [];
// Khởi tạo các biến để tránh lỗi Notice khi load form lần đầu
$name = $email = $user_name = $phone = $address = $gender = $birthday = $password = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name      = $_POST['name'] ?? '';
    $email     = $_POST['email'] ?? '';
    $user_name = $_POST['user_name'] ?? '';
    $phone     = $_POST['phone'] ?? '';
    $address   = $_POST['address'] ?? '';
    $gender    = $_POST['gender'] ?? '';
    $birthday  = $_POST['birthday'] ?? '';
    $password  = $_POST['password'] ?? '';

    // ===== KIỂM TRA VALIDATION =====
    if ($name === '') $errors[] = 'Họ tên không được rỗng';
    if ($user_name === '') $errors[] = 'Tên đăng nhập không được rỗng';
    if ($address === '') $errors[] = 'Địa chỉ không được rỗng';
    if ($gender === '') $errors[] = 'Bạn phải chọn giới tính';
    if ($birthday === '') $errors[] = 'Bạn phải chọn ngày sinh';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email không hợp lệ';
    
    if (!preg_match('/^\d{10}$/', $phone)) {
        $errors[] = 'Số điện thoại phải đúng 10 chữ số';
    }

    $pwdPattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{6,}$/';
    if (!preg_match($pwdPattern, $password)) {
        $errors[] = 'Mật khẩu phải ít nhất 6 ký tự, gồm chữ hoa, chữ thường, số và ký tự đặc biệt';
    }

    // ===== XỬ LÝ KHI KHÔNG CÓ LỖI =====
    if (empty($errors)) {
        $avatar_name = "temp.png"; 

        require_once('lib/file.php');
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $upload = new Upload();
            $avatar_name = $_FILES['avatar']['name'];
            $upload->doUpload($_FILES['avatar']);
        }

        // Tạo mảng dữ liệu riêng biệt (đặt tên là $data)
        $data = [
            'user_name' => $user_name,
            'email'     => $email,
            'name'      => $name,
            'phone'     => $phone,
            'address'   => $address,
            'gender'    => $gender,
            'birthday'  => $birthday,
            'password'  => sha1($password), // Lưu ý: Nên dùng password_hash ở dự án thực tế
            'avatar'    => $avatar_name
        ];

        // Gọi hàm addRecord với mảng $data (PHẢI NẰM TRONG IF EMPTY ERRORS)
        $value = $f->addRecord("user", $data);

        if ($value) {
            echo "<p style='color:green; text-align:center;'>Đăng ký thành công</p>";
            // Xóa biến để form reset
            $name = $email = $user_name = $phone = $address = $gender = $birthday = $password = '';
        }
    }
}
?>


<div class="form-register">
  <h2 class="text-center text-white mb-4">REGISTRATION</h2>
    <?php
  if (!empty($errors)) {
      echo '<div class="error-messages" style="color:red; margin-bottom:10px;">';
      foreach ($errors as $error) {
          echo '<p>' . htmlspecialchars($error) . '</p>';
      }
      echo '</div>';
  }
  ?>

<form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>?page=registration" method="post" enctype="multipart/form-data">
    <div class="form-group">
      <label>Họ Tên:</label>
      <input type="text" name="name" value="<?= isset($name) ? htmlspecialchars($name) : '' ?>" required>
    </div>

     <div class="form-group">
            <label for="image" class="form-label">Avatar:</label>
            <input type="file" class="form-control" name="avatar" />
        </div>

    <div class="form-group">
      <label>Email:</label>
      <input type="email" name="email" value="<?= isset($email) ? htmlspecialchars($email) : '' ?>" required>
    </div>

    <div class="form-group">
      <label>Username:</label>
      <input type="text" name="user_name" value="<?= isset($user_name) ? htmlspecialchars($user_name) : '' ?>" required>
    </div>

    <div class="form-group">
      <label>SĐT:</label>
      <input type="text" name="phone" value="<?= isset($phone) ? htmlspecialchars($phone) : '' ?>" required>
    </div>

    <div class="form-group">
      <label>Địa chỉ:</label>
      <input type="text" name="address" value="<?= isset($address) ? htmlspecialchars($address) : '' ?>" required>
    </div>

   <div class="form-group gender-group">
  <label class="gender-label">Giới tính:</label>
  <div class="gender-options">
    <label>
      <input type="radio" name="gender" value="Nam" <?= (isset($gender) && $gender === 'Nam') ? 'checked' : '' ?> required> Nam
    </label>
    <label>
      <input type="radio" name="gender" value="Nữ" <?= (isset($gender) && $gender === 'Nữ') ? 'checked' : '' ?> required> Nữ
    </label>
  </div>
</div>


    <div class="form-group">
      <label>Ngày sinh:</label>
      <input type="date" name="birthday"  value="<?= isset($birthday) ? htmlspecialchars($birthday) : '' ?>" required>
    </div>

    <div class="form-group">
      <label>Mật khẩu:</label>
      <input type="password" name="password" value="<?= isset($password) ? htmlspecialchars($password) : '' ?>"  required>
    </div>

    <div class="form-group">
      <button type="submit">Register</button>
    </div>

  </form>

  <p class="text-center mt-3">
    Đã có tài khoản?
    <a href="<?= PATH ?>page=login" style="color:black;">Đăng nhập</a>
  </p>
</div>

