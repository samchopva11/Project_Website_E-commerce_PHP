<?php
session_start();
require_once "../includes/db.php";

// Chỉ cho admin vào
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    header("Location: ../index.php");
    exit;
}

// Lấy toàn bộ sản phẩm
$sql = "SELECT * FROM products ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h2 style="text-align: center;">🛠 Quản lý sản phẩm</h2>

<p style="text-align: center;">
    <a href="add_product.php">➕ Thêm sản phẩm mới</a> |
    <a href="Dashboard_Admin.php">🔙 Về trang chủ Admin</a>

</p>

<table border="1" cellpadding="10" cellspacing="0" style="width: 90%; margin: auto;">
    <tr>
        <th>Ảnh</th>
        <th>Tên sản phẩm</th>
        <th>Giá</th>
        <th>Mô tả</th>
        <th>Hành động</th>
    </tr>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><img src="../uploads/<?= htmlspecialchars($row['image']) ?>" height="80"></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= number_format($row['price'], 0, ',', '.') ?>₫</td>
                <td><?= nl2br(htmlspecialchars($row['description'])) ?></td>
                <td>
                    <a href="edit_product.php?id=<?= $row['id'] ?>">✏️ Sửa</a> |
                    <a href="delete_product.php?id=<?= $row['id'] ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa?')">🗑️ Xóa</a>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="5">Chưa có sản phẩm nào.</td></tr>
    <?php endif; ?>
</table>
</body>
</html>
