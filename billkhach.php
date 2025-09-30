<?php
session_start();
require_once "database/config.php";
require_once "database/2108_dashboard/config.php";

if (!isset($_SESSION['user_id'])) {
    echo "Bạn cần đăng nhập để tiếp tục.";
    exit();
}

$database = new DataBase();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];

// Lấy thông tin khách hàng
$queryUser = "SELECT customer_name, phone, email, address FROM users WHERE user_id = :user_id";
$stmtUser = $db->prepare($queryUser);
$stmtUser->bindParam(':user_id', $user_id, PDO::PARAM_INT);
$stmtUser->execute();
$user = $stmtUser->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "Không tìm thấy thông tin khách hàng.";
    exit();
}

// Lấy giỏ hàng
$queryCart = "SELECT m.id_monan, m.product_name, m.price, c.quantity, m.img_cart FROM tbl_giohang c 
              JOIN tbl_monan m ON c.id_monan = m.id_monan 
              WHERE c.user_id = :user_id";
$stmtCart = $db->prepare($queryCart);
$stmtCart->bindParam(':user_id', $user_id, PDO::PARAM_INT);
$stmtCart->execute();
$cartItems = $stmtCart->fetchAll(PDO::FETCH_ASSOC);

if (empty($cartItems)) {
    echo "Giỏ hàng của bạn đang trống.";
    exit();
}

// Tính tổng giá trị đơn hàng
$subtotal = 0;
foreach ($cartItems as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$vat = $subtotal * 0.1;
$total_price = $subtotal + $vat;
?>
<html>
    <body>
    <div class="container">
    <h2>Thông tin khách hàng</h2>
    <p><strong>Họ và Tên:</strong> <?= htmlspecialchars($user['customer_name']) ?></p>
    <p><strong>Địa Chỉ:</strong> <?= htmlspecialchars($user['address']) ?></p>
    <p><strong>Số Điện Thoại:</strong> <?= htmlspecialchars($user['phone']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>

    <h2>Giỏ hàng của bạn</h2>
    <table border="1">
        <tr>
            <th>Hình ảnh</th>
            <th>Tên sản phẩm</th>
            <th>Giá</th>
            <th>Số lượng</th>
            <th>Tổng</th>
        </tr>
        <?php foreach ($cartItems as $item): ?>
            <tr>
                <td><img src="<?= htmlspecialchars($item['img_cart']) ?>" width="50"></td>
                <td><?= htmlspecialchars($item['product_name']) ?></td>
                <td><?= number_format($item['price'], 0, ',', '.') ?> đ</td>
                <td><?= $item['quantity'] ?></td>
                <td><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?> đ</td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h3>Tổng cộng: <?= number_format($total_price, 0, ',', '.') ?> đ</h3>

    <form action="bill.php" method="POST">
        <input type="hidden" name="customer_name" value="<?= htmlspecialchars($user['customer_name']) ?>">
        <input type="hidden" name="address" value="<?= htmlspecialchars($user['address']) ?>">
        <input type="hidden" name="phone" value="<?= htmlspecialchars($user['phone']) ?>">
        <input type="hidden" name="email" value="<?= htmlspecialchars($user['email']) ?>">
        <input type="hidden" name="total_price" value="<?= $total_price ?>">
        <button type="submit">Xác nhận đặt hàng</button>
    </form>


</div>

    </body>
</html>
