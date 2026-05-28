<?php
session_start();
require_once "includes/db.php";

// Lấy tất cả danh mục
$categories_sql = "SELECT id, name FROM categories";
$categories_result = $conn->query($categories_sql);

// Xử lý khi chọn danh mục
$selected_category = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// Lấy sản phẩm theo danh mục
if ($selected_category > 0) {
    $products_sql = "SELECT id, name, price, image FROM products WHERE category_id = ? ORDER BY id DESC";
    $stmt = $conn->prepare($products_sql);
    $stmt->bind_param("i", $selected_category);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $products_sql = "SELECT id, name, price, image FROM products ORDER BY id DESC";
    $result = $conn->query($products_sql);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    if (!isset($_SESSION['user_id'])) {
        $login_required = true;
    } else {
        // Xử lý thêm vào giỏ hàng
        $product_id = intval($_POST['product_id']);
        // Thêm code xử lý giỏ hàng ở đây
        $_SESSION['cart_message'] = "Đã thêm sản phẩm vào giỏ hàng!";
        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <title>Danh sách sản phẩm</title>
    <link rel="stylesheet" href="css/style_products.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<?php 
include "includes/header.php";

// Hiển thị thông báo yêu cầu đăng nhập
if (isset($login_required) && $login_required): ?>
    <div class="login-required">
        <p>Vui lòng đăng nhập để thêm sản phẩm vào giỏ hàng</p>
        <div class="auth-buttons">
            <a href="login.php" class="login-btn">Đăng nhập</a>
            <a href="register.php" class="register-btn">Đăng ký</a>
        </div>
    </div>
<?php endif; ?>
<div class="product-container">
    <h2>Danh sách sản phẩm</h2>
    
    <!-- Hiển thị danh mục -->
    <div class="category-tabs">
        <a href="products.php" class="category-tab <?= $selected_category == 0 ? 'active' : '' ?>">
            <i class="fas fa-list"></i> Tất cả
        </a>
        <?php if ($categories_result && $categories_result->num_rows > 0): ?>
            <?php while ($category = $categories_result->fetch_assoc()): ?>
                <a href="products.php?category=<?= $category['id'] ?>" 
                   class="category-tab <?= $selected_category == $category['id'] ? 'active' : '' ?>">
                    <?php 
                    // Thêm icon khác nhau cho từng danh mục
                    $icon = 'fa-utensils'; // mặc định
                    if (strpos($category['name'], 'Chả Cá') !== false) $icon = 'fa-fish';
                    if (strpos($category['name'], 'Chả Giò') !== false) $icon = 'fa-bacon';
                    if (strpos($category['name'], 'Chả Cây') !== false) $icon = 'fa-carrot';
                    ?>
                    <i class="fas <?= $icon ?>"></i> <?= htmlspecialchars($category['name']) ?>
                </a>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>

    <!-- Hiển thị sản phẩm -->
    <div class="product-list">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="product-card">
                    <a href="product.php?id=<?= $row['id'] ?>">
                        <img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>" />
                        <h3><?= htmlspecialchars($row['name']) ?></h3>
                    </a>
                    <p class="price">Giá: <?= number_format($row['price'], 0, ',', '.') ?>₫</p>
                    <a href="product.php?id=<?= $row['id'] ?>" class="add-to-cart" >
                        <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                        
                    </a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="no-products">Không có sản phẩm nào trong danh mục này.</p>
        <?php endif; ?>
    </div>
</div>

<?php include "includes/footer.php"; ?>


</body>
</html>