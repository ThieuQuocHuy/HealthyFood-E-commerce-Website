<?php
// Cấu hình kết nối Database bằng PDO
$host = "localhost"; // Địa chỉ máy chủ MySQL
$dbname = "healthyfood"; // Tên database
$userdb = "root"; // Tài khoản database
$passdb = ""; // Mật khẩu database

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $userdb, $passdb);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Lỗi kết nối CSDL: " . $e->getMessage());
}

// Cấu hình múi giờ Việt Nam
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Cấu hình thông tin VNPAY
$vnp_TmnCode = "KCUBW93F"; // Website ID trong hệ thống VNPAY
$vnp_HashSecret = "40K89E85LJXP01UGGQSHOYOLRU5O26J3"; // Secret key
$vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html";
$vnp_Returnurl = "http://localhost/crispy_kitchen/cart.php";
$vnp_apiUrl = "http://sandbox.vnpayment.vn/merchant_webapi/merchant.html";

// Định dạng thời gian cho giao dịch
$startTime = date("YmdHis");
$expire = date('YmdHis', strtotime('+15 minutes', strtotime($startTime)));
?>
