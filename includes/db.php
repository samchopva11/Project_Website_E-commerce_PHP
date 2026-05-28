<?php
$servername = "localhost";
$username = "root";         // Mặc định XAMPP là root không mật khẩu
$password = "";
$dbname = "banhang_db";





// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
// Thiết lập charset để tránh lỗi unicode
$conn->set_charset("utf8");
?>



