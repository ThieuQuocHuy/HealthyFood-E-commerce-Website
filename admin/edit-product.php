<?php
require_once '../database/2108_dashboard/config.php';
require_once '../database/config.php';
include 'header.php';

$database = new DataBase();
$db = $database->getConnection();

// Lấy product_id từ URL
if (!isset($_GET['product_id']) || empty($_GET['product_id'])) {
    die("Lỗi: Thiếu ID sản phẩm.");
}

$product_id = $_GET['product_id'];

// Lấy thông tin sản phẩm từ database
$sql = "SELECT * FROM product WHERE product_id = :product_id";
$stmt = $db->prepare($sql);
$stmt->execute([':product_id' => $product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

// Kiểm tra nếu sản phẩm không tồn tại
if (!$product) {
    die("Lỗi: Sản phẩm không tồn tại.");
}

// Xử lý khi form được gửi
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $discount = $_POST['discount'];
    $quantity = $_POST['quantity'];
    $caption = $_POST['caption'];
    $description = $_POST['description'];
    $category_id = $_POST['category_id'];
    
    // Xử lý ảnh (nếu có ảnh mới)
    $img_path = $product['img']; // Giữ nguyên ảnh cũ nếu không cập nhật mới
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $fileExt = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));

        if (in_array($fileExt, $allowed)) {
            $newFileName = uniqid() . '.' . $fileExt;
            $uploadDir = "../images/combo/"; // Thư mục lưu ảnh
            $uploadFile = $uploadDir . $newFileName;

            if (move_uploaded_file($_FILES["image"]["tmp_name"], $uploadFile)) {
                $img_path = 'images/combo/' . $newFileName; // Lưu đường dẫn ảnh mới
            } else {
                die("Lỗi: Không thể upload ảnh.");
            }
        } else {
            die("Lỗi: Chỉ chấp nhận file jpg, jpeg, png, gif.");
        }
    }

    // Cập nhật sản phẩm vào database
    $sql = "UPDATE product SET product_name = :product_name, img = :img, price = :price, 
            discount = :discount, caption = :caption, decription = :description, 
            quantity = :quantity, category_id = :category_id WHERE product_id = :product_id";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':product_name' => $product_name,
        ':img' => $img_path,
        ':price' => $price,
        ':discount' => $discount,
        ':caption' => $caption,
        ':description' => $description,
        ':quantity' => $quantity,
        ':category_id' => $category_id,
        ':product_id' => $product_id
    ]);

    echo "<script>alert('Cập nhật sản phẩm thành công!'); window.location.href = 'products.php';</script>";
}
?>

<body class="bg02">
    <div id="home">
        <div class="container">
            <div class="row">
                <div class="col-12"></div>
            </div>
            <div class="row tm-content-row tm-mt-big">
                <div class="col-xl-8 col-lg-12 tm-md-12 tm-sm-12 tm-col">
                    <div class="bg-white tm-block h-100">
                        <h2 class="tm-block-title">Chỉnh sửa sản phẩm</h2>
                        <form method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="product_name">Tên sản phẩm</label>
                                <input type="text" name="product_name" class="form-control" value="<?= htmlspecialchars($product['product_name']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="price">Giá</label>
                                <input type="number" name="price" class="form-control" value="<?= $product['price'] ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="discount">Giảm giá</label>
                                <input type="number" name="discount" class="form-control" value="<?= $product['discount'] ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="quantity">Số lượng</label>
                                <input type="number" name="quantity" class="form-control" value="<?= $product['quantity'] ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="caption">Tựa đề</label>
                                <input type="text" name="caption" class="form-control" value="<?= htmlspecialchars($product['caption']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="description">Mô tả</label>
                                <textarea name="description" class="form-control" required><?= htmlspecialchars($product['decription']) ?></textarea>
                            </div>
                            <div class="form-group">
                                <label for="category_id">Danh mục</label>
                                <select name="category_id" class="form-control" required>
                                    <option value="1" <?= ($product['category_id'] == 1) ? 'selected' : '' ?>>Gói ăn</option>
                                    <option value="2" <?= ($product['category_id'] == 2) ? 'selected' : '' ?>>Chế biến sẵn</option>
                                    <option value="3" <?= ($product['category_id'] == 3) ? 'selected' : '' ?>>Snacks</option>
                                    <option value="4" <?= ($product['category_id'] == 4) ? 'selected' : '' ?>>Gói nước</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Hình ảnh hiện tại</label><br>
                                <img src="../<?= htmlspecialchars($product['img']) ?>" alt="<?= htmlspecialchars($product['product_name']) ?>" width="100">
                            </div>
                            <div class="form-group">
                                <label for="image">Chọn ảnh mới (nếu có)</label>
                                <input type="file" name="image" class="form-control">
                            </div>
                            <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                            <a href="products.php" class="btn btn-secondary">Hủy</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
