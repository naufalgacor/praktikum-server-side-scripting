-- =====================================================
-- Coffee Shop Database Setup for Laragon
-- Database: juno_db
-- =====================================================

-- Create Database
CREATE DATABASE IF NOT EXISTS `juno_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Use the database
USE `juno_db`;

-- Create coffee_menu table
CREATE TABLE IF NOT EXISTS `coffee_menu` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `description` TEXT NOT NULL,
    `price` DECIMAL(10, 2) NOT NULL,
    `category` VARCHAR(100) NOT NULL,
    `image` VARCHAR(255),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_category` (`category`),
    INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample data
INSERT INTO `coffee_menu` (`name`, `description`, `price`, `category`, `image`) VALUES
('Espresso', 'Strong and bold Italian coffee shot', 25000, 'hot', '☕'),
('Cappuccino', 'Espresso with steamed milk and foam', 35000, 'hot', '🎂'),
('Latte', 'Smooth espresso with plenty of steamed milk', 40000, 'hot', '🥛'),
('Americano', 'Espresso shots topped with hot water', 30000, 'hot', '☕'),
('Cold Brew', 'Smooth cold coffee brewed overnight', 35000, 'cold', '🧊'),
('Iced Latte', 'Chilled latte with ice cubes', 38000, 'cold', '🥶'),
('Caramel Macchiato', 'Espresso with caramel syrup and milk', 45000, 'hot', '🍮'),
('Mocha', 'Espresso with chocolate and milk', 42000, 'hot', '🍫'),
('Affogato', 'Vanilla ice cream topped with hot espresso', 38000, 'dessert', '🍦'),
('Frappuccino', 'Iced blended coffee drink', 48000, 'cold', '🧋');

-- Display confirmation
SELECT 'Database juno_db dan tabel coffee_menu berhasil dibuat!' AS Status;
SELECT COUNT(*) AS 'Total Menu Items' FROM `coffee_menu`;
