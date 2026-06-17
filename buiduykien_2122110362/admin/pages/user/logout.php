<?php
// Đảm bảo session đã được khởi tạo
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Xóa session của Admin (khớp với tên biến bạn dùng trong Menu)
if (isset($_SESSION['admin'])) {
    unset($_SESSION['admin']);
}

// 2. Có thể xóa thêm các thông báo tạm thời nếu cần
unset($_SESSION['success']);
unset($_SESSION['error']);

// 3. Thông báo cho người dùng
$_SESSION['success'] = 'Bạn đã đăng xuất khỏi hệ thống quản trị.';

// 4. Chuyển hướng về trang đăng nhập Admin
// Nếu ADMIN_PATH của bạn đã có index.php? thì chỉ cần page=admin_login
header('Location: index.php?page=admin_login');
exit;