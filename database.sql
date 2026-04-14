-- ============================================================
-- PRODUCTION DATABASE SCHEMA FOR DUY THÀNH PHÁT CAR RENTAL
-- For iNET/1Panel Hosting - PHP 8.2 + MySQL/MariaDB
-- ============================================================

-- Create Database
CREATE DATABASE IF NOT EXISTS `duythanhphat_prod` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `duythanhphat_prod`;

-- ============================================================
-- TABLE: users (Admin accounts)
-- ============================================================
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `role` ENUM('admin', 'manager') DEFAULT 'admin',
  `status` ENUM('active', 'inactive') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_username` (`username`),
  INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: cars (Vehicle inventory)
-- ============================================================
CREATE TABLE IF NOT EXISTS `cars` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `brand` VARCHAR(50) NOT NULL,
  `model` VARCHAR(50),
  `year` INT,
  `type` ENUM('4-seat', '7-seat', 'SUV', 'Van', 'Luxury') NOT NULL,
  `price_per_day` DECIMAL(12, 2) NOT NULL,
  `transmission` ENUM('Manual', 'Automatic') NOT NULL,
  `fuel` ENUM('Petrol', 'Diesel', 'Electric', 'Hybrid') NOT NULL,
  `mileage` INT DEFAULT 0,
  `description` LONGTEXT,
  `main_image` VARCHAR(255),
  `status` ENUM('Available', 'Unavailable', 'Maintenance') DEFAULT 'Available',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_type` (`type`),
  INDEX `idx_status` (`status`),
  INDEX `idx_price` (`price_per_day`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: bookings (Customer rental requests)
-- ============================================================
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `car_id` INT NOT NULL,
  `customer_name` VARCHAR(100) NOT NULL,
  `customer_phone` VARCHAR(20) NOT NULL,
  `customer_email` VARCHAR(100) NOT NULL,
  `pickup_location` VARCHAR(255) DEFAULT 'Duy Thành Phát Office',
  `pickup_date` DATE NOT NULL,
  `pickup_time` TIME DEFAULT '08:00:00',
  `dropoff_date` DATE NOT NULL,
  `dropoff_time` TIME DEFAULT '17:00:00',
  `total_price` DECIMAL(12, 2) NOT NULL,
  `notes` LONGTEXT,
  `status` ENUM('Pending', 'Confirmed', 'In Progress', 'Completed', 'Cancelled') DEFAULT 'Pending',
  `payment_status` ENUM('Unpaid', 'Deposit', 'Paid') DEFAULT 'Unpaid',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`car_id`) REFERENCES `cars`(`id`) ON DELETE CASCADE,
  INDEX `idx_status` (`status`),
  INDEX `idx_car_id` (`car_id`),
  INDEX `idx_customer_email` (`customer_email`),
  INDEX `idx_pickup_date` (`pickup_date`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: site_settings (Company configuration)
-- ============================================================
CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `company_name` VARCHAR(100) DEFAULT 'Công ty TNHH Duy Thành Phát',
  `company_short_name` VARCHAR(50) DEFAULT 'Duy Thành Phát',
  `address` VARCHAR(255),
  `city` VARCHAR(100),
  `phone` VARCHAR(20),
  `email` VARCHAR(100),
  `website` VARCHAR(255),
  `logo_url` VARCHAR(255),
  `favicon_url` VARCHAR(255),
  `homepage_banner` LONGTEXT,
  `about_text` LONGTEXT,
  `terms_text` LONGTEXT,
  `tax_id` VARCHAR(50),
  `business_registration` VARCHAR(50),
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: audit_log (Security & activity tracking)
-- ============================================================
CREATE TABLE IF NOT EXISTS `audit_log` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT,
  `action` VARCHAR(255),
  `details` LONGTEXT,
  `ip_address` VARCHAR(45),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  INDEX `idx_user_id` (`user_id`),
  INDEX `idx_action` (`action`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- INSERT: Default Admin User
-- ============================================================
-- Password: admin123 (Use: password_hash('admin123', PASSWORD_BCRYPT) in PHP)
INSERT INTO `users` (`username`, `password_hash`, `email`, `role`, `status`) VALUES 
('admin', '$2y$10$k1Wo7bpa7aQrgjHZQz3ww..AQjdJHJYp9v/Uzh/HvT6m7mIMsYAN2', 'admin@duythanhphat.vn', 'admin', 'active');

-- ============================================================
-- INSERT: Default Site Settings
-- ============================================================
INSERT INTO `site_settings` (
  `company_name`, 
  `company_short_name`, 
  `address`, 
  `city`, 
  `phone`, 
  `email`, 
  `website`,
  `about_text`
) VALUES (
  'Công ty TNHH Duy Thành Phát',
  'Duy Thành Phát',
  'Việt Nam',
  'TP. Hồ Chí Minh',
  '0123456789',
  'info@duythanhphat.vn',
  'https://duythanhphat.vn',
  'Công ty TNHH Duy Thành Phát là đơn vị chuyên cung cấp dịch vụ cho thuê xe ô tô tự lái với đội xe đa dạng, hiện đại và chất lượng cao.'
);

-- ============================================================
-- INSERT: Sample Cars
-- ============================================================
INSERT INTO `cars` (
  `name`, 
  `brand`, 
  `model`,
  `year`,
  `type`, 
  `price_per_day`, 
  `transmission`, 
  `fuel`, 
  `mileage`,
  `description`, 
  `main_image`, 
  `status`
) VALUES 
(
  'Toyota Vios 2024',
  'Toyota',
  'Vios',
  2024,
  '4-seat',
  500000,
  'Manual',
  'Petrol',
  5000,
  'Xe gọn gàng, tiết kiệm xăng, phù hợp di chuyển trong thành phố. An toàn, đáng tin cậy.',
  'vios-2024.jpg',
  'Available'
),
(
  'Honda Accord 2023',
  'Honda',
  'Accord',
  2023,
  '4-seat',
  750000,
  'Automatic',
  'Petrol',
  8000,
  'Xe sang trọng, an toàn cao, thích hợp cho chuyến đi dài. Nội thất êm ái.',
  'accord-2023.jpg',
  'Available'
),
(
  'Mitsubishi Outlander 2023',
  'Mitsubishi',
  'Outlander',
  2023,
  '7-seat',
  900000,
  'Automatic',
  'Petrol',
  10000,
  'SUV 7 chỗ, rộng rãi, lý tưởng cho gia đình lớn hoặc nhóm bạn.',
  'outlander-2023.jpg',
  'Available'
),
(
  'Toyota Hiace 2023',
  'Toyota',
  'Hiace',
  2023,
  'Van',
  1200000,
  'Automatic',
  'Diesel',
  12000,
  'Xe van hiện đại, chở được 7 hành khách, thoải mái và an toàn.',
  'hiace-2023.jpg',
  'Available'
),
(
  'BMW 320i 2023',
  'BMW',
  '320i',
  2023,
  'Luxury',
  1500000,
  'Automatic',
  'Petrol',
  3000,
  'Xe hạng sang, được bảo dưỡng toàn bộ, máy gầm vô cùng bền.',
  'bmw-320i-2023.jpg',
  'Available'
);

-- ============================================================
-- INDEXES for Performance
-- ============================================================
ALTER TABLE `bookings` ADD INDEX `idx_pickup_dropoff` (`pickup_date`, `dropoff_date`);
ALTER TABLE `cars` ADD FULLTEXT INDEX `ft_search` (`name`, `brand`, `description`);

-- ============================================================
-- END OF SCHEMA
-- ============================================================
