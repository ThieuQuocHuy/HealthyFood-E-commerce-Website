<?php
session_start();

require_once 'database/config.php'; // Kết nối cơ sở dữ liệu
$database = new DataBase();
$db = $database->getConnection();

// Kiểm tra nếu người dùng đã đăng nhập
if (!isset($_SESSION['user_id'])) {
    die("Bạn cần đăng nhập để đặt hàng.");
}

$user_id = $_SESSION['user_id'];

// Lấy thông tin khách hàng từ form
$customer_name = htmlspecialchars($_POST['customer_name']);
$address = htmlspecialchars($_POST['address']);
$phone = htmlspecialchars($_POST['phone']);
$email = htmlspecialchars($_POST['email']);
$total_price = htmlspecialchars($_POST['total_price']);

// Lấy giỏ hàng từ database
$queryCart = "SELECT m.id_monan, m.product_name, m.price, c.quantity, m.img_cart 
              FROM tbl_giohang c 
              JOIN tbl_monan m ON c.id_monan = m.id_monan 
              WHERE c.user_id = :user_id";
$stmtCart = $db->prepare($queryCart);
$stmtCart->bindParam(':user_id', $user_id, PDO::PARAM_INT);
$stmtCart->execute();
$cartItems = $stmtCart->fetchAll(PDO::FETCH_ASSOC);

// Kiểm tra nếu giỏ hàng trống
if (empty($cartItems)) {
    header("Location: cart.php");
    exit();
}

// Bắt đầu giao dịch
$db->beginTransaction();

try {
    // Thêm đơn hàng vào bảng `orders`
    $orderSql = "INSERT INTO orders (customer_name, phone, email, address, total_price, status, delivery, created_at, user_id) 
                 VALUES (:customer_name, :phone, :email, :address, :total_price, 'Đang xử lý', 'Chưa giao', NOW(), :user_id)";
    $stmtOrder = $db->prepare($orderSql);
    $stmtOrder->bindParam(':customer_name', $customer_name);
    $stmtOrder->bindParam(':phone', $phone);
    $stmtOrder->bindParam(':email', $email);
    $stmtOrder->bindParam(':address', $address);
    $stmtOrder->bindParam(':total_price', $total_price);
    $stmtOrder->bindParam(':user_id', $user_id);
    $stmtOrder->execute();

    // Lấy ID đơn hàng vừa thêm
    $order_id = $db->lastInsertId();

    // Thêm chi tiết đơn hàng vào bảng `order_details`
    foreach ($cartItems as $item) {
        $orderDetailSql = "INSERT INTO order_details (order_id, product_id, product_name, img, price, quantity) 
                           VALUES (:order_id, :product_id, :product_name, :img, :price, :quantity)";
        $stmtDetail = $db->prepare($orderDetailSql);
        $stmtDetail->bindParam(':order_id', $order_id);
        $stmtDetail->bindParam(':product_id', $item['id_monan']);
        $stmtDetail->bindParam(':product_name', $item['product_name']);
        $stmtDetail->bindParam(':img', $item['img_cart']);
        $stmtDetail->bindParam(':price', $item['price']);
        $stmtDetail->bindParam(':quantity', $item['quantity']);
        $stmtDetail->execute();

        // Cập nhật số lượng sản phẩm trong kho
        $stmtUpdate = $db->prepare("UPDATE tbl_monan SET quantity = quantity - :quantity WHERE id_monan = :product_id");
        $stmtUpdate->execute([':quantity' => $item['quantity'], ':product_id' => $item['id_monan']]);
    }

    // Hoàn tất giao dịch
    $db->commit();

    // Điều hướng đến trang cảm ơn
    header("Location: confirm_bill.php");
    exit();
} catch (PDOException $e) {
    // Nếu có lỗi, hoàn tác giao dịch
    $db->rollBack();
    die("Lỗi: " . $e->getMessage());
}
?>
