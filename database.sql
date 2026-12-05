-- ============================================================================
-- CivicBridge - Smart Community Problem Solving Platform
-- Database Schema for MySQL / MariaDB (Windows XAMPP Compatible)
-- ============================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `civicbridge`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `civicbridge`;

-- ----------------------------------------------------------------------------
-- 1. Users Table
-- Stores students, teachers, college staff, volunteers, citizens, and admins.
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('student', 'teacher', 'staff', 'volunteer', 'citizen', 'admin') NOT NULL DEFAULT 'citizen',
  `department_or_area` VARCHAR(120) DEFAULT NULL,
  `phone` VARCHAR(25) DEFAULT NULL,
  `avatar_url` VARCHAR(255) DEFAULT NULL,
  `bio` TEXT DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Categories Table
-- Classifies community and campus problems (e.g., Infrastructure, Safety).
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(80) NOT NULL,
  `slug` VARCHAR(90) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `icon` VARCHAR(60) DEFAULT 'fa-circle-exclamation',
  `color` VARCHAR(20) DEFAULT '#0d9488',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_categories_name` (`name`),
  UNIQUE KEY `uq_categories_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. Reports Table
-- Stores submitted community and campus problem reports.
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `reports` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `category_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(180) NOT NULL,
  `description` TEXT NOT NULL,
  `location` VARCHAR(180) NOT NULL,
  `priority` ENUM('low', 'medium', 'high', 'urgent') NOT NULL DEFAULT 'medium',
  `status` ENUM('open', 'in_review', 'in_progress', 'resolved', 'closed') NOT NULL DEFAULT 'open',
  `image_path` VARCHAR(255) DEFAULT NULL,
  `assigned_to` INT UNSIGNED DEFAULT NULL,
  `resolved_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_reports_user_id` (`user_id`),
  KEY `idx_reports_category_id` (`category_id`),
  KEY `idx_reports_assigned_to` (`assigned_to`),
  KEY `idx_reports_status` (`status`),
  KEY `idx_reports_priority` (`priority`),
  CONSTRAINT `fk_reports_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_reports_category`
    FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_reports_assigned_to`
    FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. Comments Table
-- Stores discussion replies and official status updates on reports.
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `comments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `report_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `comment_text` TEXT NOT NULL,
  `is_official_update` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_comments_report_id` (`report_id`),
  KEY `idx_comments_user_id` (`user_id`),
  CONSTRAINT `fk_comments_report`
    FOREIGN KEY (`report_id`) REFERENCES `reports` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_comments_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. Supports Table
-- Tracks community upvotes / endorsements for prioritizing issues.
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `supports` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `report_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_supports_report_user` (`report_id`, `user_id`),
  KEY `idx_supports_user_id` (`user_id`),
  CONSTRAINT `fk_supports_report`
    FOREIGN KEY (`report_id`) REFERENCES `reports` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_supports_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. Notifications Table
-- Delivers activity alerts to users when reports receive updates or support.
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `report_id` INT UNSIGNED DEFAULT NULL,
  `type` ENUM('status_update', 'new_comment', 'new_support', 'assignment', 'system') NOT NULL DEFAULT 'system',
  `title` VARCHAR(150) NOT NULL,
  `message` VARCHAR(255) NOT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_notifications_user_id` (`user_id`),
  KEY `idx_notifications_report_id` (`report_id`),
  KEY `idx_notifications_is_read` (`is_read`),
  CONSTRAINT `fk_notifications_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_notifications_report`
    FOREIGN KEY (`report_id`) REFERENCES `reports` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Starter Category Seed Data
-- ----------------------------------------------------------------------------
INSERT IGNORE INTO `categories` (`name`, `slug`, `description`, `icon`, `color`) VALUES
  ('Infrastructure & Roads', 'infrastructure-roads', 'Damaged walkways, potholes, streetlights, and campus maintenance.', 'fa-road', '#0f2942'),
  ('Water & Sanitation', 'water-sanitation', 'Drinking water supply, drainage blockages, and restroom hygiene.', 'fa-droplet', '#0d9488'),
  ('Campus & Public Safety', 'campus-public-safety', 'Lighting hazards, broken gates, emergency signage, and security concerns.', 'fa-shield-halved', '#dc2626'),
  ('Cleanliness & Waste', 'cleanliness-waste', 'Overflowing bins, recycling stations, and littering hotspots.', 'fa-leaf', '#16a34a'),
  ('Digital & Classroom Tech', 'digital-classroom-tech', 'Wi-Fi dead zones, broken projectors, and lab equipment faults.', 'fa-laptop-code', '#2563eb'),
  ('Accessibility & Transport', 'accessibility-transport', 'Wheelchair ramps, shuttle schedules, and bike/parking safety.', 'fa-universal-access', '#d97706');
