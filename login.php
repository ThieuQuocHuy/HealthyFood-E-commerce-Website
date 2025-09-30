<?php
session_start();
require_once "database/config.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    try {
        $database = new DataBase();
        $db = $database->getConnection();

        // Lấy thông tin người dùng theo username
        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user["pass"])) {
          $_SESSION["username"] = $user["username"];  
          $_SESSION["user_id"] = $user["user_id"];
            
            header("Location: dashboard.php"); // Chuyển hướng đến trang chính sau khi đăng nhập
            exit();
        } else {
            echo "Lỗi: Sai tên đăng nhập hoặc mật khẩu.";
        }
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
              <form id="form-signup" method="post" onsubmit="return false;">
                <div class="form-element form-stack">
                  <label for="email" class="form-label">Email</label>
                  <input id="email" type="email" name="email">
                </div>
                <div class="form-element form-stack">
                  <label for="username-signup" class="form-label">TÊN ĐĂNG NHẬP</label>
                  <input id="username-signup" type="text" name="username">
                </div>
                <div class="form-element form-stack">
                  <label for="password-signup" class="form-label">MẬT KHẨU</label>
                  <input id="password-signup" type="password" name="password">
                </div>
                <div class="form-element form-checkbox">
                  <input id="confirm-terms" type="checkbox" name="confirm" value="yes" class="checkbox">
                  <label for="confirm-terms">Tôi đồng ý với <a href="#">Điều khoản dịch vụ</a> và <a href="#">Chính sách bảo mật</a></label>
                </div>
                <div class="form-element form-submit">
                  <button id="signUp" class="signup" type="submit" name="signup">Đăng Ký</button>
                  <button id="goLeft" class="signup off">Đăng Nhập</button> 
                </div>
              </form>
            </div>
          </div>
          <div class="right">
            <div class="content">
              <h2>Đăng Nhập</h2>
              <form id="form-login" method="post" action="login.php">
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
                  
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/paper.js/0.11.3/paper-full.min.js"></script>
      <link rel="stylesheet" href="css/style.css">
      <script src="js/main.js"></script>
</body>
</html>