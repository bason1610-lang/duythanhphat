-- Database creation and table setup for Duy Thành Phát Car Rental
-- PHP 8.2 Compatible - Use with MySQL/MariaDB

-- Create Database
CREATE DATABASE IF NOT EXISTS `duythanhphat_db`;
USE `duythanhphat_db`;

-- Table: users (Admin credentials)
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: cars (Vehicle information)
CREATE TABLE IF NOT EXISTS `cars` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `brand` VARCHAR(50) NOT NULL,
  `type` ENUM('4-seat', '7-seat', 'SUV', 'Van', 'Luxury') NOT NULL,
  `price_per_day` DECIMAL(10, 2) NOT NULL,
  `transmission` ENUM('Manual', 'Automatic') NOT NULL,
  `fuel` ENUM('Petrol', 'Diesel', 'Electric', 'Hybrid') NOT NULL,
  `description` LONGTEXT,
  `main_image` VARCHAR(255),
  `status` ENUM('Available', 'Unavailable', 'Maintenance') DEFAULT 'Available',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: bookings (Customer booking requests)
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `car_id` INT NOT NULL,
  `customer_name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `pickup_date` DATE NOT NULL,
  `dropoff_date` DATE NOT NULL,
  `total_price` DECIMAL(10, 2) NOT NULL,
  `status` ENUM('Pending', 'Confirmed', 'Done', 'Cancelled') DEFAULT 'Pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`car_id`) REFERENCES `cars`(`id`) ON DELETE CASCADE,
  INDEX `idx_status` (`status`),
  INDEX `idx_car_id` (`car_id`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: site_settings (Company information)
CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `company_name` VARCHAR(100) DEFAULT 'Công ty TNHH Duy Thành Phát',
  `address` VARCHAR(255),
  `phone` VARCHAR(20),
  `email` VARCHAR(100),
  `logo_url` VARCHAR(255),
  `homepage_text` LONGTEXT,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (username: admin, password: admin123)
INSERT INTO `users` (`username`, `password_hash`, `email`) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@duythanhphat.vn');

-- Insert default site settings
INSERT INTO `site_settings` (`company_name`, `address`, `phone`, `email`, `homepage_text`) VALUES 
('Công ty TNHH Duy Thành Phát', 'Việt Nam', '0123456789', 'info@duythanhphat.vn', 'Cho thuê xe ô tô tự lái uy tín, giá rẻ và chất lượng cao');

-- Insert sample cars
INSERT INTO `cars` (`name`, `brand`, `type`, `price_per_day`, `transmission`, `fuel`, `description`, `main_image`, `status`) VALUES 
('Toyota Vios 2023', 'Toyota', '4-seat', 500000, 'Manual', 'Petrol', 'Xe gọn gàng, tiết kiệm xăng, phù hợp di chuyển trong thành phố', 'car1.jpg', 'Available'),
('Honda Accord 2023', 'Honda', '4-seat', 750000, 'Automatic', 'Petrol', 'Xe sang trọng, an toàn cao, thích hợp cho chuyến đi dài', 'car2.jpg', 'Available'),
('Mitsubishi Outlander 2022', 'Mitsubishi', '7-seat', 900000, 'Automatic', 'Petrol', 'SUV 7 chỗ, rộng rãi, lý tưởng cho gia đình lớn', 'car3.jpg', 'Available'),
('Toyota Hiace 2023', 'Toyota', '7-seat', 1200000, 'Automatic', 'Diesel', 'Xe van hiện đại, chở được 7 hành khách, thoải mái', 'car4.jpg', 'Available'),
('BMW 320i 2023', 'BMW', 'Luxury', 1500000, 'Automatic', 'Petrol', 'Xe hạng sang, được bảo dưỡng toàn bộ, máy gầm vô cùng bền', 'car5.jpg', 'Available');

-- Set correct permissions on uploads folder (if needed)
COMMIT;
