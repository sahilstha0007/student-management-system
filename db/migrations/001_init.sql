-- Create database
CREATE DATABASE IF NOT EXISTS `sms_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sms_db`;

-- Users table for authentication
CREATE TABLE `users` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'user') DEFAULT 'admin',
    `api_key` VARCHAR(64) UNIQUE NULL,
    `last_login` DATETIME NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_email` (`email`),
    INDEX `idx_api_key` (`api_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Students table
CREATE TABLE `students` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `phone` VARCHAR(20) NOT NULL,
    `department` VARCHAR(50) NOT NULL,
    `address` TEXT NULL,
    `notes` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_email` (`email`),
    INDEX `idx_department` (`department`),
    INDEX `idx_created_at` (`created_at`),
    FULLTEXT `idx_search` (`name`, `email`, `phone`, `department`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Login attempts table for rate limiting
CREATE TABLE `login_attempts` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `ip_address` VARCHAR(45) NOT NULL,
    `username` VARCHAR(100) NOT NULL,
    `success` TINYINT(1) DEFAULT 0,
    `attempted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_ip_address` (`ip_address`),
    INDEX `idx_attempted_at` (`attempted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (password: Admin@123)
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('Administrator', 'admin@sms.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert sample students
INSERT INTO `students` (`name`, `email`, `phone`, `department`) VALUES
('John Smith', 'john.smith@example.com', '+1 (555) 123-4567', 'Computer Science'),
('Jane Doe', 'jane.doe@example.com', '+1 (555) 987-6543', 'Electrical Engineering'),
('Robert Johnson', 'robert.johnson@example.com', '+1 (555) 456-7890', 'Business Administration'),
('Emily Williams', 'emily.williams@example.com', '+1 (555) 234-5678', 'Mechanical Engineering'),
('Michael Brown', 'michael.brown@example.com', '+1 (555) 345-6789', 'Computer Science'),
('Sarah Davis', 'sarah.davis@example.com', '+1 (555) 456-7891', 'Physics'),
('David Wilson', 'david.wilson@example.com', '+1 (555) 567-8901', 'Mathematics'),
('Lisa Taylor', 'lisa.taylor@example.com', '+1 (555) 678-9012', 'Chemistry'),
('James Anderson', 'james.anderson@example.com', '+1 (555) 789-0123', 'Biology'),
('Jennifer Thomas', 'jennifer.thomas@example.com', '+1 (555) 890-1234', 'Computer Science');

-- Create a view for student statistics
CREATE VIEW `student_stats` AS
SELECT
    department,
    COUNT(*) as student_count,
    MIN(created_at) as first_enrollment,
    MAX(created_at) as latest_enrollment
FROM `students`
GROUP BY department;

-- Create stored procedure for getting student by email
DELIMITER //
CREATE PROCEDURE `GetStudentByEmail`(IN student_email VARCHAR(100))
BEGIN
    SELECT * FROM `students` WHERE email = student_email LIMIT 1;
END //
DELIMITER ;

-- Create event for cleaning up old login attempts (runs daily)
DELIMITER //
CREATE EVENT `CleanupLoginAttempts`
ON SCHEDULE EVERY 1 DAY
DO
BEGIN
    DELETE FROM `login_attempts` WHERE attempted_at < DATE_SUB(NOW(), INTERVAL 30 DAY);
END //
DELIMITER ;

-- Enable event scheduler
SET GLOBAL event_scheduler = ON;
