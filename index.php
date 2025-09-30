<?php 
// Kết nối database
require_once "database/config.php";

$database = new DataBase();
$db = $database->getConnection();

// Truy vấn để lấy danh mục và sản phẩm tương ứng
$query = "SELECT * FROM product WHERE category_id = '1'";
$stmt = $db->prepare($query);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
        
    <?php
    include ("header.php")
    ?>
    <main>
        <section class="hero">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5 col-12 m-auto">
                        <div class="heroText">
                            <h1 class="text-white mb-lg-5 mb-3">Bữa Ăn Ngon</h1>
                            <div class="c-reviews my-3 d-flex flex-wrap align-items-center">
                                <div class="d-flex flex-wrap align-items-center">
                                    <h4 class="text-white mb-0 me-3">4.4/5</h4>
                                    <div class="reviews-stars">
                                        <i class="bi-star-fill reviews-icon"></i>
                                        <i class="bi-star-fill reviews-icon"></i>
                                        <i class="bi-star-fill reviews-icon"></i>
                                        <i class="bi-star-fill reviews-icon"></i>
                                        <i class="bi-star reviews-icon"></i>
                                    </div>
                                </div>
                                <p class="text-white w-100">Từ <strong>2,611+</strong> Đánh giá của khách hàng</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7 col-12">
                        <div id="carouselExampleCaptions" class="carousel carousel-fade hero-carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <div class="carousel-image-wrap">
                                        <img src="images/slide/danhgiacao3.jpg" class="img-fluid carousel-image" alt="">
                                    </div>
                                    
                                    <div class="carousel-caption">
                                        <span class="text-white">
                                            <i class="bi-geo-alt me-2"></i>
                                            Quận 12, Hồ Chí Minh
                                        </span>
                                        <h4 class="hero-text"> HealthyFood</h4>
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <div class="carousel-image-wrap">
                                        <img src="images/slide/Beefsteak_tieu_xanh_trung_hap.jpg" class="img-fluid carousel-image" alt="">
                                    </div>
                                    
                                    <div class="carousel-caption">
                                        <div class="d-flex align-items-center">
                                            <h4 class="hero-text">Beefsteak tiêu xanh trứng hấp + Salad</h4>
                                            <span class="price-tag ms-4">50.000<small>đ</small></span>
                                        </div>
                                        <div class="d-flex flex-wrap align-items-center">
                                            <h5 class="reviews-text mb-0 me-3">3.8/5</h5>
                                            <div class="reviews-stars">
                                                <i class="bi-star-fill reviews-icon"></i>
                                                <i class="bi-star-fill reviews-icon"></i>
                                                <i class="bi-star-fill reviews-icon"></i>
                                                <i class="bi-star reviews-icon"></i>
                                                <i class="bi-star reviews-icon"></i>
                                            </div>
                                        </div>
                                    </div>
                                    </div>

                                    <div class="carousel-item">
                                        <div class="carousel-image-wrap">
                                            <img src="images/slide/Com_tron_thap_cam.jpg" class="img-fluid carousel-image" alt="">
                                        </div>
                                        
                                        <div class="carousel-caption">
                                            <div class="d-flex align-items-center">
                                                <h4 class="hero-text">Cơm trộn thập cẩm</h4>

                                                <span class="price-tag ms-4">40.000<small>đ</small></span>
                                            </div>

                                            <div class="d-flex flex-wrap align-items-center">
                                                <h5 class="reviews-text mb-0 me-3">4.2/5</h5>

                                                <div class="reviews-stars">
                                                    <i class="bi-star-fill reviews-icon"></i>
                                                    <i class="bi-star-fill reviews-icon"></i>
                                                    <i class="bi-star-fill reviews-icon"></i>
                                                    <i class="bi-star-fill reviews-icon"></i>
                                                    <i class="bi-star reviews-icon"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>

                                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="video-wrap">
                    <video autoplay="" loop="" muted="" class="custom-video" poster="">
                        <source src="video\video3.mp4" type="video/mp4">
                        Trình duyệt của bạn không hỗ trợ video.
                    	</video>
                </div>

                <div class="overlay"></div>
            </section>

    <section class="how-it-work">
        <div class="container-fluid">
            <h2 class="title title-center pb-4 mb-5">Cách đặt hàng</h2>
            <div class="row">
                <div class="offset-xl-1 col-xl-10">
                    <div class="row slider">
                        <div class="col-md-6 col-lg-3 mb-3">
                            <div class="item">
                                <i class="bi bi-card-checklist"></i>
                                 <p class="title">Chọn Gói Ăn</p>
                                <p>Chọn gói ăn phù hợp với nhu cầu của bạn và điền đầy đủ thông tin giao hàng</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 mb-3">
                            <div class="item">
                                <i class="bi bi-fire"></i>
                                <p class="title">HealthyFoodfood nấu</p>
                                <p>Chúng tôi lựa chọn những nguyên liệu tốt nhất và nấu trong bếp công nghiệp hiện đại</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 mb-3">
                            <div class="item">
                                <i class="bi bi-truck"></i>
                                <p class="title">Giao hàng</p>
                                <p>Đội ngũ giao hàng của Healthyfood sẽ giao tận nơi các phần ăn cho bạn mỗi ngày</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 mb-3">
                            <div class="item">
                                <i class="bi bi-emoji-smile-fill"></i>
                                <p class="title">Thưởng thức</p>
                                <p>Không cần suy nghĩ, shopping hay nấu nướng dầu mỡ, chỉ cần hâm và thưởng thức!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<section class="menu section-padding">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="text-center mb-lg-5 mb-4">Thực đơn đặc biệt</h2>
            </div>
                    <?php foreach ($products as $product): ?>   
            
                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="menu-thumb">
                                <div class="menu-image-wrap">
                                    <img src="<?= htmlspecialchars($product['img']) ?>" class="img-fluid menu-image" alt="<?= htmlspecialchars($product['product_name']) ?>">
                                </div>

                                <div class="menu-info d-flex flex-wrap align-items-center">
                                    <h6 class="mb-0"><?= htmlspecialchars($product['product_name']) ?></h6>

                                    <span class="price-tag bg-white shadow-lg ms-4"><?= number_format($product['price'], 0, ',', '.') ?><small>đ</small></span>

                                    
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

        </div>
    </div>
</section>

            <section class="BgImage"></section>

            <section class="news section-padding">
                <div class="container">
                    <div class="row">

                        <h2 class="text-center mb-lg-5 mb-4">Tin tức &amp; Sự kiện</h2>

                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="news-thumb mb-4">
                                <a href="news-detail.php">
                                    <img src="images/news/pablo-merchan-montes-Orz90t6o0e4-unsplash.jpg" class="img-fluid news-image" alt="">
                                </a>
                                
                                <div class="news-text-info news-text-info-large">
                                    <span class="category-tag bg-danger">Nổi bật</span>

                                    <h5 class="news-title mt-2">
                                        <a href="news-detail.html" class="news-title-link">Lối sống lành mạnh và lời khuyên sống hạnh phúc</a>
                                    </h5>
                                </div>
                            </div> 
                        </div>

                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="news-thumb mb-4">
                                <a href="news-detail.html">
                                    <img src="images/news/stefan-johnson-xIFbDeGcy44-unsplash.jpg" class="img-fluid news-image" alt="">
                                </a>
                                
                                <div class="news-text-info news-text-info-large">
                                    <span class="category-tag bg-danger">Nổi bật</span>

                                    <h5 class="news-title mt-2">
                                        <a href="news-detail.php" class="news-title-link">Làm thế nào để chế biến một bữa ăn lành mạnh</a>
                                    </h5>
                                </div>
                            </div> 
                        </div>

                        <div class="col-lg-4 col-md-4 col-12">
                            <div class="news-thumb mb-lg-0 mb-lg-4 mb-0">
                                <a href="news-detail.html">
                                    <img src="images/news/gilles-lambert-S_LhjpfIdm4-unsplash.jpg" class="img-fluid news-image" alt="">
                                </a>
                                
                                <div class="news-text-info">
                                    <span class="category-tag me-3 bg-info">Khuyến mãi</span>

                                    <strong>8 Tháng 6 2022</strong>

                                    <h5 class="news-title mt-2">
                                        <a href="news-detail.php" class="news-title-link">Dừa có tốt cho bạn không?</a>
                                    </h5>
                                </div>
                            </div> 
                        </div>

                        <div class="col-lg-4 col-md-4 col-12">
                            <div class="news-thumb mb-lg-0 mb-lg-4 mb-2">
                                <a href="news-detail.php">
                                    <img src="images/news/caroline-attwood-bpPTlXWTOvg-unsplash.jpg" class="img-fluid news-image" alt="">
                                </a>
                                
                                <div class="news-text-info">
                                    <span class="category-tag">Tin tức</span>

                                    <h5 class="news-title mt-2">
                                        <a href="news-detail.php" class="news-title-link">Mì bít tết cá hồi</a>
                                    </h5>
                                </div>
                            </div> 
                        </div>

                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="news-thumb mb-4">
                                <a href="news-detail.php">
                                    <img src="images/news/louis-hansel-GiIiRV0FjwU-unsplash.jpg" class="img-fluid news-image" alt="">
                                </a>
                                
                                <div class="news-text-info">
                                    <span class="category-tag me-3 bg-info">Meeting</span>

                                    <strong>30 Tháng 4 2022</strong>

                                    <h5 class="news-title mt-2">
                                        <a href="news-detail.php" class="news-title-link">Làm món salad lành mạnh</a>
                                    </h5>
                                </div>
                            </div> 
                        </div>

                    </div>
                </div>
            </section>

        </main>

        <?php 
            include ("footer.php")
        ?>

        <!-- JAVASCRIPT FILES -->
        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.bundle.min.js"></script>
        <script src="js/custom.js"></script>

    </body>
</html>
