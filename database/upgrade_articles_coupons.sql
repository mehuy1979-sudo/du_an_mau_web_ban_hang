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
