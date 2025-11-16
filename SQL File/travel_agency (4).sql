-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 16, 2025 at 10:15 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `travel_agency`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `package_id` int(11) NOT NULL,
  `package_name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `duration` varchar(20) NOT NULL,
  `travel_date` date DEFAULT NULL,
  `travelers` int(11) DEFAULT 1,
  `special_requests` text DEFAULT NULL,
  `booking_date` datetime NOT NULL,
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `package_id`, `package_name`, `price`, `duration`, `travel_date`, `travelers`, `special_requests`, `booking_date`, `status`) VALUES
(25, 23, 28, 'African Adventure', 800.00, '3 Days', '2025-11-27', 3, '', '2025-11-17 03:15:10', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `country` varchar(100) DEFAULT NULL,
  `region` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `name`, `country`, `region`, `description`, `image`) VALUES
(1, 'Cox’s Bazar', 'Bangladesh', 'Chittagone', 'Cox\'s Bazar, home to the world\'s longest natural sandy beach, is situated on the southeastern coast of Bangladesh and stands as one of the country\'s most popular tourist destinations. ', 'cox.jpg'),
(2, 'Bali', 'Indonesia', 'Asia', 'Enjoy the beautiful beaches and vibrant culture of Bali with our exclusive adventure package.', 'bali.jpg'),
(3, 'Kenya', 'East African safari', 'Asia', 'Join us for a thrilling safari adventure exploring the wildlife in Kenya’s national parks.', 'kenya.png'),
(4, 'Paris,City Light', 'Paris', 'U.K', 'Discover the romance and culture of Paris with guided tours to iconic landmarks.', 'paris.png'),
(5, 'Amazon rainforest', 'Brazil', 'U.K', 'Explore the lush Amazon rainforest with expert guides and thrilling adventures.', 'amazon.jpg'),
(6, 'Tokya ', 'Japan', 'Asia', 'Dive into Tokyo’s vibrant city life, tech, and culture with exclusive tours and events.', 'tokya.jpg'),
(7, 'Kathmandu', 'Nepal', 'Asia', 'The ultimate list of places to visit in Kathmandu including lesser known attractions, museums, temples, parks, shopping, spas & more.', 'nepal1.jpg'),
(8, 'Bangkok', 'Thailand', 'Asia', 'Bangkok dazzles with its golden temples, floating markets, and vibrant street food that dances on your taste buds. From cruising the Chao Phraya River to marveling at the Grand Palace, every moment in the city feels like a colorful adventure.', 'thailand.jpg'),
(9, 'Rome ', 'Italy', 'Asia', 'Rome enchants visitors with its timeless blend of ancient ruins, Renaissance art, and romantic piazzas. From the mighty Colosseum to tossing a coin in Trevi Fountain, every corner whispers stories of a glorious past.', 'italy.png'),
(10, 'Finland Arctic Adventure ', 'Finland', 'UK', NULL, 'finland1.jpg'),
(11, 'Bangladesh', 'Bangladesh', 'Asia', NULL, 'bangla.jpg'),
(12, 'Golden Triangle', 'India', 'Asia', NULL, 'golden.jpg'),
(13, 'vietnam', 'vietnam', 'Asia', NULL, 'vietnam.jpg'),
(14, 'Spain', 'Spain', NULL, NULL, 'spain.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `package_id` int(12) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `package_id`, `message`, `is_read`, `created_at`) VALUES
(1, 1, 2, 'New package: Kenya Safari', 0, '2025-06-22 02:08:28'),
(2, 1, 3, 'New package: Kenya Safari', 0, '2025-06-22 02:08:46'),
(3, 1, 4, 'New package: Kenya Safari', 0, '2025-06-22 02:11:13'),
(4, 1, 6, 'New package: Amazon Rainforest Expedition', 0, '2025-06-22 03:01:03'),
(5, 1, 7, 'New package: Tokya Experience', 0, '2025-06-23 01:03:15'),
(6, 1, 8, 'New package: Tokya Experience', 0, '2025-06-23 01:03:29'),
(7, 1, 9, 'New package: Kathmandu', 0, '2025-06-23 01:21:25'),
(8, 1, 10, 'New package: Kathmandu', 0, '2025-06-23 01:21:33'),
(9, 1, 11, 'New package: Dubai', 0, '2025-06-23 18:32:55'),
(10, 1, 12, 'New package: Hong Kong', 0, '2025-06-23 18:36:29'),
(11, 1, 13, 'New package: dfsdf', 0, '2025-06-23 18:40:19'),
(12, 1, 14, 'New package: fghfgh', 0, '2025-06-23 18:46:16'),
(13, 1, 15, 'New package: dfhtfh', 0, '2025-06-23 18:47:53'),
(14, 1, 16, 'New package: gsdrggs', 0, '2025-06-23 18:48:51'),
(15, 1, 17, 'New package: fdsgdfg', 0, '2025-06-23 18:52:20'),
(16, 1, 18, 'New package: Bangkok', 0, '2025-06-24 01:53:34'),
(17, 1, 19, 'New package: Bangkok', 0, '2025-06-24 01:53:46'),
(18, 1, 20, 'New package: Rome, Italy', 0, '2025-06-24 02:12:32'),
(19, 1, 22, 'New package: Spain', 0, '2025-06-28 01:58:09'),
(20, 0, 21, 'New booking by <b>Afreen</b> for package <b>Cox\'s Bazar</b>.<br>Price: ৳7000.00<br>Duration: 3<br>Type: Bangladesh ', 0, '2025-06-29 03:19:16'),
(21, 0, 21, 'New booking by <b>maya</b> for package <b>Cox\'s Bazar</b>.<br>Price: ৳7000.00<br>Duration: 3<br>Type: Bangladesh ', 1, '2025-06-29 09:40:22'),
(22, 0, 25, 'New booking by <b>maya</b> for package <b> Sreemangal, Sylhet\r\n</b>.<br>Price: ৳300.00<br>Duration: 2days,one night<br>Type: Bangladesh ', 0, '2025-06-29 10:14:17'),
(23, 0, 1, 'New booking by <b>sarmin</b> for package <b>Bali, Indonesia</b>.<br>Price: ৳117.00<br>Duration: 2days<br>Type: Popular Travel Packages', 1, '2025-06-29 11:04:44'),
(24, 0, 9, 'New booking by <b>sarmin</b> for package <b>Kathmandu</b>.<br>Price: ৳140000.00<br>Duration: 3<br>Type: Special', 0, '2025-06-29 12:14:41'),
(25, 0, 18, 'New booking by <b>Joti</b> for package <b>Bangkok</b>.<br>Price: ৳240000.00<br>Duration: 2<br>Type: Special', 1, '2025-07-02 01:29:33'),
(26, 0, 1, 'New booking by <b>hridoy</b> for package <b>Bali, Indonesia</b>.<br>Price: ৳117.00<br>Duration: 2days<br>Type: Popular Travel Packages', 1, '2025-07-02 03:19:39'),
(27, 0, 24, 'New booking by <b>hridoy</b> for package <b>Sundarban</b>.<br>Price: ৳700.00<br>Duration: 4days, 3nights<br>Type: Bangladesh ', 0, '2025-07-02 03:48:48'),
(28, 0, 6, 'New booking by <b>maya</b> for package <b>Amazon Rainforest Expedition</b>.<br>Price: ৳130000.00<br>Duration: 2<br>Type: Special', 0, '2025-09-23 01:22:28'),
(29, 0, 24, 'New booking by <b>maya</b> for package <b>Sundarban</b>.<br>Price: ৳700.00<br>Duration: 4days, 3nights<br>Type: Bangladesh ', 1, '2025-09-23 01:26:04'),
(30, 1, 29, 'New package: Himchori', 0, '2025-09-23 01:36:48'),
(31, 0, 5, 'New booking by <b>jafor</b> for package <b>Paris City Lights</b>.<br>Price: ৳2500.00<br>Duration: 3days,2nights<br>Type: Popular Travel Packages', 1, '2025-09-23 23:43:08'),
(32, 0, 5, 'New booking by <b>jafor</b> for package <b>Paris City Lights</b>.<br>Price: ৳2500.00<br>Duration: 3days,2nights<br>Type: Popular Travel Packages', 1, '2025-09-26 22:46:42'),
(33, 0, 20, 'New booking by <b>jafor</b> for package <b>Rome, Italy</b>.<br>Price: ৳180000.00<br>Duration: 3<br>Type: Popular Travel Packages', 0, '2025-09-27 03:02:20'),
(34, 0, 20, 'New booking by <b>jafor</b> for package <b>Rome, Italy</b>.<br>Price: ৳180000.00<br>Duration: 3<br>Type: Popular Travel Packages<br>Payment Method: Cash in Hand', 0, '2025-09-27 13:23:57'),
(35, 0, 20, 'New booking by <b>jafor</b> for package <b>Rome, Italy</b>.<br>Price: ৳180000.00<br>Duration: 3<br>Type: Popular Travel Packages<br>Payment Method: Cash in Hand', 1, '2025-09-27 13:24:13'),
(36, 0, 29, 'New booking by <b>jafor</b> for package <b>Himchori</b>.<br>Price: ৳1500.00<br>Duration: 2 days<br>Type: Bangladesh Tour Packages<br>Payment Method: Cash in Hand', 0, '2025-09-27 15:14:29'),
(37, 0, 28, 'New booking by <b>demo</b> for package <b>African Adventure</b>.<br>Price: ৳800.00<br>Duration: <br>Type: Seasonal<br>Payment Method: Cash in Hand', 0, '2025-11-17 03:15:10');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `package_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','cancelled','processing') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_logs`
--

CREATE TABLE `order_logs` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `action` varchar(50) NOT NULL,
  `details` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `packages`
--

CREATE TABLE `packages` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `duration` varchar(20) DEFAULT NULL,
  `package_type` varchar(50) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `location_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `packages`
--

INSERT INTO `packages` (`id`, `title`, `description`, `price`, `duration`, `package_type`, `image`, `created_at`, `location_id`) VALUES
(1, 'Bali, Indonesia', 'Enjoy the beautiful beaches and vibrant culture of Bali with our exclusive adventure package.', 117.00, '2days', 'Popular Travel Packages', 'bali.jpg\r\n', '2025-06-20 15:14:44', 1),
(3, 'Kenya Safari', 'Join us for a thrilling safari adventure exploring the wildlife in Kenya’s national parks.', 2000.00, '2', 'Popular Travel Packages', 'kenya.png', '2025-06-21 20:08:46', 3),
(5, 'Paris City Lights', 'Discover the romance and culture of Paris with guided tours to iconic landmarks.', 2500.00, '3days,2nights', 'Popular Travel Packages', 'paris.png', '2025-06-21 20:30:46', 4),
(6, 'Amazon Rainforest Expedition', 'Explore the lush Amazon rainforest with expert guides and thrilling adventures.', 130000.00, '2', 'Special', 'amazon.jpg', '2025-06-21 21:01:03', 1),
(7, 'Tokya Experience', 'Dive into Tokyo’s vibrant city life, tech, and culture with exclusive tours and events.', 250000.00, '4', 'Special', 'tokya.jpg', '2025-06-22 19:03:15', 6),
(9, 'Kathmandu', 'The ultimate list of places to visit in Kathmandu including lesser known attractions, museums, temples, parks, shopping, spas & more.', 140000.00, '3', 'Special', 'nepal1.jpg', '2025-06-22 19:21:25', 1),
(18, 'Bangkok', 'Bangkok dazzles with its golden temples, floating markets, and vibrant street food that dances on your taste buds. From cruising the Chao Phraya River to marveling at the Grand Palace, every moment in the city feels like a colorful adventure.', 240000.00, '2', 'Special', 'pkg_6859b0be0237e.jpg', '2025-06-23 19:53:34', 8),
(20, 'Rome, Italy', 'Rome enchants visitors with its timeless blend of ancient ruins, Renaissance art, and romantic piazzas. From the mighty Colosseum to tossing a coin in Trevi Fountain, every corner whispers stories of a glorious past.', 180000.00, '3', 'Popular Travel Packages', 'pkg_6859b530c8bf4.png', '2025-06-23 20:12:32', 9),
(21, 'Cox\'s Bazar', 'sfddg', 7000.00, '3', 'Bangladesh ', 'cox.jpg', '2025-06-27 10:42:56', 1),
(22, 'Spain', 'Spain offers a diverse range of travel experiences, from vibrant cities to historical sites and beautiful coastlines.', 300000.00, '4', '', 'pkg_685ef7d113507.jpg', '2025-06-27 19:58:09', 14),
(23, 'Sajek', 'Book a Sajek Valley tour from Dhaka. Explore hills, clouds, tribal culture & click amazing Sajek Valley pics and photos in its breathtaking natural beauty!', 10000.00, '3days,2nights', 'Bangladesh ', 'sajek.png', '2025-06-27 20:20:06', NULL),
(24, 'Sundarban', 'Enjoy Sundarban tour package from Dhaka for a thrilling adventure. Home of the Royal Bengal Tiger, and immerse in the biodiversity of this UNESCO World ...', 700.00, '4days, 3nights', 'Bangladesh ', 'sun.jpg', '2025-06-27 20:23:23', NULL),
(25, ' Sreemangal, Sylhet\r\n', 'Sreemangal tour package to enjoy the tea plantations, Lawachhara National Park, remote tribal villages, and much more. Check now', 300.00, '2days,one night', 'Bangladesh ', 'sree.jpg', '2025-06-27 20:30:54', NULL),
(26, 'Winter Wanderlust', 'Exclusive deals just for you!', 600.00, '7days', 'Seasonal', 'winter.png', '2025-06-27 20:55:09', NULL),
(27, 'Summer Wanderlust', 'Exclusive deals just for you!', NULL, NULL, 'Seasonal', 'summer.jpg', '2025-06-27 21:05:54', NULL),
(28, 'African Adventure', 'Exclusive deals just for you!', 800.00, NULL, 'Seasonal', 'af.jpg', '2025-06-27 21:08:25', NULL),
(29, 'Himchori', 'It is a beautiful place.', 1500.00, '2 days', 'Bangladesh Tour Packages', 'pkg_68d1a550b3656.jpg', '2025-09-22 19:36:48', 1);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_name` varchar(100) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `comment` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `f_name` varchar(100) NOT NULL,
  `l_name` varchar(100) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_email` varchar(100) NOT NULL,
  `user_pass` varchar(255) NOT NULL,
  `gender` enum('male','female','others') NOT NULL,
  `user_img` varchar(255) DEFAULT NULL,
  `user_type` varchar(100) NOT NULL DEFAULT 'user',
  `tokenCode` varchar(300) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `is_online` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user_name`, `f_name`, `l_name`, `contact`, `created_at`, `user_email`, `user_pass`, `gender`, `user_img`, `user_type`, `tokenCode`, `status`, `is_active`, `is_online`) VALUES
(3, 'admin', '', '', '', '2025-06-20 11:31:31', 'admin@gmail.com', '$2y$10$nRfiG7OCtpgzabLOzg4H6uN37KUDNmInajbtxDG0b2rm2ji.x7oQi', 'male', NULL, 'admin', '', 'active', 1, 0),
(4, 'admin', '', '', '', '2025-06-20 11:31:33', 'admin@gmail.com', '$2y$10$DS.dPnwnz.ieo6zBsBOkj.1/tj6DwWD4yw0a51SfGhJpNmvO28Pf.', 'male', NULL, 'admin', '', 'active', 1, 0),
(10, 'manager', '', '', '', '2025-06-24 20:13:07', 'manager@gmail.com', '$2y$10$1J/Pstofn7J3vVEZkuh4FOk/dFNfIxDz/4xfL5El6iupNszAdKwvK', 'male', NULL, 'admin', '', 'active', 1, 0),
(11, 'manager', '', '', '', '2025-06-24 20:13:11', 'manager@gmail.com', '$2y$10$K5MlHnPK0/L4VYwJXo7kCOuanuoj7RCYMeIuTAx.PThG8WQg7ffmu', 'male', NULL, 'admin', '', 'active', 1, 0),
(23, 'demo', 'demo', 'user', '+8800167 877979', '2025-11-16 21:12:45', 'demouser@gmail.com', '$2y$10$CQ110JyfAQBjAJQbFRrqN.A8Rtrynud1EMqMX1Bz4haeycNGukdIG', 'female', NULL, 'user', NULL, 'active', 0, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `package_id` (`package_id`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `package_id` (`package_id`);

--
-- Indexes for table `order_logs`
--
ALTER TABLE `order_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_location` (`location_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `order_logs`
--
ALTER TABLE `order_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `packages`
--
ALTER TABLE `packages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_logs`
--
ALTER TABLE `order_logs`
  ADD CONSTRAINT `order_logs_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `packages`
--
ALTER TABLE `packages`
  ADD CONSTRAINT `fk_location` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
