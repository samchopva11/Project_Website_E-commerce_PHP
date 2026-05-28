<?php
session_start();
require_once "includes/db.php";

if (!isset($_SESSION['user_id'])) {
    $_SESSION['cart_message'] = "Vui lòng đăng nhập để xem giỏ hàng";
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Xử lý cập nhật số lượng sản phẩm
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_quantity'])) {
    $cart_id = $_POST['cart_id'];
    $new_quantity = (int)$_POST['quantity'];
    
    // Kiểm tra số lượng hợp lệ
    if ($new_quantity > 0) {
        // Lấy thông tin sản phẩm để kiểm tra tồn kho
        $check_sql = "SELECT products.stock FROM cart 
                      JOIN products ON cart.product_id = products.id 
                      WHERE cart.id = ? AND cart.user_id = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("ii", $cart_id, $user_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $product = $check_result->fetch_assoc();
            if ($new_quantity <= $product['stock']) {
                $update_sql = "UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param("iii", $new_quantity, $cart_id, $user_id);
                $update_stmt->execute();
                
                // Làm mới trang để hiển thị dữ liệu mới
                header("Location: cart.php");
                exit;
            } else {
                $_SESSION['cart_message'] = "Số lượng vượt quá tồn kho";
            }
        }
    } else {
        $_SESSION['cart_message'] = "Số lượng phải lớn hơn 0";
    }
}

// Lấy giỏ hàng của người dùng
$sql = "SELECT 
            cart.id as cart_id,
            products.name,
            products.price,
            products.image,
            cart.quantity,
            products.id as product_id,
            products.stock
        FROM cart
        JOIN products ON cart.product_id = products.id
        WHERE cart.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng của bạn</title>
    <link rel="stylesheet" href="css/style_cart.css">
    
    </style>
    <script>
        function updateQuantity(cartId, action) {
            const quantityInput = document.getElementById('quantity-' + cartId);
            let newQuantity = parseInt(quantityInput.value);
            const maxStock = parseInt(quantityInput.max);
            
            if (action === 'increase') {
                if (newQuantity < maxStock) {
                    newQuantity++;
                } else {
                    alert('Số lượng không thể vượt quá tồn kho');
                    return;
                }
            } else if (action === 'decrease' && newQuantity > 1) {
                newQuantity--;
            }
            
            quantityInput.value = newQuantity;
            document.getElementById('update-form-' + cartId).submit();
        }
        </script>
</head>
<body>
<?php include "includes/header.php"; ?>

<h2 style="text-align: center; margin-top: 65px">🛒 Giỏ hàng của bạn</h2>

<?php if (isset($_SESSION['cart_message'])): ?>
    <div class="message"><?= $_SESSION['cart_message'] ?></div>
    <?php unset($_SESSION['cart_message']); ?>
<?php endif; ?>

<?php if ($result->num_rows > 0): ?>
    <form id="checkout-form" method="post" action="cart.php">
        <table>
            <thead>
                <tr>
                    <th>Ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Tổng</th>
                    <th>Xóa</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $grand_total = 0;
                while ($row = $result->fetch_assoc()):
                    $subtotal = $row['price'] * $row['quantity'];
                    $grand_total += $subtotal;
                ?>
                    <tr>
                        <td><img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt=""></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= number_format($row['price'], 0, ',', '.') ?>₫</td>
                        <td>
                            <form id="update-form-<?= $row['cart_id'] ?>" method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" class="quantity-control">
                                <input type="hidden" name="cart_id" value="<?= $row['cart_id'] ?>">
                                <input type="hidden" name="update_quantity" value="1">
                                
                                <input style="text-align: center; border-radius: 5px" type="number" id="quantity-<?= $row['cart_id'] ?>" name="quantity" 
                                    value="<?= $row['quantity'] ?>" min="1" max="<?= $row['stock'] ?>"
                                    onchange="this.form.submit()">
                                
                            </form>
                        </td>
                        <td class="subtotal"><?= number_format($subtotal, 0, ',', '.') ?>₫</td>
                        <td>
                            <form action="remove_from_cart.php" method="post" style="display:inline;">
                                <input type="hidden" name="cart_id" value="<?= $row['cart_id'] ?>">
                                <button type="submit" onclick="return confirm('Xóa sản phẩm này khỏi giỏ?')">❌</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <tr>
                    <td colspan="3"><strong>Tổng cộng:</strong></td>
                    <td colspan="2"><strong><?= number_format($grand_total, 0, ',', '.') ?>₫</strong></td>
                    <td>
                        <button type="submit" style="border-radius:5px">✅ Thanh toán</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </form>
<?php else: ?>
    <p style="text-align:center; margin-bottom:200px">Giỏ hàng của bạn đang trống. <a href="products.php">Xem sản phẩm</a></p>
<?php endif; ?>

<?php include "includes/footer.php"; ?>
</body>
</html>