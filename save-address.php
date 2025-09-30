<?php
session_start();
require_once "database/config.php";

if (!isset($_SESSION['user_id'])) {
    echo "Bạn cần đăng nhập để lưu địa chỉ.";
    exit();
}

if (isset($_GET['address']) && !empty($_GET['address'])) {
    $address = trim($_GET['address']);

    $database = new DataBase();
    $db = $database->getConnection();

    $query = "UPDATE users SET address = :address WHERE user_id = :user_id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':address', $address, PDO::PARAM_STR);
    $stmt->bindParam(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);

    if ($stmt->execute()) {
        echo "success"; // Trả về phản hồi để AJAX biết đã lưu xong
    } else {
        echo "error";
    }
}
?>
