<?php
session_start();
require_once "../includes/db.php";

// Kiểm tra quyền admin
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    header("Location: ../index.php");
    exit;
}

$message = "";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$product_id = intval($_GET['id']);
$categories = []; // Mảng lưu danh sách danh mục

// Lấy danh sách danh mục từ database
$sql_categories = "SELECT id, name FROM categories";
$categories_result = $conn->query($sql_categories);
if ($categories_result) {
    $categories = $categories_result->fetch_all(MYSQLI_ASSOC);
}

// Lấy dữ liệu sản phẩm hiện tại
$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows != 1) {
    echo "Sản phẩm không tồn tại.";
    exit;
}

$product = $result->fetch_assoc();

// Xử lý cập nhật khi submit form
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);
    $image_name = $product['image']; // giữ ảnh cũ nếu không upload mới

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
        // Nếu upload ảnh mới
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $upload_dir = "../uploads/";
            $new_image_name = time() . "_" . basename($_FILES['image']['name']);
            $image_tmp = $_FILES['image']['tmp_name'];
            $ext = strtolower(pathinfo($new_image_name, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];

            if (!in_array($ext, $allowed)) {
                $message = "Chỉ cho phép file ảnh JPG, PNG, GIF.";
            } else {
                if (move_uploaded_file($image_tmp, $upload_dir . $new_image_name)) {
                    // Xóa ảnh cũ nếu cần (bạn có thể thêm code xóa file cũ ở đây)
                    $image_name = $new_image_name;
                } else {
                    $message = "Không thể upload ảnh mới.";
                }
            }
        }

        if (empty($message)) {
            // Cập nhật DB
            $sql_update = "UPDATE products SET name = ?, description = ?, price = ?, image = ?, category_id = ? WHERE id = ?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bind_param("ssdsii", $name, $description, $price, $image_name, $category_id, $product_id);

            if ($stmt_update->execute()) {
                $message = "✅ Cập nhật sản phẩm thành công!";
                // Lấy lại dữ liệu mới
                $product['name'] = $name;
                $product['description'] = $description;
                $product['price'] = $price;
                $product['image'] = $image_name;
                $product['category_id'] = $category_id;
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
    <title>Sửa sản phẩm - Admin</title>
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
        img.preview {
            max-height: 150px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
<h2 style="text-align: center;">✏️ Sửa sản phẩm</h2>

<?php if ($message): ?>
    <p style="color: <?= strpos($message, '✅') !== false ? 'green' : 'red' ?>; text-align: center;"><?= $message ?></p>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" style="width: 400px; margin: auto;">
    <div class="form-group">
        <label>Tên sản phẩm:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
    </div>

    <div class="form-group">
        <label>Mô tả:</label>
        <textarea name="description" rows="4" required><?= htmlspecialchars($product['description']) ?></textarea>
    </div>

    <div class="form-group">
        <label>Giá (VNĐ):</label>
        <input type="number" name="price" step="0.01" value="<?= htmlspecialchars($product['price']) ?>" required>
    </div>

    <div class="form-group">
        <label>Danh mục:</label>
        <select name="category_id" required>
            <option value="">-- Chọn danh mục --</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>" <?= $product['category_id'] == $category['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Ảnh sản phẩm hiện tại:</label>
        <img src="../uploads/<?= htmlspecialchars($product['image']) ?>" class="preview">
    </div>

    <div class="form-group">
        <label>Thay đổi ảnh mới (nếu muốn):</label>
        <input type="file" name="image" accept="image/*">
    </div>

    <div class="form-group" style="text-align: center;">
        <button type="submit" style="padding: 10px 20px; background-color: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer;">
            Cập nhật sản phẩm
        </button>
    </div>
</form>

<p style="text-align: center;"><a href="index.php">🔙 Quay lại danh sách</a></p>
</body>
</html>