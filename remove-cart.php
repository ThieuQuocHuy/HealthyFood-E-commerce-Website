<?php
require_once "database/config.php";

$database = new DataBase();
$db = $database->getConnection();

// Kiểm tra nếu người dùng xóa một sản phẩm cụ thể
if (isset($_GET['id'])) {
    $id_monan = $_GET['id'];
    $query = "DELETE FROM tbl_monan WHERE id_monan = :id_monan";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id_monan', $id_monan, PDO::PARAM_INT);

    if ($stmt->execute()) {
        header("Location: cart.php");
        exit();
    } else {
        echo "Lỗi: Không thể xóa sản phẩm.";
    }

// Kiểm tra nếu người dùng xóa toàn bộ giỏ hàng
} elseif (isset($_GET['action']) && $_GET['action'] == "clear") {
    $query = "DELETE FROM tbl_monan"; 
    $stmt = $db->prepare($query);

    if ($stmt->execute()) {
        header("Location: cart.php");
        exit();
    } else {
        echo "Lỗi: Không thể xóa giỏ hàng.";
    }

} else {
    echo "Không tìm thấy hành động hợp lệ.";
}
?>
