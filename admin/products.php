<?php
    require_once '../database/2108_dashboard/config.php';
    require_once '../database/config.php';
    include 'header.php';
    
    $database = new DataBase();
    $db = $database->getConnection();

    // Truy vấn danh sách sản phẩm
    $sql = 'SELECT * FROM product';
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
                                <h2 class="tm-block-title d-inline-block">Danh sách sản phẩm</h2>
                            </div>
                            <div class="col-md-4 col-sm-12 text-right">
                                <a href="add-product.php" class="btn btn-small btn-primary">Thêm sản phẩm mới</a>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover table-striped tm-table-striped-even mt-3">
                                <thead>
                                    <tr class="tm-bg-gray">
                                        <th scope="col">ID Sản phẩm</th>
                                        <th scope="col">Hình ảnh</th>
                                        <th scope="col">Tên sản phẩm</th>
                                        <th scope="col" class="text-center">Giá</th>
                                        <th scope="col" class="text-center">Giảm giá</th>
                                        <th scope="col" class="text-center">Số Lượng</th>
                                        <th scope="col" class="text-center">Tựa đề</th>
                                        <th scope="col">Tùy chỉnh</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                foreach ($products as $row) {
                                ?>
                                    <tr>
                                    <td class="text-center"> <?php echo number_format($row['product_id']); ?></td>
                                        <td class="text-center"><img src="../<?php echo htmlspecialchars($row['img']); ?>" alt="<?php echo htmlspecialchars($row['product_name']); ?>" width="80"></td>
                                        <td class="tm-product-name"> <?php echo htmlspecialchars($row['product_name']); ?> </td>
                                        <td class="text-center"> <?php echo number_format($row['price'], 0, ',', '.'); ?> đ </td>
                                        <td class="text-center"> <?php echo number_format($row['discount'], 0, ',', '.'); ?>đ </td>
                                        <td class="text-center"> <?php echo $row['quantity']; ?> </td>
                                        <td class="text-center"> <?php echo $row['decription']; ?> </td>
                                        <td>
                                            <a href="edit-product.php?product_id=<?= $row['product_id']; ?>" onclick="return confirm('Bạn có chắc chắn muốn sửa sản phẩm này?');" class="btn btn-warning">Sửa</a>
                                            <a href="delete-product.php?product_id=<?= $row['product_id']; ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');" class="btn btn-danger">Xóa</a>
                                        </td>
                                    </tr>
                                <?php } ?>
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
