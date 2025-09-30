<?php
session_start();
require('database/config.php');
require('database/2108_dashboard/config.php');

$database = new DataBase();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $address = htmlspecialchars($_POST['address']);
}

// Truy vấn giỏ hàng
$sql = "SELECT g.*, m.product_name, m.price, m.img_cart 
        FROM tbl_giohang g
        INNER JOIN tbl_monan m ON g.id_monan = m.id_monan
        WHERE g.user_id = :user_id";
$stmt = $db->prepare($sql);
$stmt->bindParam(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
$stmt->execute();
$query = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Tính tổng tiền
$subtotal = 0;
foreach ($query as $row) {
    $subtotal += $row['price'] * $row['quantity'];
}
$vat = $subtotal * 0.1; // Thuế VAT 10%

?>

<?php require ("header.php") ?>
<body>
    <div class="boc">
        <table>
            <thead>
                <tr>
                    <th>Sản Phẩm</th>
                    <th>Giá Tiền</th>
                    <th>Số lượng</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($query as $row): ?>
                    <?php $total_price = $subtotal + $vat; ?>
                    <tr>
                        <td class="row1">
                            <img class="u-img-row1" src="<?= $row['img_cart']; ?>" />
                        <p>
                            <a href="product-detail.php?id=<?= htmlspecialchars($row['id_monan']); ?>"> <?= htmlspecialchars($row['product_name']); ?></a>
                        </p>
                        </td>
                        <td><?= number_format($row['price'], 0, ',', '.'); ?><small>₫</small></td>
                        <td><?= number_format($row['quantity']); ?><small></small></td>
                        
                        <td><a href="remove_from_cart.php?id=<?= $row['id_monan']; ?>">Xóa</a></td>
                    </tr>
                <?php endforeach; ?>

                <tr>
                    <td colspan="3"><strong>Thuế VAT (10%)</strong></td>
                    <td><strong><?= number_format($vat, 0, ',', '.'); ?> ₫</strong></td>
                    <td></td>
                </tr>
                <tr>
                    <td colspan="3"><strong>Tạm tính</strong></td>
                    <td><strong><?= number_format($subtotal, 0, ',', '.'); ?> ₫</strong></td>
                    <td></td>
                </tr>
                <tr>
                    <td>
                        <form action="xulythanhtoanmomo.php" method="POST">
                            <input type="hidden" name="total_price" value="<?= $total_price; ?>">
                            <button type="submit" name="payUrl" value="MoMo">MoMo</button>
                        </form>
                        <form action="xulythanhtoanVnPay.php" method="POST">
                            <input type="hidden" name="total_price" value="<?= $total_price; ?>">
                            <input id="order_id" name="order_id" type="hidden" value="<?= date("YmdHis"); ?>"/>
                            <button type="submit" name="redirect" value="VnPay" class="checkout-button">VnPay</button>
                        </form>
                    </td>
                    <td colspan="2">Tổng tiền: <?= number_format($total_price, 0, ',', '.'); ?><small>₫</small></td>
                </tr>
            </tbody>
        </table>
    </div>
    <?php require ("footer.php") ?>
    <!-- <?php require ("js.php") ?> -->
    <link rel="stylesheet" href="css/confirmbill.css">
</body>
</html>
