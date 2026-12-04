-- ============================================================================
-- KerjaSela Database Schema (MySQL 8+ / MariaDB 10.4+ Compatible)
-- Charset: utf8mb4 / Collation: utf8mb4_unicode_ci
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `kerjasela_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `kerjasela_db`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- 1. Tabel Pengguna (Mahasiswa, Perusahaan, Admin)
CREATE TABLE IF NOT EXISTS `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('student', 'company', 'admin') NOT NULL DEFAULT 'student',
  `status` ENUM('active', 'inactive', 'suspended') NOT NULL DEFAULT 'active',
  `email_verified_at` DATETIME NULL DEFAULT NULL,
  `last_login_at` DATETIME NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_role_status` (`role`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Profil Mahasiswa
CREATE TABLE IF NOT EXISTS `student_profiles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `university` VARCHAR(160) NOT NULL DEFAULT '',
  `major` VARCHAR(140) NOT NULL DEFAULT '',
  `semester` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `bio` TEXT NULL,
  `skills` JSON NULL,
  `preferred_categories` JSON NULL,
  `preferred_job_types` JSON NULL,
  `available_schedule` JSON NULL,
  `schedule_notes` VARCHAR(255) NULL DEFAULT NULL,
  `location` VARCHAR(120) NOT NULL DEFAULT '',
  `phone` VARCHAR(30) NULL DEFAULT NULL,
  `cv_path` VARCHAR(255) NULL DEFAULT NULL,
  `cv_original_name` VARCHAR(160) NULL DEFAULT NULL,
  `cv_uploaded_at` DATETIME NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_student_user_id` (`user_id`),
  KEY `idx_student_location` (`location`),
  CONSTRAINT `fk_student_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Profil Perusahaan / UMKM
CREATE TABLE IF NOT EXISTS `company_profiles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `company_name` VARCHAR(160) NOT NULL,
  `slug` VARCHAR(180) NOT NULL,
  `industry` VARCHAR(100) NULL DEFAULT NULL,
  `company_size` VARCHAR(60) NULL DEFAULT NULL,
  `address` VARCHAR(255) NULL DEFAULT NULL,
  `city` VARCHAR(100) NOT NULL DEFAULT '',
  `description` TEXT NULL,
  `website` VARCHAR(200) NULL DEFAULT NULL,
  `contact_email` VARCHAR(160) NULL DEFAULT NULL,
  `contact_phone` VARCHAR(30) NULL DEFAULT NULL,
  `logo_path` VARCHAR(255) NULL DEFAULT NULL,
  `verification_status` ENUM('unverified', 'pending', 'verified', 'rejected') NOT NULL DEFAULT 'unverified',
  `verification_note` TEXT NULL,
  `verification_document_note` TEXT NULL,
  `verified_by` BIGINT UNSIGNED NULL DEFAULT NULL,
  `verified_at` DATETIME NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_company_user_id` (`user_id`),
  UNIQUE KEY `uq_company_slug` (`slug`),
  KEY `idx_company_verification` (`verification_status`),
  KEY `idx_company_city` (`city`),
  CONSTRAINT `fk_company_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_company_verifier` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Kategori Pekerjaan
CREATE TABLE IF NOT EXISTS `categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(120) NOT NULL,
  `icon` VARCHAR(60) NOT NULL DEFAULT 'bi-briefcase',
  `description` VARCHAR(255) NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_categories_slug` (`slug`),
  KEY `idx_categories_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Lowongan Pekerjaan
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `category_id` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(160) NOT NULL,
  `slug` VARCHAR(190) NOT NULL,
  `job_type` ENUM('part-time', 'internship', 'freelance') NOT NULL DEFAULT 'part-time',
  `work_mode` ENUM('onsite', 'remote', 'hybrid') NOT NULL DEFAULT 'onsite',
  `location` VARCHAR(120) NOT NULL,
  `schedule_days` JSON NULL,
  `schedule_shifts` JSON NULL,
  `schedule_summary` VARCHAR(180) NOT NULL,
  `hours_per_week` SMALLINT UNSIGNED NULL DEFAULT NULL,
  `salary_min` INT UNSIGNED NULL DEFAULT NULL,
  `salary_max` INT UNSIGNED NULL DEFAULT NULL,
  `salary_period` ENUM('hour', 'day', 'week', 'month', 'project') NOT NULL DEFAULT 'month',
  `is_salary_negotiable` TINYINT(1) NOT NULL DEFAULT 0,
  `description` TEXT NOT NULL,
  `responsibilities` TEXT NOT NULL,
  `requirements` TEXT NOT NULL,
  `quota` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  `deadline` DATE NULL DEFAULT NULL,
  `status` ENUM('active', 'closed', 'draft', 'suspended') NOT NULL DEFAULT 'active',
  `views_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_jobs_company` (`company_id`),
  KEY `idx_jobs_category` (`category_id`),
  KEY `idx_jobs_status_type` (`status`, `job_type`),
  KEY `idx_jobs_location` (`location`),
  KEY `idx_jobs_deadline` (`deadline`),
  CONSTRAINT `fk_jobs_company` FOREIGN KEY (`company_id`) REFERENCES `company_profiles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_jobs_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Keterampilan Lowongan
CREATE TABLE IF NOT EXISTS `job_skills` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `job_id` BIGINT UNSIGNED NOT NULL,
  `skill_name` VARCHAR(80) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_job_skill` (`job_id`, `skill_name`),
  KEY `idx_skill_name` (`skill_name`),
  CONSTRAINT `fk_job_skills_job` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Lamaran Pekerjaan
CREATE TABLE IF NOT EXISTS `applications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `job_id` BIGINT UNSIGNED NOT NULL,
  `student_id` BIGINT UNSIGNED NOT NULL,
  `cover_letter` TEXT NOT NULL,
  `cv_snapshot_path` VARCHAR(255) NOT NULL,
  `cv_snapshot_name` VARCHAR(160) NOT NULL,
  `status` ENUM('pending', 'reviewed', 'accepted', 'rejected') NOT NULL DEFAULT 'pending',
  `company_note` TEXT NULL,
  `reviewed_at` DATETIME NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_application_job_student` (`job_id`, `student_id`),
  KEY `idx_applications_student_status` (`student_id`, `status`),
  KEY `idx_applications_job_status` (`job_id`, `status`),
  CONSTRAINT `fk_applications_job` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_applications_student` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Lowongan Disimpan / Favorit
CREATE TABLE IF NOT EXISTS `saved_jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_id` BIGINT UNSIGNED NOT NULL,
  `job_id` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_saved_student_job` (`student_id`, `job_id`),
  CONSTRAINT `fk_saved_student` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_saved_job` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Notifikasi Pengguna
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(160) NOT NULL,
  `message` TEXT NOT NULL,
  `type` ENUM('info', 'success', 'warning', 'application', 'verification', 'system') NOT NULL DEFAULT 'info',
  `link_url` VARCHAR(255) NULL DEFAULT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `read_at` DATETIME NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_notifications_user_read` (`user_id`, `is_read`),
  CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Reset Kata Sandi
CREATE TABLE IF NOT EXISTS `password_resets` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(160) NOT NULL,
  `token_hash` VARCHAR(255) NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `used_at` DATETIME NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_password_resets_email` (`email`),
  KEY `idx_password_resets_expires` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Audit Log Aktivitas Penting
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `actor_user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `action` VARCHAR(100) NOT NULL,
  `target_type` VARCHAR(60) NULL DEFAULT NULL,
  `target_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `details` JSON NULL,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `user_agent` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_audit_actor` (`actor_user_id`),
  KEY `idx_audit_action` (`action`),
  KEY `idx_audit_created` (`created_at`),
  CONSTRAINT `fk_audit_actor` FOREIGN KEY (`actor_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Master Kategori Bawaan
INSERT INTO `categories` (`name`, `slug`, `icon`, `description`, `is_active`) VALUES
('Teknologi & Web', 'teknologi-web', 'bi-code-slash', 'Pengembangan web, IT support, QA, dan otomasi digital.', 1),
('Desain & Kreatif', 'desain-kreatif', 'bi-palette', 'Desain grafis, UI/UX, video editing, dan konten visual.', 1),
('Pemasaran & Media Sosial', 'pemasaran-media-sosial', 'bi-megaphone', 'Admin media sosial, copywriting, dan digital marketing UMKM.', 1),
('Administrasi & Operasional', 'administrasi-operasional', 'bi-clipboard-data', 'Admin toko online, input data, dan staf operasional.', 1),
('F&B & Hospitality', 'fb-hospitality', 'bi-cup-hot', 'Barista part-time, kasir kafe, dan layanan pelanggan.', 1),
('Edukasi & Tutor', 'edukasi-tutor', 'bi-book', 'Tentor les privat, asisten praktikum, dan pengajar paruh waktu.', 1),
('Keuangan & Akuntansi', 'keuangan-akuntansi', 'bi-calculator', 'Pembukuan UMKM, staf pajak magang, dan administrasi keuangan.', 1),
('Event & Fotografi', 'event-fotografi', 'bi-camera', 'Kru acara kampus, fotografer produk, dan dokumentasi.', 1)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

SET FOREIGN_KEY_CHECKS = 1;
