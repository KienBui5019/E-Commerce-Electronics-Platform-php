<?php
// 1. Khởi tạo session an toàn (tránh lỗi Notice bạn gặp lúc nãy)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../lib/coreFunction.php';
require_once '../config/path.php';

$f = new CoreFunction();

// 2. Chặn truy cập trực tiếp từ trình duyệt (chỉ cho phép POST từ form)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . ADMIN_PATH . 'page=login');
    exit;
}

// 3. Lấy dữ liệu và làm sạch
$email    = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($email === '' || $password === '') {
    $_SESSION['login_error'] = 'Vui lòng nhập đầy đủ thông tin';
    header('Location: ' . ADMIN_PATH . 'page=login');
    exit;
}

// 4. Kiểm tra Database
// Sử dụng thêm điều kiện trash = 0 và status = 1 để đảm bảo tài khoản đang hoạt động
$sql  = "SELECT * FROM user WHERE email = ? AND password = ? AND role = ? AND status = 1 AND trash = 0";
$user = $f->getOne($sql, [$email, sha1($password), 'admin']);

if ($user) {
    // 5. Đăng nhập thành công - Lưu Session
    $_SESSION['admin'] = [
        'id'        => $user['id'],
        'user_name' => $user['user_name'],
        'email'     => $user['email'],
        'avatar'    => $user['avatar'] ?? ''
    ];

    $_SESSION['success'] = 'Đăng nhập thành công';
    
    // Vì ADMIN_PATH đã có sẵn "index.php?" nên chỉ cần nối thêm "page=dashboard"
    header('Location: ' . ADMIN_PATH );
    exit;
} else {
    // 6. Đăng nhập thất bại
    $_SESSION['login_error'] = 'Email, mật khẩu không đúng hoặc tài khoản bị khóa';
    header('Location: ' . ADMIN_PATH . 'page=login');
    exit;
}