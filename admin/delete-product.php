<?php
// Kết nối cơ sở dữ liệu
require_once '../database/2108_dashboard/config.php';

// Kiểm tra xem ID sản phẩm có được gửi qua GET hay không
if (isset($_GET['product_id'])) {
    $id = $_GET['product_id'];
    settype($id, "int"); // Chuyển đổi kiểu dữ liệu ID

    try {
        // // Kiểm tra xem sản phẩm có tồn tại trong bảng order_details hay không
        // $checkSql = "SELECT COUNT(*) FROM order_details WHERE product_id = :product_id";
        // $checkStmt = $conn->prepare($checkSql);
        // $checkStmt->bindParam(':product_id', $id);
        // $checkStmt->execute();
        // $orderCount = $checkStmt->fetchColumn();

        if ($orderCount > 0) {
            // Nếu sản phẩm có trong đơn hàng, hiển thị thông báo lỗi
            echo "<script>alert('Sản phẩm không thể xóa vì đã có mặt trong đơn hàng.'); window.location.href = 'products.php';</script>";
        } else {
            // Nếu không có trong đơn hàng, tiến hành xóa sản phẩm
            $deleteSql = "DELETE FROM product WHERE product_id = :product_id";
            $deleteStmt = $conn->prepare($deleteSql);
            $deleteStmt->bindParam(':product_id', $id);
            $deleteStmt->execute();

            // Sau khi xóa, chuyển hướng lại về trang danh sách sản phẩm
            header("Location: products.php");
            exit();
        }
    } catch (PDOException $e) {
        // Xử lý lỗi nếu có
        echo "Lỗi: " . $e->getMessage();
    }
} else {
    // Nếu không có ID sản phẩm, chuyển hướng về trang danh sách sản phẩm
    // header("Location: products.php");
    exit();
}
?>
