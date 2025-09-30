<?php
require_once "database/config.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $customer_name = trim($_POST["customer_name"]);
    $password = trim($_POST["password"]);
    $repassword = trim($_POST["repassword"]);
    $phone = trim($_POST["phone"]);
    $email = trim($_POST["email"]);

    // Kiểm tra các trường có bị bỏ trống không
    if (empty($username) || empty($password) || empty($repassword) || empty($phone) || empty($email)) {
        die("Lỗi: Vui lòng nhập đầy đủ thông tin.");
    }

    // Kiểm tra mật khẩu nhập lại
    if ($password !== $repassword) {
        die("Lỗi: Mật khẩu không khớp.");
    }

    // Kiểm tra định dạng email hợp lệ
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Lỗi: Email không hợp lệ.");
    }

    try {
        $database = new DataBase();
        $db = $database->getConnection();

        // Kiểm tra xem username đã tồn tại chưa
        $checkUser = $db->prepare("SELECT user_id FROM users WHERE username = ?");
        $checkUser->execute([$username]);

        if ($checkUser->rowCount() > 0) {
            die("Lỗi: Tên đăng nhập đã tồn tại.");
        }

        // Băm mật khẩu trước khi lưu vào database
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Thêm người dùng vào cơ sở dữ liệu
        $query = "INSERT INTO users (username, pass, phone, email, idgroup, customer_name) 
                  VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $db->prepare($query);
        $stmt->execute([$username, $hashedPassword, $phone, $email, 0, $customer_name]); // idgroup = 0 (khách hàng)

        echo "<script>alert('Đăng ký thành công!'); window.location.href='login.php';</script>";
    } catch (PDOException $e) {
        echo "Lỗi: " . $e->getMessage();
    }
}
?>

<body>
    <div id="back">
        <canvas id="canvas" class="canvas-back"></canvas>
        <div class="backRight">    
        </div>
        <div class="backLeft">
        </div>
      </div>
      
      <div id="slideBox">
        <div class="topLayer">
          <div class="left">
            <div class="content">
              <h2>Đăng Ký</h2>
              <form id="form-signup" method="post" action="register.php">
                <div class="form-element form-stack">
                  <label for="username-signup" class="form-label">TÊN ĐĂNG NHẬP</label>
                  <input id="username-signup" type="text" name="username">
                </div>
                <div class="form-element form-stack">
                  <label for="cusname-signup" class="form-label">TÊN KHÁCH HÀNG</label>
                  <input id="cusname-signup" type="text" name="customer_name">
                </div>
                <div class="form-element form-stack">
                  <label for="password-signup" class="form-label">MẬT KHẨU</label>
                  <input id="password-signup" type="password" name="password">
                </div>
                <div class="form-element form-stack">
                  <label for="repassword-signup" class="form-label">NHẬP LẠI MẬT KHẨU</label>
                  <input id="repassword-signup" type="password" name="repassword">
                </div>
                <div class="form-element form-stack">
                  <label for="phone-sigup" class="form-label">SỐ ĐIỆN THOẠI</label>
                  <input id="phone-signup" type="tel" name="phone">
                </div>
                <div class="form-element form-stack">
                  <label for="email" class="form-label">Email</label>
                  <input id="email" type="email" name="email">
                </div>
                <div class="form-element form-checkbox">
                  <input id="confirm-terms" type="checkbox" name="confirm" value="yes" class="checkbox">
                  <label for="confirm-terms">Tôi đồng ý với <a href="#">Điều khoản dịch vụ</a> và <a href="#">Chính sách bảo mật</a></label>
                </div>
                <div class="form-element form-submit">
                  <button id="signUp" class="signup" type="submit" name="signup">Đăng Ký</button>
                  
                </div>
              </form>
            </div>
          </div>
          <div class="right">
            <div class="content">
              <h2>Đăng Nhập</h2>
              <form id="form-login" method="post" onsubmit="return false;">
                <div class="form-element form-stack">
                  <label for="username-login" class="form-label">TÊN ĐĂNG NHẬP</label>
                  <input id="username-login" type="text" name="username">
                </div>
                <div class="form-element form-stack">
                  <label for="password-login" class="form-label">MẬT KHẨU</label>
                  <input id="password-login" type="password" name="password">
                </div>
                <div class="form-element form-submit">
                  <button id="logIn" class="login" type="submit" name="login">Đăng Nhập</button>
                  <button id="goRight" class="login off" name="signup">Đăng Ký</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
        <link rel="stylesheet" href="css/style.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/paper.js/0.11.3/paper-full.min.js"></script>
        <script src="js/main.js"></script>
</body>
</html>