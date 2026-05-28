<?php
session_start();
require_once "includes/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $password_confirm = trim($_POST['password_confirm']);

    // Validate input
    if (empty($username) || empty($email) || empty($password) || empty($password_confirm)) {
        $message = "Vui lòng điền đầy đủ thông tin.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Email không hợp lệ.";
    } elseif ($password !== $password_confirm) {
        $message = "Mật khẩu không khớp.";
    } else {
        // Check if username or email exists
        $sql_check = "SELECT id FROM users WHERE username = ? OR email = ?";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->bind_param("ss", $username, $email);
        $stmt_check->execute();
        $stmt_check->store_result();

        if ($stmt_check->num_rows > 0) {
            $message = "Tên đăng nhập hoặc email đã tồn tại.";
        } else {
            // Hash password
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user
            $sql_insert = "INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)";
            $stmt_insert = $conn->prepare($sql_insert);
            $stmt_insert->bind_param("sss", $username, $email, $password_hash);

            if ($stmt_insert->execute()) {
                $message = "Đăng ký thành công! <a href='login.php'>Đăng nhập ngay</a>";
            } else {
                $message = "Lỗi khi đăng ký, vui lòng thử lại.";
            }
        }
        $stmt_check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <title>Đăng ký tài khoản</title>
    <link rel="stylesheet" href="css/auth.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<div class="auth-container">
    <h2><i class="fas fa-user-plus"></i> Đăng ký tài khoản</h2>

    <?php if ($message) : ?>
        <div class="<?= strpos($message, 'thành công') !== false ? 'success-message' : 'error-message' ?> message">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <form method="post" action="" class="auth-form">
        <label for="username"><i class="fas fa-user"></i> Tên đăng nhập:</label>
        <input type="text" name="username" id="username" required placeholder="Nhập tên đăng nhập">

        <label for="email"><i class="fas fa-envelope"></i> Email:</label>
        <input type="email" name="email" id="email" required placeholder="Nhập email">

        <label for="password"><i class="fas fa-lock"></i> Mật khẩu:</label>
        <input type="password" name="password" id="password" required placeholder="Nhập mật khẩu">

        <label for="password_confirm"><i class="fas fa-lock"></i> Xác nhận mật khẩu:</label>
        <input type="password" name="password_confirm" id="password_confirm" required placeholder="Nhập lại mật khẩu">

        <button type="submit"><i class="fas fa-sign-in-alt"></i> Đăng ký</button>
    </form>

    <div class="auth-links">
        <p>Đã có tài khoản? <a href="login.php">Đăng nhập ngay</a></p>
    </div>
</div>
</body>
</html>