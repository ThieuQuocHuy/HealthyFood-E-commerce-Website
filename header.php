<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="description" content="">
        <meta name="author" content="">

        <title>HealthyFood </title>

        <!-- CSS FILES -->      
        <link rel="preconnect" href="https://fonts.googleapis.com">
        
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

        
        <link rel="stylesheet" href="css/css.css">
        <link rel="stylesheet" href="css/vendor.css">
    
           <!--====== Vendor Css ======-->
           <link rel="stylesheet" href="Component/Sanpham/vendor.css">
        <!--====== Utility-Spacing ======-->
        <link rel="stylesheet" href="Component/Sanpham/utility.css">
        <!--====== App ======-->
        <link rel="stylesheet" href="Component/Sanpham/app.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">                  
        <link href="css/bootstrap.min.css" rel="stylesheet">

        <link href="css/bootstrap-icons.css" rel="stylesheet">

        <link href="css/tooplate-crispy-kitchen.css" rel="stylesheet">
        
         <!-- Thư viện animate.cs  -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

        <!-- Thư viện JavaScript của Bootstrap, cung cấp các tính năng tương tác và hiệu ứng cho các thành phần giao diện của Bootstrap. -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

        <!-- Thư viện Font Awesome lấy icon -->
        <script
        src="https://kit.fontawesome.com/b696211014.js"
        crossorigin="anonymous"
        ></script>

        <!-- Định dạng trang -->
        <link rel="stylesheet" href="css/cart.css" />

        <style>
        /*Animation xuất hiện từ dưới lên*/
        .animate__animated.animate__fadeInUp{
        --animate-duration: 1500ms;
        --animate-delay: 1s 
        }
        </style>

    </head>
    
    <body>
        <div>
            
        </div>
<nav class="navbar navbar-expand-lg bg-white shadow-lg">
            <div class="container">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <a class="navbar-brand" href="index.php">
                    HealthyFood
                </a>

                <div class="d-lg-none">
                    <button type="button" class="custom-btn btn btn-danger" data-bs-toggle="modal" data-bs-target="#BookingModal">Đăng nhập</button>
                </div>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item">
                            <a class="nav-link active" href="index.php">Trang chủ</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="menu.php">Thực đơn</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="order.php">Đặt hàng</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="about.php">Giới thiệu</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="cart.php">Giỏ hàng</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="hangdadat.php">Hàng đã đặt</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="contact.php">Liên hệ</a>
                        </li>
                    </ul>
                </div>
                <div class="d-none d-lg-block">
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <a href="register.php">
                            <button type="button" class="custom-btn btn btn-danger"">Đăng ký</button>
                        </a>
                    <?php endif; ?>
                </div>
                <div class="btn">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="logout.php" class="custom-btn btn btn-danger">Đăng xuất</a>
                    <?php else: ?>
                        <a href="login.php"><button type="button" class="custom-btn btn btn-danger"  >Đăng nhập</button></a>
                    <?php endif; ?>
                </div>
            </div>
</nav>