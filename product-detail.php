<?php 
// Kết nối database
require_once "database/config.php";

$database = new DataBase();
$db = $database->getConnection();

// Lấy thông tin sản phẩm dựa vào ID
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;

if ($product_id > 0) {
    // Lấy thông tin sản phẩm
    $stmt = $db->prepare("SELECT * FROM product WHERE product_id = :product_id");
    $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
    $stmt->execute();
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        echo "<p>Không tìm thấy sản phẩm</p>";
        exit;
    }

    // Lấy hình ảnh sản phẩm từ bảng product_img
    $stmtImg = $db->prepare("SELECT * FROM product_img WHERE product_id = :product_id");
    $stmtImg->bindParam(':product_id', $product_id, PDO::PARAM_INT);
    $stmtImg->execute();
    $productImages = $stmtImg->fetchAll(PDO::FETCH_ASSOC);

    // Lấy sản phẩm liên quan, loại trừ sản phẩm hiện tại
    $stmtLq = $db->prepare("SELECT * FROM product WHERE category_id = :category_id AND product_id != :product_id");
    $category_id = $product['category_id']; // Lấy category_id từ sản phẩm hiện tại
    $product_id = $product['product_id']; // Lấy product_id từ sản phẩm hiện tại

    $stmtLq->bindParam(':category_id', $category_id, PDO::PARAM_INT);
    $stmtLq->bindParam(':product_id', $product_id, PDO::PARAM_INT);
    $stmtLq->execute();
    $productLq = $stmtLq->fetchAll(PDO::FETCH_ASSOC);
} else {
    echo "<p>Không có sản phẩm nào được chọn</p>";
    exit;
}
// Kiểm tra nếu có dữ liệu gửi từ form
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_to_cart'])) {
  session_start(); // Bắt đầu session để lấy user_id

  // Kiểm tra người dùng đã đăng nhập chưa
  if (!isset($_SESSION['user_id'])) {
      echo "<script>alert('Vui lòng đăng nhập để thêm sản phẩm vào giỏ hàng!'); window.location.href='login.php';</script>";
      exit;
  }
  $user_id = $_SESSION['user_id']; // ID người dùng
  $product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0; // Lấy thông tin sản phẩm dựa vào ID
  $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

  if ($product_id > 0) {
      // Lấy thông tin sản phẩm
      $stmt = $db->prepare("SELECT * FROM product WHERE product_id = :product_id");
      $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
      $stmt->execute();
      $product = $stmt->fetch(PDO::FETCH_ASSOC);

      if ($product) {
          // 1️⃣ Kiểm tra xem sản phẩm đã có trong tbl_monan chưa
          $stmtCheck = $db->prepare("SELECT * FROM tbl_monan WHERE product_name = :product_name");
          $stmtCheck->bindParam(':product_name', $product['product_name'], PDO::PARAM_STR);
          $stmtCheck->execute();
          $monan = $stmtCheck->fetch(PDO::FETCH_ASSOC);

          if (!$monan) {
              // Nếu chưa có, thêm mới vào tbl_monan
              $stmtInsertMonan = $db->prepare("INSERT INTO tbl_monan (product_name, price, img_cart) VALUES (:product_name, :price, :img_cart)");
              $stmtInsertMonan->bindParam(':product_name', $product['product_name'], PDO::PARAM_STR);
              $stmtInsertMonan->bindParam(':price', $product['price'], PDO::PARAM_INT);
              $stmtInsertMonan->bindParam(':img_cart', $product['img'], PDO::PARAM_STR);
              $stmtInsertMonan->execute();
              $monan_id = $db->lastInsertId(); // Lấy ID vừa thêm
          } else {
              $monan_id = $monan['id_monan']; // Nếu đã có, lấy ID cũ
          }

          // 2️⃣ Kiểm tra sản phẩm đã có trong tbl_giohang chưa
          $stmtCheckCart = $db->prepare("SELECT * FROM tbl_giohang WHERE user_id = :user_id AND id_monan = :id_monan");
          $stmtCheckCart->bindParam(':user_id', $user_id, PDO::PARAM_INT);
          $stmtCheckCart->bindParam(':id_monan', $monan_id, PDO::PARAM_INT);
          $stmtCheckCart->execute();
          $cartItem = $stmtCheckCart->fetch(PDO::FETCH_ASSOC);

          if ($cartItem) {
              // Nếu đã có, cập nhật số lượng
              $newQuantity = $cartItem['quantity'] + $quantity;
              $stmtUpdateCart = $db->prepare("UPDATE tbl_giohang SET quantity = :quantity WHERE user_id = :user_id AND id_monan = :id_monan");
              $stmtUpdateCart->bindParam(':quantity', $newQuantity, PDO::PARAM_INT);
              $stmtUpdateCart->bindParam(':user_id', $user_id, PDO::PARAM_INT);
              $stmtUpdateCart->bindParam(':id_monan', $monan_id, PDO::PARAM_INT);
              $stmtUpdateCart->execute();
          } else {
              // Nếu chưa có, thêm mới vào giỏ hàng
              $stmtInsertCart = $db->prepare("INSERT INTO tbl_giohang (user_id, id_monan, quantity) VALUES (:user_id, :id_monan, :quantity)");
              $stmtInsertCart->bindParam(':user_id', $user_id, PDO::PARAM_INT);
              $stmtInsertCart->bindParam(':id_monan', $monan_id, PDO::PARAM_INT);
              $stmtInsertCart->bindParam(':quantity', $quantity, PDO::PARAM_INT);
              $stmtInsertCart->execute();
          }

          echo "<script>alert('Sản phẩm đã được thêm vào giỏ hàng!'); window.location.href='order.php';</script>";
      } else {
          echo "<script>alert('Không tìm thấy sản phẩm!');</script>";
      }
  } else {
      echo "<script>alert('Dữ liệu không hợp lệ!');</script>";
  }
}

?>

<?php include ("header.php") ?>
  
    <style>
      .productbg{
          background-image: url(images/slide/xamba.jpg   ); /* Đặt hình nền của trang */
          background-repeat: no-repeat; /* Không lặp lại hình nền */
          background-size: 100%; /* Kích thước hình nền là 100% của trang */
          line-height: 1.5; /* Đặt độ cao dòng để tạo khoảng cách giữa các dòng */
          font-size: 1rem; /* Đặt kích thước chữ cơ bản */
          -webkit-font-smoothing: antialiased; /* Hiệu ứng trơn mịn trên các trình duyệt Webkit */
  }
      </style>

  <div class="productbg">
  <body class="config">
    <div id="header"></div>
    <!--====== Main App ======-->
    <div id="app">
      <!--====== App Content ======-->
      <div class="app-content">
        <!--====== Section 1 ======-->
        <div class="u-s-p-t-90">
          <div class="container">
            <div class="row">
              <div class="col-lg-5">
                <!--====== Đường dẫn sản phẩm ======-->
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
                <!--====== Kết thúc đường dẫn sản phẩm ======-->
                <!--====== Phóng to hình ảnh ======-->
                <div class="pd u-s-m-b-30">
                  <div class="slider-fouc pd-wrap">
                    <div id="pd-o-initiate">
                      <?php foreach ($productImages as $img): ?>
                          <div class="pd-o-img-wrap" data-src="<?= htmlspecialchars($img['img_con']); ?>">
                              <img class="u-img-fluid" src="<?= htmlspecialchars($img['img_con']); ?>" data-zoom-image="<?= htmlspecialchars($img['img_con']); ?>" alt="">
                          </div>
                      <?php endforeach; ?>
                    </div>
                    <span class="pd-text">↗️</span>
                  </div>
                  <div class="u-s-m-t-15">
                    <div class="slider-fouc">
                      <div id="pd-o-thumbnail">
                      <?php foreach ($productImages as $img): ?>
                          <div>
                              <img src="<?= htmlspecialchars($img['img_con']); ?>" class="img-fluid menu-image" alt="<?= htmlspecialchars($product['product_name']); ?>">
                          </div>
                      <?php endforeach; ?>
                      </div>
                    </div>
                  </div>
                </div>
                <!--====== End - Product Detail Zoom ======-->
              </div>
              <div class="col-lg-7">
                <!--====== Product Right Side Details ======-->
                
                <div class="pd-detail">
                  <div>
                    <h4 class="pd-detail__name"><?= htmlspecialchars($product['product_name']) ?></h4>
                  </div>
                  <div>
                    <div class="pd-detail__inline">
                        <span class="pd-detail__price">
                            <?= number_format($product['price'], 0, ',', '.') ?><small>đ</small>
                        </span>
                        <?php if ($product['discount'] > 0): ?>
                            <del class="pd-detail__del">
                                <?= number_format($product['discount'], 0, ',', '.') ?><small>đ</small>
                            </del>
                            <br>
                        <?php endif; ?>
                    </div>
                  </div>
                  <br>
                    <div class="u-s-m-b-15">
                    <span class="pd-detail__preview-desc"><?= nl2br(htmlspecialchars_decode($product['decription'])) ?></span>
                    </div>
                    <br>
                    <div class="u-s-m-b-15">
                      <div class="pd-detail__inline">
                        <span class="pd-detail__click-wrap">
                          <i class="far fa-heart u-s-m-r-6"></i>
                          <a href="signin.html">Thêm vào Wishlist</a>
                          <span class="pd-detail__click-count">(438)</span>
                        </span>
                      </div>
                    </div>
                    <div class="u-s-m-b-15">
                      <div class="pd-detail__inline">
                        <span class="pd-detail__click-wrap">
                          <i class="far fa-envelope u-s-m-r-6"></i>
                          <a href="signin.html">Đăng ký để nhận thông tin giảm giá sớm nhất!</a>
                          <span class="pd-detail__click-count">(20)</span>
                        </span>
                      </div>
                    </div>
                    <div class="u-s-m-b-15">
                      <ul class="pd-social-list">
                        <li>
                          <a class="s-fb--color-hover" href="#">
                            <i class="fab fa-facebook-f"></i>
                          </a>
                        </li>
                        <li>
                          <a class="s-tw--color-hover" href="#">
                            <i class="fab fa-twitter"></i>
                          </a>
                        </li>
                        <li>
                          <a class="s-insta--color-hover" href="#">
                            <i class="fab fa-instagram"></i>
                          </a>
                        </li>
                        <li>
                          <a class="s-wa--color-hover" href="#">
                            <i class="fab fa-whatsapp"></i>
                          </a>
                        </li>
                        <li>
                          <a class="s-gplus--color-hover" href="#">
                            <i class="fab fa-google-plus-g"></i>
                          </a>
                        </li>
                      </ul>
                    </div>
                    <div class="u-s-m-b-15">
                      
                      <form class="pd-detail__form" id="qty" method="POST" action="product-detail.php?product_id=<?= $product['product_id'] ?>">
                        <div class="pd-detail-inline-2">
                          <div class="u-s-m-b-15">
                            <!--====== Input Counter ======-->
                            <div class="input-counter">
                              <span class="input-counter__minus fas fa-minus"></span>
                              <input name="quantity" class="input-counter__text input-counter--text-primary-style" type="text" value="1" data-min="1" data-max="50">
                              <span class="input-counter__plus fas fa-plus"></span>
                            </div>
                            <!--====== End - Input Counter ======-->
                          </div>
                          <div class="u-s-m-b-15">
                           <button class="btn btn--e-brand-b-2" type="submit" name="add_to_cart">Thêm vào giỏ hàng</button>
                          </div>
                        </div>
                      </form>
                    </div>
                    <div class="u-s-m-b-15">
                      <span class="pd-detail__label u-s-m-b-8">Các chính sách:</span>
                      <ul class="pd-detail__policy-list">
                        <li>
                          <i class="fas fa-check-circle u-s-m-r-8"></i>
                          <span>Bảo mật thông tin khách hàng.</span>
                        </li>
                        <li>
                          <i class="fas fa-check-circle u-s-m-r-8"></i>
                          <span>Sản phẩm không thể đổi trả.</span>
                        </li>
                        <li>
                          <i class="fas fa-check-circle u-s-m-r-8"></i>
                          <span>Được hoàn tiền 100% nếu sản phẩm bị lỗi.</span>
                        </li>
                      </ul>
                    </div>
                  </div>
                  <!--====== End - Product Right Side Details ======-->
                </div>
              </div>
            </div>
          </div>
          <!--====== Product Detail Tab ======-->
          <div class="u-s-p-y-90">
            <div class="container">
              <div class="row">
                <div class="col-lg-12">
                  <div class="pd-tab">
                    <div class="u-s-m-b-30">
                      <ul class="nav pd-tab__list">
                        <li class="nav-item">
                          <a class="nav-link active" data-toggle="tab" href="#pd-desc">MÔ TẢ</a>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link" data-toggle="tab" href="#pd-tag">TAGS</a>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link" id="view-review" data-toggle="tab" href="#pd-rev">ĐÁNH GIÁ <span>(168)</span>
                          </a>
                        </li>
                      </ul>
                    </div>
                    <div class="tab-content">
                      <!--====== Tab 1 ======-->
                      <div class="tab-pane fade show active" id="pd-desc">
                        <div class="pd-tab__desc">
                          <div class="u-s-m-b-15">
                            <p>Thực đơn HealthyFood là sự kết hợp tinh tế của ẩm thực Đông Tây
                            Từng bữa ăn được thiết kế bởi bếp trưởng nhà hàng cùng đội ngũ dinh dưỡng để đảm bảo được sự cân bằng trong hương vị nhưng vẫn giữ được chất lượng ở mức cao nhất. Tất cả các món đều đảm bảo ko bột ngọt và ít đường</p>
                          </div>
                        </div>
                      </div>
                      <!--====== End - Tab 1 ======-->
                      <!--====== Tab 2 ======-->
                      <div class="tab-pane" id="pd-tag">
                        <div class="pd-tab__tag">
                          <h2 class="u-s-m-b-15">THÊM TAGS SẢN PHẨM</h2>
                          <div class="u-s-m-b-15">
                            <form>
                              <input class="input-text input-text--primary-style" type="text">
                              <button class="btn btn--e-brand-b-2" type="submit">THÊM TAG</button>
                            </form>
                          </div>
                          <span class="gl-text">Dùng dấu cách để chia tách các tag</span>
                        </div>
                      </div>
                      <!--====== End - Tab 2 ======-->
                      <!--====== Tab 3 ======-->
                      <div class="tab-pane" id="pd-rev">
                        <div class="pd-tab__rev">
                          <div class="diem-danh-gia">
                            <span class="heading">Điểm đánh giá </span>
                            <span class="fa fa-star checked"></span>
                            <span class="fa fa-star checked"></span>
                            <span class="fa fa-star checked"></span>
                            <span class="fa fa-star checked"></span>
                            <span class="fa fa-star-half-alt checked"></span>
                            <p style='font-weight:600; margin-left:5px'>• 4.7 sao trên 168 lượt đánh giá</p>
                            <div class="row">
                              <div class="side">
                                <div class="rating__check-star-wrap">
                                  <i class="fas fa-star"></i>
                                  <i class="fas fa-star"></i>
                                  <i class="fas fa-star"></i>
                                  <i class="fas fa-star"></i>
                                  <i class="fas fa-star"></i>
                                </div>
                              </div>
                              <div class="middle">
                                <div class="bar-container">
                                  <div class="bar-5"></div>
                                </div>
                              </div>
                              <div class="side right">
                                <div>(128)</div>
                              </div>
                              <div class="side">
                                <div class="rating__check-star-wrap">
                                  <i class="fas fa-star"></i>
                                  <i class="fas fa-star"></i>
                                  <i class="fas fa-star"></i>
                                  <i class="fas fa-star"></i>
                                  <i class="far fa-star"></i>
                                </div>
                              </div>
                              <div class="middle">
                                <div class="bar-container">
                                  <div class="bar-4"></div>
                                </div>
                              </div>
                              <div class="side right">
                                <div>(36)</div>
                              </div>
                              <div class="side">
                                <div class="rating__check-star-wrap">
                                  <i class="fas fa-star"></i>
                                  <i class="fas fa-star"></i>
                                  <i class="fas fa-star"></i>
                                  <i class="far fa-star"></i>
                                  <i class="far fa-star"></i>
                                </div>
                              </div>
                              <div class="middle">
                                <div class="bar-container">
                                  <div class="bar-3"></div>
                                </div>
                              </div>
                              <div class="side right">
                                <div>(4)</div>
                              </div>
                              <div class="side">
                                <div class="rating__check-star-wrap">
                                  <i class="fas fa-star"></i>
                                  <i class="fas fa-star"></i>
                                  <i class="far fa-star"></i>
                                  <i class="far fa-star"></i>
                                  <i class="far fa-star"></i>
                                </div>
                              </div>
                              <div class="middle">
                                <div class="bar-container">
                                  <div class="bar-2"></div>
                                </div>
                              </div>
                              <div class="side right">
                                <div>(0)</div>
                              </div>
                              <div class="side">
                                <div class="rating__check-star-wrap">
                                  <i class="fas fa-star"></i>
                                  <i class="far fa-star"></i>
                                  <i class="far fa-star"></i>
                                  <i class="far fa-star"></i>
                                  <i class="far fa-star"></i>
                                </div>
                              </div>
                              <div class="middle">
                                <div class="bar-container">
                                  <div class="bar-1"></div>
                                </div>
                              </div>
                              <div class="side right">
                                <div>(0)</div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="u-s-m-b-30">
                          <form class="pd-tab__rev-f1">
                            <div class="rev-f1__group">
                              <div class="u-s-m-b-15">
                                <h2>168 đánh giá cho sản phẩm </h2>
                              </div>
                              <div class="u-s-m-b-15">
                                <label for="sort-review"></label>
                                <select class="select-box select-box--primary-style" id="sort-review">
                                  <option selected>Xếp theo thứ tự: cao xuống thấp</option>
                                  <option>Xếp theo thứ tự: thấp đến cao</option>
                                </select>
                              </div>
                            </div>
                            <div class="rev-f1__review">
                              <div class="review-o u-s-m-b-15">
                                <div class="review-o__info u-s-m-b-8">
                                  <span class="review-o__name">Quốc Huy</span>
                                  <span class="review-o__date">16/12/2023 10:57:43</span>
                                </div>
                                <div class="review-o__rating gl-rating-style u-s-m-b-8">
                                  <i class="fas fa-star"></i>
                                  <i class="fas fa-star"></i>
                                  <i class="fas fa-star"></i>
                                  <i class="fas fa-star"></i>
                                  <i class="fas fa-star"></i>
                                  <span>(5)</span>
                                </div>
                                <p class="review-o__text">Rất ngon và bổ dưỡng</p>
                              </div>
                              <div class="review-o u-s-m-b-15">
                                <div class="review-o__info u-s-m-b-8">
                                  <span class="review-o__name">Hà Lâm Trường Giang</span>
                                  <span class="review-o__date">10/12/2023 16:12:43</span>
                                </div>
                                <div class="review-o__rating gl-rating-style u-s-m-b-8">
                                  <i class="fas fa-star"></i>
                                  <i class="fas fa-star"></i>
                                  <i class="fas fa-star"></i>
                                  <i class="fas fa-star"></i>
                                  <i class="fas fa-star"></i>
                                  <span>(5)</span>
                                </div>
                                <p class="review-o__text">Rất đáng để bỏ tiền ra mua nha mn.</p>
                              </div>
                            </div>
                          </form>
                        </div>
                        <div class="u-s-m-b-30">
                          <form class="pd-tab__rev-f2">
                            <h2 class="u-s-m-b-15">ĐÁNH GIÁ SẢN PHẨM</h2>
                            <span class="gl-text u-s-m-b-15">Địa chỉ email của bạn sẽ được ẩn. Hãy gửi thông tin đánh giá cho chúng tôi</span>
                            <div class="u-s-m-b-30">
                              <div class="danh-gia-sp"></div>
                              <div class="hop-danh-gia">
                                <div class="emoji">
                                  <div id="imoji">
                                    <img src="./images/Emoji/poor.png">
                                    <img src="./images/Emoji/bad.png">
                                    <img src="./images/Emoji/okay.png">
                                    <img src="./images/Emoji/good.png">
                                    <img src="./images/Emoji/excellent.png">
                                  </div>
                                </div>
                                <div class="danh-gia">
                                  <i class="fas fa-star"></i>
                                  <i class="fas fa-star"></i>
                                  <i class="fas fa-star"></i>
                                  <i class="fas fa-star"></i>
                                  <i class="fas fa-star"></i>
                                </div>
                                <div class="rev-f2__group">
                                  <div class="u-s-m-b-15">
                                    <label class="gl-label" for="reviewer-text">NỘI DUNG ĐÁNH GIÁ*</label>
                                    <textarea class="text-area text-area--primary-style" id="reviewer-text"></textarea>
                                  </div>
                                  <div>
                                    <p class="u-s-m-b-30">
                                      <label class="gl-label" for="reviewer-name">HỌ VÀ TÊN*</label>
                                      <input class="input-text input-text--primary-style" type="text" id="reviewer-name">
                                    </p>
                                    <p class="u-s-m-b-30">
                                      <label class="gl-label" for="reviewer-email">EMAIL*</label>
                                      <input class="input-text input-text--primary-style" type="text" id="reviewer-email">
                                    </p>
                                  </div>
                                </div>
                                <div>
                                  <button class="btn btn--e-brand-shadow" type="submit">GỬI</button>
                                </div>
                              </div>
                            </div>
                        </div>
                        </form>
                      </div>
                    </div>
                  </div>
                  <!--====== End - Tab 3 ======-->
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!--====== End - Product Detail Tab ======-->
      <div class="u-s-p-b-90">
        <!--====== Section Intro ======-->
        <div class="section__intro u-s-m-b-46">
          <div class="container">
            <div class="row">
              <div class="col-lg-12">
                <div class="section__text-wrap">
                  <h5 class="section__heading ">SẢN PHẨM TƯƠNG TỰ</h5>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!--====== End - Section Intro ======-->
        <!--====== Section Content ======-->
        <div class="section__content">
          <div class="container">
            <div class="slider-fouc">
              <div class="owl-carousel product-slider" data-item="4">
                <?php foreach ($productLq as $product): ?>
                  <div class="u-s-m-b-30">
                    <div class="product-o product-o--hover-on">
                      <div class="product-o__wrap">
                        <a  href="product-detail.php?product_id=<?= $product['product_id']; ?>">
                          <img src="<?= htmlspecialchars($product['img']) ?>" class="img-fluid menu-image" alt="<?= $product['product_name']; ?>">
                        </a>
                        
                      </div>
                      <span class="product-o__name">
                        <a href="product-detail.php?product_id=<?= $product['product_id']; ?>">
                          <span class="pd-detail__name"><?= htmlspecialchars($product['product_name']) ?></span>
                        </a>
                      </span>
                      <div class="pd-detail__inline">
                          <span class="product-o__price">
                              <?= number_format($product['price'], 0, ',', '.') ?><small>đ</small>
                          </span>
                          <?php if ($product['discount'] > 0): ?>
                              <del class="pd-detail__del">
                                  <?= number_format($product['discount'], 0, ',', '.') ?><small>đ</small>
                              </del>
                              <br>
                          <?php endif; ?>
                          <div class="w-100 mt-2">
                            <span><?= htmlspecialchars($product['caption']) ?></span>
                              <a href="product-detail.php?product_id=<?= $product['product_id']; ?>"><i class="bi bi-basket" aria-hidden="true"></i></a>
                          </div>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>           
              </div>
            </div>
          </div>
        </div>
        
        <!--====== End - Section Content ======-->
      </div>
      <!--====== End - Section 1 ======-->
    </div>
    <?php require ("footer.php") ?>
    <!--====== End - App Content ======-->
    <!--====== Modal Section ======-->
    <!--====== Quick Look Modal ======-->
    <div id="footer"></div>
    <!--====== End - Quick Look Modal ======-->
    <!--====== End - Modal Section ======-->
    </div>

    

    <script>
      // Lấy tất cả các phần tử có class 'fas'
      var stars = document.getElementsByClassName('fas');
      // Lấy phần tử có id 'imoji'
      let emoji = document.getElementById('imoji');
      // Xử lý sự kiện click cho phần tử thứ 44 trong mảng 'stars'
      stars[43].onclick = function() {
        // Đặt màu sắc của các phần tử tiếp theo
        stars[45].style.color = "#170E80";
        stars[46].style.color = "#e5e5e5";
        stars[47].style.color = "#e5e5e5";
        stars[48].style.color = "#e5e5e5";
        stars[49].style.color = "#e5e5e5";
        // Đặt vị trí của phần tử 'imoji' về vị trí 1 - poor
        imoji.style.transform = "translate(0)";
      }
      // Tương tự cho các phần tử tiếp theo
      stars[44].onclick = function() {
        stars[45].style.color = "#170E80";
        stars[46].style.color = "#170E80";
        stars[47].style.color = "#e5e5e5";
        stars[48].style.color = "#e5e5e5";
        stars[49].style.color = "#e5e5e5";
        imoji.style.transform = "translate(-100px)";
        // Đặt vị trí của phần tử 'imoji' về vị trí 2 - bad
      }
      stars[45].onclick = function() {
        stars[45].style.color = "#170E80";
        stars[46].style.color = "#170E80";
        stars[47].style.color = "#170E80";
        stars[48].style.color = "#e5e5e5";
        stars[49].style.color = "#e5e5e5";
        imoji.style.transform = "translate(-200px)";
        // Đặt vị trí của phần tử 'imoji' về vị trí 3 - okay
      }
      stars[46].onclick = function() {
        stars[45].style.color = "#170E80";
        stars[46].style.color = "#170E80";
        stars[47].style.color = "#170E80";
        stars[48].style.color = "#170E80";
        stars[49].style.color = "#e5e5e5";
        imoji.style.transform = "translate(-300px)";
        // Đặt vị trí của phần tử 'imoji' về vị trí 4 - good
      }
      stars[47].onclick = function() {
        stars[45].style.color = "#170E80";
        stars[46].style.color = "#170E80";
        stars[47].style.color = "#170E80";
        stars[48].style.color = "#170E80";
        stars[49].style.color = "#170E80";
        imoji.style.transform = "translate(-400px)";
        // Đặt vị trí của phần tử 'imoji' về vị trí 4 - execellent
      }
    </script>
    <!--====== End - Main App ======-->
    <!--====== Vendor Js ======-->
    <script src="js/vendor.js"></script>
    <!--====== jQuery Shopnav plugin ======-->
    <script src="js/jquery.shopnav.js"></script>
    <!--====== App ======-->
    <script src="js/app.js"></script>
    <script src="https://example.com/fontawesome/v6.5.1/js/fontawesome.js" data-auto-replace-svg="nest"></script>
    <script src="https://example.com/fontawesome/v6.5.1/js/solid.js"></script>
    <script src="https://example.com/fontawesome/v6.5.1/js/brands.js"></script>
    <script src="Header.js" type="module"></script>
    <script src="https://kit.fontawesome.com/b696211014.js" crossorigin="anonymous"></script>
    <div id="footer"></div>
  </body>
</div>
</html>