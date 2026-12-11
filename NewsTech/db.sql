-- Database: newstech
CREATE DATABASE IF NOT EXISTS `newstech` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `newstech`;

-- Table structure for table `users`
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `admins`
DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `news`
DROP TABLE IF EXISTS `news`;
CREATE TABLE `news` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200) NOT NULL,
  `content` TEXT NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default admin user (username: admin, password: admin123)
-- Hash generated using PHP's password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$eA8jO8g.tYQ7gP0yU45NReF0vC9.o57hM0n8E/x6J47I.gPvyvFhy');

-- Initial sample news articles
INSERT INTO `news` (`id`, `title`, `content`, `image`, `created_at`) VALUES
(1, 'City Launches New Green Park', 'The city has opened a new green park for all residents.
It covers ten acres and has walking paths and play areas.
More than 500 trees were planted during the construction.
Local families visited the park in large numbers on opening day.
The mayor said more parks will be built across the city next year.', 'news1.png', NOW()),
(2, 'Schools Begin Free Coding Classes', 'Public schools have started free coding classes for students.
The classes are open to children from grade six to grade ten.
Trained teachers will guide students through simple projects.
Parents have welcomed the new program with great excitement.
Officials hope to teach over two thousand students this year.', 'news2.png', NOW());
