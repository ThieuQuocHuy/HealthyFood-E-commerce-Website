<?php
require_once '../database/2108_dashboard/config.php';
require_once '../database/config.php';
$database = new DataBase();
$db = $database->getConnection();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $discount = $_POST['discount'];
    $quantity = $_POST['quantity'];
    $caption = $_POST['caption'];
    $description = $_POST['description'];
    $category_id = $_POST['category_id'];

    // Xử lý ảnh
    $img_path = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $fileExt = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));

        if (in_array($fileExt, $allowed)) {
            $newFileName = uniqid() . '.' . $fileExt;
            $uploadDir = "../images/combo/"; // Thư mục lưu ảnh
            $uploadFile = $uploadDir . $newFileName;

            if (move_uploaded_file($_FILES["image"]["tmp_name"], $uploadFile)) {
                $img_path = 'images/combo/' . $newFileName; // Đường dẫn lưu vào DB
            } else {
                die("Lỗi: Không thể upload ảnh.");
            }
        } else {
            die("Lỗi: Chỉ chấp nhận file jpg, jpeg, png, gif.");
        }
    } else {
        die("Lỗi: Chưa chọn ảnh hoặc ảnh bị lỗi.");
    }

    // Thêm sản phẩm vào CSDL
    $sql = "INSERT INTO product (product_name, img, price, discount, caption, decription, quantity, category_id) 
            VALUES (:product_name, :img, :price, :discount, :caption, :description, :quantity, :category_id)";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':product_name' => $product_name,
        ':img' => $img_path,
        ':price' => $price,
        ':discount' => $discount,
        ':caption' => $caption,
        ':description' => $description,
        ':quantity' => $quantity,
        ':category_id' => $category_id
    ]);

    echo "<script>alert('Thêm sản phẩm thành công!'); window.location.href = 'products.php';</script>";
}
?>

<?php include 'header.php'; ?>

<body class="bg02">
    <div class="container">
        <div class="row tm-mt-big">
            <div class="col-xl-8 col-lg-10 col-md-12 col-sm-12">
                <div class="bg-white tm-block">
                    <h2 class="tm-block-title">Thêm sản phẩm mới</h2>
                    <form action="add-product.php" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Tên sản phẩm:</label>
                            <input type="text" name="product_name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Giá:</label>
                            <input type="number" name="price" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Giảm giá:</label>
                            <input type="number" name="discount" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Số lượng:</label>
                            <input type="number" name="quantity" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Hình ảnh:</label>
                            <input type="file" name="image" class="form-control-file">
                        </div>
                        <div class="form-group">
                            <label>Tiêu đề:</label>
                            <input type="text" name="caption" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Nội dung:</label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Danh mục:</label>
                            <select name="category_id" class="form-control">
                                <option value="1">Gói ăn</option>
                                <option value="2">Chế biến sẵn</option>
                                <option value="3">Snacks</option>
                                <option value="4">Gói nước</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Thêm sản phẩm</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
