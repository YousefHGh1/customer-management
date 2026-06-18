-- =====================================================================
-- نظام إدارة زبائن توريد الهواتف - SQL Schema كامل
-- متوافق مع MySQL 8 / MariaDB 10.4+
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- جدول المستخدمين (Admin / Employee)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin','employee') NOT NULL DEFAULT 'employee',
    `remember_token` VARCHAR(100) DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- جدول إعادة تعيين كلمة المرور
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
    `email` VARCHAR(255) NOT NULL,
    `token` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- جدول الجلسات
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `sessions` (
    `id` VARCHAR(255) NOT NULL,
    `user_id` BIGINT UNSIGNED DEFAULT NULL,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `user_agent` TEXT DEFAULT NULL,
    `payload` LONGTEXT NOT NULL,
    `last_activity` INT NOT NULL,
    PRIMARY KEY (`id`),
    KEY `sessions_user_id_index` (`user_id`),
    KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- جدول الزبائن
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `customers` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,                 -- الاسم (إجباري)
    `phone` VARCHAR(255) DEFAULT NULL,              -- رقم الجوال (اختياري)
    `notes` TEXT DEFAULT NULL,                       -- ملاحظات
    `total_debt` DECIMAL(14,2) NOT NULL DEFAULT 0,   -- إجمالي الدين (محدث تلقائياً)
    `total_paid` DECIMAL(14,2) NOT NULL DEFAULT 0,   -- إجمالي المدفوع (محدث تلقائياً)
    `created_by` BIGINT UNSIGNED DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,        -- حذف منطقي (Soft Delete)
    PRIMARY KEY (`id`),
    KEY `customers_created_by_foreign` (`created_by`),
    CONSTRAINT `customers_created_by_foreign` FOREIGN KEY (`created_by`)
        REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- جدول الحركات اليومية (توريد الهواتف)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `transactions` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `customer_id` BIGINT UNSIGNED NOT NULL,
    `user_id` BIGINT UNSIGNED NOT NULL,              -- من سجّل الحركة
    `phone_count` INT UNSIGNED NOT NULL,              -- عدد الهواتف
    `phone_price` DECIMAL(14,2) NOT NULL,             -- سعر الهاتف
    `amount` DECIMAL(14,2) NOT NULL,                  -- المبلغ = العدد × السعر
    `transaction_date` DATE NOT NULL,
    `notes` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `transactions_customer_id_transaction_date_index` (`customer_id`, `transaction_date`),
    KEY `transactions_user_id_foreign` (`user_id`),
    CONSTRAINT `transactions_customer_id_foreign` FOREIGN KEY (`customer_id`)
        REFERENCES `customers` (`id`) ON DELETE CASCADE,
    CONSTRAINT `transactions_user_id_foreign` FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- جدول دفعات السداد
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `payments` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `customer_id` BIGINT UNSIGNED NOT NULL,
    `user_id` BIGINT UNSIGNED NOT NULL,               -- من سجّل الدفعة
    `amount` DECIMAL(14,2) NOT NULL,
    `payment_date` DATE NOT NULL,
    `notes` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `payments_customer_id_payment_date_index` (`customer_id`, `payment_date`),
    KEY `payments_user_id_foreign` (`user_id`),
    CONSTRAINT `payments_customer_id_foreign` FOREIGN KEY (`customer_id`)
        REFERENCES `customers` (`id`) ON DELETE CASCADE,
    CONSTRAINT `payments_user_id_foreign` FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- جدول سجل العمليات (Audit Log)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `audit_logs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED DEFAULT NULL,
    `action` VARCHAR(255) NOT NULL,                   -- created | updated | deleted | restored
    `auditable_type` VARCHAR(255) NOT NULL,           -- اسم النموذج
    `auditable_id` BIGINT UNSIGNED NOT NULL,          -- رقم السجل المتأثر
    `old_values` JSON DEFAULT NULL,
    `new_values` JSON DEFAULT NULL,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `audit_logs_auditable_type_auditable_id_index` (`auditable_type`, `auditable_id`),
    KEY `audit_logs_user_id_foreign` (`user_id`),
    CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================================
-- بيانات ابتدائية اختيارية (مستخدمين تجريبيين)
-- كلمة المرور لكلا الحسابين: password
-- الهاش أدناه مولّد بـ bcrypt لكلمة "password"
-- =====================================================================
INSERT INTO `users` (`name`, `email`, `password`, `role`, `created_at`, `updated_at`)
VALUES
    ('مدير النظام', 'admin@example.com', '$2y$12$.0b.Nl95gebUYJWvS2FdwOu4SWo/OJhjRE8ScIxxebIUsr5v/Ura6', 'admin', NOW(), NOW()),
    ('موظف المبيعات', 'employee@example.com', '$2y$12$.0b.Nl95gebUYJWvS2FdwOu4SWo/OJhjRE8ScIxxebIUsr5v/Ura6', 'employee', NOW(), NOW());
