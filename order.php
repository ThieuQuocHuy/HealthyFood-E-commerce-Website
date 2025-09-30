<?php 
// Kết nối database
require_once "database/config.php";

$database = new DataBase();
$db = $database->getConnection();

$query = "SELECT p.*, c.category_name FROM product p 
          JOIN product_category c ON p.category_id = c.category_id 
          ORDER BY FIELD(c.category_name, 'GÓI ĂN', 'CHẾ BIẾN SẴN', 'SNACKS', 'GÓI NƯỚC')";
$stmt = $db->prepare($query);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);


$groupedProducts = [];
foreach ($products as $product) {
    $groupedProducts[$product['category_name']][] = $product;
}
?>

    <?php
        include ("header.php")
    ?>
    <main>
        <header class="site-header site-order-header">
           <div class="container">
                <div class="row">
                    <div class="col-lg-10 col-12 mx-auto">
                        <h1 class="text-white">Chọn Gói Ăn</h1>
                            <strong class="text-white">HealthyFood cung cấp nhiều gói ăn đa dạng phù hợp với mọi nhu cầu của bạn </strong>
                    </div>
                </div>
                <div class="text-p">
                   <div class="custom-p">
                        
                    </div>        
                </div>
            </div>
            <div class="overlay"></div>
        </header>
    
            <section class="menu section-padding">
            <div class="container">
                <div class="row">
                <?php foreach ($groupedProducts as $category_product => $items): ?>
                    <div class="col-12">
                        <div class="col-13">
                            <h2 class="title title-center pb-4 mb-4"><?= htmlspecialchars($category_product) ?></h2>
                        </div>
                    </div>
                    <?php foreach ($items as $product): ?>
                            
                                <div class="col-lg-4 col-md-6 col-12">
                                    <div class="menu-thumb">
                                        <a href="product-detail.php?product_id=<?= $product['product_id']; ?>"><img src="<?= htmlspecialchars($product['img']) ?>" class="img-fluid menu-image" alt="<?= $product['product_name']; ?>"></a>
                                        <!-- <span class="menu-tag bg-warning"><?= htmlspecialchars($product['day']) ?></span> -->
                                        <div class="menu-info d-flex flex-wrap align-items-center">
                                            <a href="product-detail.php?product_id=<?= $product['product_id']; ?>"><h6 class="mb-0"><?= htmlspecialchars($product['product_name']) ?></h6></a>
                                            <div class="d-flex flex-wrap align-items-center w-100 mt-2">
                                                <span>Giá: </span>
                                                <span class="price-tag bg-white shadow-lg ms-4">
                                                    <?= number_format($product['price'], 0, ',', '.') ?><small>đ</small>
                                                </span>
                                                <?php if ($product['discount'] > 0): ?>
                                                    <del class="ms-4">
                                                        <?= number_format($product['discount'], 0, ',', '.') ?><small>đ</small>
                                                    </del>
                                                
                                                <br>
                                                <?php endif; ?>
                                                <div class="w-100 mt-2">
                                                    <span><?= htmlspecialchars($product['caption']) ?></span>
                                                    <a href="product-detail.php?product_id=<?= $product['product_id']; ?>"><i class="bi bi-basket" aria-hidden="true"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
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
