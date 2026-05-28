<?php
session_start();

// Kiểm tra quyền admin
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        .header {
            background: #2c3e50;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .container {
            display: flex;
            justify-content: center;
            margin-top: 100px;
        }

        .card {
            background: white;
            padding: 30px;
            margin: 20px;
            width: 250  px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            text-align: center;
            border-radius: 10px;
            transition: 0.3s ease;
        }

        .card:hover {
            background: #ecf0f1;
            transform: scale(1.05);
        }

        a {
            text-decoration: none;
            font-size: 18px;
            color: #2c3e50;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>📊 Bảng điều khiển Admin</h1>
    <p>Xin chào, <?= htmlspecialchars($_SESSION['username']) ?> | <a href="../index.php" style="color: #f1c40f;">← Về trang chủ</a></p>
</div>

<div class="container">
    <div >
        <a href="index.php" class="card">📦 Quản lý sản phẩm</a>
    </div>

    <div >
        <a href="manage_users.php" class="card">👥 Quản lý người dùng</a>
    </div>
</div>

<div class="footer">
    <a href="../logout.php">🚪 Đăng xuất</a>
</div>

</body>
</html>
