<?php
session_start();

// Giả lập thông tin đăng nhập admin
$_SESSION['user_id'] = 9999; // ID giả lập
$_SESSION['username'] = "TestAdmin";
$_SESSION['is_admin'] = 1;

// Chuyển hướng tới trang quản lý người dùng
header("Location: manage_users.php");
exit;
?>
