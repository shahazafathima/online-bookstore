-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 27, 2025 at 04:24 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bookstore`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(8,2) NOT NULL DEFAULT 0.00,
  `cover` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `category` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `description`, `price`, `cover`, `created_at`, `category`, `image`) VALUES
(1, 'The Little Prince', 'Antoine de Saint-Exupéry', 'A classic tale', 199.00, '', '2025-10-20 06:49:19', 'Fiction', 'little_prince.jpg'),
(2, 'Clean Code', 'Robert C. Martin', 'A Handbook of Agile Software Craftsmanship', 999.00, '', '2025-10-20 06:49:19', 'Biography', 'clean_code2.jpg'),
(3, 'Inferno', 'Dan Brown', 'A mystery thriller novel.', 399.00, NULL, '2025-10-20 08:16:47', 'Fiction', 'inferno.jpg'),
(4, 'Sapiens: A Brief History of Humankind', 'Yuval Noah Harari', 'An exploration of the history and evolution of humans from ancient ancestors to modern society.', 499.00, NULL, '2025-10-20 08:30:53', 'Nonfiction', 'sapiens.jpg'),
(5, 'Atomic Habits', 'James Clear', 'A powerful guide on how small habits can lead to remarkable results.', 399.00, NULL, '2025-10-20 08:30:53', 'Nonfiction', 'atomic_habits.jpg'),
(6, 'Dracula', 'Bram Stoker', 'A gothic horror classic following Count Dracula’s attempt to move from Transylvania to England.', 349.00, NULL, '2025-10-20 08:30:53', 'Horror', 'dracula.jpg'),
(7, 'The Shining', 'Stephen King', 'A psychological horror novel about a family trapped in a haunted hotel.', 499.00, NULL, '2025-10-20 08:30:53', 'Horror', 'the_shining.jpg'),
(8, 'Pride and Prejudice', 'Jane Austen', 'A timeless romance exploring love, class, and social expectations in 19th century England.', 299.00, NULL, '2025-10-20 08:30:53', 'Romance', 'pride_prejudice.jpg'),
(9, 'The Notebook', 'Nicholas Sparks', 'A heartfelt love story about passion, memory, and enduring love.', 399.00, NULL, '2025-10-20 08:30:53', 'Romance', 'the_notebook.jpg'),
(10, 'Milk and Honey', 'Rupi Kaur', 'A collection of poetry and prose about survival, love, loss, and femininity.', 299.00, NULL, '2025-10-20 08:30:53', 'Poetry', 'milk_and_honey.jpg'),
(11, 'The Sun and Her Flowers', 'Rupi Kaur', 'A vibrant and transcendent journey about growth and healing.', 349.00, NULL, '2025-10-20 08:30:53', 'Poetry', 'sun_and_her_flowers.jpg'),
(12, 'Clean Code', 'Robert C. Martin', 'A handbook of agile software craftsmanship focused on writing readable, maintainable code.', 599.00, NULL, '2025-10-20 08:30:53', 'Programming', 'clean_code.jpg'),
(13, 'The Pragmatic Programmer', 'Andrew Hunt & David Thomas', 'A classic book on becoming a better, more efficient programmer.', 549.00, NULL, '2025-10-20 08:30:53', 'Programming', 'pragmatic_programmer.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total` decimal(9,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `created_at`) VALUES
(1, 2, 698.00, '2025-10-20 08:32:01'),
(2, 2, 5988.00, '2025-10-20 09:31:04'),
(3, 2, 399.00, '2025-10-20 09:42:00'),
(4, 2, 999.00, '2025-10-20 10:02:33');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `price` decimal(8,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `book_id`, `qty`, `price`) VALUES
(1, 1, 1, 1, 199.00),
(2, 1, 4, 1, 499.00),
(3, 2, 4, 12, 499.00),
(4, 3, 5, 1, 399.00),
(5, 4, 2, 1, 999.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_admin` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `is_admin`, `created_at`) VALUES
(1, 'Admin', 'admin@example.com', 'REPLACE_ME_HASH', 1, '2025-10-20 06:49:19'),
(2, 'shahaza', 'shahaza@gmail.com', '$2y$10$I4cHfwx13kSAWj9wAtzjUO7u963ITcnmqJTSDISzVOUTFQHqwsaX.', 0, '2025-10-20 07:47:48'),
(3, 'dscs', 'sdd@gmail.com', '$2y$10$ZlTFKNBBQicn8XhAMUNgjeg93PPKvNwsBjiDruaEmc4OfHEdNl.sW', 0, '2025-10-20 10:14:46'),
(4, 'Nandana R P', 'nandanarp2004@gmail.com', '$2y$10$m8CKDoFCYJruwzexC6MI7eO8shTVy.kC1nro09fmngG9t4n2pTxp2', 0, '2025-10-23 03:44:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
