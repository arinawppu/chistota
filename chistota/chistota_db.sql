-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Апр 14 2026 г., 20:56
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `chistota_db`
--

-- --------------------------------------------------------

--
-- Структура таблицы `requests`
--

CREATE TABLE `requests` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `requests`
--

INSERT INTO `requests` (`id`, `name`, `phone`, `created_at`) VALUES
(1, 'арина', '+78015353535', '2026-03-18 16:55:01'),
(2, 'иван', '+78015353535', '2026-03-26 10:28:51');

-- --------------------------------------------------------

--
-- Структура таблицы `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `reviews`
--

INSERT INTO `reviews` (`id`, `name`, `rating`, `text`, `created_at`, `status`) VALUES
(1, 'Екатерина Иванова', 5, 'Чистили диван после животных. Убрали запах, пятна, диван как новый. Приехали в день обращения, очень довольна!', '2026-01-15 07:30:00', 'approved'),
(2, 'Алексей Петров', 5, 'Отдали в химчистку пуховик и пальто. Вернули идеально чистыми, пух не сбился, пятен нет. Буду обращаться.', '2026-02-03 11:20:00', 'approved'),
(3, 'Мария Смирнова', 4, 'Заказывала чистку ковролина на даче. Приехали, почистили на месте. Ковролин стал чистым, пятна от черники ушли. Спасибо!', '2026-01-25 06:15:00', 'approved'),
(4, 'Дмитрий Соколов', 5, 'Чистили угловой диван после ремонта — была пыль, пятна от краски. Всё отмыли, диван как новый. Очень пунктуальные ребята.', '2026-02-10 13:45:00', 'approved'),
(5, 'Дарья', 5, 'Почистили диван от шерсти животных, диван стал как новенький!!!', '2026-03-26 10:46:13', 'approved'),
(6, 'Анна', 5, 'Все супер', '2026-04-08 20:35:02', 'pending');

-- --------------------------------------------------------

--
-- Структура таблицы `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` varchar(100) DEFAULT NULL,
  `category` varchar(50) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `services`
--

INSERT INTO `services` (`id`, `name`, `description`, `price`, `category`, `image_path`, `created_at`) VALUES
(1, 'Химчистка дивана', 'Прямые и угловые диваны, любые ткани', 'от 1990 ₽', 'furniture', 'images/hd.jpg', '2026-03-18 17:06:35'),
(2, 'Химчистка кресла', 'Компьютерные кресла, кресла-качалки', 'от 990 ₽', 'furniture', 'images/hc.jpg', '2026-03-18 17:06:35'),
(3, 'Химчистка матраса', 'Односпальные и двуспальные матрасы', 'от 1490 ₽', 'furniture', 'images/hm.png', '2026-03-18 17:06:35'),
(4, 'Чистка ковра', 'Ковры любых размеров и материалов', 'от 250 ₽/м²', 'carpets', 'images/hco.jpg', '2026-03-18 17:06:35'),
(5, 'Чистка ковролина', 'Ковролин в квартирах и офисах', 'от 200 ₽/м²', 'carpets', 'images/hk.jpg', '2026-03-18 17:06:35'),
(6, 'Чистка паласа', 'Паласы, дорожки, половики', 'от 250 ₽/м²', 'carpets', 'images/hko.jpg', '2026-03-18 17:06:35'),
(7, 'Химчистка пуховика', 'Пуховики, куртки, парки', 'от 990 ₽', 'clothes', 'images/hpu.jpg', '2026-03-18 17:06:35'),
(8, 'Химчистка пальто', 'Кашемир, шерсть, драп', 'от 1290 ₽', 'clothes', 'images/hp.jpg', '2026-03-18 17:06:35'),
(9, 'Химчистка платья', 'Вечерние, свадебные, повседневные', 'от 590 ₽', 'clothes', 'images/hpl.jpg', '2026-03-18 17:06:35'),
(10, 'Уборка после потопа', 'Просушка, дезинфекция, удаление запаха', 'индивидуально', 'special', 'images/po.jpg', '2026-03-18 17:06:35'),
(11, 'Удаление сложных пятен', 'Краска, вино, жир, кофе', 'от 500 ₽', 'special', 'images/vi.jpg', '2026-03-18 17:06:35'),
(12, 'Дезинфекция', 'Уничтожение бактерий и грибка', 'от 1000 ₽', 'special', 'images/dez.jpeg', '2026-03-18 17:06:35');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
