<?php

session_start();
require_once 'lib/coreFunction.php';
require_once 'config/path.php';

$f = new CoreFunction();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?page=login');
    exit;
}

$email    = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($email === '' || $password === '') {
    $_SESSION['login_error'] = 'Vui lòng nhập đầy đủ thông tin';
    header('Location: index.php?page=login');
    exit;
}

$sql  = "SELECT * FROM user WHERE email = ? AND password = ?";
$user = $f->getOne($sql, [$email, sha1($password)]);

if ($user) {
    $_SESSION['user'] = [
        'id'        => $user['id'],
        'user_name' => $user['user_name'],
        'email'     => $user['email'],
        'avatar'    => $user['avatar'],

        'phone'     => $user['phone'],   
        'address'   => $user['address']
    ];

   $_SESSION['success'] = 'Đăng nhập thành công';
header('Location: index.php');
exit;
}

$_SESSION['login_error'] = 'Sai email hoặc mật khẩu';
header('Location: index.php?page=login');
exit;
