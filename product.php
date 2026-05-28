<?php
session_start();
require_once "includes/db.php";

if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit;
}

$product_id = intval($_GET['id']);

// Truy vấn thông tin sản phẩm
$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows != 1) {
    echo "<p>Sản phẩm không tồn tại.</p>";
    exit;
}

$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($product['name']) ?></title>
    <link rel="stylesheet" href="css/style_product.css">
    <style>
        .product-detail {
            display: flex;
            gap: 30px;
            margin-top: 30px;
            padding: 0 20px;
        }
        .product-detail img {
            max-width: 300px;
            object-fit: contain;
        }
    </style>
</head>
<body>
<?php include "includes/header.php"; ?>

<div class="product-detail" >
    <img src="uploads/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
    <div class="product-container">
        <h2><?= htmlspecialchars($product['name']) ?></h2>
        <p><strong>Giá:</strong> <?= number_format($product['price'], 0, ',', '.') ?>₫</p>
        <p><strong>Mô tả:</strong><br><?= nl2br(htmlspecialchars($product['description'])) ?></p>

        <?php if (isset($_SESSION['user_id'])): ?>
            <form action="add_to_cart.php" method="post">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <label for="quantity">Số lượng:</label>
                <input type="number" name="quantity" value="1" min="1" style="width: 60px;">
                <button type="submit">➕ Thêm vào giỏ hàng</button>
            </form>
        <?php else: ?>
            <p><a href="login.php">Đăng nhập để thêm vào giỏ hàng</a></p>
        <?php endif; ?>
    </div>
</div>

<?php include "includes/footer.php"; ?>
</body>
</html>
