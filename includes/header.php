<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>


<style>
  header {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 1000;
    background-color: white;
    transition: all 0.3s ease;
  }

  .header-scrolled {
    opacity: 0.9;
    transform: scale(0.95);
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
  }

  body {
    padding-top: 100px; /* Khoảng trống để không che nội dung */
  }
</style>

    
    
<link rel="stylesheet" href="css/style_header.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<header class="header-wrapper">
    <div class="container">
        <!-- Phần trên cùng: logo, user, search -->
        <div class="header-top">
            <div class="logo"> <a href="index.php" style="text-decoration: none;">FISHCAKE DƯỠNG PHỤNG</a></div>
            
            <div class="search-bar">
                <input type="text" placeholder="Tìm sản phẩm, danh mục...">
                <button><i class="fas fa-search"></i> Tìm kiếm</button>
            </div>
            
            
            <div class="header-actions">
                <nav>
                    <?php if (isset($_SESSION['username'])): ?>
                        <div class="login-header">
                            <span><i class="fas fa-user"></i> Xin chào, <?= htmlspecialchars($_SESSION['username']) ?></span>
                        </div>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
        
        <!-- Phần menu chính -->
        <div class="header-bottom">
            <nav class="main-nav">
                <a class="nav-button" href="index.php"><i class="fas fa-home"></i> Trang chủ</a>
                <a class="nav-button" href="about.php">Giới thiệu</a>
                <a class="nav-button" href="products.php"><i class="fas fa-box-open"></i> Sản phẩm</a>
                <a class="nav-button cart-button" href="cart.php">
                    <i class="fas fa-shopping-cart"></i> Giỏ hàng
                    <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                        <span class="cart-count"><?= count($_SESSION['cart']) ?></span>
                    <?php endif; ?>
                </a>
                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1): ?>
                    <a class="nav-button admin-button" href="admin/Dashboard_Admin.php"><i class="fas fa-user-cog"></i> Admin</a>
                <?php endif; ?>
                <?php if (isset($_SESSION['username'])): ?>
                    <a class="nav-button auth-button" href="logout.php"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a>
                <?php else: ?>
                    <a class="nav-button auth-button" href="login.php"><i class="fas fa-sign-in-alt"></i> Đăng nhập</a>
                    <a class="nav-button auth-button" href="register.php"><i class="fas fa-user-plus"></i> Đăng ký</a>
                <?php endif; ?>
            </nav>
        </div>
        
        <!-- Phần menu dropdown -->
        <nav class="nav">
            <ul>
                <li>
                    <a href="products.php?category=1">Chả Cá<i class="fa-solid fa-chevron-down" style="margin-left: 5px; font-size: 12px;"></i></a>
                    <div class="dropdown">
                        <a href="#">Chả Chiên</a>
                        <a href="#">Chả Hấp</a>
                        <a href="#">Chả Cá Sống</a>
                    </div>
                </li>
                <li>
                    <a href="products.php?category=2">Chả Giò<i class="fa-solid fa-chevron-down" style="margin-left: 5px; font-size: 12px;"></i></a>
                    <div class="dropdown">
                        <a href="#">Chả Giò Tôm Thịt</a>
                        <a href="#">Chả Giò Rế</a>
                        <a href="#">Chả Giò Chay</a>
                        <a href="#">Chả Giò Pía</a>
                    </div>
                </li>
                <li>
                    <a href="products.php?category=3">Chả Cây<i class="fa-solid fa-chevron-down" style="margin-left: 5px; font-size: 12px;"></i></a>
                    <div class="dropdown">
                        <a href="#">Chả Lá</a>
                        <a href="#">Chả Bò</a>
                        <a href="#">Chả Lụa</a>
                    </div>
                </li>
                <li><a href="#">Tư Vấn</a></li>
            </ul>
        </nav>
    </div>
    
    <script>
        window.addEventListener('scroll', function() {
            const header = document.querySelector('.header-wrapper');
            if (window.scrollY > 50) {
                header.classList.add('header-scrolled');
            } else {
                header.classList.remove('header-scrolled');
            }
        });
    </script>
</header>

