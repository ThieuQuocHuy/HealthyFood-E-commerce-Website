<?php
require ("database/2108_dashboard/config.php");
require ("database/config.php");

$database = new DataBase();
$db = $database->getConnection();
        
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
date_default_timezone_set('Asia/Ho_Chi_Minh');

$vnp_TxnRef = $_POST['order_id'];
$vnp_OrderInfo = 'Test thanh toan';
$vnp_OrderType = 'billpayment';
$vnp_Amount = $_POST['total_price'] * 100;
$vnp_Locale = 'vn';
$vnp_BankCode = "NCB";
$vnp_IpAddr = $_SERVER['REMOTE_ADDR'];
$vnp_ExpireDate = $expire;

$inputData = array(
    "vnp_Version" => "2.1.0",
    "vnp_TmnCode" => $vnp_TmnCode,
    "vnp_Amount" => $vnp_Amount,
    "vnp_Command" => "pay",
    "vnp_CreateDate" => date('YmdHis'),
    "vnp_CurrCode" => "VND",
    "vnp_IpAddr" => $vnp_IpAddr,
    "vnp_Locale" => $vnp_Locale,
    "vnp_OrderInfo" => $vnp_OrderInfo,
    "vnp_OrderType" => $vnp_OrderType,
    "vnp_ReturnUrl" => $vnp_Returnurl,
    "vnp_TxnRef" => $vnp_TxnRef,
    "vnp_ExpireDate" => $vnp_ExpireDate,
);

if (!empty($vnp_BankCode)) {
    $inputData['vnp_BankCode'] = $vnp_BankCode;
}

ksort($inputData);
$query = "";
$hashdata = "";
foreach ($inputData as $key => $value) {
    $hashdata .= ($query ? '&' : '') . urlencode($key) . "=" . urlencode($value);
    $query .= ($query ? '&' : '') . urlencode($key) . "=" . urlencode($value);
}

$vnp_Url = $vnp_Url . "?" . $query;
if (isset($vnp_HashSecret)) {
    $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
    $vnp_Url .= '&vnp_SecureHash=' . $vnpSecureHash;
}

$returnData = array(
    'code' => '00',
    'message' => 'success',
    'data' => $vnp_Url
);

if (isset($_POST['redirect'])) {
    $sql = "INSERT INTO tbl_cart (id_monan, user_id, ngay_tao, thanhtoan)
            SELECT id_monan, user_id, ngay_tao, 'VNPAY' FROM tbl_giohang";
    $stmt = $db->prepare($sql);
    $stmt->execute();

    $delete_sql = "DELETE FROM tbl_giohang";
    $stmt = $db->prepare($delete_sql);
    $stmt->execute();

    header('Location: ' . $vnp_Url);
    exit();
} else {
    echo json_encode($returnData);
}
?>
