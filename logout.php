<?php
session_start();
session_unset();
session_destroy();

header("Location: index.php");
exit;

// <?php
// session_start();

// // Xóa tất cả session
// $_SESSION = array();
// session_destroy();

// // Xóa cookie ghi nhớ username nếu có
// setcookie('remembered_username', '', time() - 3600, '/');

// header("Location: login.php");
// exit;
// ?>