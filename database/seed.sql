-- Dữ liệu mẫu cho web_ban_nuoc_hoa
-- Tài khoản mẫu:
--   admin@nh.com / 123456  (admin)
--   user@nh.com  / 123456  (user)
--
-- QUAN TRỌNG: đặt charset cho session ngay từ đầu để khi import bằng mysql client
-- trên Windows (mặc định dùng codepage CP850/CP437) tiếng Việt không bị lỗi font.
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

USE `web_ban_nuoc_hoa`;

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE `reviews`;
TRUNCATE TABLE `order_items`;
TRUNCATE TABLE `orders`;
TRUNCATE TABLE `cart_items`;
TRUNCATE TABLE `products`;
TRUNCATE TABLE `categories`;
TRUNCATE TABLE `users`;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO `users` (`name`, `email`, `password`, `phone`, `address`, `role`, `status`) VALUES
('Quản trị viên', 'admin@nh.com', '$2y$10$m53mueida75.e2hE2TNoC.oeeJzrbEJZ7mZn4BpQF9MTYOTmp3hya', '0900000001', 'Hồ Chí Minh', 'admin', 1),
('Nguyễn Văn A', 'user@nh.com', '$2y$10$m53mueida75.e2hE2TNoC.oeeJzrbEJZ7mZn4BpQF9MTYOTmp3hya', '0900000002', 'Hà Nội', 'user', 1);

INSERT INTO `categories` (`name`, `description`) VALUES
('Nước hoa nam', 'Các dòng nước hoa dành cho phái nam, phong cách mạnh mẽ và lịch lãm.'),
('Nước hoa nữ', 'Các dòng nước hoa dành cho phái nữ, quyến rũ và tinh tế.'),
('Unisex', 'Nước hoa dùng chung cho cả nam và nữ.');

INSERT INTO `products` (`category_id`, `name`, `brand`, `price`, `volume_ml`, `stock`, `image`, `description`, `status`) VALUES
(1, 'Sauvage Eau de Parfum', 'Dior', 3200000, 100, 20, NULL, 'Hương thơm tươi mát, nam tính với cam bergamot, tiêu và ambroxan. Phù hợp dùng hàng ngày.', 1),
(1, 'Bleu de Chanel', 'Chanel', 3500000, 100, 15, NULL, 'Sự pha trộn của gỗ đàn hương, bạc hà và chanh, mang phong cách lịch lãm hiện đại.', 1),
(1, 'Acqua di Gio Profumo', 'Giorgio Armani', 2900000, 75, 10, NULL, 'Hương biển sâu lắng kết hợp hương gỗ, tạo cảm giác tươi mới và sang trọng.', 1),
(2, 'Chanel No.5', 'Chanel', 4200000, 100, 12, NULL, 'Biểu tượng của nước hoa nữ với hương hoa nhài, hồng và gỗ đàn hương.', 1),
(2, 'Miss Dior Blooming Bouquet', 'Dior', 3100000, 100, 18, NULL, 'Hương hoa tươi mát từ mẫu đơn, hồng Damask và cam bergamot, nữ tính dịu dàng.', 1),
(2, 'Black Opium', 'Yves Saint Laurent', 3300000, 90, 8, NULL, 'Hương cà phê, vani và hoa nhài quyến rũ cho phong cách nổi loạn.', 1),
(3, 'CK One', 'Calvin Klein', 1500000, 200, 25, NULL, 'Dòng unisex kinh điển, tươi mát với hương cam chanh, trà xanh và xạ hương.', 1),
(3, 'Wood Sage & Sea Salt', 'Jo Malone', 3600000, 100, 6, NULL, 'Hương biển mặn, xô thơm và muối biển, tự nhiên và thư thái.', 1),
(3, 'Nautica Voyage', 'Nautica', 950000, 100, 30, NULL, 'Hương biển tươi mát, giá dễ tiếp cận, phù hợp mùa hè.', 1),
(1, 'Eros Flame', 'Versace', 2800000, 100, 14, NULL, 'Hương cay nồng từ tiêu đen, chanh và vani, dành cho người đàn ông quyến rũ.', 1),
(2, 'La Vie Est Belle', 'Lancome', 3400000, 100, 9, NULL, 'Hương ngọt ngào từ hoa diên vĩ, hoa nhài và vani, tỏa sáng mọi khoảnh khắc.', 1),
(3, 'Baccarat Rouge 540', 'Maison Francis Kurkdjian', 6500000, 70, 4, NULL, 'Hương long diên hương và mật ong hoa, đẳng cấp và sang trọng.', 1);

INSERT INTO `reviews` (`product_id`, `user_id`, `rating`, `content`, `status`) VALUES
(1, 2, 5, 'Mùi rất nam tính, lưu hương lâu, đúng hàng chính hãng.', 1),
(2, 2, 4, 'Sang trọng, phù hợp đi làm. Sẽ mua lại.', 1);

INSERT INTO `cart_items` (`user_id`, `product_id`, `quantity`) VALUES
(2, 1, 1),
(2, 5, 2);
