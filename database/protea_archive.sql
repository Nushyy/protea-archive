-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 13, 2026 at 09:15 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `protea_archive`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`cart_id`, `user_id`, `product_id`, `quantity`, `created_at`) VALUES
(14, 3, 4, 1, '2026-06-11 08:42:18');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`) VALUES
(1, 'Dresses'),
(2, 'Tops'),
(3, 'Jeans'),
(4, 'Jackets'),
(5, 'Skirts'),
(6, 'Shoes'),
(7, 'Accessories'),
(8, 'Bags'),
(9, 'Activewear'),
(10, 'Swimwear'),
(11, 'Sleepwear'),
(12, 'Vintage');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `buyer_id` int(11) NOT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `order_status` varchar(50) DEFAULT 'Pending',
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `delivery_address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `payment_status` enum('pending','paid') DEFAULT 'pending',
  `delivery_method` varchar(50) DEFAULT NULL,
  `pickup_location` varchar(255) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `tracking_number` varchar(100) DEFAULT NULL,
  `cancel_request` enum('none','requested','approved','rejected') DEFAULT 'none'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `buyer_id`, `total_price`, `order_status`, `order_date`, `delivery_address`, `phone`, `payment_status`, `delivery_method`, `pickup_location`, `payment_method`, `tracking_number`, `cancel_request`) VALUES
(6, 3, 90.89, 'Processing', '2026-06-10 23:59:23', 'Pickup', '0315815972', 'paid', 'pickup', 'Protea Stellenbosch Hub - Stellenbosch', NULL, NULL, 'none');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `seller_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `product_id`, `seller_id`, `quantity`, `price`) VALUES
(6, 6, 3, 2, 1, 90.89);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `transaction_reference` varchar(100) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `payment_status` enum('Pending','Paid','Failed') DEFAULT 'Pending',
  `paid_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `order_id`, `payment_method`, `transaction_reference`, `amount`, `payment_status`, `paid_at`) VALUES
(1, 4, 'card', 'TXN811295', 67.59, 'Paid', NULL),
(2, 6, 'card', 'TXN673001', 90.89, 'Paid', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pickup_locations`
--

CREATE TABLE `pickup_locations` (
  `pickup_id` int(11) NOT NULL,
  `city` varchar(100) DEFAULT NULL,
  `province` varchar(100) DEFAULT NULL,
  `location_name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pickup_locations`
--

INSERT INTO `pickup_locations` (`pickup_id`, `city`, `province`, `location_name`) VALUES
(1, 'Johannesburg', 'Gauteng', 'Protea Sandton Hub'),
(2, 'Johannesburg', 'Gauteng', 'Protea Rosebank Hub'),
(3, 'Midrand', 'Gauteng', 'Protea Midrand Hub'),
(4, 'Pretoria', 'Gauteng', 'Protea Hatfield Hub'),
(5, 'Pretoria', 'Gauteng', 'Protea Menlyn Hub'),
(6, 'Centurion', 'Gauteng', 'Protea Centurion Hub'),
(7, 'Soweto', 'Gauteng', 'Protea Soweto Hub'),
(8, 'Cape Town', 'Western Cape', 'Protea Cape Town CBD Hub'),
(9, 'Cape Town', 'Western Cape', 'Protea Canal Walk Hub'),
(10, 'Stellenbosch', 'Western Cape', 'Protea Stellenbosch Hub'),
(11, 'Paarl', 'Western Cape', 'Protea Paarl Hub'),
(12, 'George', 'Western Cape', 'Protea George Hub'),
(13, 'Durban', 'KwaZulu-Natal', 'Protea Durban Central Hub'),
(14, 'Durban', 'KwaZulu-Natal', 'Protea Umhlanga Hub'),
(15, 'Pietermaritzburg', 'KwaZulu-Natal', 'Protea PMB Hub'),
(16, 'Richards Bay', 'KwaZulu-Natal', 'Protea Richards Bay Hub'),
(17, 'Gqeberha', 'Eastern Cape', 'Protea Gqeberha Hub'),
(18, 'East London', 'Eastern Cape', 'Protea East London Hub'),
(19, 'Mthatha', 'Eastern Cape', 'Protea Mthatha Hub'),
(20, 'Bloemfontein', 'Free State', 'Protea Bloemfontein Hub'),
(21, 'Welkom', 'Free State', 'Protea Welkom Hub'),
(22, 'Polokwane', 'Limpopo', 'Protea Polokwane Hub'),
(23, 'Thohoyandou', 'Limpopo', 'Protea Thohoyandou Hub'),
(24, 'Nelspruit', 'Mpumalanga', 'Protea Nelspruit Hub'),
(25, 'Emalahleni', 'Mpumalanga', 'Protea Emalahleni Hub'),
(26, 'Rustenburg', 'North West', 'Protea Rustenburg Hub'),
(27, 'Mahikeng', 'North West', 'Protea Mahikeng Hub'),
(28, 'Kimberley', 'Northern Cape', 'Protea Kimberley Hub'),
(29, 'Upington', 'Northern Cape', 'Protea Upington Hub');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `size` varchar(20) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `product_image` varchar(255) DEFAULT NULL,
  `stock` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `product_condition` enum('New','Like New','Good','Fair') DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `status` enum('available','sold','inactive') DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `seller_id`, `product_name`, `description`, `category`, `size`, `color`, `price`, `product_image`, `stock`, `created_at`, `product_condition`, `category_id`, `status`) VALUES
(2, 2, 'cream flower detail long sleeve', 'cream cotton chiffon long sleeve with flower detail and rose lace', NULL, 'M', '#e9dbc8,#e9dbc8,#e9dbc8', 67.59, 'beeded chiffon long sleeve.jpg', 0, '2026-05-15 19:12:37', 'Fair', 2, 'available'),
(3, 2, 'floral cami', 'floral, rose print chiffon cami with ribbon detail', NULL, 'S', '#ddd8cf,#9a3232,#e4b9c4', 90.89, 'chiffon floral cami.jpg', 1, '2026-05-25 20:43:33', 'Like New', 2, 'available'),
(4, 6, 'green medi dress', 'green cotton & mesh medi halter dress with scrunch side flower bead detail', NULL, 'M', '#006149,#25d448,#8eec94', 64.39, 'cotton mesh medi dress.jpg', 1, '2026-06-10 21:31:13', 'Good', 1, 'available'),
(5, 6, 'denim fabric bootleg', 'blue denim cut-out bootleg with pink cotton embroidered fabric and side lace-up detail', NULL, 'L', '#9abad6,#d7a3ab,#af8888', 211.75, 'denim cotton bootleg.jpg', 1, '2026-06-11 00:05:57', 'New', 3, 'available');

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `rating_id` int(11) NOT NULL,
  `buyer_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `review` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`) VALUES
(1, 'admin'),
(2, 'seller'),
(3, 'buyer');

-- --------------------------------------------------------

--
-- Table structure for table `seller_verifications`
--

CREATE TABLE `seller_verifications` (
  `verification_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `id_number` varchar(20) DEFAULT NULL,
  `id_document` varchar(255) DEFAULT NULL,
  `selfie_image` varchar(255) DEFAULT NULL,
  `verification_status` varchar(50) DEFAULT 'Pending',
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seller_verifications`
--

INSERT INTO `seller_verifications` (`verification_id`, `seller_id`, `id_number`, `id_document`, `selfie_image`, `verification_status`, `submitted_at`) VALUES
(1, 2, '9001011234087', 'ID card placeholder.png', 'stock img Naledi.jpg', 'approved', '2026-05-26 00:26:22'),
(2, 6, '0602140459184', 'ID card placeholder.png', 'stock img Elze.jpg', 'approved', '2026-06-10 21:35:53');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `verified` tinyint(1) DEFAULT 0,
  `role_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `password`, `phone`, `profile_image`, `verified`, `role_id`, `created_at`) VALUES
(1, 'Site Administrator', 'admin@protea.co.za', '$2y$10$hG/cJei63Um4mvZS.zvaeulonA4tlU2SPqY3fNwH99U2XKaRV9nAG', NULL, NULL, 1, 1, '2026-05-13 22:48:41'),
(2, 'Naledi Grobler', 'seller@protea.co.za', '$2y$10$wkpNodPvlW.t8JDNo7WeIeKzeAvBFcchyfvqb3NLiniVhIhKBl5M2', '0793897651', '1781124966_stock img Naledi.jpg', 1, 2, '2026-05-13 22:49:55'),
(3, 'Ayanda Jobb', 'buyer@protea.co.za', '$2y$10$lRUT2b3Am1sqA3vjMGREzON8uYB5HQvvDZ06Rel1ikRZma8Z2QY5m', '0315815972', '1781123357_stock img Ayanda.webp', 1, 3, '2026-05-13 22:50:28'),
(4, 'Sarah Francis', 'sfrancis7@gloople.com', '$2y$10$.Uufbg5UWm3Gs7TZ4KKJMeCrBrWR6DvMRnEqvgCttuoKtDAW74Xxa', '0723726595', NULL, 0, 3, '2026-05-13 23:16:12'),
(5, 'Jaque Morudi', 'jackeem12@gloople.com', '$2y$10$/MM4gQCNm4Qed/3hJiNZI.e3A/FrZ7cABU9cNRaXmKRBQV/TAIXmG', '0604216833', NULL, 0, 3, '2026-05-13 23:24:53'),
(6, 'Elze Knightleigh', 'seller2@protea.co.za', '$2y$10$bNtqyKvNVmYWa9BVZxYbZOzGuFSETO4gziE/YlYsuqFpxlFPwjc/2', '0623495718', '', 1, 2, '2026-06-10 21:25:46');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `wishlist_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`wishlist_id`, `user_id`, `product_id`, `created_at`) VALUES
(5, 3, 2, '2026-05-28 00:43:54'),
(7, 1, 3, '2026-06-05 20:19:30');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD UNIQUE KEY `unique_cart` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `buyer_id` (`buyer_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`);

--
-- Indexes for table `pickup_locations`
--
ALTER TABLE `pickup_locations`
  ADD PRIMARY KEY (`pickup_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `seller_id` (`seller_id`),
  ADD KEY `fk_category` (`category_id`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`rating_id`),
  ADD KEY `buyer_id` (`buyer_id`),
  ADD KEY `seller_id` (`seller_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`);

--
-- Indexes for table `seller_verifications`
--
ALTER TABLE `seller_verifications`
  ADD PRIMARY KEY (`verification_id`),
  ADD KEY `seller_id` (`seller_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`wishlist_id`),
  ADD UNIQUE KEY `unique_wishlist` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pickup_locations`
--
ALTER TABLE `pickup_locations`
  MODIFY `pickup_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `rating_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `seller_verifications`
--
ALTER TABLE `seller_verifications`
  MODIFY `verification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `wishlist_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`),
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`seller_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `ratings_ibfk_1` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `ratings_ibfk_2` FOREIGN KEY (`seller_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `seller_verifications`
--
ALTER TABLE `seller_verifications`
  ADD CONSTRAINT `seller_verifications_ibfk_1` FOREIGN KEY (`seller_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`);

--
-- Constraints for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlist_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
