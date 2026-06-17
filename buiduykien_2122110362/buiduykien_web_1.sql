-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th1 29, 2026 lúc 12:36 PM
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
-- Cơ sở dữ liệu: `buiduykien_web_1`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `category_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `parent` tinyint(4) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `trash` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `category`
--

INSERT INTO `category` (`id`, `category_name`, `slug`, `parent`, `status`, `trash`, `created_at`) VALUES
(2, 'Máy tính', 'may-tinh', 0, 1, 0, '2025-12-01 16:00:24'),
(3, 'Sam Sung', 'sam-sung', 1, 1, 0, '2025-12-01 16:01:30'),
(4, 'Iphone', 'iphone', 1, 1, 0, '2025-12-01 16:01:59'),
(5, 'Asus', 'asus', 2, 1, 0, '2025-12-01 16:03:42'),
(6, 'Lenovo', 'lenovo', 0, 0, 0, '2025-12-01 16:04:14'),
(9, 'Phụ kiện', 'phu-kien', 0, 1, 0, '2025-12-01 16:14:54'),
(10, 'Tai nghe', 'tai-nghe', 9, 1, 0, '2025-12-01 16:15:30'),
(11, 'Sạc dự phòng', 'sac-du-phong', 9, 1, 0, '2025-12-01 16:15:52'),
(28, 'Yoga', 'yoga', 6, 1, 0, '2025-12-01 16:27:39'),
(29, 'ThinkPad', 'thinkpad', 6, 1, 0, '2025-12-01 16:27:57'),
(30, 'ThinkBook', 'thinkbook', 6, 1, 0, '2025-12-01 16:28:21'),
(31, 'Legion', 'legion', 6, 1, 0, '2025-12-01 16:28:42'),
(32, 'Sony', 'sony', 10, 0, 0, '2025-12-01 17:42:07'),
(33, 'Bose', 'bose', 10, 1, 0, '2025-12-01 17:42:29'),
(34, 'Sennheiser', 'sennheiser', 10, 1, 0, '2025-12-01 17:42:47'),
(35, 'Audio Technica', 'audio‑technica', 10, 1, 0, '2025-12-01 17:43:17'),
(36, 'JBL', 'jbl', 10, 1, 0, '2025-12-01 17:43:36'),
(38, 'Anker ', 'anker ', 11, 1, 0, '2025-12-01 17:46:23'),
(39, 'Xiaomi', 'xiaomi', 11, 0, 0, '2025-12-01 17:46:47'),
(40, 'RAVPower', 'ravpower', 11, 1, 0, '2025-12-01 17:47:11'),
(41, 'Baseus', 'baseus', 11, 1, 0, '2025-12-01 17:47:28'),
(42, 'Aukey', 'aukey', 11, 0, 0, '2025-12-01 17:47:44'),
(45, 'Ốp lưng điện', 'op-lung-dien', 2, 1, 0, '2026-01-08 14:09:14'),
(52, 'Ốp lưng điện thoại', 'op-lung-dien-thoai', 0, 1, 1, '2026-01-08 14:56:40'),
(67, 'Sam Sung', 'sam-sung', 1, 1, 1, '2026-01-13 00:27:54'),
(68, 'aaaaaaaaaa', 'aaaaaaaaaa', 1, 0, 0, '2026-01-28 22:38:13');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_code` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp(),
  `address` varchar(255) DEFAULT NULL,
  `total` float NOT NULL DEFAULT 0,
  `delivery` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `order_code`, `user_id`, `order_date`, `address`, `total`, `delivery`) VALUES
(1, 'ORD-176961', 69, '2026-01-28 17:04:53', 'hồ chí minh', 19000000, 0),
(2, 'ORD-176961', 69, '2026-01-28 17:05:41', 'hồ chí minh', 32077800, 0),
(3, 'ORD-176961', 69, '2026-01-28 17:06:47', 'hồ chí minh', 19000000, 0),
(4, 'ORD-176961', 69, '2026-01-28 17:07:36', 'hồ chí minh', 19000000, 0),
(5, 'ORD-E847F8', 69, '2026-01-28 17:07:59', 'hồ chí minh', 25000000, 0),
(6, 'ORD-BA6C8B', 69, '2026-01-28 17:38:46', 'hồ chí minh', 25000000, 0),
(7, 'ORD-056C52', 69, '2026-01-28 17:39:12', 'hồ chí minh', 25000000, 0),
(8, 'ORD-A55A24', 69, '2026-01-28 17:39:16', 'hồ chí minh', 25000000, 0),
(9, 'ORD-1DA915', 69, '2026-01-28 17:39:29', 'hồ chí minh', 25000000, 0),
(10, 'ORD-1FF140', 69, '2026-01-28 17:40:38', 'hồ chí minh', 19000000, 0),
(11, 'ORD-E7C630', 69, '2026-01-28 17:44:06', 'hồ chí minh', 19000000, 0),
(12, 'ORD-2DEE6A', 69, '2026-01-28 17:45:40', 'hồ chí minh', 19000000, 0),
(13, 'ORD-3E8B83', 69, '2026-01-28 17:46:16', 'hồ chí minh', 19000000, 0),
(14, 'ORD-2DC5F8', 69, '2026-01-28 17:46:32', 'hồ chí minh', 19000000, 0),
(15, 'ORD-30C4AD', 69, '2026-01-28 17:47:21', 'hồ chí minh', 19000000, 0),
(16, 'ORD-550065', 69, '2026-01-28 17:47:41', 'hồ chí minh', 19000000, 0),
(17, 'ORD-3ABCAF', 69, '2026-01-28 17:49:35', 'hồ chí minh', 19000000, 0),
(18, 'ORD-48F6B3', 69, '2026-01-28 17:52:26', 'hồ chí minh', 19000000, 0),
(19, 'ORD-5F3075', 69, '2026-01-28 17:54:25', 'hồ chí minh', 19000000, 0),
(20, 'ORD-D0006F', 69, '2026-01-28 17:54:32', 'hồ chí minh', 19000000, 0),
(21, 'ORD-0DE29D', 69, '2026-01-28 17:56:38', 'hồ chí minh', 19000000, 0),
(22, 'ORD-AE47F8', 69, '2026-01-28 17:58:29', 'hồ chí minh', 19000000, 1),
(23, 'ORD-1842EE', 69, '2026-01-28 17:59:15', 'hồ chí minh', 19000000, 0),
(24, 'ORD-C0F43E', 69, '2026-01-28 18:00:20', 'hồ chí minh', 19000000, 0),
(25, 'ORD-3DB59F', 69, '2026-01-28 18:01:46', 'hồ chí minh', 19000000, 0),
(26, 'ORD-F38E07', 69, '2026-01-28 18:16:21', 'hồ chí minh', 38000000, 0),
(27, 'ORD-74933D', 69, '2026-01-28 18:17:02', 'hồ chí minh', 38000000, 0),
(28, 'ORD-779D4F', 69, '2026-01-28 18:18:07', 'hồ chí minh', 38000000, 0),
(29, 'ORD-ABC5FF', 69, '2026-01-28 18:19:42', 'hồ chí minh', 38000000, 0),
(30, 'ORD-08252C', 69, '2026-01-28 18:21:58', 'hồ chí minh', 38000000, 1),
(31, 'ORD-F03536', 69, '2026-01-28 18:24:02', 'hồ chí minh', 62000000, 3),
(32, 'ORD-9B0D83', 69, '2026-01-29 02:43:42', 'aaaaa', 220000000, 0),
(33, 'ORD-5BEEC6', 76, '2026-01-29 03:03:28', 'hồ chí minh', 75000000, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_detail`
--

CREATE TABLE `order_detail` (
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `trash` tinyint(1) DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `order_detail`
--

INSERT INTO `order_detail` (`order_id`, `product_id`, `price`, `quantity`, `trash`, `status`) VALUES
(32, 1, 2000000, 2, 0, 1),
(30, 2, 19000000, 2, 0, 1),
(32, 2, 19000000, 3, 0, 1),
(32, 3, 18000000, 3, 0, 1),
(32, 13, 30000000, 1, 0, 1),
(32, 14, 25000000, 3, 0, 1),
(33, 14, 25000000, 2, 0, 1),
(33, 15, 25000000, 1, 0, 1),
(31, 20, 32000000, 1, 0, 1),
(31, 31, 30000000, 1, 0, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product`
--

CREATE TABLE `product` (
  `id` int(11) NOT NULL,
  `product_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cat_id` int(11) NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` float NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `metakey` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metadesc` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_on_sale` tinyint(1) DEFAULT 0,
  `sale_price` float NOT NULL DEFAULT 0,
  `create_at` date DEFAULT NULL,
  `trash` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `views` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `product`
--

INSERT INTO `product` (`id`, `product_name`, `slug`, `cat_id`, `image`, `price`, `description`, `metakey`, `metadesc`, `is_on_sale`, `sale_price`, `create_at`, `trash`, `status`, `views`) VALUES
(1, 'Điện thoại Samsung Galaxy S', 'dien-thoai-galaxy-s', 3, 'galaxy_s.jpg', 2000000, 'Điện thoại Galaxy S là dòng máy cao cấp của Samsung, kiểu như con cưng được chăm chút từ thiết kế tới cấu hình. Màn thì đẹp, cam thì mạnh, hiệu năng dư sức gánh game lẫn chụp choẹt sống ảo. Giá cũng “cao cấp” tương ứng, khỏi lo rẻ làm gì cho mệt. Hướng đến những người muốn flagship Android và thích cái cảm giác xài đồ xịn.', NULL, NULL, 0, 0, '2025-12-17', 0, 1, 32),
(2, 'Điện thoại Galaxy Z', 'dien-thoai-galaxy-z', 3, 'galaxy_z.jpg', 19000000, 'Galaxy Z là dòng điện thoại gập của Samsung, kiểu đồ chơi công nghệ cho người thích khác biệt và có ví không quá mong manh. Màn hình gập mở như sách, đóng lại thì gọn, mở ra thì to như tablet mini. Trải nghiệm xài vừa tương lai vừa hơi lo lắng vì lỡ tay là ví khóc thét. Thiết kế đẹp, mới mẻ, hiệu năng mạnh và giá thì khỏi bàn, nhìn là biết dành cho ai chịu chi.', NULL, NULL, 0, 0, '2025-12-11', 0, 1, 38),
(3, 'Điện thoại Galaxy A', 'dien-thoai-galaxy-a', 3, 'galaxy_a.jpg', 18000000, 'Galaxy A là dòng máy tầm trung của Samsung, kiểu sinh viên đi học cũng mua được mà vẫn trông có vẻ “có điều kiện”. Cấu hình vừa phải, camera ổn đủ xài mạng xã hội, pin trâu là điểm sáng, thiết kế nhìn cũng không kém ai. Không phải hàng siêu cấp nhưng dùng hàng ngày mượt, hợp người thích sự an toàn hơn là đua cấu hình như lên núi.', NULL, NULL, 0, 0, NULL, 0, 1, 7),
(4, 'Điện thoại Galaxy M', 'dien-thoai-galaxy-m', 3, 'galaxy_m.jpg', 17000000, 'Galaxy M là dòng máy thiên về pin trâu – giá mềm của Samsung. Nhìn chung không màu mè, không chạy đua hiệu năng, nhưng được cái pin to dùng cả ngày không cần mang sạc như ôm bình oxy. Màn hình ổn, cấu hình đủ xài mạng xã hội, xem phim, học online. Phù hợp cho người thích bền bỉ hơn là hào nhoáng, kiểu mua về để dùng thực tế chứ không để khoe.', NULL, NULL, 0, 0, NULL, 0, 1, 1),
(5, 'Điện thoại Galaxy F', 'dien-thoai-galaxy-f', 3, 'galaxy_f.jpg', 16000000, 'Galaxy F trẻ trung , giá mềm, pin tốt. Hợp học sinh sinh viên muốn ngon – rẻ – bền.', NULL, NULL, 0, 0, NULL, 0, 1, 1),
(6, 'Điện thoại Iphone 14', 'dien-thoai-iphone-14', 4, 'iphone_14.jpg', 22000000, 'iPhone 14 là dạng “an toàn tài chính thì chưa, an toàn trải nghiệm thì có”. Thiết kế gần như iPhone 13, chip A15 nhưng nâng camera, màn sáng hơn, pin khá ổn. Không có gì quá đột phá, nhưng mượt, ổn định, dùng lâu dài không lo lag. Người mua thường chỉ cần câu: xài yên tâm, khỏi suy nghĩ nhiều.\r\nNó sinh ra cho người thích Apple nhưng không rảnh ném thêm tiền lên đời Pro, kiểu chơi hệ vừa phải mà vẫn sang.', NULL, NULL, 0, 0, NULL, 0, 1, 1),
(7, 'Điện thoại Iphone 15', 'dien-thoai-iphone-15', 4, 'iphone_15.jpg', 26000000, 'iPhone 15 là kiểu máy mạnh mẽ, mới, đẹp nhưng không quá màu mè. Chip khỏe, camera ngon, màn đẹp, dùng mượt dài lâu. Giá thì vẫn kiểu Apple: nhìn cũng biết ví hơi thốn. Phù hợp cho người thích máy bền, ổn định, không cần lên Pro mà vẫn muốn “xịn có kiểm soát”.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(8, 'Điện thoại Iphone 16', 'dien-thoai-iphone-16', 4, 'iphone_16.jpg', 24000000, 'iPhone 16 là kiểu máy mạnh mẽ, mới, đẹp nhưng không quá màu mè. Chip khỏe, camera ngon, màn đẹp, dùng mượt dài lâu. Giá thì vẫn kiểu Apple: nhìn cũng biết ví hơi thốn. Phù hợp cho người thích máy bền, ổn định, không cần lên Pro mà vẫn muốn “xịn có kiểm soát”.', NULL, NULL, 0, 0, NULL, 0, 1, 1),
(9, 'Điện thoại Iphone 13', 'dien-thoai-iphone-13', 4, 'iphone_13.jpg', 14000000, 'iPhone 13\r\nMáy ổn định, pin nhỉnh hơn vài đời trước, màn hình và hiệu năng đủ đáp ứng hầu hết nhu cầu. Camera cải thiện rõ, chụp ảnh + video ổn hơn, dùng hàng ngày mượt. Giá “vừa đủ” nếu không cần flagship nhất — hợp cho ai muốn Apple ổn định, lâu dài mà không đòi Pro.', NULL, NULL, 0, 0, NULL, 0, 1, 8),
(10, 'Điện thoại Iphone 12', 'dien-thoai-iphone-12', 4, 'iphone_12.jpg', 10000000, 'iPhone 12\r\nDòng “cũ mà vẫn chất”: hiệu năng ổn, thiết kế đẹp, màn hình tốt, đủ để xài mạng xã hội, học tập, công việc nhẹ. Pin không quá nổi bật như 13, nhưng nếu mua cũ/giá mềm thì vẫn rất đáng. Phù hợp với người muốn iPhone rẻ hơn mà vẫn là iPhone.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(11, 'Máy tính ASUS Vivobook\r\n', 'may-tinh-asus-vivobook', 5, 'mt_vivobook.jpg', 23000000, 'ASUS Vivobook là dòng laptop mỏng nhẹ, giá vừa phải, phù hợp học tập và làm việc văn phòng hằng ngày. Hiệu năng ổn, dễ mang theo, không sinh ra để chiến game hay đồ họa nặng nhưng đủ đáp ứng đa số nhu cầu cơ bản.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(12, 'Máy tính ASUS Zenbook\r\n', 'may-tinh-asus-zenbook', 5, 'mt_zenbook.jpg', 23000000, 'ASUS ZenBook — phiên bản “xịn hơn” của Vivobook, dành cho bạn nào muốn laptop mỏng nhẹ mà vẫn mạnh, sang và ổn định hơn chút. Máy thường có thiết kế cao cấp, màn hình đẹp, hiệu năng đủ tốt để dùng cả công việc lẫn đồ họa nhẹ — hợp với người cần một chiếc laptop bền, di động và “gọn dùng lâu dài”.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(13, 'Máy tính ASUS TUF Gaming\r\n\r\n', 'may-tinh-asus-tuf-gaming', 5, 'mt_gaming.jpg', 30000000, 'ASUS gaming — là laptop dày “cơ bắp”: mạnh, chiến game nặng, render dựng phim, đồ họa đều gánh được. Màn hình, card đồ hoạ, CPU đều ngon — phù hợp ai cần hiệu năng cao. Đổi lại: máy nặng, pin mau hụt, không nhẹ nhàng như laptop văn phòng.', NULL, NULL, 0, 0, NULL, 0, 1, 5),
(14, 'Máy tính ASUS ROG\r\n', 'may-tinh-asus-rog', 5, 'mt_asus_rog.jpg', 25000000, 'ASUS ROG = thương hiệu laptop/PC gaming cao cấp của ASUS, chuyên cho game thủ, người làm đồ hoạ/3D, dựng video, hoặc ai cần máy “gánh” tác vụ nặng liên tục', NULL, NULL, 0, 0, '2025-12-13', 1, 1, 26),
(15, 'Máy tính ASUS ProArt\r\n\r\n', 'may-tinh-asus-proart', 5, 'mt_asus_proart.jpg', 25000000, 'ASUS ProArt\r\nĐây là dòng máy/laptop/thiết bị “dành cho người làm nghệ thuật & sáng tạo nội dung”, không phải máy chơi game hay laptop văn phòng bình thường.', NULL, NULL, 0, 0, '2025-12-09', 0, 1, 1),
(16, 'Máy tính Lennovo IdeaPad', 'may-tinh-lenovo-ideapad', 6, 'mt_ideapad.jpg', 24000000, 'Lenovo IdeaPad — dòng laptop tầm trung/phổ thông: ổn định, đủ dùng cho học, văn phòng, xem phim, lướt web. Máy thường vừa túi tiền, dễ mua, không “kén khách”. Đừng hi vọng nó chiến game nặng, dựng video, nhưng để học hành, làm việc, học lập trình — vừa đủ.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(17, 'Máy tính Lennovo Yoga\r\n', 'may-tinh-lenovo-yoga', 6, 'mt_yoga.jpg', 16500000, 'Lenovo Yoga — dòng laptop “đa năng & linh hoạt”: xoay lật, gập 360°, dùng như laptop hoặc tablet. Gọn, nhẹ, pin ổn — hợp người cần máy tiện lợi cho học, làm việc, lướt web, xem phim, muốn “1 máy nhiều vai”.', NULL, NULL, 0, 0, NULL, 0, 1, 3),
(18, 'Máy tính Lennovo ThinkPad', 'may-tinh-lenovo-thinkpad', 6, 'mt_thinkpad.jpg\r\n', 45000000, 'Lenovo ThinkPad — dòng laptop cực “lão làng” dành cho dân văn phòng, lập trình, công việc nghiêm túc.\r\n\r\nBền bỉ, chắc chắn, build tốt — làm việc mấy tiếng liền không sợ máy “xuống tinh thần”.\r\n\r\nBàn phím gõ đã tay, ổn định cao — hợp ghi chú, lập trình, làm việc văn phòng, viết code, văn bản…\r\n\r\nTập trung vào hiệu năng + độ ổn định → không màu mè như gaming, không “mỏng nhẹ nhàng” như ultrabook, mà mang chất chuyên nghiệp, thực dụng.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(19, 'Máy tính Lennovo Legion\r\n\r\n', 'may-tinh-lenovo-legion', 6, 'mt_legio.jpg', 21000000, 'Lenovo Legion” — thì đây là dòng laptop gaming/hiệu năng cao của Lenovo. Ngắn gọn thì như sau 👇\r\nLegion là laptop “cơ bắp”: mạnh để chơi game nặng, render, đồ họa, lập trình… ổn định với CPU + card đồ họa rời, chưa cần desktop vẫn đủ gánh. \r\nMàn hình thường tần số cao, hiển thị mượt — hợp game FPS, đồ họa, video.\r\nThiết kế: vẫn có thể “gọn hơn máy desktop”, nhưng bù lại máy hơi dày, nặng, pin không trâu như ultrabook — đúng kiểu “máy chiến”, không phải “máy đi học nhẹ nhàng”.', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(20, 'Máy tính Lennovo ThinkBook', 'may-tinh-lenovo-thinkbook', 6, 'mt_thinkbook.jpg', 32000000, 'Lenovo ThinkBook — laptop mỏng nhẹ, phù hợp văn phòng và học tập, thiết kế hiện đại, hiệu năng ổn định. Tập trung vào công việc & di động — đủ mạnh để làm code, office, học online mà không cồng kềnh.', NULL, NULL, 0, 31000000, NULL, 0, 1, 0),
(21, 'Tai nghe Sony', 'tai-nghe-sony', 10, 'tn_sony.jpg', 1000000, 'Tai nghe Sony nổi tiếng vì âm thanh sống động và thiết kế bền bỉ — rất hợp cho nghe nhạc, xem video hay đeo lâu. Hầu hết mẫu của nó cân được từ nhu cầu cơ bản đến cao cấp: từ tai nghe giá mềm đến cao cấp đều khá ổn.', NULL, NULL, 0, 900000, NULL, 0, 1, 2),
(22, 'Tai nghe Bose', 'tai-nghe-bose', 10, 'tn_bose.jpg\r\n', 1500000, 'Tai nghe Bose nổi bật với âm thanh trầm ấm, chi tiết và khả năng chống ồn rất tốt — cho trải nghiệm nghe nhạc, xem phim cực “deep”. Thiết kế thoải mái và bền — phù hợp dùng lâu dài mà không đau tai.', NULL, NULL, 0, 0, NULL, 0, 1, 1),
(23, 'Tai nghe Sennheiser\r\n\r\n', 'tai-nghe-sennheiser', 10, 'tn_sennheiser.jpg', 500000, 'Âm thanh rất “sạch” và chính xác, chi tiết + cân bằng — nghe nhạc, xem phim hay làm việc âm thanh đều ổn. Dòng tai nghe Sennheiser thường bền, đeo thoải mái lâu dài và đáng tin cậy hơn mấy cái tai nghe', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(24, 'Tai nghe Audio Technica\r\n', 'tai-nghe-audio‑technica', 10, 'tn_audiotechnica.jpg', 700000, 'Tai nghe Audio‑Technica nổi tiếng với âm thanh rõ, chi tiết và trung thực — hợp cho người nghe muốn nghe nhạc “gần bản gốc” hơn. Build khá chắc, đeo thoải mái, và thường có giá hợp lý so với chất lượng.', NULL, NULL, 0, 0, NULL, 0, 1, 2),
(25, 'Tai nghe JBL', 'tai-nghe-jbl', 10, 'tn_jbl.jpg', 600000, 'Tai nghe JBL — ngắn gọn: âm bass dày, trầm ấm, nghe nhạc sướng tai; dễ đeo, đa dạng mẫu, hợp từ coi phim tới nghe nhạc chill.', NULL, NULL, 0, 500000, NULL, 0, 1, 0),
(26, 'Sạc dự phòng Anker ', 'sac-du-phong-anker', 11, 'sdp_anker.jpg', 1500000, 'Sạc dự phòng Anker — gọn, bền và sạc nhanh, hợp để cắm sạc điện thoại hay tablet khi di chuyển. Đủ mạnh để cứu chiếc máy đang \"hụt pin\", mà không làm bạn mang theo cục sạc to như ổ tích điện.', NULL, NULL, 0, 0, NULL, 0, 1, 1),
(27, 'Sạc dự phòng Xiaomi\r\n', 'sac-du-phong-xiaomi', 11, 'sdp_xiaomi.jpg', 1450000, 'Xiaomi nổi bật vì giá mềm + tính năng tốt: smartphone, phụ kiện, thiết bị thông minh... đều được trang bị cấu hình cao, pin ổn, sạc nhanh và thiết kế tốt với giá không quá chát', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(28, 'Sạc dự phòng RAVPower\r\n', 'sac-du-phong-ravpower', 11, 'sdp_ravpower.jpg', 450000, 'RAVPower nổi bật nhờ pin dự phòng dung lượng cao, sạc nhanh và đa cổng — phù hợp khi bạn cần sạc smartphone, tablet, hoặc nhiều thiết bị cùng lúc, kể cả khi đi chơi, đi học hay du lịch. \r\nBuild ổn, nhiều model có công nghệ bảo vệ (chống quá nhiệt, quá dòng, ngắn mạch…) → khá phù hợp cho người muốn “tiện nghi + an tâm chút xíu”', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(29, 'Sạc dự phòng Baseus\r\n', 'sac-du-phong-baseus', 11, 'sdp_baseus.jpg', 850000, 'Baseus là thương hiệu phụ kiện phổ biến từ Trung Quốc — nổi tiếng mảng sạc, cáp, pin dự phòng, hợp nhiều thiết bị', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(30, 'Sạc dự phòng Aukey', 'sac-du-phong-aukey', 11, 'sdp_aukey.jpg', 950000, 'Aukey làm phụ kiện: pin dự phòng, củ sạc, cáp, v.v. Hãng thiên về giá rẻ → hợp túi tiền và đa dạng lựa chọn cho người cần “đủ dùng”. Nhiều người dùng cho rằng sạc Aukey có thể đáp ứng nhu cầu cơ bản: sạc điện thoại, tablet — đủ nhanh, đủ ổn định (với điều kiện sạc đúng cách).', NULL, NULL, 0, 0, NULL, 0, 1, 1),
(31, 'Máy tính ASUS TUF Gaming\r\n\r\n', 'may-tinh-asus-tuf-gaming', 5, 'mt_gaming.jpg', 30000000, 'ASUS gaming — là laptop dày “cơ bắp”: mạnh, chiến game nặng, render dựng phim, đồ họa đều gánh được. Màn hình, card đồ hoạ, CPU đều ngon — phù hợp ai cần hiệu năng cao. Đổi lại: máy nặng, pin mau hụt, không nhẹ nhàng như laptop văn phòng.', NULL, NULL, 0, 25600000, NULL, 0, 1, 0),
(32, 'màn hình led', 'man-hinh-led', 1, '', 12000, 'jhvjs xhasbcjads', NULL, NULL, 0, 0, NULL, 1, 1, 0),
(33, 'màn hình đen', 'man-hinh-den', 35, '1768462891_69689a2b8d5a7.jpg', 17999, 'sdvsdv', NULL, NULL, 0, 0, NULL, 1, 1, 0),
(34, 'màn hình đỏ', 'man-hinh-do', 34, '1768463899_69689e1babe1a.jpg', 17999, 'sđvsd vsz v', NULL, NULL, 0, 0, NULL, 1, 1, 0),
(35, 'màn hình xanh lè lét', 'man-hinh-xanh-le-let', 35, '1768468709_6968b0e5d0c5a.jpg', 77777, 'sc sadvcasvdc', NULL, NULL, 0, 914444, NULL, 0, 1, 1),
(36, 'màn hình vàng', 'man-hinh-xanh', 36, '1768465530_6968a47a12629.jpg', 17999, 'cacfasec', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(37, 'may tinh gaming', 'may-tinh-gaming', 3, '1768804232_696dcf8883bee.jpg', 77777800, 'xiuacxiadbuscaq', NULL, NULL, 0, 0, NULL, 0, 1, 0),
(38, 'màn hình xanh lá xanh', 'man-hinh-xanh-la-xanh', 33, '1768468191_6968aedf2c8e1.jpg', 777, 'svsvsdv', NULL, NULL, 0, 77, NULL, 1, 1, 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `user_name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `birthday` date NOT NULL DEFAULT current_timestamp(),
  `created_at` bigint(20) DEFAULT current_timestamp(),
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `trash` tinyint(1) DEFAULT 0,
  `role` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `user`
--

INSERT INTO `user` (`id`, `user_name`, `password`, `name`, `gender`, `avatar`, `email`, `phone`, `address`, `birthday`, `created_at`, `status`, `trash`, `role`) VALUES
(69, 'kien2', 'ace0c6081109ff84590837eaf9cf52a1b660c7a3', 'kien2', 'Nam', '1767537562_z7396590256123_1e7263d56fa96ba90f4ffb8f2c311ed8.jpg', 'kien2@gmail.com', '1234567892', 'hồ chí minh', '2025-12-09', 20251229134419, 1, 0, 'user'),
(70, 'kien3', 'ace0c6081109ff84590837eaf9cf52a1b660c7a3', 'kien3', 'Nữ', '1769191407_Screenshot 2025-12-14 233230.png', 'kien3@gmail.com', '1234567893', 'hồ chí minh', '2025-12-09', 20251229143316, 1, 0, 'admin'),
(71, 'kien4', 'ace0c6081109ff84590837eaf9cf52a1b660c7a3', 'kiên 4', 'Nam', '1769192897_Screenshot 2025-12-14 233230.png', 'kien4@gmail.com', '1234567897', 'hồ chí minh', '2026-01-16', 20260124012635, 1, 0, 'user'),
(72, 'kien5', 'ace0c6081109ff84590837eaf9cf52a1b660c7a3', 'kiên 5', 'Nam', 'Screenshot 2025-12-14 233230.png', 'kien5@gmail.com', '1234567898', 'hồ chí minh', '2026-01-16', 20260124013556, 1, 0, 'user'),
(73, 'kien6', 'ace0c6081109ff84590837eaf9cf52a1b660c7a3', 'kiên ', 'Nam', 'temp.png', 'kien@gmail.com', '1234567866', 'hồ chí minh', '2026-01-16', 20260128214421, 1, 0, 'user'),
(74, 'kien7', 'ace0c6081109ff84590837eaf9cf52a1b660c7a3', 'kiên 7', 'Nam', 'Screenshot 2025-12-14 233230.png', 'kien7@gmail.com', '1234567877', 'hồ chí minh', '2026-01-16', 20260128214546, 1, 0, 'user'),
(76, 'kien8', 'ace0c6081109ff84590837eaf9cf52a1b660c7a3', 'kiên 8', 'Nam', 'Screenshot 2025-12-14 233230.png', 'kien8@gmail.com', '1234567123', 'hồ chí minh', '2026-01-16', 20260129090221, 1, 0, 'user');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `order_detail`
--
ALTER TABLE `order_detail`
  ADD PRIMARY KEY (`product_id`,`order_id`);

--
-- Chỉ mục cho bảng `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email_2` (`email`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD KEY `email` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT cho bảng `product`
--
ALTER TABLE `product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT cho bảng `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
