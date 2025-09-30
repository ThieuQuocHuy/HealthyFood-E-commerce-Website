<?php
session_start();
require_once "database/config.php";

$database = new DataBase();
$db = $database->getConnection();

if (!isset($_SESSION['user_id'])) {
  echo "Bạn cần đăng nhập để xem giỏ hàng.";
  exit();
}

$queryCart = "SELECT c.*, m.id_monan, m.product_name, m.price, m.img_cart 
              FROM tbl_giohang c 
              JOIN tbl_monan m ON c.id_monan = m.id_monan 
              WHERE c.user_id = :user_id";

$stmtCart = $db->prepare($queryCart);
$stmtCart->bindParam(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
$stmtCart->execute();
$cartItems = $stmtCart->fetchAll(PDO::FETCH_ASSOC);


// Tính toán tổng tạm tính và thuế
$subtotal = 0;
foreach ($cartItems as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$vat = $subtotal * 0.1; // Thuế VAT 10%
$total = $subtotal + $vat;

?>
<link rel="stylesheet" href="css/cart1.css">
<?php require ("header.php") ?>
  <body class="landing-page">
    <!-- Section 1: Bảng giỏ hàng -->
    <!-- Title trang -->
    <main id="body-gio-hang">
      <div class="noi-dung-section">
        <div class="container">
          <div class="row">
            <div class="col-lg-12">
              <div class="van-ban-section">
                <h1 class="heading-section u-c-secondary animate__animated animate__backInDown">GIỎ HÀNG</h1>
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
                        <a href="#">Chi tiết sản phẩm</a>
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
                  <tbody>
                    <?php foreach ($cartItems as $item): ?>
                    <tr>
                      <!-- Cột chi tiết sản phẩm -->
                        <td>
                            <!-- Hộp sản phẩm chứa hình ảnh và thông tin -->
                            <div class="bang-p__box">
                            <!-- Hình ảnh sản phẩm -->
                                <div class="bang-p__img-wrap">
                                    <img class="u-img-fluid" src="<?= $item['img_cart']; ?>" />
                                </div>
                            <!-- Thông tin sản phẩm -->
                                <div class="bang-p__info">
                                    <!-- Tên sản phẩm với liên kết đến trang chi tiết -->
                                    <span class="bang-p__ten-san-pham">
                                        <a href="product-detail.php?id=<?= $item['id_monan']; ?>"><?= $item['product_name']; ?></a>
                                    </span>
                                </div>
                            </div>
                        </td>
                      <!-- Cột giá sản phẩm -->
                      <td>
                        <!-- Hiển thị giá sản phẩm -->
                        <span class="bang-p__gia"><?= number_format($item['price'], 0, ',', '.'); ?> đ</span>
                      </td>
                      <!-- Cột nhập số lượng -->
                      <td>
                        <!-- Bộ đếm đầu vào để điều chỉnh số lượng -->
                        <div class="bang-p__dem-nhap-lieu-wrap input-counter">
                            <div class="dem-nhap-lieu">
                                <input id="qlt-<?= $item['id_monan']; ?>" class="dem-nhap-lieu__text" type="text" value="<?= $item['quantity']; ?>" />
                            </div>
                        </div>
                      </td>

                      <!-- Cột xóa sản phẩm -->
                      <td>
                        <!-- Nút để xóa sản phẩm khỏi giỏ hàng -->
                        <div class="bang-p__del-wrap">
                          <a class="far fa-trash-alt" href="remove-cart.php?id=<?= $item['id_monan']; ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?');"></a>                        </div>
                      </td>
                    </tr>
                    <?php endforeach; ?>
                    <!-- Kết thúc - Hàng 1 -->
                  </tbody>
                </table>   
            <!-- Nút điều hướng và hành động -->
            <div class="col-sm-12">
              <!-- Hộp nút điều hướng và hành động -->
              <div class="hop-dieu-huong">
                <!-- Nút tiếp tục mua sắm -->
                <div class="hop-dieu-huong__g1">
                  <a
                    class="hop-dieu-huong__link" href="order.php"
                    ><i class="fas fa-long-arrow-alt-left"></i
                    ><span>TIẾP TỤC MUA SẮM</span></a>
                </div>
                <!-- Nút xóa giỏ hàng và cập nhật giỏ hàng -->
                <div class="hop-dieu-huong__g2">
                  <!-- Nút xóa giỏ hàng -->
                  <a class="hop-dieu-huong__link" href="remove-cart.php?action=clear" 
                    onclick="return confirm('Bạn có chắc chắn muốn xóa toàn bộ giỏ hàng không?');">
                    <i class="fas fa-trash"></i><span>XÓA GIỎ HÀNG</span>
                  </a>
                  <!-- Nút cập nhật giỏ hàng -->
                  <a class="hop-dieu-huong__link" onclick="updatePrice()"
                    ><i class="fas fa-sync"></i
                    ><span>CẬP NHẬT GIỎ HÀNG</span></a
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Section 2: Tạm tính -->
      <div class="noi-dung-section">
        <div class="container">
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
              <form class="f-cart">
                <div class="row">
                  <!-- Section 2.2: Note ghi chú cho đơn hàng -->
                  <div class="col-lg-8 col-md-6">
                    <div class="f-cart__hop-dem">
                      <div class="customer-info">
                        
                        <label for="address">Địa Chỉ Giao Hàng:</label>
                        <input style="width: 90%" type="text" id="address" name="address" placeholder="Nhập để lưu địa chỉ..." required>
                        <!-- nút lưu -->
                        <span><a class="fa-solid fa-file-export" href="#" onclick="saveAddress(); return false;"></a></span>

                        <div class="a-checkout">
                            <a href="billkhach.php">ĐI TỚI CỔNG THANH TOÁN =></a>
                          </div>
                      </div>
                    
                    </div>
                  </div>

                  <!-- Section 2.3: Tính tạm phí -->
                  <div class="col-lg-4 col-md-6">
                    <div class="f-cart__hop-dem">
                      <div class="">
                        <table class="f-cart__bang">
                          <tbody>
                              <tr>
                                <td>THUẾ (VAT)</td>
                                <td id="thue"><?= number_format($vat, 0, ',', '.'); ?> ₫</td>
                              </tr>
                              <tr>
                                <td>TẠM TÍNH</td>
                                <td id="tam-tinh"><?= number_format($subtotal, 0, ',', '.'); ?> ₫</td>
                              </tr>
                              <tr>
                                <td>TỔNG CỘNG</td>
                                <td id="tong-cong"><?= number_format($total, 0, ',', '.'); ?> ₫</td>
                              </tr>
                            </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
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
</html>
