<?php
session_start();
require_once "includes/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login = trim($_POST['login']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);

    $sql = "SELECT * FROM users WHERE username = ? OR email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $login, $login);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password_hash'])) {
            // Thiết lập session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['is_admin'] = $user['is_admin'];

            // Nếu chọn "Ghi nhớ mật khẩu"
            if ($remember) {
                // Lưu username vào cookie (KHÔNG lưu mật khẩu)
                setcookie('remembered_username', $login, time() + 60 * 60 * 24 * 30, '/', '', true, true); // Secure & HttpOnly
            } else {
                // Xóa cookie nếu không chọn ghi nhớ
                setcookie('remembered_username', '', time() - 3600, '/');
            }

            header("Location: index.php");
            exit;
        }
    }

    $error = "❌ Tên đăng nhập hoặc mật khẩu không đúng.";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - Đồ Chiên Nhất</title>
    <link rel="stylesheet" href="css/auth.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<div class="auth-container">
    <h2><i class="fas fa-sign-in-alt"></i> Đăng nhập</h2>

    <?php if ($error): ?>
        <div class="error-message message">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="post" class="auth-form">
        <label for="login"><i class="fas fa-user"></i> Tên đăng nhập hoặc Email:</label>
        <input type="text" name="login" id="login" required 
               value="<?= isset($_COOKIE['remembered_username']) ? htmlspecialchars($_COOKIE['remembered_username']) : '' ?>" 
               placeholder="Nhập tên đăng nhập hoặc email" />

        <label for="password"><i class="fas fa-lock"></i> Mật khẩu:</label>
        <input type="password" name="password" id="password" required 
               placeholder="Nhập mật khẩu" 
               autocomplete="current-password" />

        <div class="remember-me">
            <input type="checkbox" name="remember" id="remember" <?= isset($_COOKIE['remembered_username']) ? 'checked' : '' ?>>
            <label for="remember">Ghi nhớ tên đăng nhập</label>
        </div>

        <button type="submit"><i class="fas fa-sign-in-alt"></i> Đăng nhập</button>
    </form>

    <div class="auth-links">
        <p>Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a></p>
        <p><a href="forgot-password.php">Quên mật khẩu?</a></p>
    </div>
</div>

<script>
// Kích hoạt autofill password khi có username được ghi nhớ
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('login').value !== '') {
        document.getElementById('password').focus();
    }
});
</script>
</body>
</html>






