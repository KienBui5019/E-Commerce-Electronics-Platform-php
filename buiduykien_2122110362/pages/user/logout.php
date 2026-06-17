<?php
session_start();

unset($_SESSION['user']);
$_SESSION['success'] = 'Đăng xuất thành công';

header('Location: index.php?page=login');
exit;
