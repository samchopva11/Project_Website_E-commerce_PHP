<?php
session_start();
require_once "../includes/db.php";

// Kiểm tra quyền admin
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    header("Location: ../index.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: manage_users.php");
    exit;
}

$user_id = intval($_GET['id']);

// Không cho admin xóa chính mình (bạn có thể điều chỉnh tùy ý)
if ($user_id == $_SESSION['user_id']) {
    echo "Bạn không thể xóa tài khoản đang đăng nhập.";
    exit;
}

// Xóa user khỏi DB
$sql = "DELETE FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

header("Location: manage_users.php");
exit;
