<?php
  include('database/2108_dashboard/config.php');
  include('database/config.php');

  $database = new DataBase();
  $db = $database->getConnection();

  function execPostRequest($url, $data) {
      $ch = curl_init($url);
      curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
      curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_HTTPHEADER, array(
          'Content-Type: application/json',
          'Content-Length: ' . strlen($data)
      ));
      curl_setopt($ch, CURLOPT_TIMEOUT, 5);
      curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
      $result = curl_exec($ch);
      curl_close($ch);
      return $result;
  }

  $endpoint = "https://test-payment.momo.vn/v2/gateway/api/create";
  $partnerCode = 'MOMO4MUD20240115_TEST';
  $accessKey = 'Ekj9og2VnRfOuIys';
  $secretKey = 'PseUbm2s8QVJEbexsh8H3Jz2qa9tDqoa';
  
  $orderInfo = "Test Thanh toán qua MoMo";
  $amount = $_POST['total_price'];
  $orderId = time() . "";
  $redirectUrl = "http://localhost/crispy_kitchen/confirmbill.php";
  $ipnUrl = "http://localhost/crispy_kitchen/confirmbill.php";
  $extraData = "";

  $requestId = time() . "";
  $requestType = "payWithATM";
  
  $rawHash = "accessKey=$accessKey&amount=$amount&extraData=$extraData&ipnUrl=$ipnUrl&orderId=$orderId&orderInfo=$orderInfo&partnerCode=$partnerCode&redirectUrl=$redirectUrl&requestId=$requestId&requestType=$requestType";
  $signature = hash_hmac("sha256", $rawHash, $secretKey);

  $data = array(
      'partnerCode' => $partnerCode,
      'partnerName' => "Test",
      "storeId" => "MomoTestStore",
      'requestId' => $requestId,
      'amount' => $amount,
      'orderId' => $orderId,
      'orderInfo' => $orderInfo,
      'redirectUrl' => $redirectUrl,
      'ipnUrl' => $ipnUrl,
      'lang' => 'vi',
      'extraData' => $extraData,
      'requestType' => $requestType,
      'signature' => $signature
  );

  $result = execPostRequest($endpoint, json_encode($data));
  $jsonResult = json_decode($result, true);
  
  if (isset($jsonResult['payUrl'])) {
      $sql = "INSERT INTO tbl_cart (id_monan, user_id, ngay_tao, thanhtoan)
              SELECT id_monan, user_id, ngay_tao, 'MOMO' FROM tbl_giohang";
      $stmt = $db->prepare($sql);
      $stmt->execute();

      $delete_sql = "DELETE FROM tbl_giohang";
      $stmt = $db->prepare($delete_sql);
      $stmt->execute();

      header('Location: ' . $jsonResult['payUrl']);
      exit();
  } else {
      echo "Lỗi: Không thể tạo yêu cầu thanh toán. Vui lòng thử lại.";
  }
?>
