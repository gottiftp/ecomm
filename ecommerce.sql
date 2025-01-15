-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Värd: 127.0.0.1
-- Tid vid skapande: 26 dec 2024 kl 23:42
-- Serverversion: 10.4.32-MariaDB
-- PHP-version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Databas: `ecommerce`
--

-- --------------------------------------------------------

--
-- Tabellstruktur `admin_users`
--

CREATE TABLE `admin_users` (
  `id` tinyint(11) NOT NULL,
  `username` varchar(40) NOT NULL,
  `password_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumpning av Data i tabell `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password_hash`) VALUES
(1, 'admin', '$2y$10$Nipl7c0o/zgGQWMfv19XD.AhIpV.w5iL4XZ8AaXHrYGBjIOibbfO6');

-- --------------------------------------------------------

--
-- Tabellstruktur `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumpning av Data i tabell `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `quantity`, `created_at`, `updated_at`) VALUES
(2, 1, 3, 10, '2024-12-26 12:27:12', '2024-12-26 12:27:12');

-- --------------------------------------------------------

--
-- Tabellstruktur `offers`
--

CREATE TABLE `offers` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `discount` decimal(5,2) NOT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumpning av Data i tabell `offers`
--

INSERT INTO `offers` (`id`, `title`, `description`, `discount`, `user_id`) VALUES
(1, '20% Rabatt på Mugg', 'Erbjudande för alla kunder på våra fina kaffemuggar!', 20.00, NULL),
(2, 'Exklusiv rabatt för Pontus', '30% rabatt på jackor för Pontus!', 30.00, 1),
(3, '15% Rabatt på Mössa', 'Rabatt för alla kunder på våra varma mössor.', 15.00, NULL),
(4, '23', 'De 23', 23.00, 6),
(5, 'Grattis!', 'Nästan gratis!', 99.00, 2);

-- --------------------------------------------------------

--
-- Tabellstruktur `orders`
--

CREATE TABLE `orders` (
  `id` mediumint(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','shipped','delivered') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumpning av Data i tabell `orders`
--

INSERT INTO `orders` (`id`, `customer_id`, `product_id`, `quantity`, `order_date`, `status`) VALUES
(7, 1, 1, 2, '2024-11-01 09:30:00', 'pending'),
(8, 2, 2, 1, '2024-11-02 14:45:00', 'pending'),
(9, 1, 3, 3, '2024-11-03 07:20:00', 'shipped'),
(10, 2, 1, 4, '2024-11-04 11:10:00', 'shipped'),
(11, 1, 2, 1, '2024-11-05 16:30:00', 'pending'),
(13, 6, 4, 222, '2024-12-25 14:35:20', 'shipped'),
(14, 5, 6, 3, '2024-12-25 15:14:06', 'shipped'),
(15, 9, 4, 22, '2024-12-25 15:14:18', 'shipped'),
(16, 1, 2, 13, '2024-12-26 12:24:02', 'pending');

-- --------------------------------------------------------

--
-- Tabellstruktur `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `product_name` varchar(40) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `stock` mediumint(11) DEFAULT 0,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumpning av Data i tabell `products`
--

INSERT INTO `products` (`id`, `product_name`, `price`, `description`, `stock`, `image_url`) VALUES
(1, 'Mugg', 199.99, 'En fin kaffenugg!', 10, './resources/mugg.jpg'),
(2, 'Tröja', 299.99, 'En tröja för herrar', 20, './resources/tröja.jpg'),
(3, 'Mössa', 149.99, 'En mössa för lite kallare dagar!', 15, './resources/mössa.jpg'),
(4, 'Jacka', 499.99, 'Perfekt för vintern!', 30, './resources/jacka.jpg'),
(5, 'Vantar', 129.99, 'Värm din kalla händer', 50, './resources/vantar.jpg'),
(6, 'Raggsockor', 249.99, 'Och dina fötter!', 25, './resources/sockor.jpg');

-- --------------------------------------------------------

--
-- Tabellstruktur `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `adress` text DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumpning av Data i tabell `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `adress`, `profile_picture`) VALUES
(1, 'Pontus Lidman', 'zyxarn123@gmail.com', '$2y$10$AMoAW.4XnQgylEh3oKt3Le0ZG6wn7UZf31blzRUG69VHxhlfRlkcS', 'giga 1337', 'uploads/1.jpg'),
(2, 'Chalmers', 'fultjack1312@proton.me', '', 'gargasgata 1111', NULL),
(5, 'bing bong', 'garga@garga.com', '', 'leandoer street 123', NULL),
(6, '&lt;?php system($_REQUEST[&#039;cmd&#039;]); ?&gt;', 'asd@add.com', '', 'gargamel', NULL),
(7, 'Gagnef Frank', 'osrzdmof@lemkmail.com', '', 'gargasgata 1234', NULL),
(8, 'Jonas Larsson', 'jonas.larsson@hotmaill.se', '', 'gargasgata 789', NULL),
(9, 'Trapland Pat', 'hihi@hotmail.com', '', '123123', NULL),
(10, 'franko', '12456@xn--aslg-8qa.com', '', 'beanZ 444', NULL);

--
-- Index för dumpade tabeller
--

--
-- Index för tabell `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Index för tabell `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Index för tabell `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index för tabell `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Index för tabell `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Index för tabell `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT för dumpade tabeller
--

--
-- AUTO_INCREMENT för tabell `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` tinyint(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT för tabell `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT för tabell `offers`
--
ALTER TABLE `offers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT för tabell `orders`
--
ALTER TABLE `orders`
  MODIFY `id` mediumint(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT för tabell `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT för tabell `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Restriktioner för dumpade tabeller
--

--
-- Restriktioner för tabell `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Restriktioner för tabell `offers`
--
ALTER TABLE `offers`
  ADD CONSTRAINT `offers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Restriktioner för tabell `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
