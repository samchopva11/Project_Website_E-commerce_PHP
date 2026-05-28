<?php
session_start();
require_once "../includes/db.php";

// Kiểm tra admin
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    header("Location: ../index.php");
    exit;
}

// Lấy danh sách user
$sql = "SELECT id, username, email, is_admin FROM users ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <title>Quản lý tài khoản - Admin</title>
    
</head>
<body>
<h2 style="text-align: center;">👥 Quản lý tài khoản người dùng</h2>

<p style="text-align: center;">
    <a href="add_user.php" class= "card" >➕ Thêm khách hàng mới</a>
    <a href="Dashboard_Admin.php" class= "card">🔙 Về trang chủ Admin</a>
</p>

<table border="1" cellpadding="10" cellspacing="0" style="width: 90%; margin: auto;">
    <tr>
        <th>ID</th>
        <th>Tên đăng nhập</th>
        <th>Email</th>
        <th>Quyền Admin</th>
        <th>Hành động</th>
    </tr>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= $row['is_admin'] ? 'Có' : 'Không' ?></td>
                <td>
                    <a href="edit_user.php?id=<?= $row['id'] ?>">✏️ Sửa</a> |
                    <a href="delete_user.php?id=<?= $row['id'] ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa?')">🗑️ Xóa</a>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="5" style="text-align:center;">Chưa có tài khoản nào.</td></tr>
    <?php endif; ?>
</table>
</body>
</html>
