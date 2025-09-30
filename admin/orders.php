<?php
    require_once '../database/2108_dashboard/config.php';
    require_once '../database/config.php';
    include 'header.php';
    
    $database = new DataBase();
    $db = $database->getConnection();

    // Truy vấn danh sách sản phẩm
    $sql = 'SELECT * FROM orders';
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
                                <h2 class="tm-block-title d-inline-block">Danh sách đơn hàng</h2>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover table-striped tm-table-striped-even mt-3">
                                <thead>
                                    <tr class="tm-bg-gray">
                                        <th scope="col">ID đơn hàng</th>
                                        <th scope="col">Tên khách hàng</th>
                                        <th scope="col">Số điện thoại</th>
                                        <th scope="col" class="text-center">Email</th>
                                        <th scope="col" class="text-center">Địa chỉ</th>
                                        <th scope="col" class="text-center">Chi tiết đơn</th>
                                        <th scope="col" class="text-center">Ngày tạo</th>
                                        <th scope="col" class="text-center">Trạng thái</th>
                                        <th scope="col" class="text-center">Vận chuyển</th>
                                        <th scope="col">Tùy chỉnh</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($orders as $row) {?>
                                    <tr>
                                        <td class="text-center"><?= $row['orders_id'] ?></td>
                                        <td class="tm-product-name"><?= $row['customer_name'] ?></td>
                                        <td class="text-center"><?= $row['phone'] ?></td>
                                        <td class="text-center"><?= $row['email'] ?></td>
                                        <td class="text-center"><?= $row['address'] ?></td>
                                        <td class="text-center">
                                            <a class="edit-class" href="orderde_admin.php?order_id=<?= $row['orders_id'] ?>">Chi tiết</a>
                                        </td>
                                        <td class="text-center"><?= $row['created_at'] ?></td>
                                        <td>
                                            <a class="confirm-order" href="confirm_order.php?orders_id=<?= $row['orders_id'] ?>"> <?= $row['status'] ?></a>
                                        </td>   
                                        <td>
                                            <a class="confirm-order" href="confirm_delivery.php?orders_id=<?= $row['orders_id']; ?>"> <?= $row['delivery'] ?></a>
                                        </td>
                                        <td>
                                            <a href="delete_order.php?orders_id=<?= $row['orders_id']; ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');" class="btn btn-warning">Xóa</a>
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
