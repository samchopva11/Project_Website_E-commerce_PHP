<?php
session_start();
require_once "../includes/db.php";

// Kiểm tra admin
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    header("Location: ../index.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: manage_users.php");
    exit;
}

$user_id = intval($_GET['id']);
$message = "";

// Lấy thông tin user hiện tại
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows != 1) {
    echo "Người dùng không tồn tại.";
    exit;
}

$user = $result->fetch_assoc();

// Xử lý cập nhật
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $is_admin = isset($_POST['is_admin']) ? 1 : 0;
    $password = $_POST['password'];
    $current_password = $_POST['current_password'];

    // Kiểm tra trùng username với người dùng khác
    if (!password_verify($current_password, $user['password_hash'])) {
        $message = "❌ Mật khẩu cũ không đúng. Không thể cập nhật.";
    }else{
        $sql_check = "SELECT id FROM users WHERE username = ? AND id != ?";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->bind_param("si", $username, $user_id);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();
        if ($result_check->num_rows > 0) {
            $message = "Tên đăng nhập đã tồn tại.";
        } else {
            // Nếu đổi mật khẩu
            if (!empty($password)) {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $sql_update = "UPDATE users SET username = ?, email = ?, is_admin = ?, password_hash = ? WHERE id = ?";
                $stmt_update = $conn->prepare($sql_update);
                $stmt_update->bind_param("ssisi", $username, $email, $is_admin, $password_hash, $user_id);
            } else {
                // Không đổi mật khẩu
                $sql_update = "UPDATE users SET username = ?, email = ?, is_admin = ? WHERE id = ?";
                $stmt_update = $conn->prepare($sql_update);
                $stmt_update->bind_param("ssii", $username, $email, $is_admin, $user_id);
            }

            if ($stmt_update->execute()) {
                $message = "✅ Cập nhật thành công!";
                // Cập nhật lại biến $user để hiển thị form
                $user['username'] = $username;
                $user['email'] = $email;
                $user['is_admin'] = $is_admin;
            } else {
                $message = "❌ Lỗi khi cập nhật dữ liệu.";
            }
        }
    }
    

    
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <title>Sửa tài khoản - Admin</title>
</head>
<body>
<h2 style="text-align: center;">✏️ Sửa tài khoản người dùng</h2>

<?php if ($message): ?>
    <p style="color: red; text-align: center;"><?= $message ?></p>
<?php endif; ?>

<form method="post" style="width: 400px; margin: auto;">
    <label>Tên đăng nhập:</label><br>
    <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required><br><br>

    <label>Mật khẩu cũ:</label><br>
    <input type="password" name="current_password" placeholder="Mật khẩu cũ"><br><br>

    <label>Mật khẩu mới (để trống nếu không đổi):</label><br>
    <input type="password" name="password"><br><br>

    <label><input type="checkbox" name="is_admin" <?= $user['is_admin'] ? 'checked' : '' ?>> Quyền Admin</label><br><br>

    <button type="submit">Cập nhật tài khoản</button>
</form>

<p style="text-align: center;"><a href="manage_users.php">🔙 Quay lại danh sách</a></p>
</body>
</html>
