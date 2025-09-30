<?php
require_once 'database/2108_dashboard/config.php';
$subtotal = 0;
$totalAmount = 0; // Biến để tính tổng tiền của đơn hàng
$order = $conn->query("
    SELECT od.*, o.delivery 
    FROM order_details od
    JOIN orders o ON od.order_id = o.orders_id
")->fetchAll(PDO::FETCH_ASSOC);
?>

<?php
    require_once "header.php";
?>
<body class="landing-page">
    <!-- Section 1: Bảng giỏ hàng -->
    <!-- Title trang -->
    <main id="body-gio-hang">
      <div class="noi-dung-section">
        <div class="container">
          <div class="row">
            <div class="col-lg-12">
              <div class="van-ban-section">
                <h1 class="heading-section u-c-secondary animate__animated animate__backInDown">Đơn hàng của bạn</h1>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!--====== Nội dung mục 1 (Điều hướng) ======-->
            <div class="pd-container">
                <div class="pd-breadcrumb u-s-m-b-30">
                  <ul class="pd-breadcrumb__list">
                    <li class="has-separator">
                      <a href="index.php">Trang Chủ</a>
                    </li>
                    <li class="has-separator">
                      <a href="order.php">Sản Phẩm</a>
                    </li>
                    <li class="is-marked">
                        <a href="#">Hàng đã đặt</a>
                    </li>
                  </ul>
                </div>
            </div>
            <!--====== Kết thúc - Phần 1 ======-->
      <!-- Danh sách sản phẩm trong giỏ hàng -->
      <div class="noi-dung-section animate__animated animate__fadeInUp">
        <div class="container">
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
              <!-- Bảng đáp ứng cho danh sách sản phẩm -->
              <div class="bang-responsive">
                <!-- Bảng sản phẩm -->
                
                <table class="bang-p">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Ảnh</th>
                            <th>Tên sản phẩm</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                            <th>Tình trạng</th> 
                                            <!-- cần code cho tình trạng -->
                        </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($order as $row) { ?>
    <tr>
        <td><?= $row['order_id']; ?></td>
        <td><img style="width: 50px" src="<?= $row['img'] ?>" alt="<?= $row['product_name']; ?>"></td>
        <td><?= $row['product_name']; ?></td>
        <td><?= number_format($row['price'], 0, ',', '.'); ?>đ</td>
        <td><?= $row['quantity']; ?></td>
        <td>
            <?php 
            $itemTotal = ($row['price'] * $row['quantity']); // tạm tính
            $subtotal += $itemTotal; // tổng tạm tính
            $vat = 0.1 * $subtotal; // thuế
            $totalAmount = $subtotal + $vat; // Cộng vào tổng tiền
            echo number_format($itemTotal, 0, ',', '.'); ?> đ
        </td>
        <td><?= $row['delivery']; ?></td>
    </tr>
<?php } ?>

                                    <tr class="sum-class">
                                        <td colspan="5">Tổng tiền</td>
                                        <td><?= number_format($totalAmount, 0, ',', '.'); ?>đ</td> <!-- Tổng tiền -->
                                    </tr>
                                    </tbody>
                                </table>

    </main>

    <?php require ("footer.php") ?>
    <?php require ("js.php") ?>
    <footer id="footer"></footer>
    <script>
      function saveAddress() {
    let address = document.getElementById("address").value; // Lấy địa chỉ từ input
    if (!address.trim()) {
        alert("Vui lòng nhập địa chỉ hợp lệ.");
        return;
    }

    let xhr = new XMLHttpRequest();
    xhr.open("GET", "save-address.php?address=" + encodeURIComponent(address), true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            alert("Lưu thành công!"); // Thông báo mà không reload
        }
    };
    xhr.send();
}

</script>
</body>