-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th2 24, 2025 lúc 04:38 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `healthyfood`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `category`
--

CREATE TABLE `category` (
  `categorynew_id` int(11) NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `theloai_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `category`
--

INSERT INTO `category` (`categorynew_id`, `category_name`, `theloai_id`) VALUES
(1, 'Sự kiện', 1),
(2, 'Khuyến mãi', 2),
(3, 'Thông báo', 3),
(4, 'Thực đơn', 4),
(5, 'Bài tập', 5),
(6, 'Giảm cân', 6),
(7, 'Chế độ ăn', 7);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `news`
--

CREATE TABLE `news` (
  `idTin` int(11) NOT NULL,
  `theloai` int(11) NOT NULL,
  `tieuDe` varchar(255) NOT NULL,
  `tomTat` varchar(1000) NOT NULL,
  `img` varchar(255) NOT NULL,
  `tinTuc` varchar(2000) NOT NULL,
  `ngayThang` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `orders_id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `phone` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `total_price` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `delivery` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`orders_id`, `customer_name`, `phone`, `email`, `address`, `total_price`, `status`, `delivery`, `created_at`, `user_id`) VALUES
(12, 'Quốc Huy', 123456789, 'test1@gmail.com', 'hồ chí minh', '2090000', 'Đang xử lý', 'Đã giao hàng', '2025-02-24 14:33:33', 17);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_details`
--

CREATE TABLE `order_details` (
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `img` varchar(255) NOT NULL,
  `price` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `order_details`
--

INSERT INTO `order_details` (`order_id`, `product_id`, `product_name`, `img`, `price`, `quantity`) VALUES
(12, 20, 'GÓI MEAT', 'images\\combo\\goi_meat.jpg', 950000, 2);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product`
--

CREATE TABLE `product` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `img` varchar(255) NOT NULL,
  `price` int(11) NOT NULL,
  `discount` int(11) NOT NULL,
  `caption` varchar(255) NOT NULL,
  `decription` varchar(1000) NOT NULL,
  `quantity` int(11) NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `product`
--

INSERT INTO `product` (`product_id`, `product_name`, `img`, `price`, `discount`, `caption`, `decription`, `quantity`, `category_id`) VALUES
(1, 'GÓI HEAL3', 'images\\combo\\heal_3.jpg', 500000, 650000, 'Gói Trưa - Tối. Giảm cân', 'Gói 2 bữa TRƯA - TỐI (Best Seller)\r\n\r\n- Sử dụng thực đơn 2 bữa TRƯA -TỐI tại trang.\r\n\r\n- Giao 02 phần ăn tận nơi mỗi ngày, từ thứ 2 đến thứ 6.\r\n\r\n- Calories dao động từ 1100 - 1200 Kcal mỗi ngày\r\n\r\n- Kèm tinh bột phức, ít đường, đảm bảo ko bột ngọt, nhiều rau củ và chất đạm\r\n\r\n<i>* Thích hợp cho dân văn phòng bận rộn, vừa giảm cân, vừa tiết kiệm thời gian <i>', 10, 1),
(2, 'GÓI LUNCH', 'images\\combo\\goi_lunch.jpg', 349000, 400000, 'Gói 1 bữa trưa. Giao Nóng', 'HealthyFood ra mắt gói LUNCH 1 bữa/ ngày, ĐẶC BIỆT các phần ăn sẽ được giao NÓNG ạ.\r\n- Giao 01 phần ăn NÓNG tận nơi mỗi ngày, từ thứ 2 đến thứ 6.\r\n- FREE TRÁI CÂY tươi ngon MỖI NGÀY\r\n- FREE canh/nước/bánh tráng miệng ăn kèm MỖI NGÀY\r\n- FREE GIAO HÀNG: hiện tại chỉ nhận giao các quận 1,2,3,4,5,7,8,10,Phú Nhuận ,Bình Thạnh, Bình Chánh\r\n\r\n>> Trong thời gian thử nghiệm, Giá gói Lunch đang khuyến mãi 1 bữa là 349k / tuần/ 5 ngày. \r\n>> Giao hàng vào lúc 10h30-12h giờ trưa hàng ngày (thứ 2 đến thứ 6). Lưu ý gói Lunch không chọn khung giờ.\r\n>> Thích hợp cho người ăn kiêng bận rộn, chỉ có nhu cầu dùng 1 bữa trưa. Nhiều rau củ, kèm trái cây tráng miệng ăn kèm.', 10, 1),
(3, 'GÓI SLIM* (KHÔNG TINH BỘT)', 'images\\combo\\slim.jpg', 600000, 650000, 'Gấp đôi rau, KO tinh bột', 'Gói SLIM gồm 2 bữa TRƯA - TỐI (Hạn chế tinh bột, GẤP ĐÔI rau)\r\n\r\n- Sử dụng thực đơn 2 bữa TRƯA -TỐI.\r\n\r\n- Giao 02 phần ăn tận nơi mỗi ngày, từ thứ 2 đến thứ 6. (Nếu khách đổi qua món sáng, vui lòng cân nhắc vì định lượng món sáng sẽ ít hơn món trưa và tối.\r\n\r\n- Calories dao động từ 300 - 400 Kcal / phần ăn\r\n\r\n- Lưu ý gói SLIM này HẠN CHẾ tinh bột, ít đường, gấp đôi lượng rau củ và giảm lượng đạm (Liên hệ admin để biết rõ thông tin)\r\n\r\n<i>* Thích hợp cho các bạn siết cân, thích ăn nhiều rau, giảm cân nhanh, vừa tiết kiệm thời gian <i>', 5, 1),
(4, 'GÓI FULL', 'images\\combo\\goi_full.jpg', 825000, 0, 'Gói 3 bữa/ngày. Giữ cân healthy', 'Gói 3 bữa SÁNG - TRƯA - TỐI\r\n\r\n- Sử dụng thực đơn 3 bữa/ngày.\r\n\r\n- Giao 03 phần ăn tận nơi mỗi ngày, từ thứ 2 đến thứ 6.\r\n\r\n- Calories dao động từ 1300 - 1500 Kcal phù hợp với thể trạng người Châu Á\r\n\r\n- Kèm tinh bột phức, ít đường, đảm bảo ko bột ngọt, nhiều rau củ và chất đạm\r\n\r\n<i>* Thích hợp cho người ăn kiêng bận rộn hoặc theo đuổi chế độ ăn lâu dài <i>', 5, 1),
(5, 'GÓI CHAY	', 'images\\combo\\goi_chay.jpg', 650000, 700000, 'Gói Chay 2 bữa', 'Gói 2 bữa chay \r\n\r\n- Sử dụng thực đơn CHAY tại trang.\r\n\r\n- Giao 02 phần ăn tận nơi mỗi ngày, từ thứ 2 đến thứ 6.\r\n\r\n- Calories dao động từ 1000 - 1100 Kcal mỗi ngày\r\n\r\n- Kèm tinh bột phức, ít đường, đảm bảo ko bột ngọt, nhiều rau củ và đạm thực vật\r\n\r\n<i>LƯU Ý: Các món chay HealthyFood được nấu theo phong cách Âu và không phải thuần chay 100% <i>', 5, 1),
(6, 'GÓI MEAT', 'images\\combo\\goi_meat.jpg', 950000, 0, 'Gói gấp đôi thịt. Tăng cơ', 'Gói 2 bữa TRƯA - TỐI (gấp đôi thịt)\r\n\r\n- Sử dụng thực đơn 2 bữa TRƯA -TỐI.\r\n\r\n- Các món đều được nhân đôi định lượng thịt và rau củ\r\n\r\n- Giao 02 phần ăn tận nơi mỗi ngày, từ thứ 2 đến thứ 6.\r\n\r\n- Calories dao động khỏang 2000Kcal mỗi ngày\r\n\r\n- Kèm tinh bột phức, ít đường, đảm bảo ko bột ngọt, nhiều rau củ và chất đạm\r\n\r\n<i>* Thích hợp cho các bạn đang tập Gym, Fitness cường độ cao hoặc cần Bulking <i>', 5, 1),
(7, 'GÓI HEAL1', 'images\\combo\\goi_heal1.jpg', 650000, 700000, 'Gói Sáng - Trưa. Giảm cân', 'Gói 2 bữa SÁNG - TRƯA\r\n\r\n- Sử dụng thực đơn 2 bữa SÁNG -TRƯA.\r\n\r\n- Giao 02 phần ăn tận nơi mỗi ngày, từ thứ 2 đến thứ 6.\r\n\r\n- Calories dao động từ 1000 - 1100 Kcal mỗi ngày\r\n\r\n- Kèm tinh bột phức, ít đường, đảm bảo ko bột ngọt, nhiều rau củ và chất đạm\r\n\r\n<i>* Thích hợp cho dân văn phòng cần ít năng lượng, dành thời gian dùng bữa tối cùng gia đình <i>', 5, 1),
(8, 'GÓI HEAL2', 'images\\combo\\goi_heal2.jpg', 650000, 0, 'Gói Sáng - Tối. Giảm cân', 'Gói 2 bữa SÁNG - TỐI\r\n\r\n- Sử dụng thực đơn 2 bữa SÁNG - TỐI .\r\n\r\n- Giao 02 phần ăn tận nơi mỗi ngày, từ thứ 2 đến thứ 6.\r\n\r\n- Calories dao động từ 1000 - 1100 Kcal mỗi ngày\r\n\r\n- Kèm tinh bột phức, ít đường, đảm bảo ko bột ngọt, nhiều rau củ và chất đạm\r\n\r\n<i>* Thích hợp cho dân văn phòng thường dành thời gian Ăn Trưa cùng bạn bè đồng nghiệp <i>', 5, 1),
(9, 'GÓI MEAT-S', 'images\\combo\\goi_meat_s.jpg', 1225000, 0, 'Gói Meat thêm phần sáng', 'Gói 02 bữa TRƯA - TỐI gấp đôi Đạm + 01 bữa ăn Sáng\r\n\r\n- 1 bữa sáng định lượng thường + 2 bữa TRƯA TỐI nhân đội lượng đạm \r\n\r\n- Giao 03 phần ăn tận nơi mỗi ngày, từ thứ 2 đến thứ 6.\r\n\r\n- Calories dao động từ 2300 - 2500 Kcal mỗi ngày\r\n\r\n- Kèm tinh bột phức, ít đường, đảm bảo ko bột ngọt, nhiều rau củ và đạm thực vật\r\n\r\n<i>* Thích hợp cho các bạn tập Gym nặng, bulking, vận động nhiều, có nhu cầu tăng Cơ và nhu cầu đạm cao. <i>', 5, 1),
(10, 'SweetBox Chị Đẹp', 'images\\combo\\sweetchidep.jpg', 175000, 200000, '4 chai/Hộp (Kèm theo)', '', 5, 2),
(11, 'Combo 04 gói ức gà viên (Mới)', 'images\\combo\\ucgavien.png', 180000, 200000, '200 Gram/Gói (Kèm theo)', '', 5, 2),
(12, '05 Chai cà phê Cold Brew Lacàph', 'images\\combo\\caphe_cold.jpg', 175000, 200000, '625 Gram/Gói', '', 5, 2),
(13, '08 gói Ức gà ăn liền', 'images\\combo\\6chicken.jpg', 229000, 259000, '100 Gram/Gói (Kèm theo)', '', 5, 2),
(14, '1 chai Lacàph Cà phê ủ lạnh Cold Brew\r\n', 'images\\combo\\1chaicafe.jpg', 35000, 40000, '1 chai/Gói (Kèm theo)', '', 5, 2),
(15, '05 gói Cơm gạo lức ăn liền\r\n', 'images\\combo\\gaoluc.jpg', 120000, 0, '200 Gram/Gói (Kèm theo)', '', 5, 2),
(16, 'BOX Ức gà mềm mọng\r\n', 'images\\combo\\boxucga.jpg', 450000, 0, '1000Gram/Hộp (Kèm theo)', '', 5, 2),
(17, 'GRANOLA Siêu hạt Premium\r\n\r\n', 'images\\combo\\granola.png', 100000, 110000, '200 Gram/Hộp', '', 5, 3),
(18, 'Gạo lứt Rong Biển\r\n', 'images\\combo\\gaolutrongbien.jpg', 100000, 110000, '200 Gram/Hộp', '', 5, 3),
(19, 'Gạo lứt Chà Bông', 'images\\combo\\gaolutchabong.jpg', 100000, 110000, '200 Gram/Hộp', '', 5, 3),
(20, 'Biscotti vị socola\r\n', 'images\\combo\\chocolate.jpg', 100000, 110000, '200 Gram/Hộp', '', 5, 3),
(21, 'Biscotti vị trà xanh\r\n', 'images\\combo\\biscotti.jpg', 100000, 110000, '200 Gram/Hộp', '', 5, 3),
(22, 'Biscotti vị truyền thống\r\n', 'images\\combo\\bitcossti_truyenthong.jpg', 100000, 110000, '200 Gram/Hộp', '', 5, 3),
(23, 'FITFOOD JUICE SWEETIE\r\n', 'images\\combo\\combo-sweetie.jpeg', 200000, 0, '5 Chai/Tuần', '', 5, 4),
(24, 'FITFOOD JUICE GREENIE\r\n', 'images\\combo\\combo-greenie.jpeg', 200000, 0, '5 Chai/Tuần', '', 5, 4);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_category`
--

CREATE TABLE `product_category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `product_category`
--

INSERT INTO `product_category` (`category_id`, `category_name`) VALUES
(1, 'GÓI ĂN'),
(2, 'CHẾ BIẾN SẴN'),
(3, 'SNACKS'),
(4, 'GÓI NƯỚC');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_img`
--

CREATE TABLE `product_img` (
  `img_id` int(11) NOT NULL,
  `img_con` varchar(255) NOT NULL,
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `product_img`
--

INSERT INTO `product_img` (`img_id`, `img_con`, `product_id`) VALUES
(1, 'images\\combo\\heal_3.jpg', 1),
(2, 'images\\combo\\heal3-con1.jpg', 1),
(3, 'images\\combo\\heal3-con2.jpg', 1),
(4, 'images\\combo\\heal3-con3.jpg', 1),
(5, 'images\\combo\\heal3-con4.jpg', 1),
(6, 'images\\combo\\goi_lunch.jpg', 2),
(7, 'images\\combo\\lunch1.jpg', 2),
(8, 'images\\combo\\lunch2.jpg', 2),
(9, 'images\\combo\\lunch3.jpg', 2),
(10, 'images\\combo\\slim.jpg', 3),
(11, 'images\\combo\\slim1.jpg', 3),
(12, 'images\\combo\\slim2.jpg', 3),
(13, 'images\\combo\\slim3.jpg', 3),
(14, 'images\\combo\\goi_full.jpg', 4),
(15, 'images\\combo\\full1.jpg', 4),
(16, 'images\\combo\\full2.jpg', 4),
(17, 'images\\combo\\full2.jpg', 4),
(18, 'images\\combo\\full3.jpg', 4),
(19, 'images\\combo\\full4.jpg', 4),
(20, 'images\\combo\\goi_chay.jpg', 5),
(21, 'images\\combo\\chay1.jpg', 5),
(22, 'images\\combo\\chay2.jpg', 5),
(23, 'images\\combo\\chay3.jpg', 5),
(24, 'images\\combo\\goi_meat.jpg', 6),
(25, 'images\\combo\\meat1.jpg', 6),
(26, 'images\\combo\\meat2.jpg', 6),
(27, 'images\\combo\\goi_heal1.jpg', 7),
(28, 'images\\combo\\heal1_con1.jpg', 7),
(29, 'images\\combo\\heal1_con2.jpg', 7),
(30, 'images\\combo\\heal1_con3.jpg', 7),
(31, 'images\\combo\\heal1_con4.jpg', 7),
(32, 'images\\combo\\goi_heal2.jpg', 8),
(33, 'images\\combo\\heal2_con1.jpg', 8),
(34, 'images\\combo\\heal2_con2.jpg', 8),
(35, 'images\\combo\\heal2_con3.png', 8),
(36, 'images\\combo\\goi_meat_s.jpg', 9),
(37, 'images\\combo\\meats-1.jpg', 9),
(38, 'images\\combo\\sweetchidep.jpg', 10),
(39, 'images\\combo\\ucgavien.png', 11),
(40, 'images\\combo\\caphe_cold.jpg', 12),
(41, 'images\\combo\\6chicken.jpg', 13),
(42, 'images\\combo\\1chaicafe.jpg', 14),
(43, 'images\\combo\\gaoluc.jpg', 15),
(44, 'images\\combo\\boxucga.jpg', 16),
(45, 'images\\combo\\granola.png', 17),
(46, 'images\\combo\\gaolutrongbien.jpg', 18),
(47, 'images\\combo\\gaolutchabong.jpg', 19),
(48, 'images\\combo\\chocolate.jpg', 20),
(49, 'images\\combo\\biscotti.jpg', 21),
(50, 'images\\combo\\bitcossti_truyenthong.jpg', 22),
(51, 'images\\combo\\combo-sweetie.jpeg', 23),
(52, 'images\\combo\\combo-greenie.jpeg', 24);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `review`
--

CREATE TABLE `review` (
  `rating` float NOT NULL,
  `reviews` int(11) NOT NULL,
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `review`
--

INSERT INTO `review` (`rating`, `reviews`, `product_id`) VALUES
(4.3, 102, 1),
(3, 50, 7),
(3, 86, 12),
(4, 64, 2),
(5, 45, 6),
(3.4, 102, 15);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tbl_cart`
--

CREATE TABLE `tbl_cart` (
  `id_cart` int(11) NOT NULL,
  `thanhtoan` varchar(50) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp(),
  `id_monan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `tbl_cart`
--

INSERT INTO `tbl_cart` (`id_cart`, `thanhtoan`, `user_id`, `ngay_tao`, `id_monan`) VALUES
(15, 'MOMO', 1, '2025-02-14 13:46:32', 5),
(16, 'MOMO', 1, '2025-02-14 13:47:36', 5),
(17, 'MOMO', 1, '2025-02-14 13:48:01', 5),
(18, 'VNPAY', 1, '2025-02-14 13:49:09', 5),
(19, 'VNPAY', 1, '2025-02-14 13:49:35', 5),
(20, 'VNPAY', 1, '2025-02-14 14:01:54', 5),
(21, 'MOMO', 1, '2025-02-14 14:02:50', 5),
(22, 'MOMO', 1, '2025-02-14 14:02:52', 5),
(23, 'MOMO', 1, '2025-02-14 14:02:53', 5),
(24, 'MOMO', 13, '2025-02-23 08:02:17', 19),
(25, 'MOMO', 13, '2025-02-23 14:29:15', 20),
(26, 'VNPAY', 16, '2025-02-23 16:12:43', 20),
(27, 'VNPAY', 16, '2025-02-24 02:40:43', 21),
(28, 'VNPAY', 16, '2025-02-24 02:40:50', 22),
(29, 'VNPAY', 16, '2025-02-24 02:40:55', 19),
(30, 'MOMO', 16, '2025-02-24 02:41:39', 21),
(31, 'MOMO', 16, '2025-02-24 02:41:48', 19),
(32, 'MOMO', 16, '2025-02-24 02:41:53', 23),
(33, 'MOMO', 16, '2025-02-24 02:41:57', 24),
(34, 'MOMO', 16, '2025-02-24 02:42:02', 25),
(37, 'MOMO', 16, '2025-02-24 02:55:22', 24),
(38, 'MOMO', 16, '2025-02-24 02:55:27', 23),
(39, 'MOMO', 16, '2025-02-24 02:55:32', 21),
(40, 'MOMO', 16, '2025-02-24 02:55:36', 22),
(41, 'MOMO', 16, '2025-02-24 02:55:42', 26),
(44, 'MOMO', 16, '2025-02-24 05:18:49', 25);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tbl_giohang`
--

CREATE TABLE `tbl_giohang` (
  `id_giohang` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `id_monan` int(11) NOT NULL,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp(),
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tbl_monan`
--

CREATE TABLE `tbl_monan` (
  `id_monan` int(11) NOT NULL,
  `product_name` varchar(250) NOT NULL,
  `price` int(11) NOT NULL,
  `img_cart` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `tbl_monan`
--

INSERT INTO `tbl_monan` (`id_monan`, `product_name`, `price`, `img_cart`, `quantity`) VALUES
(19, 'GÓI SLIM* (KHÔNG TINH BỘT)', 600000, 'images\\combo\\slim.jpg', 0),
(20, 'GÓI MEAT', 950000, 'images\\combo\\goi_meat.jpg', -5),
(21, 'GÓI FULL', 825000, 'images\\combo\\goi_full.jpg', -3),
(22, 'GÓI HEAL1', 650000, 'images\\combo\\goi_heal1.jpg', -2),
(23, 'GÓI HEAL2', 650000, 'images\\combo\\goi_heal2.jpg', 0),
(24, 'GÓI HEAL3', 500000, 'images\\combo\\heal_3.jpg', 0),
(25, 'GÓI LUNCH', 349000, 'images\\combo\\goi_lunch.jpg', 0),
(26, 'GÓI CHAY	', 650000, 'images\\combo\\goi_chay.jpg', 0),
(27, 'GÓI MEAT-S', 1225000, 'images\\combo\\goi_meat_s.jpg', -1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id_user` int(11) NOT NULL,
  `email` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `tbl_user`
--

INSERT INTO `tbl_user` (`id_user`, `email`) VALUES
(1, 'manh@123');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `repass` varchar(255) NOT NULL,
  `phone` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `idgroup` int(11) NOT NULL COMMENT '0: khách 1:admin',
  `customer_name` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`user_id`, `username`, `pass`, `repass`, `phone`, `email`, `idgroup`, `customer_name`, `address`) VALUES
(16, 'test2', '$2y$10$Q9CAuYu5xwjrScLNhHEYR.ve6MswqyQXAw2WhO/d4cOAVSEDLVonm', '', 123456789, 'test2@gmail.com', 0, 'Sơn Nam', 'hồ chí minh'),
(17, 'test1', '$2y$10$mT9rH2U5fp3WseESfEpaheWs9uw35o/kRE2MiQZPj42VZhom3lRRa', '', 123456789, 'test1@gmail.com', 0, 'Quốc Huy', 'hồ chí minh');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`categorynew_id`);

--
-- Chỉ mục cho bảng `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`idTin`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`orders_id`);

--
-- Chỉ mục cho bảng `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`order_id`,`product_id`);

--
-- Chỉ mục cho bảng `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`product_id`);

--
-- Chỉ mục cho bảng `product_category`
--
ALTER TABLE `product_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Chỉ mục cho bảng `product_img`
--
ALTER TABLE `product_img`
  ADD PRIMARY KEY (`img_id`);

--
-- Chỉ mục cho bảng `tbl_cart`
--
ALTER TABLE `tbl_cart`
  ADD PRIMARY KEY (`id_cart`);

--
-- Chỉ mục cho bảng `tbl_giohang`
--
ALTER TABLE `tbl_giohang`
  ADD PRIMARY KEY (`id_giohang`);

--
-- Chỉ mục cho bảng `tbl_monan`
--
ALTER TABLE `tbl_monan`
  ADD PRIMARY KEY (`id_monan`);

--
-- Chỉ mục cho bảng `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id_user`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `category`
--
ALTER TABLE `category`
  MODIFY `categorynew_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT cho bảng `news`
--
ALTER TABLE `news`
  MODIFY `idTin` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `orders_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `product`
--
ALTER TABLE `product`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT cho bảng `product_category`
--
ALTER TABLE `product_category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `product_img`
--
ALTER TABLE `product_img`
  MODIFY `img_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT cho bảng `tbl_cart`
--
ALTER TABLE `tbl_cart`
  MODIFY `id_cart` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT cho bảng `tbl_giohang`
--
ALTER TABLE `tbl_giohang`
  MODIFY `id_giohang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT cho bảng `tbl_monan`
--
ALTER TABLE `tbl_monan`
  MODIFY `id_monan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT cho bảng `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
