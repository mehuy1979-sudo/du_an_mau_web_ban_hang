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
