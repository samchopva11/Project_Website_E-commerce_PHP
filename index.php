<?php
session_start();
require_once "includes/db.php";

// Lấy vài sản phẩm mới nhất để hiển thị (ví dụ 4 sản phẩm)
$sql = "SELECT id, name, price, image FROM products ORDER BY id DESC LIMIT 4";
$result = $conn->query($sql);
error_reporting(0);
ini_set('display_errors', 0);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <title>Trang chủ</title>
    <link rel="stylesheet" href="css/style_index.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    



<!-- Header -->

</head>
<body>
    <?php include "includes/header.php"; ?>

    <main>
            <!-- Navigation Menu -->
        

        <!-- Banner -->
        <section class="banner">
            <img src="image_project/edit_banner.png" alt="Khuyến mãi lớn">
        </section>

        <!-- Danh mục sản phẩm nổi bật -->
        <section style="margin-bottom: 10px;">
            <h2>Sản phẩm nổi bật</h2>
            <div class="product-grid">
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <div class="product-card">
                            <a href="product.php?id=<?= $row['id'] ?>">
                                <img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>" />
                                <h3><?= htmlspecialchars($row['name']) ?></h3>
                            </a>
                            <p class="price">Giá: <?= number_format($row['price'], 0, ',', '.') ?>₫</p>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>Chưa có sản phẩm nào.</p>
                <?php endif; ?>
                
            
            </div>
        </section>
    </main>

    


    
    <?php include "includes/footer.php"; ?>
</body>
</html>
