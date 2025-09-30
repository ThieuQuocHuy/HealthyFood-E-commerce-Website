<?php
    require_once '../database/2108_dashboard/config.php';
    $subtotal = 0;
    $totalAmount = 0; // Biến để tính tổng tiền của đơn hàng

    $order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
    if ($order_id > 0) {
        $stmt = $conn->prepare("SELECT * FROM order_details WHERE order_id = :order_id");
        $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
        $stmt->execute();
        $order_detail = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$order_detail) {
        echo "<p>Không tìm thấy đơn chi tiết sản phẩm</p>";
        exit;
    }
} else {
    echo "<p>Không có đơn chi tiết sản phẩm nào được chọn</p>";
    exit;
}

?>
<?php     require ("header.php");
?>
<body id="reportsPage" class="bg02">
    <div class="" id="home">
        <div class="container">
            <div class="row">
                <div class="col-12"></div>
            </div>
            <!-- row -->
            <div class="row tm-content-row tm-mt-big">
                <div class="col-xl-8 col-lg-12 tm-md-12 tm-sm-12 tm-col">
                    <div class="bg-white tm-block h-100">
                        <div class="row">
                            <div class="col-md-8 col-sm-12">
                                <h2 class="tm-block-title d-inline-block">Chi tiết đơn hàng</h2>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover table-striped tm-table-striped-even mt-3">
                                <thead>
                                    <tr class="tm-bg-gray">
                                        <th scope="col" class="text-center">ID đơn hàng</th>
                                        <th scope="col" class="text-center">ID sản phẩm</th>
                                        <th scope="col" class="text-center">Tên sản phẩm</th>
                                        <th scope="col" class="text-center">Ảnh</th>
                                        <th scope="col" class="text-center">Giá</th>
                                        <th scope="col" class="text-center">Số lượng</th>
                                        <th scope="col" class="text-center">Thành tiền</th>                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                    <?php foreach ($order_detail as $row) {?>

                                        <td class="text-center"><?= $row['order_id'] ?></td>
                                        <td class="text-center"><?= $row['product_id'] ?></td>
                                        <td class="tm-product-name"><?= $row['product_name'] ?></td>
                                        <td><img style="width : 70px" src="../<?= $row['img'] ?>"></td>
                                        <td class="text-center"><?= $row['price'] ?></td>
                                        <td class="text-center"><?= $row['quantity'] ?></td>
                                        <td class="text-center">
                                            <?php 
                                            $itemTotal = ($row['price'] * $row['quantity']); // tạm tính
                                            $subtotal += $itemTotal; // tổng tạm tính
                                            $vat = 0.1* $subtotal; // thuế
                                            $totalAmount = $subtotal + $vat; // Cộng vào tổng tiền
                                            echo number_format($itemTotal, 0, ',', '.'); ?> đ
                                        </td>  
                                        <?php } ?>
                                                                 
                                    </tr>
                                <tr>
                                    <td colspan="5">Tổng tiền</td>
                                    <td class="tm-product-name"><?= number_format($totalAmount, 0, ',', '.'); ?>đ</td></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <footer class="row tm-mt-small">
                <div class="col-12 font-weight-light">
                    <p class="d-inline-block tm-bg-black text-white py-2 px-4">
                        Copyright &copy; 2025 Admin Dashboard. Created by
                        <a rel="nofollow" href="https://www.tooplate.com" class="text-white tm-footer-link">Tooplate</a>
                    </p>
                </div>
            </footer>
        </div>
    </div>
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script>
    $(function() {
        $('.tm-product-name').on('click', function() {
            window.location.href = "edit-product.php";
        });
    })
    </script>
    <link rel="stylesheet" href="../js.php">
</body>
</html>
