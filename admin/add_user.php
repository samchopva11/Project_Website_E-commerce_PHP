<?php
session_start();
require_once "../includes/db.php";

// Kiểm tra quyền admin
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    header("Location: ../index.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    $is_admin = isset($_POST['is_admin']) ? 1 : 0;

    if ($password !== $password_confirm) {
        $message = "Mật khẩu xác nhận không khớp.";
    } else {
        // Kiểm tra username đã tồn tại chưa
        $sql_check = "SELECT id FROM users WHERE username = ?";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->bind_param("s", $username);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();

        if ($result_check->num_rows > 0) {
            $message = "Tên đăng nhập đã tồn tại.";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $sql_insert = "INSERT INTO users (username, email, password_hash, is_admin) VALUES (?, ?, ?, ?)";
            $stmt_insert = $conn->prepare($sql_insert);
            $stmt_insert->bind_param("sssi", $username, $email, $password_hash, $is_admin);

            if ($stmt_insert->execute()) {
                $message = "✅ Thêm tài khoản thành công!";
            } else {
                $message = "❌ Lỗi khi thêm tài khoản.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <title>Thêm tài khoản - Admin</title>
    
</head>
<body>
<h2 style="text-align: center;" class= "card">➕ Thêm tài khoản người dùng mới</h2>

<?php if ($message): ?>
    <p style="color: red; text-align: center;"><?= $message ?></p>
<?php endif; ?>

<form method="post" style="width: 400px; margin: auto;">
    <label>Tên đăng nhập:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Mật khẩu:</label><br>
    <input type="password" name="password" required><br><br>

    <label>Xác nhận mật khẩu:</label><br>
    <input type="password" name="password_confirm" required><br><br>

    <label><input type="checkbox" name="is_admin"> Quyền Admin</label><br><br>

    <button type="submit">Thêm tài khoản</button>
</form>

<p style="text-align: center;"><a href="manage_users.php">🔙 Quay lại danh sách</a></p>
</body>
</html>
