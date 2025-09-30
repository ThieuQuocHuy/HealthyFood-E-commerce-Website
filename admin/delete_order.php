<?php
require_once '../database/2108_dashboard/config.php';

// Kiểm tra xem có id trong URL không
if (isset($_GET['orders_id'])) {
    $order_id = intval($_GET['orders_id']);

    try {
        // Bắt đầu transaction để đảm bảo tính toàn vẹn dữ liệu
        $conn->beginTransaction();

        // Xóa các chi tiết đơn hàng liên quan đến đơn hàng
        $stmt = $conn->prepare("DELETE FROM order_details WHERE order_id = :order_id");
        $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
        $stmt->execute();

        // Xóa đơn hàng khỏi cơ sở dữ liệu
        $stmt = $conn->prepare("DELETE FROM orders WHERE orders_id = :orders_id");
        $stmt->bindParam(':orders_id', $order_id, PDO::PARAM_INT);
        $stmt->execute();

        // Commit transaction sau khi cả hai thao tác xóa hoàn thành
        $conn->commit();

        // Chuyển hướng về trang danh sách đơn hàng với thông báo thành công
        header('Location: orders.php?status=success');
        exit;
    } catch (PDOException $e) {
        // Xử lý lỗi nếu có
        header('Location: orders.php?status=error');
        exit;
    }
} else {
    // Nếu không có id, chuyển hướng về trang danh sách đơn hàng
    header('Location: orders.php');
    exit;
}
?>
