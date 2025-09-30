<?php
require_once '../database/2108_dashboard/config.php';

if (isset($_GET['orders_id'])) {
    $orderId = $_GET['orders_id'];

    // Cập nhật trạng thái đơn hàng thành "Đã xác nhận"
    $stmt = $conn->prepare("UPDATE orders SET status = 'Đã xác nhận' WHERE orders_id = ?");
    $stmt->execute([$orderId]);

    header('Location: orders.php');
    exit;
}
?>