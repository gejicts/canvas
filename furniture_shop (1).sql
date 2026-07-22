-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Апр 22 2025 г., 19:39
-- Версия сервера: 8.0.19
-- Версия PHP: 7.1.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `furniture_shop`
--

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,0) NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image`, `category`) VALUES
(2, 'Шкаф белый', '15000', '../img/card1.svg', 'шкафы'),
(3, 'Кресло кожаное голубое', '25000', '../img/chairBlue.svg', 'кресла'),
(4, 'Кресло замшевое коричневое', '45000', '../img/chairBrown.svg', 'кресла'),
(5, 'Кресло барное красное', '8000', '../img/chairRed.svg', 'кресла'),
(6, 'Шкаф большой черный', '60000', '../img/closetBlack.svg', 'шкафы'),
(7, 'Тумба с черными ящиками', '50000', '../img/pedestalBlack.svg', 'тумбы'),
(8, 'Диван двуместный зеленый', '12000', '../img/sofaGreen.svg', 'диваны'),
(9, 'Кофейный столик коричневый', '12000', '../img/tableBrown.svg', 'столы'),
(10, 'Диван двуместный деревяный', '4999', '../img/sofaTree.svg', 'диваны');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('user','admin') COLLATE utf8mb4_unicode_ci DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `password`, `email`, `role`) VALUES
(1, '$2y$10$YOUR_HASHED_PASSWORD', 'admin@example.com', 'admin'),
(2, '$2y$10$iHWLi2tJ85GAK3IEpZB9ZuqjxB6iHEBkQCGmUgh8.5TKNKSGv6rlS', 'eatba@gmail.com', 'user'),
(3, '$2y$10$6sn06N190CsCWTAKugKgCOmrm5dHoOWPduPVFJ3KwuHSL8eNai1UG', 'qwe@gmail.com', 'user'),
(6, '$2y$10$nAT.hpK570l3gv50L8CiXuPpBykWddctytE6bmC0lvjf9gpixFgYy', 'adevaq@gmail.com', 'user'),
(7, '$2y$10$G9KFkPr4.LtXK72kypT/gulJZgb4Wjgv78WpPxujdPcDpPG76cRZC', 'bkjsbkjsdjv@gmail', 'user'),
(8, '$2y$10$zBKgMqZERsLEvuHY7p6lY.q2.oUKkmF/n2j7qIex0VNF/aIaimFQm', 'eva@icloud.com', 'user'),
(9, '$2y$10$Tkh5cb6tuMrvWQUPJsuLM.hmvoXSN5uCw9IOXZC1Dj90Uat.e3.Cq', 's@d', 'user'),
(10, '$2y$10$okVzKKdDhE5SqBKaBPA5NewW0aW/zCwuF1EkYA3rU7Zh5L1FgDsx2', 'example@gmail.com', 'user'),
(11, '$2y$10$zLgTbV6cLXOPaAiKgS2tJOQSWjyFSKmvYFWHStwrSKvoqC68mTwW2', 'werwer@gmail.com', 'user'),
(12, '$2y$10$QoQx7l7VcPBdDNPA778VFuxhMG7rKEELpzaODByCuc5QeN9j7RFoa', 'shbefsheb@gmail.com', 'user'),
(13, '$2y$10$jxiPM16DPMlSAMWUK3E2je9mFnUTbgQXwkSBJ0trCyMyIy0VEEeSy', 'fvdfs@gmail.com', 'user');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
