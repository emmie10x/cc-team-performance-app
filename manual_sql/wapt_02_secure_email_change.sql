-- WAPT-02 remediation: secure pending email changes and account security events.
-- Run once against the selected CC Performance database after taking a backup.
-- Compatible with MySQL 8.x and MariaDB 10.11+.

-- Add a per-user session version. Existing sessions will be asked to sign in once
-- after the application patch is deployed; subsequent changes revoke other sessions.
SET @ccp_has_session_version = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'users'
      AND COLUMN_NAME = 'session_version'
);
SET @ccp_session_version_sql = IF(
    @ccp_has_session_version = 0,
    'ALTER TABLE `users` ADD COLUMN `session_version` BIGINT UNSIGNED NOT NULL DEFAULT 1 AFTER `email_verified_at`',
    'SELECT ''users.session_version already exists'''
);
PREPARE ccp_session_version_stmt FROM @ccp_session_version_sql;
EXECUTE ccp_session_version_stmt;
DEALLOCATE PREPARE ccp_session_version_stmt;

CREATE TABLE IF NOT EXISTS `user_pending_email_changes` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `pending_email` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `code_hash` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `attempts` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `expires_at` DATETIME NOT NULL,
    `sent_at` DATETIME DEFAULT NULL,
    `requested_ip` VARCHAR(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `requested_user_agent` TEXT COLLATE utf8mb4_unicode_ci,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_pending_email_user` (`user_id`),
    UNIQUE KEY `uq_pending_email_value` (`pending_email`),
    KEY `user_pending_email_expiry_idx` (`expires_at`),
    CONSTRAINT `fk_pending_email_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `account_security_events` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED DEFAULT NULL,
    `event_type` VARCHAR(64) COLLATE utf8mb4_unicode_ci NOT NULL,
    `severity` VARCHAR(16) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'info',
    `old_email` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `attempted_email` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `ip_address` VARCHAR(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `user_agent` TEXT COLLATE utf8mb4_unicode_ci,
    `metadata` JSON DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `account_security_type_time_idx` (`event_type`, `created_at`),
    KEY `account_security_severity_time_idx` (`severity`, `created_at`),
    KEY `account_security_user_time_idx` (`user_id`, `created_at`),
    KEY `account_security_ip_time_idx` (`ip_address`, `created_at`),
    KEY `account_security_email_time_idx` (`attempted_email`, `created_at`),
    CONSTRAINT `fk_account_security_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- No existing user email, password, role, verification status or profile data is changed.
