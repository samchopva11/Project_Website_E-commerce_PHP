<?php
session_start();
require_once "../includes/db.php";

// Chặn người không phải admin
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    header("Location: ../index.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$product_id = intval($_GET['id']);

// Xóa ảnh sản phẩm trong thư mục uploads (nếu có)
$sql_img = "SELECT image FROM products WHERE id = ?";
$stmt_img = $conn->prepare($sql_img);
$stmt_img->bind_param("i", $product_id);
$stmt_img->execute();
$result_img = $stmt_img->get_result();

if ($result_img->num_rows === 1) {
    $row = $result_img->fetch_assoc();
    $image_path = "../uploads/" . $row['image'];
    if (file_exists($image_path)) {
        unlink($image_path);
    }
}

// Xóa sản phẩm khỏi database
$sql_delete = "DELETE FROM products WHERE id = ?";
$stmt_delete = $conn->prepare($sql_delete);
$stmt_delete->bind_param("i", $product_id);
$stmt_delete->execute();

// Chuyển hướng về trang admin chính
header("Location: index.php");
exit;
