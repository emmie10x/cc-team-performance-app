-- CC Team Performance: private assistance screenshot attachments
-- Run once against the existing application database in phpMyAdmin / HeidiSQL.
-- This creates only the attachment table; it does not alter assistance request history.

CREATE TABLE IF NOT EXISTS `admin_assistance_attachments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `assistance_request_id` BIGINT UNSIGNED NOT NULL,
  `uploaded_by_user_id` BIGINT UNSIGNED DEFAULT NULL,
  `original_name` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stored_path` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` VARCHAR(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `size_bytes` BIGINT UNSIGNED NOT NULL,
  `expires_at` TIMESTAMP NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `aaa_stored_path_unique` (`stored_path`),
  KEY `aaa_expiry_idx` (`expires_at`),
  KEY `aaa_request_expiry_idx` (`assistance_request_id`, `expires_at`),
  KEY `aaa_uploaded_by_idx` (`uploaded_by_user_id`),
  CONSTRAINT `aaa_request_fk` FOREIGN KEY (`assistance_request_id`) REFERENCES `admin_assistance_requests` (`id`) ON DELETE CASCADE,
  CONSTRAINT `aaa_uploaded_by_fk` FOREIGN KEY (`uploaded_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
