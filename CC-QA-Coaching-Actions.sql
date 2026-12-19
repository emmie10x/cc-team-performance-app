-- QA Coaching & Corrective Actions tables
-- Run once against the target database. Safe to re-run because CREATE IF NOT EXISTS is used.
-- Do not run this and the migration against a fresh database unless desired; the migration is idempotent.
CREATE TABLE IF NOT EXISTS `qa_coaching_actions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `qa_audit_id` BIGINT UNSIGNED NOT NULL,
  `counsellor_id` BIGINT UNSIGNED NOT NULL,
  `team_id` BIGINT UNSIGNED NOT NULL,
  `created_by_user_id` BIGINT UNSIGNED DEFAULT NULL,
  `assigned_to_user_id` BIGINT UNSIGNED DEFAULT NULL,
  `parameter_code` VARCHAR(10) DEFAULT NULL,
  `title` VARCHAR(160) NOT NULL,
  `action_plan` TEXT NOT NULL,
  `due_date` DATE NOT NULL,
  `status` VARCHAR(24) NOT NULL DEFAULT 'pending',
  `counsellor_response` TEXT DEFAULT NULL,
  `verification_note` TEXT DEFAULT NULL,
  `verified_by_user_id` BIGINT UNSIGNED DEFAULT NULL,
  `submitted_at` TIMESTAMP NULL DEFAULT NULL,
  `verified_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `qa_coaching_team_status_due_idx` (`team_id`,`status`,`due_date`),
  KEY `qa_coaching_assignee_status_idx` (`assigned_to_user_id`,`status`),
  KEY `qa_coaching_audit_created_idx` (`qa_audit_id`,`created_at`),
  KEY `qa_coaching_counsellor_status_idx` (`counsellor_id`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `qa_coaching_action_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `coaching_action_id` BIGINT UNSIGNED NOT NULL,
  `changed_by_user_id` BIGINT UNSIGNED DEFAULT NULL,
  `action` VARCHAR(32) NOT NULL,
  `from_status` VARCHAR(24) DEFAULT NULL,
  `to_status` VARCHAR(24) DEFAULT NULL,
  `note` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `qa_coaching_log_action_created_idx` (`coaching_action_id`,`created_at`),
  KEY `qa_coaching_log_user_created_idx` (`changed_by_user_id`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
