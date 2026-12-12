-- =============================================================
-- FILE CÀI ĐẶT TỔNG HỢP - CHỈ CẦN CHẠY 1 LẦN
--
-- Nội dung = schema.sql (tạo bảng) + seed.sql (dữ liệu mẫu)
--            + upgrade_articles_coupons.sql (bài viết + mã giảm giá)
--
-- Cách dùng (chạy tại thư mục gốc project):
--   mysql -u root --default-character-set=utf8mb4 -e "source database/install.sql"
--
-- Hoặc mở trang import (phpMyAdmin / HeidiSQL) và chọn đúng file này.
--
-- LƯU Ý:
--   - File này DROP và tạo lại toàn bộ bảng => mất dữ liệu cũ.
--   - Chỉ muốn nâng cấp database cũ (giữ dữ liệu) thì chạy
--     database/upgrade_articles_coupons.sql thay vì file này.
-- =============================================================

SET NAMES utf8mb4;

-- Schema database: web_ban_nuoc_hoa
-- Charset utf8mb4 để lưu tiếng Việt
--
-- QUAN TRỌNG: đặt charset cho session ngay từ đầu để khi import bằng mysql client
-- trên Windows (mặc định dùng codepage CP850/CP437) tiếng Việt không bị lỗi font.
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

CREATE DATABASE IF NOT EXISTS `web_ban_nuoc_hoa`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `web_ban_nuoc_hoa`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `articles`;
DROP TABLE IF EXISTS `coupons`;
DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `cart_items`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `users` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(100) NOT NULL,
    `email`      VARCHAR(150) NOT NULL,
    `password`   VARCHAR(255) NOT NULL,
    `phone`      VARCHAR(20)  DEFAULT NULL,
    `address`    VARCHAR(255) DEFAULT NULL,
    `role`       ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    `status`     TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1: hoạt động, 0: khóa',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `categories` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`        VARCHAR(100) NOT NULL,
    `description` TEXT DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `products` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `category_id` INT UNSIGNED NOT NULL,
    `name`        VARCHAR(150) NOT NULL,
    `brand`       VARCHAR(100) NOT NULL,
    `price`       DECIMAL(12, 0) NOT NULL DEFAULT 0,
    `volume_ml`   INT UNSIGNED NOT NULL DEFAULT 50,
    `stock`       INT NOT NULL DEFAULT 0,
    `image`       VARCHAR(255) DEFAULT NULL,
    `description` TEXT DEFAULT NULL,
    `status`      TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1: đang bán, 0: ẩn',
    `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_products_category` (`category_id`),
    CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`)
        REFERENCES `categories` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cart_items` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`    INT UNSIGNED NOT NULL,
    `product_id` INT UNSIGNED NOT NULL,
    `quantity`   INT UNSIGNED NOT NULL DEFAULT 1,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_cart_user_product` (`user_id`, `product_id`),
    KEY `idx_cart_product` (`product_id`),
    CONSTRAINT `fk_cart_user` FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_cart_product` FOREIGN KEY (`product_id`)
        REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `orders` (
    `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`        INT UNSIGNED NOT NULL,
    `receiver_name`  VARCHAR(100) NOT NULL,
    `phone`          VARCHAR(20)  NOT NULL,
    `address`        VARCHAR(255) NOT NULL,
    `note`           VARCHAR(255) DEFAULT NULL,
    `payment_method` VARCHAR(20)  NOT NULL DEFAULT 'COD',
    `total`          DECIMAL(12, 0) NOT NULL DEFAULT 0,
    `coupon_code`    VARCHAR(50)  DEFAULT NULL COMMENT 'Mã giảm giá đã áp dụng',
    `discount`       DECIMAL(12, 0) NOT NULL DEFAULT 0 COMMENT 'Số tiền được giảm',
    `status`         ENUM('pending', 'confirmed', 'shipping', 'completed', 'cancelled')
                     NOT NULL DEFAULT 'pending',
    `created_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_orders_user` (`user_id`),
    KEY `idx_orders_status` (`status`),
    CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `order_items` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `order_id`   INT UNSIGNED NOT NULL,
    `product_id` INT UNSIGNED NOT NULL,
    `name`       VARCHAR(150) NOT NULL,
    `price`      DECIMAL(12, 0) NOT NULL DEFAULT 0,
    `quantity`   INT UNSIGNED NOT NULL DEFAULT 1,
    PRIMARY KEY (`id`),
    KEY `idx_order_items_order` (`order_id`),
    KEY `idx_order_items_product` (`product_id`),
    CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`)
        REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`)
        REFERENCES `products` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `reviews` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `product_id` INT UNSIGNED NOT NULL,
    `user_id`    INT UNSIGNED NOT NULL,
    `rating`     TINYINT UNSIGNED NOT NULL DEFAULT 5,
    `content`    TEXT DEFAULT NULL,
    `status`     TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1: hiển thị, 0: ẩn',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_reviews_product` (`product_id`),
    KEY `idx_reviews_user` (`user_id`),
    CONSTRAINT `fk_reviews_product` FOREIGN KEY (`product_id`)
        REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `articles` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title`      VARCHAR(200) NOT NULL,
    `slug`       VARCHAR(220) NOT NULL,
    `excerpt`    VARCHAR(300) DEFAULT NULL,
    `content`    MEDIUMTEXT NOT NULL,
    `image`      VARCHAR(255) DEFAULT NULL,
    `status`     TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1: xuất bản, 0: ẩn',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_articles_slug` (`slug`),
    KEY `idx_articles_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `coupons` (
    `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code`         VARCHAR(50) NOT NULL,
    `type`         ENUM('percent', 'fixed') NOT NULL DEFAULT 'percent'
                   COMMENT 'percent: giảm theo %, fixed: giảm số tiền',
    `value`        DECIMAL(12, 0) NOT NULL,
    `min_order`    DECIMAL(12, 0) NOT NULL DEFAULT 0,
    `max_discount` DECIMAL(12, 0) DEFAULT NULL COMMENT 'Mức giảm tối đa cho loại percent',
    `usage_limit`  INT UNSIGNED DEFAULT NULL COMMENT 'NULL = không giới hạn',
    `used_count`   INT UNSIGNED NOT NULL DEFAULT 0,
    `starts_at`    DATETIME DEFAULT NULL,
    `ends_at`      DATETIME DEFAULT NULL,
    `status`       TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1: đang bật, 0: tắt',
    `created_at`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_coupons_code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- Dữ liệu mẫu chuẩn thực tế cho web_ban_nuoc_hoa
-- Tài khoản mẫu (tất cả dùng mật khẩu: 123456):
--   admin@nh.com            / 123456  (admin)
--   user@nh.com             / 123456  (khách hàng)
--   minhthu.tran@gmail.com  / 123456  (khách hàng)
--   hoangnam.le@gmail.com   / 123456  (khách hàng)
--   ngoclinh.pham@gmail.com / 123456  (khách hàng)
--   quocbao.vo@gmail.com    / 123456  (khách hàng)
--   khanhvy.dang@gmail.com  / 123456  (khách hàng)
--   ducthinh.bui@gmail.com  / 123456  (khách hàng - bị khóa)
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

-- =====================================================================
-- 1. NGƯỜI DÙNG (1 admin, 6 khách hàng hoạt động, 1 tài khoản khóa)
-- =====================================================================
INSERT INTO `users` (`name`, `email`, `password`, `phone`, `address`, `role`, `status`, `created_at`) VALUES
('Quản trị viên', 'admin@nh.com', '$2y$10$m53mueida75.e2hE2TNoC.oeeJzrbEJZ7mZn4BpQF9MTYOTmp3hya', '0901000001', '72 Hàng Bài, Quận Hoàn Kiếm, TP. Hà Nội', 'admin', 1, DATE_SUB(NOW(), INTERVAL 180 DAY)),
('Nguyễn Văn An', 'user@nh.com', '$2y$10$m53mueida75.e2hE2TNoC.oeeJzrbEJZ7mZn4BpQF9MTYOTmp3hya', '0912345678', '145 Phố Huế, Quận Hai Bà Trưng, TP. Hà Nội', 'user', 1, DATE_SUB(NOW(), INTERVAL 120 DAY)),
('Trần Thị Minh Thư', 'minhthu.tran@gmail.com', '$2y$10$m53mueida75.e2hE2TNoC.oeeJzrbEJZ7mZn4BpQF9MTYOTmp3hya', '0938456123', '28 Lò Đúc, Quận Hai Bà Trưng, TP. Hà Nội', 'user', 1, DATE_SUB(NOW(), INTERVAL 95 DAY)),
('Lê Hoàng Nam', 'hoangnam.le@gmail.com', '$2y$10$m53mueida75.e2hE2TNoC.oeeJzrbEJZ7mZn4BpQF9MTYOTmp3hya', '0905678234', '88 Bạch Đằng, Quận Hải Châu, Đà Nẵng', 'user', 1, DATE_SUB(NOW(), INTERVAL 75 DAY)),
('Phạm Ngọc Linh', 'ngoclinh.pham@gmail.com', '$2y$10$m53mueida75.e2hE2TNoC.oeeJzrbEJZ7mZn4BpQF9MTYOTmp3hya', '0987234561', '52 Kim Mã, Quận Ba Đình, TP. Hà Nội', 'user', 1, DATE_SUB(NOW(), INTERVAL 50 DAY)),
('Võ Quốc Bảo', 'quocbao.vo@gmail.com', '$2y$10$m53mueida75.e2hE2TNoC.oeeJzrbEJZ7mZn4BpQF9MTYOTmp3hya', '0918765432', '19 Hòa Bình, Quận Ninh Kiều, Cần Thơ', 'user', 1, DATE_SUB(NOW(), INTERVAL 35 DAY)),
('Đặng Khánh Vy', 'khanhvy.dang@gmail.com', '$2y$10$m53mueida75.e2hE2TNoC.oeeJzrbEJZ7mZn4BpQF9MTYOTmp3hya', '0976543219', '104 Lạch Tray, Quận Ngô Quyền, Hải Phòng', 'user', 1, DATE_SUB(NOW(), INTERVAL 18 DAY)),
('Bùi Đức Thịnh', 'ducthinh.bui@gmail.com', '$2y$10$m53mueida75.e2hE2TNoC.oeeJzrbEJZ7mZn4BpQF9MTYOTmp3hya', '0944112233', '210 Đại lộ Bình Dương, TP. Thủ Dầu Một, Bình Dương', 'user', 0, DATE_SUB(NOW(), INTERVAL 60 DAY));

-- =====================================================================
-- 2. DANH MỤC SẢN PHẨM (4 nhóm hương chính)
-- =====================================================================
INSERT INTO `categories` (`name`, `description`) VALUES
('Nước hoa nam', 'Các dòng nước hoa dành cho phái nam với phong cách mạnh mẽ, nam tính và lịch lãm.'),
('Nước hoa nữ', 'Các dòng nước hoa dành cho phái nữ, tôn lên nét quyến rũ, dịu dàng và tinh tế.'),
('Unisex', 'Nước hoa phi giới tính dùng chung cho cả nam và nữ, hiện đại và phóng khoáng.'),
('Nước hoa Niche', 'Các tuyệt tác nước hoa thủ công cao cấp với nguyên liệu quý hiếm và dấu ấn mùi hương độc bản.');

-- =====================================================================
-- 3. SẢN PHẨM (16 chai nước hoa thật kèm ảnh local trong uploads/products/)
--    - Sản phẩm 15: tồn kho = 0 (tạm hết hàng)
--    - Sản phẩm 16: status = 0 (ẩn trên gian hàng, hiển thị trong Admin)
-- =====================================================================
INSERT INTO `products` (`category_id`, `name`, `brand`, `price`, `volume_ml`, `stock`, `image`, `description`, `status`, `created_at`) VALUES
(1, 'Sauvage Eau de Parfum', 'Dior', 3200000, 100, 20, 'uploads/products/dior-sauvage-edp.webp',
 'Hương thơm phương Đông tươi mát, mạnh mẽ và cuốn hút. Hương đầu mở ra với cam Bergamot Calabria bùng nổ; hương giữa cay nồng từ tiêu Tứ Xuyên, hoa oải hương, đại hồi và nhục đậu khấu; khép lại đầy ấm áp bằng Ambroxan và vani Papua New Guinea. Lưu hương 8-12 giờ, phù hợp đi làm và tiệc tối.',
 1, DATE_SUB(NOW(), INTERVAL 120 DAY)),

(1, 'Bleu de Chanel Eau de Parfum', 'Chanel', 3500000, 100, 15, 'uploads/products/bleu-de-chanel-edp.webp',
 'Biểu tượng của sự lịch lãm hiện đại thuộc nhóm hương gỗ thơm. Tầng hương đầu sảng khoái từ bưởi, chanh vàng và bạc hà; hương giữa tinh tế với gừng, nhục đậu khấu và hoa nhài; tầng hương cuối sâu lắng cùng gỗ đàn hương, tuyết tùng, trầm hương và hổ phách. Đa dụng quanh năm.',
 1, DATE_SUB(NOW(), INTERVAL 115 DAY)),

(1, 'Acqua di Gio Profumo', 'Giorgio Armani', 2900000, 75, 10, 'uploads/products/acqua-di-gio-profumo.jpg',
 'Phiên bản sâu lắng và trưởng thành của dòng Acqua di Gio kinh điển. Kết hợp hương biển mặn mà và cam Bergamot tươi mát với hương thảo, cây xô thơm ở tầng giữa, hòa quyện cùng trầm hương khói nhẹ và hoắc hương đầy nam tính. Lý tưởng cho mùa xuân hè và môi trường công sở.',
 1, DATE_SUB(NOW(), INTERVAL 110 DAY)),

(2, 'Chanel No.5 Eau de Parfum', 'Chanel', 4200000, 100, 12, 'uploads/products/chanel-no5-edp.jpg',
 'Huyền thoại nước hoa nữ từ năm 1921 thuộc nhóm hoa cỏ Aldehyde. Hương đầu lấp lánh từ Aldehyde, hoa ngọc lan tây và cam Bergamot; hương giữa sang trọng với hoa nhài Grasse, hoa hồng tháng Năm và diên vĩ; hương cuối quyến rũ cùng gỗ đàn hương, vani và cỏ hương bài.',
 1, DATE_SUB(NOW(), INTERVAL 105 DAY)),

(2, 'Miss Dior Blooming Bouquet', 'Dior', 3100000, 100, 18, 'uploads/products/miss-dior-blooming-bouquet.webp',
 'Bó hoa tươi rực rỡ, ngọt ngào và nữ tính dịu dàng. Mở đầu thanh mát với cam Bergamot Calabria và đậu ngọt; trái tim hương nở rộ hoa mẫu đơn và hoa hồng Damask mềm mại; lắng đọng êm ái trong xạ hương trắng tinh khôi. Hoàn hảo cho những ngày nắng nhẹ và hẹn hò ban ngày.',
 1, DATE_SUB(NOW(), INTERVAL 100 DAY)),

(2, 'Black Opium Eau de Parfum', 'Yves Saint Laurent', 3300000, 90, 8, 'uploads/products/ysl-black-opium.webp',
 'Mùi hương phương Đông ngọt ngào, táo bạo và đầy mê hoặc cho quý cô cá tính. Khởi đầu với quả lê, tiêu hồng và hoa cam; tầng giữa bùng nổ nốt cà phê đen đậm đà kết hợp hoa nhài và hạnh nhân đắng; kết thúc ngọt ấm với vani, hoắc hương và gỗ cashmere. Cực kỳ nổi bật vào buổi tối.',
 1, DATE_SUB(NOW(), INTERVAL 95 DAY)),

(3, 'CK One Eau de Toilette', 'Calvin Klein', 1500000, 200, 25, 'uploads/products/ck-one.jpg',
 'Dòng nước hoa unisex kinh điển mang tinh thần trẻ trung, tự do và tối giản. Hương đầu tươi mới từ chanh vàng, cam Bergamot, dứa và trà xanh; hương giữa nhẹ nhàng với hoa nhài, linh lan và violet; tầng cuối sạch sẽ cùng xạ hương trắng và gỗ tuyết tùng. Dễ dùng mỗi ngày.',
 1, DATE_SUB(NOW(), INTERVAL 90 DAY)),

(3, 'Wood Sage & Sea Salt Cologne', 'Jo Malone', 3600000, 100, 6, 'uploads/products/jo-malone-wood-sage-sea-salt.jpg',
 'Tái hiện làn gió biển phóng khoáng vùng duyên hải Anh Quốc. Sự hòa quyện tự nhiên giữa hạt vông vang, muối biển khoáng đạt, cây xô thơm mộc mạc cùng chút bưởi thanh nhẹ và tảo biển. Mang lại cảm giác thư thái, trong trẻo và cực kỳ dễ chịu khi dùng đơn lẻ hoặc layer mùi.',
 1, DATE_SUB(NOW(), INTERVAL 85 DAY)),

(3, 'Nautica Voyage Eau de Toilette', 'Nautica', 950000, 100, 30, 'uploads/products/nautica-voyage.webp',
 'Hương biển tươi mát, năng động với mức giá dễ tiếp cận hàng đầu phân khúc. Mở đầu giòn tan bằng táo xanh và lá cây mát lạnh; hương giữa thanh tao từ hoa sen và hoa trinh nữ; khép lại sạch sẽ với xạ hương, tuyết tùng và rêu sồi. Lựa chọn hoàn hảo cho mùa hè nóng bức.',
 1, DATE_SUB(NOW(), INTERVAL 80 DAY)),

(1, 'Eros Flame Eau de Parfum', 'Versace', 2800000, 100, 14, 'uploads/products/versace-eros-flame.webp',
 'Sắc đỏ rực lửa đại diện cho đam mê mãnh liệt và bản lĩnh đàn ông. Hương đầu tương phản độc đáo giữa quýt Ý, cam Chinotto và tiêu đen cay nồng; hương giữa nồng nàn hương thảo, phong lữ và gỗ tiêu; tầng cuối ngọt ngào quyến rũ từ đậu Tonka, vani và gỗ đàn hương.',
 1, DATE_SUB(NOW(), INTERVAL 70 DAY)),

(2, 'La Vie Est Belle Eau de Parfum', 'Lancôme', 3400000, 100, 9, 'uploads/products/lancome-la-vie-est-belle.webp',
 'Thông điệp "Cuộc sống tươi đẹp" gửi gắm trong hương hoa cỏ trái cây ngọt ngào. Hương đầu mọng nước từ lý chua đen và quả lê; tầng giữa kiêu sa với hoa diên vĩ Pallida, hoa nhài Sambac và hoa cam; lớp nền ấm áp của kẹo Praline, vani, hoắc hương và đậu Tonka. Lưu hương ấn tượng.',
 1, DATE_SUB(NOW(), INTERVAL 65 DAY)),

(4, 'Baccarat Rouge 540 Eau de Parfum', 'Maison Francis Kurkdjian', 6500000, 70, 4, 'uploads/products/mfk-baccarat-rouge-540.webp',
 'Tuyệt tác nước hoa Niche được săn đón bậc nhất thế giới. Hương đầu lấp lánh nghệ tây và hoa nhài Ai Cập; hương giữa sang trọng từ gỗ hổ phách và long diên hương; tầng cuối vương vấn nhựa linh sam và gỗ tuyết tùng tạo hiệu ứng ngọt trong suốt như pha lê, bám tỏa cực lâu.',
 1, DATE_SUB(NOW(), INTERVAL 60 DAY)),

(4, 'Creed Aventus Eau de Parfum', 'Creed', 7800000, 100, 5, 'uploads/products/creed-aventus.webp',
 'Vị vua của dòng nước hoa nam cao cấp, lấy cảm hứng từ sức mạnh và thành công. Mở đầu rạng rỡ với dứa nướng, cam Bergamot, táo xanh và lý chua đen; hương giữa nam tính từ gỗ bạch dương khói, hoắc hương và hoa nhài; kết thúc bền bỉ với xạ hương, rêu sồi và long diên hương.',
 1, DATE_SUB(NOW(), INTERVAL 50 DAY)),

(2, 'Good Girl Eau de Parfum', 'Carolina Herrera', 3150000, 80, 11, 'uploads/products/carolina-herrera-good-girl.webp',
 'Thiết kế chiếc giày cao gót biểu tượng cùng hương thơm gợi cảm đầy tương phản. Hương đầu từ hạnh nhân, cà phê và cam Bergamot; tầng giữa rực rỡ hoa huệ trắng và hoa nhài Sambac; tầng cuối ngọt sâu của đậu Tonka, cacao, vani và gỗ đàn hương. Dành cho quý cô tự tin, nổi bật.',
 1, DATE_SUB(NOW(), INTERVAL 40 DAY)),

(4, 'Le Labo Santal 33', 'Le Labo', 6900000, 100, 0, 'uploads/products/le-labo-santal-33.webp',
 'Biểu tượng nước hoa Niche đến từ New York với dấu ấn gỗ đàn hương Úc không thể nhầm lẫn. Hòa quyện giữa gỗ đàn hương, gỗ tuyết tùng Virginia, bạch đậu khấu, hoa diên vĩ, violet và da thuộc khói nhẹ. Hiện đang tạm hết hàng, dự kiến về thêm đợt mới.',
 1, DATE_SUB(NOW(), INTERVAL 30 DAY)),

(4, 'Tom Ford Oud Wood', 'Tom Ford', 5800000, 50, 7, 'uploads/products/tom-ford-oud-wood.webp',
 'Dòng Private Blend danh tiếng tôn vinh gỗ trầm hương quý hiếm theo phong cách hiện đại, mượt mà. Kết hợp trầm hương, gỗ cẩm lai Brazil, bạch đậu khấu, tiêu Tứ Xuyên, gỗ đàn hương, cỏ hương bài và đậu Tonka. Sản phẩm đang tạm ẩn để cập nhật bao bì phiên bản mới.',
 0, DATE_SUB(NOW(), INTERVAL 20 DAY));

-- =====================================================================
-- 4. ĐƠN HÀNG (12 đơn đủ 5 trạng thái, trải từ 3 tháng trước tới hôm nay)
-- =====================================================================
INSERT INTO `orders` (`user_id`, `receiver_name`, `phone`, `address`, `note`, `payment_method`, `total`, `status`, `created_at`) VALUES
-- Đơn 1: 85 ngày trước - hoàn tất (user 2)
(2, 'Nguyễn Văn An', '0912345678', '145 Phố Huế, Quận Hai Bà Trưng, TP. Hà Nội', 'Giao giờ hành chính giúp mình.', 'COD', 6700000, 'completed', DATE_SUB(NOW(), INTERVAL 85 DAY)),
-- Đơn 2: 62 ngày trước - hoàn tất (user 3)
(3, 'Trần Thị Minh Thư', '0938456123', '28 Lò Đúc, Quận Hai Bà Trưng, TP. Hà Nội', 'Gói quà kèm thiệp chúc mừng.', 'COD', 7300000, 'completed', DATE_SUB(NOW(), INTERVAL 62 DAY)),
-- Đơn 3: 45 ngày trước - hoàn tất (user 4)
(4, 'Lê Hoàng Nam', '0905678234', '88 Bạch Đằng, Quận Hải Châu, Đà Nẵng', NULL, 'COD', 7800000, 'completed', DATE_SUB(NOW(), INTERVAL 45 DAY)),
-- Đơn 4: 28 ngày trước - hoàn tất (user 5)
(5, 'Phạm Ngọc Linh', '0987234561', '52 Kim Mã, Quận Ba Đình, TP. Hà Nội', 'Gọi trước khi giao 15 phút.', 'COD', 6450000, 'completed', DATE_SUB(NOW(), INTERVAL 28 DAY)),
-- Đơn 5: 18 ngày trước - hoàn tất (user 6)
(6, 'Võ Quốc Bảo', '0918765432', '19 Hòa Bình, Quận Ninh Kiều, Cần Thơ', NULL, 'COD', 4400000, 'completed', DATE_SUB(NOW(), INTERVAL 18 DAY)),
-- Đơn 6: 11 ngày trước - hoàn tất (user 3)
(3, 'Trần Thị Minh Thư', '0938456123', '28 Lò Đúc, Quận Hai Bà Trưng, TP. Hà Nội', 'Giao tại lễ tân tòa nhà.', 'COD', 6500000, 'completed', DATE_SUB(NOW(), INTERVAL 11 DAY)),
-- Đơn 7: 8 ngày trước - đã hủy (user 7)
(7, 'Đặng Khánh Vy', '0976543219', '104 Lạch Tray, Quận Ngô Quyền, Hải Phòng', 'Đổi sang dung tích nhỏ hơn.', 'COD', 3400000, 'cancelled', DATE_SUB(NOW(), INTERVAL 8 DAY)),
-- Đơn 8: 4 ngày trước - hoàn tất (user 4)
(4, 'Lê Hoàng Nam', '0905678234', '88 Bạch Đằng, Quận Hải Châu, Đà Nẵng', 'Kiểm tra kỹ tem chống hàng giả.', 'COD', 5700000, 'completed', DATE_SUB(NOW(), INTERVAL 4 DAY)),
-- Đơn 9: 2 ngày trước - đang giao (user 2)
(2, 'Nguyễn Văn An', '0912345678', '145 Phố Huế, Quận Hai Bà Trưng, TP. Hà Nội', 'Nhận hàng sau 18h.', 'COD', 3600000, 'shipping', DATE_SUB(NOW(), INTERVAL 2 DAY)),
-- Đơn 10: 1 ngày trước - đang giao (user 5)
(5, 'Phạm Ngọc Linh', '0987234561', '52 Kim Mã, Quận Ba Đình, TP. Hà Nội', 'Gói chống sốc kỹ.', 'COD', 6550000, 'shipping', DATE_SUB(NOW(), INTERVAL 1 DAY)),
-- Đơn 11: hôm nay - đã xác nhận (user 6)
(6, 'Võ Quốc Bảo', '0918765432', '19 Hòa Bình, Quận Ninh Kiều, Cần Thơ', 'Giao nhanh giúp mình để kịp sinh nhật.', 'COD', 3200000, 'confirmed', DATE_SUB(NOW(), INTERVAL 3 HOUR)),
-- Đơn 12: hôm nay - chờ xử lý (user 2)
(2, 'Nguyễn Văn An', '0912345678', '145 Phố Huế, Quận Hai Bà Trưng, TP. Hà Nội', 'Tặng kèm ống chiết thử mùi nếu có.', 'COD', 4650000, 'pending', DATE_SUB(NOW(), INTERVAL 30 MINUTE));

-- =====================================================================
-- 5. CHI TIẾT ĐƠN HÀNG (khớp chính xác 100% với tổng tiền từng đơn)
-- =====================================================================
INSERT INTO `order_items` (`order_id`, `product_id`, `name`, `price`, `quantity`) VALUES
-- Đơn 1: 3,200,000 + 3,500,000 = 6,700,000
(1, 1, 'Sauvage Eau de Parfum', 3200000, 1),
(1, 2, 'Bleu de Chanel Eau de Parfum', 3500000, 1),

-- Đơn 2: 4,200,000 + 3,100,000 = 7,300,000
(2, 4, 'Chanel No.5 Eau de Parfum', 4200000, 1),
(2, 5, 'Miss Dior Blooming Bouquet', 3100000, 1),

-- Đơn 3: 7,800,000
(3, 13, 'Creed Aventus Eau de Parfum', 7800000, 1),

-- Đơn 4: 3,300,000 + 3,150,000 = 6,450,000
(4, 6, 'Black Opium Eau de Parfum', 3300000, 1),
(4, 14, 'Good Girl Eau de Parfum', 3150000, 1),

-- Đơn 5: 1,500,000 + 2,900,000 = 4,400,000
(5, 7, 'CK One Eau de Toilette', 1500000, 1),
(5, 3, 'Acqua di Gio Profumo', 2900000, 1),

-- Đơn 6: 6,500,000
(6, 12, 'Baccarat Rouge 540 Eau de Parfum', 6500000, 1),

-- Đơn 7 (đã hủy): 3,400,000
(7, 11, 'La Vie Est Belle Eau de Parfum', 3400000, 1),

-- Đơn 8: 2,800,000 + 2,900,000 = 5,700,000
(8, 10, 'Eros Flame Eau de Parfum', 2800000, 1),
(8, 3, 'Acqua di Gio Profumo', 2900000, 1),

-- Đơn 9: 3,600,000
(9, 8, 'Wood Sage & Sea Salt Cologne', 3600000, 1),

-- Đơn 10: 3,400,000 + 3,150,000 = 6,550,000
(10, 11, 'La Vie Est Belle Eau de Parfum', 3400000, 1),
(10, 14, 'Good Girl Eau de Parfum', 3150000, 1),

-- Đơn 11: 3,200,000
(11, 1, 'Sauvage Eau de Parfum', 3200000, 1),

-- Đơn 12: 1,500,000 + 3,150,000 = 4,650,000
(12, 7, 'CK One Eau de Toilette', 1500000, 1),
(12, 14, 'Good Girl Eau de Parfum', 3150000, 1);

-- =====================================================================
-- 6. ĐÁNH GIÁ SẢN PHẨM (18 đánh giá thực tế, gồm 1 đánh giá bị ẩn)
-- =====================================================================
INSERT INTO `reviews` (`product_id`, `user_id`, `rating`, `content`, `status`, `created_at`) VALUES
(1, 2, 5, 'Mùi rất nam tính, lưu hương trên da hơn 8 tiếng, trên áo đến hôm sau vẫn còn thoang thoảng. Đóng gói chống sốc cực kỳ cẩn thận.', 1, DATE_SUB(NOW(), INTERVAL 75 DAY)),
(1, 4, 5, 'Chuẩn hàng chính hãng, check batch code đầy đủ. Xịt đi làm hay đi tiệc đều rất cuốn hút.', 1, DATE_SUB(NOW(), INTERVAL 30 DAY)),
(2, 2, 4, 'Hương gỗ và chanh bạc hà cực kỳ lịch lãm, dùng đi làm văn phòng rất hợp. Giao hàng nhanh.', 1, DATE_SUB(NOW(), INTERVAL 70 DAY)),
(2, 6, 5, 'Chai nước hoa nam dễ dùng nhất mình từng mua, không bị gắt mà rất sang trọng.', 1, DATE_SUB(NOW(), INTERVAL 15 DAY)),
(3, 6, 5, 'Hương biển pha chút khói trầm hương rất trưởng thành, dùng mùa hè quá đỉnh.', 1, DATE_SUB(NOW(), INTERVAL 14 DAY)),
(3, 4, 4, 'Mùi mát mẻ nam tính, độ tỏa hương vừa phải, phù hợp môi trường công sở.', 1, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(4, 3, 5, 'Chanel No.5 đúng chuẩn biểu tượng kinh điển, mùi sang trọng và quý phái, giữ hương rất tốt.', 1, DATE_SUB(NOW(), INTERVAL 55 DAY)),
(5, 3, 5, 'Hương hoa mẫu đơn và hoa hồng dịu nhẹ, nữ tính cực kỳ. Mua làm quà tặng rất ưng ý.', 1, DATE_SUB(NOW(), INTERVAL 50 DAY)),
(5, 7, 4, 'Mùi thơm nhẹ nhàng dễ thương, hợp đi học đi làm ban ngày, chỉ hơi tiếc là độ lưu hương tầm 4-5 tiếng.', 1, DATE_SUB(NOW(), INTERVAL 12 DAY)),
(6, 5, 5, 'Nốt cà phê kết hợp vani siêu quyến rũ, đi chơi tối ai cũng hỏi dùng nước hoa gì.', 1, DATE_SUB(NOW(), INTERVAL 22 DAY)),
(7, 6, 4, 'Chai 200ml dùng siêu tiết kiệm, mùi cam chanh trà xanh tươi mát cả nam lẫn nữ đều dùng được.', 1, DATE_SUB(NOW(), INTERVAL 16 DAY)),
(8, 2, 5, 'Mùi muối biển và gỗ xô thơm cực kỳ thư giãn, tự nhiên không bị nồng hóa học.', 1, DATE_SUB(NOW(), INTERVAL 10 DAY)),
(9, 4, 4, 'Tầm giá dưới 1 triệu thì Nautica Voyage là lựa chọn số 1 cho mùa hè, mùi táo xanh và biển rất sạch.', 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(10, 4, 5, 'Vỏ chai đỏ cực đẹp, mùi tiêu đen và vani ngọt ấm nam tính, hợp thời tiết se lạnh.', 1, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(11, 5, 5, 'Ngọt ngào nhưng không bị gắt, bám mùi siêu lâu trên tóc và quần áo.', 1, DATE_SUB(NOW(), INTERVAL 9 DAY)),
(12, 3, 5, 'Đắt xắt ra miếng! Hương hổ phách và nghệ tây cực kỳ đẳng cấp, đi qua để lại vệt hương rất cuốn.', 1, DATE_SUB(NOW(), INTERVAL 7 DAY)),
(13, 4, 5, 'Creed Aventus mùi dứa khói đặc trưng không lẫn vào đâu được, shop tư vấn nhiệt tình, giao hỏa tốc.', 1, DATE_SUB(NOW(), INTERVAL 38 DAY)),
(14, 5, 5, 'Thiết kế giày cao gót quá xuất sắc, mùi thơm ngọt quyến rũ, rất đáng tiền.', 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
(1, 8, 3, 'Bình luận spam thử nghiệm đã bị quản trị viên ẩn.', 0, DATE_SUB(NOW(), INTERVAL 5 DAY));

-- =====================================================================
-- 7. GIỎ HÀNG HIỆN TẠI (để test ngay khi đăng nhập tài khoản mẫu)
-- =====================================================================
INSERT INTO `cart_items` (`user_id`, `product_id`, `quantity`) VALUES
(2, 1, 1),
(2, 5, 2),
(3, 11, 1),
(4, 2, 1);
-- Nâng cấp CSDL đang chạy: thêm bài viết + mã giảm giá.
-- Chạy 1 lần trên database cũ (schema.sql đã bao gồm các bảng này cho cài mới):
--   mysql -u root --default-character-set=utf8mb4 -e "source database/upgrade_articles_coupons.sql"
-- File này an toàn khi chạy lại: bảng dùng IF NOT EXISTS, dữ liệu mẫu dùng INSERT IGNORE.

SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;
USE `web_ban_nuoc_hoa`;

CREATE TABLE IF NOT EXISTS `articles` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title`      VARCHAR(200) NOT NULL,
    `slug`       VARCHAR(220) NOT NULL,
    `excerpt`    VARCHAR(300) DEFAULT NULL,
    `content`    MEDIUMTEXT NOT NULL,
    `image`      VARCHAR(255) DEFAULT NULL,
    `status`     TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1: xuất bản, 0: ẩn',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_articles_slug` (`slug`),
    KEY `idx_articles_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `coupons` (
    `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code`         VARCHAR(50) NOT NULL,
    `type`         ENUM('percent', 'fixed') NOT NULL DEFAULT 'percent'
                   COMMENT 'percent: giảm theo %, fixed: giảm số tiền',
    `value`        DECIMAL(12, 0) NOT NULL,
    `min_order`    DECIMAL(12, 0) NOT NULL DEFAULT 0,
    `max_discount` DECIMAL(12, 0) DEFAULT NULL COMMENT 'Mức giảm tối đa cho loại percent',
    `usage_limit`  INT UNSIGNED DEFAULT NULL COMMENT 'NULL = không giới hạn',
    `used_count`   INT UNSIGNED NOT NULL DEFAULT 0,
    `starts_at`    DATETIME DEFAULT NULL,
    `ends_at`      DATETIME DEFAULT NULL,
    `status`       TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1: đang bật, 0: tắt',
    `created_at`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_coupons_code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Thêm cột giảm giá vào orders nếu chưa có (MySQL 8 không hỗ trợ ADD COLUMN IF NOT EXISTS)
SET @has_coupon := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders' AND COLUMN_NAME = 'coupon_code'
);
SET @sql := IF(
    @has_coupon = 0,
    'ALTER TABLE `orders` ADD COLUMN `coupon_code` VARCHAR(50) DEFAULT NULL AFTER `total`, ADD COLUMN `discount` DECIMAL(12, 0) NOT NULL DEFAULT 0 AFTER `coupon_code`',
    'DO 0'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

INSERT IGNORE INTO `articles` (`title`, `slug`, `excerpt`, `content`, `image`, `status`, `created_at`) VALUES
('Nước hoa mùa hè: chọn hương mát mà vẫn lưu lâu', 'nuoc-hoa-mua-he-chon-huong-mat-ma-van-luu-lau',
 'Nắng nóng làm hương bay nhanh hơn. Đây là cách chọn nồng độ, nhóm hương và điểm xịt để mùi thơm giữ được cả ngày.',
 'Mùa hè là lúc làn da nóng lên, mồ hôi và độ ẩm khiến các phân tử hương khuếch tán nhanh hơn. Một chai nước hoa mùa đông có thể chỉ trụ được ba giờ dưới nắng tháng sáu.\n\n## Ưu tiên nhóm hương tươi mát\n\n- Họ cam chanh: bergamot, chanh vàng, bưởi.\n- Họ hoa trắng nhẹ: neroli, hoa cam.\n- Họ biển: muối khoáng, rong biển, hổ phách trong.\n\n## Chọn nồng độ vừa phải\n\nEau de Toilette (EDT) thường nhẹ và thoáng hơn Eau de Parfum (EDP). Với khí hậu Việt Nam, EDT nồng độ 8-12% là lựa chọn dễ chịu cho ban ngày, còn EDP phù hợp cho buổi tối hoặc không gian máy lạnh.\n\n## Xịt đúng chỗ\n\nXịt vào vùng da ít đổ mồ hôi: mặt trong cổ tay, sau tai, hõm cổ. Đừng chà xát sau khi xịt vì ma sát sẽ phá vỡ lớp hương đầu và khiến mùi bay nhanh hơn.\n\nMột mẹo nhỏ: thoa kem dưỡng không mùi trước khi xịt. Lớp kem giữ phân tử hương lâu hơn trên da khô.',
 'uploads/products/bleu-de-chanel-edp.webp', 1, DATE_SUB(NOW(), INTERVAL 4 DAY)),

('Eau de Parfum và Eau de Toilette khác nhau thế nào?', 'eau-de-parfum-va-eau-de-toilette-khac-nhau-the-nao',
 'Hai chữ viết tắt quen thuộc nhưng không phải ai cũng biết chúng khác nhau ở nồng độ tinh dầu, độ lưu hương và cách dùng.',
 'Khi đọc nhãn chai, bạn sẽ gặp EDC, EDT, EDP và Parfum. Đây là các nồng độ tinh dầu hương khác nhau, quyết định độ mạnh và thời gian lưu hương.\n\n## Bảng nồng độ tham khảo\n\n- Eau de Cologne (EDC): 3-5% tinh dầu, lưu hương 1-2 giờ.\n- Eau de Toilette (EDT): 8-12%, lưu hương 3-5 giờ.\n- Eau de Parfum (EDP): 15-20%, lưu hương 6-8 giờ.\n- Parfum: 20-30%, lưu hương trên 8 giờ.\n\n## Không phải cứ đậm hơn là tốt hơn\n\nNồng độ cao hơn không đồng nghĩa với mùi hương đẹp hơn. Mỗi phiên bản được pha chế để thể hiện một ý tưởng khác nhau. EDT thường mở ra tươi sáng và sắc nét, EDP sâu hơn ở tầng hương cuối.\n\n## Chọn theo hoàn cảnh\n\nVăn phòng và ban ngày nên dùng EDT hoặc EDP nhẹ. Tiệc tối, mùa lạnh và không gian ngoài trời phù hợp với EDP đậm hơn. Với Parfum, chỉ cần một lần xịt là đủ.',
 'uploads/products/chanel-no5-edp.jpg', 1, DATE_SUB(NOW(), INTERVAL 9 DAY)),

('Cách bảo quản nước hoa để không mất mùi', 'cach-bao-quan-nuoc-hoa-de-khong-mat-mui',
 'Ánh sáng, nhiệt độ và không khí là ba kẻ thù của nước hoa. Bảo quản đúng cách giúp chai hương giữ nguyên cá tính sau nhiều năm.',
 'Nước hoa là một hỗn hợp hóa học mong manh. Khi tiếp xúc với ánh sáng mặt trời hoặc nhiệt độ cao, các phân tử hương phân hủy dần và mùi trở nên chua, nồng hoặc mất hẳn.\n\n## Tránh ánh sáng trực tiếp\n\nGiữ chai trong hộp gốc hoặc trong ngăn kéo tối. Kệ trang trí cạnh cửa sổ là nơi đẹp để nhìn nhưng tệ để bảo quản.\n\n## Nhiệt độ ổn định\n\nNhiệt độ lý tưởng là 15-20 độ C. Phòng tắm có hơi nước nóng và thay đổi nhiệt liên tục, không phải chỗ tốt cho nước hoa.\n\n## Hạn chế không khí vào chai\n\nĐóng nắp thật chặt sau khi dùng. Với chai còn ít, có thể chuyển sang chai nhỏ hơn để giảm khoảng không khí bên trong.\n\n## Thời hạn sử dụng\n\nNước hoa không có hạn dùng tuyệt đối, nhưng hương thường ổn định trong 3-5 năm. Nếu mùi chuyển sang nồng mùi cồn hoặc đổi màu đậm bất thường, đó là dấu hiệu đã xuống cấp.',
 'uploads/products/ck-one.jpg', 1, DATE_SUB(NOW(), INTERVAL 16 DAY)),

('Ba dấu hiệu bạn đã tìm đúng chữ ký hương', 'ba-dau-hieu-ban-da-tim-dung-chu-ky-huong',
 'Chữ ký hương không phải chai đắt nhất hay thời thượng nhất. Đó là mùi khiến bạn thấy mình là chính mình.',
 'Rất nhiều người mua nước hoa theo đánh giá, theo người nổi tiếng hoặc theo mùi trên giấy thử. Nhưng một chữ ký hương thật sự cần thời gian để bộc lộ.\n\n## Bạn không còn để ý tới nó\n\nKhi mùi hương hòa vào bạn, bạn không còn ngửi thấy nó rõ nữa, nhưng người xung quanh vẫn nhận ra. Đó là dấu hiệu nó đã trở thành một phần của bạn.\n\n## Nó hợp với nhiều hoàn cảnh\n\nMột chữ ký hương tốt không cần chia ca sáng tối quá phức tạp. Nó đủ nhẹ cho văn phòng và đủ sâu cho buổi hẹn.\n\n## Bạn không cần nghĩ tới việc thay đổi\n\nNếu sau nhiều tháng bạn vẫn thấy vui khi mở nắp chai, đó là câu trả lời rõ nhất. Xu hướng đến rồi đi, chữ ký hương thì ở lại.\n\nHãy thử trên da ít nhất hai lần trước khi quyết định. Giấy thử chỉ cho bạn tầng hương đầu, còn làn da mới kể câu chuyện đầy đủ.',
 NULL, 1, DATE_SUB(NOW(), INTERVAL 23 DAY));

INSERT IGNORE INTO `coupons`
(`code`, `type`, `value`, `min_order`, `max_discount`, `usage_limit`, `used_count`, `starts_at`, `ends_at`, `status`, `created_at`) VALUES
('WELCOME10', 'percent', 10, 0, 300000, 100, 0, NULL, NULL, 1, DATE_SUB(NOW(), INTERVAL 20 DAY)),
('GIAM50K', 'fixed', 50000, 1000000, NULL, 50, 0, NULL, NULL, 1, DATE_SUB(NOW(), INTERVAL 12 DAY)),
('PERFUME15', 'percent', 15, 2000000, 500000, 30, 0, NULL, DATE_ADD(NOW(), INTERVAL 30 DAY), 1, DATE_SUB(NOW(), INTERVAL 5 DAY)),
('VIP20', 'percent', 20, 5000000, 1000000, 20, 0, NULL, DATE_ADD(NOW(), INTERVAL 60 DAY), 0, DATE_SUB(NOW(), INTERVAL 2 DAY));
