-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Хост: mysql-8.4
-- Время создания: Янв 19 2026 г., 20:23
-- Версия сервера: 8.4.6
-- Версия PHP: 8.4.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `coffee-api`
--

-- --------------------------------------------------------

--
-- Структура таблицы `attributes`
--

CREATE TABLE `attributes` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `attributes`
--

INSERT INTO `attributes` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'молоко', '2026-01-15 10:46:28', '2026-01-15 10:46:28'),
(2, 'сливки', '2026-01-15 10:46:28', '2026-01-15 10:46:28');

-- --------------------------------------------------------

--
-- Структура таблицы `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `clients`
--

CREATE TABLE `clients` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remark` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `clients`
--

INSERT INTO `clients` (`id`, `name`, `email`, `address`, `phone`, `remark`, `created_at`, `updated_at`) VALUES
(1, 'Иванов Иван', 'ivan@test.ru', 'Москва', '+79991234567', 'VIP', '2026-01-14 00:13:54', '2026-01-14 00:13:54'),
(2, 'Петров Петр Сергеевич', 'petrov@test.ru', 'СПб', '+79990001122', '', '2026-01-14 00:13:54', '2026-01-14 00:13:54'),
(3, 'Иванов Иван', 'ivan1@test.ru', 'Москва', '+79991234567', 'VIP', '2026-01-15 06:13:55', '2026-01-15 06:13:55'),
(4, 'Петров Петр Сергеевич', 'petrov1@test.ru', 'СПб', '+79990001122', '', '2026-01-15 06:13:55', '2026-01-15 06:13:55');

-- --------------------------------------------------------

--
-- Структура таблицы `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '0001_01_01_000002_create_jobs_table', 1),
(3, '2026_01_13_161216_create_roles_table', 1),
(4, '2026_01_13_171450_create_products_table', 1),
(5, '2026_01_13_171943_create_attributes_table', 1),
(6, '2026_01_13_171948_create_product_attributes_table', 1),
(7, '2026_01_13_190445_create_clients_table', 1),
(8, '2026_01_14_044856_create_personal_access_tokens_table', 1),
(9, '2026_01_14_044857_create_users_table', 1),
(10, '2026_01_14_051042_create_orders_table', 1),
(11, '2026_01_14_051051_create_order_items_table', 1);

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `client_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `total_amount` double NOT NULL DEFAULT '0',
  `status` enum('Новый','Отгрузка','Доставка','Выдан','Отменен') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Новый',
  `shipped_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id`, `order_id`, `client_id`, `user_id`, `total_amount`, `status`, `shipped_at`, `created_at`, `updated_at`) VALUES
(1, 'ORD-20260114-051548', 2, 2, 199, 'Выдан', '2026-01-14 05:32:06', '2026-01-14 00:15:48', '2026-01-14 00:38:47'),
(2, 'ORD-20260114-052237', 1, 2, 608, 'Новый', NULL, '2026-01-14 00:22:37', '2026-01-14 00:22:37'),
(3, 'ORD-20260114-054030', 1, 2, 199, 'Отменен', NULL, '2026-01-14 00:40:30', '2026-01-14 00:42:26'),
(4, 'ORD-20260114-054137', 1, 2, 199, 'Доставка', '2026-01-14 05:41:44', '2026-01-14 00:41:37', '2026-01-14 00:41:44'),
(6, 'ORD-20260114-063153', 2, 2, 548, 'Новый', NULL, '2026-01-14 01:31:53', '2026-01-14 01:31:53'),
(7, 'ORD-20260115-111906', 3, 2, 493, 'Доставка', '2026-01-15 11:26:25', '2026-01-15 06:19:06', '2026-01-15 06:26:35'),
(8, 'ORD-20260115-112647', 3, 5, 199, 'Новый', NULL, '2026-01-15 06:26:47', '2026-01-15 06:26:47'),
(9, 'ORD-20260115-112910', 1, 5, 343, 'Доставка', '2026-01-15 11:29:23', '2026-01-15 06:29:10', '2026-01-15 06:29:36'),
(10, 'ORD-20260115-113213', 4, 2, 343, 'Отгрузка', '2026-01-15 11:32:35', '2026-01-15 06:32:13', '2026-01-15 06:32:35'),
(11, 'ORD-20260115-130821', 1, 2, 637, 'Отгрузка', '2026-01-15 13:15:17', '2026-01-15 08:08:21', '2026-01-15 08:15:17'),
(12, 'ORD-20260115-131823', 1, 2, 493, 'Отгрузка', '2026-01-15 13:18:48', '2026-01-15 08:18:23', '2026-01-15 08:18:48'),
(13, 'ORD-20260115-131906', 1, 2, 796, 'Доставка', '2026-01-15 13:19:15', '2026-01-15 08:19:06', '2026-01-15 08:19:15'),
(14, 'ORD-20260115-133228', 1, 5, 288, 'Отгрузка', '2026-01-15 13:32:44', '2026-01-15 08:32:28', '2026-01-15 08:32:44'),
(15, 'ORD-20260115-133250', 1, 5, 144, 'Новый', NULL, '2026-01-15 08:32:50', '2026-01-15 08:32:50'),
(16, 'ORD-20260115-133258', 1, 5, 1587, 'Отгрузка', '2026-01-15 13:33:07', '2026-01-15 08:32:58', '2026-01-15 08:33:07'),
(17, 'ORD-20260117-205248', 3, 2, 493, 'Новый', NULL, '2026-01-17 15:52:48', '2026-01-17 15:52:48');

-- --------------------------------------------------------

--
-- Структура таблицы `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `discount` int NOT NULL DEFAULT '0',
  `count` int NOT NULL,
  `amount` double NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `discount`, `count`, `amount`, `created_at`, `updated_at`) VALUES
(2, 2, 2, 0, 1, 349, '2026-01-14 00:22:37', '2026-01-14 00:22:37'),
(3, 2, 3, 0, 1, 259, '2026-01-14 00:22:37', '2026-01-14 00:22:37'),
(4, 3, 1, 0, 1, 199, '2026-01-14 00:40:30', '2026-01-14 00:40:30'),
(5, 4, 1, 0, 1, 199, '2026-01-14 00:41:37', '2026-01-14 00:41:37'),
(7, 6, 1, 0, 1, 199, '2026-01-14 01:31:53', '2026-01-14 01:31:53'),
(8, 6, 2, 0, 1, 349, '2026-01-14 01:31:53', '2026-01-14 01:31:53'),
(9, 7, 4, 0, 1, 144, '2026-01-15 06:19:06', '2026-01-15 06:19:06'),
(10, 7, 2, 0, 1, 349, '2026-01-15 06:19:06', '2026-01-15 06:19:06'),
(12, 8, 1, 0, 1, 199, '2026-01-15 06:29:06', '2026-01-15 06:29:06'),
(15, 9, 1, 0, 1, 199, '2026-01-15 06:29:19', '2026-01-15 06:29:19'),
(16, 9, 6, 0, 1, 144, '2026-01-15 06:29:19', '2026-01-15 06:29:19'),
(19, 10, 1, 0, 1, 199, '2026-01-15 06:32:31', '2026-01-15 06:32:31'),
(20, 10, 6, 0, 1, 144, '2026-01-15 06:32:31', '2026-01-15 06:32:31'),
(26, 11, 2, 0, 1, 349, '2026-01-15 08:15:10', '2026-01-15 08:15:10'),
(27, 11, 6, 0, 1, 144, '2026-01-15 08:15:10', '2026-01-15 08:15:10'),
(28, 11, 5, 0, 1, 144, '2026-01-15 08:15:10', '2026-01-15 08:15:10'),
(30, 12, 2, 0, 1, 349, '2026-01-15 08:18:35', '2026-01-15 08:18:35'),
(31, 12, 5, 0, 1, 144, '2026-01-15 08:18:35', '2026-01-15 08:18:35'),
(32, 13, 1, 0, 1, 199, '2026-01-15 08:19:06', '2026-01-15 08:19:06'),
(33, 13, 1, 0, 1, 199, '2026-01-15 08:19:06', '2026-01-15 08:19:06'),
(34, 13, 1, 0, 1, 199, '2026-01-15 08:19:06', '2026-01-15 08:19:06'),
(35, 13, 1, 0, 1, 199, '2026-01-15 08:19:06', '2026-01-15 08:19:06'),
(39, 14, 10, 0, 1, 144, '2026-01-15 08:32:40', '2026-01-15 08:32:40'),
(40, 14, 12, 0, 1, 144, '2026-01-15 08:32:40', '2026-01-15 08:32:40'),
(41, 15, 8, 0, 1, 144, '2026-01-15 08:32:50', '2026-01-15 08:32:50'),
(44, 16, 5, 0, 1, 144, '2026-01-15 08:33:04', '2026-01-15 08:33:04'),
(45, 16, 11, 0, 1, 1299, '2026-01-15 08:33:04', '2026-01-15 08:33:04'),
(46, 16, 12, 0, 1, 144, '2026-01-15 08:33:04', '2026-01-15 08:33:04'),
(47, 17, 2, 0, 1, 349, '2026-01-17 15:52:48', '2026-01-17 15:52:48'),
(48, 17, 9, 0, 1, 144, '2026-01-17 15:52:48', '2026-01-17 15:52:48');

-- --------------------------------------------------------

--
-- Структура таблицы `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description_all` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `manufacture` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` double NOT NULL,
  `units` enum('кг','шт','гр','л','мл') COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'images/Заглушка.png',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `description_all`, `manufacture`, `price`, `units`, `image`, `created_at`, `updated_at`) VALUES
(1, 'эспрессо', 'павпавп', 'rthtfdh', 'Кофеточка', 199, 'шт', 'images/Заглушка.png', '2026-01-14 00:14:01', '2026-01-15 06:31:21'),
(2, 'фрапучино', 'павпавп', 'dfgdg', 'Кофеточка', 349, 'шт', 'images/Заглушка.png', '2026-01-14 00:14:01', '2026-01-15 06:30:39'),
(3, 'чизкейк', 'павпавп', 'hgfh', 'Кофеточка', 259, 'шт', 'images/Заглушка.png', '2026-01-14 00:14:01', '2026-01-15 06:31:28'),
(4, 'авпвапав', 'павпавп', 'павпавп', 'павпавп', 144, 'шт', 'images/image-1768475736-cat-banner.jpg', '2026-01-15 06:15:36', '2026-01-15 06:15:36'),
(5, 'новый товар', 'павпа', 'павп', 'аыва', 144, 'гр', 'images/image-1768476009-cat-banner1.jpg', '2026-01-15 06:20:09', '2026-01-15 06:20:09'),
(6, 'новый товар 2', 'тимт', 'тимт', 'тимт', 144, 'шт', 'images/image-1768476299-car2.jpg', '2026-01-15 06:24:59', '2026-01-15 06:24:59'),
(7, 'новый товар 3', 'авы', 'авыа', 'ава', 144, 'кг', 'images/image-1768483224-cat-food.jpg', '2026-01-15 08:20:24', '2026-01-15 08:20:24'),
(8, 'новый товар 4', 'авы', 'авы', 'авыа', 144, 'кг', 'images/image-1768483388-car2.jpg', '2026-01-15 08:23:08', '2026-01-15 08:23:08'),
(9, 'новый товар 5', 'авм', 'мавм', 'мавма', 144, 'кг', 'images/image-1768483409-car3.jpeg', '2026-01-15 08:23:29', '2026-01-15 08:23:29'),
(10, 'новый товар 6', 'пав', 'павп', 'павп', 144, 'кг', 'images/image-1768483729-car3.jpeg', '2026-01-15 08:28:49', '2026-01-15 08:28:49'),
(11, 'новый товар 7', 'павп', 'павп', 'павп', 1299, 'кг', 'images/image-1768483918-nav-background.jpg', '2026-01-15 08:31:58', '2026-01-15 08:31:58'),
(12, 'новый товар 8', 'павп', 'павп', 'павп', 144, 'кг', 'images/image-1768483939-car2.jpg', '2026-01-15 08:32:19', '2026-01-15 08:32:19');

-- --------------------------------------------------------

--
-- Структура таблицы `product_attributes`
--

CREATE TABLE `product_attributes` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `attribute_id` bigint UNSIGNED NOT NULL,
  `value` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `product_attributes`
--

INSERT INTO `product_attributes` (`id`, `product_id`, `attribute_id`, `value`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '12', '2026-01-15 05:50:23', '2026-01-15 05:50:23'),
(2, 1, 2, 'jtf', '2026-01-15 05:50:23', '2026-01-15 06:31:53'),
(3, 3, 2, '12', '2026-01-15 05:50:37', '2026-01-15 05:54:10'),
(4, 3, 1, 'uiiujhugbk', '2026-01-15 05:51:26', '2026-01-15 05:58:16'),
(5, 6, 2, '7', '2026-01-15 08:02:53', '2026-01-15 08:02:53'),
(6, 6, 1, '60', '2026-01-15 08:06:23', '2026-01-15 08:06:34');

-- --------------------------------------------------------

--
-- Структура таблицы `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `roles`
--

INSERT INTO `roles` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'admin', '2026-01-14 05:13:24', '2026-01-14 05:13:24'),
(2, 'manager', '2026-01-14 05:13:24', '2026-01-14 05:13:24');

-- --------------------------------------------------------

--
-- Структура таблицы `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('3AymuJSwRLuNOzyf5mFTBhoofYALi3yL75rDEWX7', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 YaBrowser/25.12.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiVlFYV0JXbGRQNkl5SktLbTdQMVJ5ZDBEd1RvYXFNdzEzWUE5WnBkbyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoxODoiaHR0cHM6Ly9jb2ZmZWUtYXBpIjt9czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vY29mZmVlLWFwaS9vcmRlcnMiO3M6NToicm91dGUiO3M6MTE6Im9yZGVyLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mjt9', 1768683168),
('7hrmxES4yN9k94s17wHrgUtPttYDmYVGHGFFELhY', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 YaBrowser/25.12.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiVHRhRHJWS1lBRXFZODltSXdmdUJTbE14WUxpWnFrQTBHaVJNbXUwMiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMjoiaHR0cHM6Ly9jb2ZmZWUtYXBpL29yZGVycy9lZGl0LzciO31zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czozMzoiaHR0cHM6Ly9jb2ZmZWUtYXBpL2FkbWluL3Byb2R1Y3RzIjtzOjU6InJvdXRlIjtzOjEzOiJwcm9kdWN0LmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mjt9', 1768476299),
('gZIUVxI95j6UFldIgEiptbdCJ4WXFyHENJtBesnC', 5, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 YaBrowser/25.12.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoieXQ5SnJCWThjWmo5WmV3aW5iSFh0cGF6UHFjd1lJM0V3TkZraUJ5SCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoyNjoiaHR0cHM6Ly9jb2ZmZWUtYXBpL3Byb2ZpbGUiO31zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czoyNjoiaHR0cHM6Ly9jb2ZmZWUtYXBpL2NsaWVudHMiO3M6NToicm91dGUiO3M6MTI6ImNsaWVudC5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjU7fQ==', 1768484043),
('icymEeIyHy8y6rwPdval9bzKb1z6HOcksHfcbg8D', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 YaBrowser/25.12.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiQ09KTkRPZWthRjZ2MmN4TjhacUlpV1VJOHV5NkhjZjVJdkVyZ0wyUSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMjoiaHR0cHM6Ly9jb2ZmZWUtYXBpL29yZGVycy9jcmVhdGUiO31zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czozMDoiaHR0cHM6Ly9jb2ZmZWUtYXBpL2FkbWluL3VzZXJzIjtzOjU6InJvdXRlIjtzOjEwOiJ1c2VyLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mjt9', 1768484039);

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `patronymic` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `login` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `patronymic`, `email`, `login`, `password`, `role_id`, `created_at`, `updated_at`) VALUES
(2, 'Pavel', 'Morozov', NULL, 'pavel@mail.ru', 'admin', '$2y$12$9lWMFSrk5u0pvJm9vDhF6eel57lNLbey5QcKJMXrQkO3/962gj.1m', 1, '2026-01-14 00:13:38', '2026-01-15 05:32:36'),
(5, 'arina', 'gfdgfd', NULL, 'arina@mail.ru', 'arina', '$2y$12$aqWVoJ5/Sa9NN0r93Er59enhdd5vjrrfX8og1sJwb6TiGOWRIgCI2', 2, '2026-01-15 05:36:15', '2026-01-15 05:42:13');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `attributes`
--
ALTER TABLE `attributes`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Индексы таблицы `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Индексы таблицы `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clients_email_unique` (`email`);

--
-- Индексы таблицы `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Индексы таблицы `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Индексы таблицы `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_client_id_foreign` (`client_id`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Индексы таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Индексы таблицы `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `product_attributes`
--
ALTER TABLE `product_attributes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_attributes_product_id_foreign` (`product_id`),
  ADD KEY `product_attributes_attribute_id_foreign` (`attribute_id`);

--
-- Индексы таблицы `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_login_unique` (`login`),
  ADD KEY `users_role_id_foreign` (`role_id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `attributes`
--
ALTER TABLE `attributes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT для таблицы `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT для таблицы `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT для таблицы `product_attributes`
--
ALTER TABLE `product_attributes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `product_attributes`
--
ALTER TABLE `product_attributes`
  ADD CONSTRAINT `product_attributes_attribute_id_foreign` FOREIGN KEY (`attribute_id`) REFERENCES `attributes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_attributes_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
