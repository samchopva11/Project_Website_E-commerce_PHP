<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "../includes/db.php";

// Chặn người dùng không phải admin
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    header("Location: ../index.php");
    exit;
}

$message = "";
$categories = []; // Mảng lưu danh sách danh mục

// Lấy danh sách danh mục từ database
$sql_categories = "SELECT id, name FROM categories";
$categories_result = $conn->query($sql_categories);
if ($categories_result) {
    $categories = $categories_result->fetch_all(MYSQLI_ASSOC);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);
    $image_name = "";

    // Validate danh mục
    $valid_category = false;
    foreach ($categories as $cat) {
        if ($cat['id'] == $category_id) {
            $valid_category = true;
            break;
        }
    }

    if (!$valid_category) {
        $message = "Vui lòng chọn danh mục hợp lệ.";
    } else {
        // Xử lý upload ảnh
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $upload_dir = "../uploads/";
            $image_tmp = $_FILES['image']['tmp_name'];
            $image_name = time() . "_" . basename($_FILES['image']['name']);
            $image_path = $upload_dir . $image_name;

            // Kiểm tra đuôi file ảnh
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                $message = "Chỉ cho phép file ảnh JPG, PNG, GIF.";
            } elseif (move_uploaded_file($image_tmp, $image_path)) {
                // Lưu vào DB
                $sql = "INSERT INTO products (name, description, price, image, category_id) VALUES (?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssdsi", $name, $description, $price, $image_name, $category_id);

                if ($stmt->execute()) {
                    $message = "✅ Thêm sản phẩm thành công!";
                } else {
                    $message = "❌ Lỗi khi lưu vào cơ sở dữ liệu.";
                }
            } else {
                $message = "❌ Không thể upload ảnh.";
            }
        } else {
            $message = "Vui lòng chọn ảnh.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm sản phẩm - Admin</title>
    <style>
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        select, input, textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        .button {
            padding: 10px 20px;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 4px 2px;
            transition: background-color 0.3s;
        }
        
        .button-submit {
            background-color: #4CAF50;
        }
        
        .button-submit:hover {
            background-color: #45a049;
        }
        
        .button-cancel {
            background-color: #f44336;
        }
        
        .button-cancel:hover {
            background-color: #d32f2f;
        }
    </style>
</head>
<body>
    <h2 style="text-align: center;">➕ Thêm sản phẩm mới</h2>

    <?php if ($message): ?>
        <p style="color: <?= strpos($message, '✅') !== false ? 'green' : 'red' ?>; text-align: center;"><?= $message ?></p>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" style="width: 400px; margin: auto;">
        <div class="form-group">
            <label>Tên sản phẩm:</label>
            <input type="text" name="name" required>
        </div>

        <div class="form-group">
            <label>Mô tả:</label>
            <textarea name="description" rows="4" required></textarea>
        </div>

        <div class="form-group">
            <label>Giá (VNĐ):</label>
            <input type="number" name="price" step="0.01" required>
        </div>

        <div class="form-group">
            <label>Danh mục:</label>
            <select name="category_id" required>
                <option value="">-- Chọn danh mục --</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Ảnh sản phẩm:</label>
            <input type="file" name="image" accept="image/*" required>
        </div>

        <div class="form-group" style="text-align: center;">
            <button type="submit" class="button button-submit">Thêm sản phẩm</button>
            <a href="index.php" class="button button-cancel">Hủy bỏ</a>
        </div>
    </form>

    <p style="text-align: center;"><a href="index.php">🔙 Quay lại danh sách</a></p>

    <script>
        document.querySelector('.button-cancel').addEventListener('click', function(e) {
            if (!confirm('Bạn có chắc muốn hủy bỏ? Mọi thay đổi sẽ không được lưu.')) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>