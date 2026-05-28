<?php
session_start();
require_once "includes/db.php";

// Lấy toàn bộ sản phẩm
$sql = "SELECT id, name, price, image FROM products ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <title>DANH MỤC CHẢ CÁ</title>
    <link rel="stylesheet" href="css/style_products.css" />
    <style>
        
    </style>
</head>
<body>
<?php include "includes/header.php"; ?>

<h2 style="margin-top: 20px;">DANH MỤC CHẢ CÁ</h2>
<div class="product-list">
    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="product">
                <a href="product.php?id=<?= $row['id'] ?>">
                    <img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>" />
                    <h3><?= htmlspecialchars($row['name']) ?></h3>
                </a>
                <p>Giá: <?= number_format($row['price'], 0, ',', '.') ?>₫</p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>Không có sản phẩm nào.</p>
    <?php endif; ?>
</div>

<?php include "includes/footer.php"; ?>
</body>
</html>
