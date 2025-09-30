<?php
require_once '../database/2108_dashboard/config.php';

if (isset($_GET['orders_id'])) {
    $orderId = $_GET['orders_id'];

    // Lấy trạng thái hiện tại của đơn hàng
    $stmt = $conn->prepare("SELECT delivery FROM orders WHERE orders_id = ?");
    $stmt->execute([$orderId]);
    $currentStatus = $stmt->fetchColumn();

    // Cập nhật trạng thái tiếp theo dựa trên trạng thái hiện tại
    if ($currentStatus == 'Chưa giao') {
        $newStatus = 'Đang giao';
    } elseif ($currentStatus == 'Đang giao') {
        $newStatus = 'Đã giao hàng';
    } else {
        $newStatus = 'Hoàn trả';  // Hoặc giữ nguyên "Đã giao hàng"
    }

    // Cập nhật trạng thái đơn hàng
    $stmt = $conn->prepare("UPDATE orders SET delivery = ? WHERE orders_id = ?");
    $stmt->execute([$newStatus, $orderId]);

    header('Location: orders.php');
    exit;
}

?>
