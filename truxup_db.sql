-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 23-05-2026 a las 02:58:07
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Crear y seleccionar la base de datos
--
DROP DATABASE IF EXISTS `truxup_db`;
CREATE DATABASE `truxup_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `truxup_db`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `carritos`;
DROP TABLE IF EXISTS `detalle_ventas`;
DROP TABLE IF EXISTS `ventas`;
DROP TABLE IF EXISTS `productos`;
DROP TABLE IF EXISTS `categorias`;
DROP TABLE IF EXISTS `direcciones`;
DROP TABLE IF EXISTS `newsletter_subscribers`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `personal_access_tokens`;
DROP TABLE IF EXISTS `failed_jobs`;
DROP TABLE IF EXISTS `migrations`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `roles`;
SET FOREIGN_KEY_CHECKS = 1;


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `laravel`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carritos`
--

CREATE TABLE `carritos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 1,
  `precio_unitario` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `carritos`
--

INSERT INTO `carritos` (`id`, `user_id`, `producto_id`, `cantidad`, `precio_unitario`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 1, 54.99, '2026-05-18 02:13:33', '2026-05-18 02:13:33'),
(2, 1, 3, 1, 79.99, '2026-05-18 02:13:33', '2026-05-18 02:13:33');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `slug` varchar(120) DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `slug`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'Ropa', 'ropa', 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(2, 'Electrónica', 'electronica', 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(3, 'Computadoras y Laptops', 'computadoras-y-laptops', 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(4, 'Accesorios de Cómputo', 'accesorios-de-computo', 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(5, 'Periféricos', 'perifericos', 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(6, 'Telefonía', 'telefonia', 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(7, 'Hogar y Oficina', 'hogar-y-oficina', 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(8, 'Audio y Sonido', 'audio-y-sonido', 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(9, 'Gaming', 'gaming', 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(10, 'Accesorios Personales', 'accesorios-personales', 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_ventas`
--

CREATE TABLE `detalle_ventas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `venta_id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_ventas`
--

INSERT INTO `detalle_ventas` (`id`, `venta_id`, `producto_id`, `cantidad`, `precio_unitario`, `created_at`, `updated_at`) VALUES
(1, 1, 75, 2, 89.99, '2026-04-18 06:07:28', '2026-04-18 06:07:28'),
(2, 1, 131, 1, 79.99, '2026-04-18 06:07:28', '2026-04-18 06:07:28'),
(3, 2, 150, 1, 1199.99, '2026-05-14 21:07:28', '2026-05-14 21:07:28'),
(4, 3, 3, 2, 79.99, '2026-04-22 12:07:28', '2026-04-22 12:07:28'),
(5, 3, 74, 2, 69.99, '2026-04-22 12:07:28', '2026-04-22 12:07:28'),
(6, 3, 226, 2, 229.99, '2026-04-22 12:07:28', '2026-04-22 12:07:28'),
(7, 3, 239, 3, 129.99, '2026-04-22 12:07:28', '2026-04-22 12:07:28'),
(8, 4, 103, 1, 599.99, '2026-04-30 11:07:28', '2026-04-30 11:07:28'),
(9, 4, 186, 1, 199.99, '2026-04-30 11:07:28', '2026-04-30 11:07:28'),
(10, 5, 33, 2, 179.99, '2026-05-14 14:07:28', '2026-05-14 14:07:28'),
(11, 5, 37, 3, 519.99, '2026-05-14 14:07:28', '2026-05-14 14:07:28'),
(12, 5, 203, 3, 499.99, '2026-05-14 14:07:28', '2026-05-14 14:07:28'),
(13, 6, 70, 2, 2799.99, '2026-05-06 18:07:28', '2026-05-06 18:07:28'),
(14, 6, 111, 1, 1299.99, '2026-05-06 18:07:28', '2026-05-06 18:07:28'),
(15, 6, 112, 3, 1599.99, '2026-05-06 18:07:28', '2026-05-06 18:07:28'),
(16, 7, 119, 2, 1199.99, '2026-04-28 10:07:28', '2026-04-28 10:07:28'),
(17, 7, 137, 3, 59.99, '2026-04-28 10:07:28', '2026-04-28 10:07:28'),
(18, 7, 197, 2, 399.99, '2026-04-28 10:07:28', '2026-04-28 10:07:28'),
(19, 8, 33, 1, 179.99, '2026-04-20 15:07:28', '2026-04-20 15:07:28'),
(20, 8, 74, 1, 69.99, '2026-04-20 15:07:28', '2026-04-20 15:07:28'),
(21, 8, 130, 3, 2499.99, '2026-04-20 15:07:28', '2026-04-20 15:07:28'),
(22, 8, 166, 1, 2799.99, '2026-04-20 15:07:28', '2026-04-20 15:07:28'),
(23, 9, 110, 2, 1299.99, '2026-04-18 16:07:28', '2026-04-18 16:07:28'),
(24, 9, 132, 1, 69.99, '2026-04-18 16:07:28', '2026-04-18 16:07:28'),
(25, 10, 54, 2, 4399.99, '2026-05-12 07:07:28', '2026-05-12 07:07:28'),
(26, 10, 215, 1, 249.99, '2026-05-12 07:07:28', '2026-05-12 07:07:28'),
(27, 11, 19, 3, 29.99, '2026-05-17 03:07:28', '2026-05-17 03:07:28'),
(28, 11, 82, 2, 199.99, '2026-05-17 03:07:28', '2026-05-17 03:07:28'),
(29, 11, 185, 1, 34.99, '2026-05-17 03:07:28', '2026-05-17 03:07:28'),
(30, 11, 232, 3, 24.99, '2026-05-17 03:07:28', '2026-05-17 03:07:28'),
(31, 12, 15, 2, 1499.99, '2026-05-08 10:07:28', '2026-05-08 10:07:28'),
(32, 12, 16, 3, 59.99, '2026-05-08 10:07:28', '2026-05-08 10:07:28'),
(33, 12, 111, 1, 1299.99, '2026-05-08 10:07:28', '2026-05-08 10:07:28'),
(34, 12, 195, 2, 399.99, '2026-05-08 10:07:28', '2026-05-08 10:07:28'),
(35, 13, 16, 2, 59.99, '2026-05-10 09:07:28', '2026-05-10 09:07:28'),
(36, 14, 174, 1, 179.99, '2026-05-08 13:07:28', '2026-05-08 13:07:28'),
(37, 14, 238, 3, 24.99, '2026-05-08 13:07:28', '2026-05-08 13:07:28'),
(38, 15, 66, 3, 1599.99, '2026-04-18 18:07:28', '2026-04-18 18:07:28'),
(39, 15, 118, 3, 1299.99, '2026-04-18 18:07:28', '2026-04-18 18:07:28'),
(40, 16, 51, 2, 319.99, '2026-05-12 04:07:28', '2026-05-12 04:07:28'),
(41, 16, 59, 3, 479.99, '2026-05-12 04:07:28', '2026-05-12 04:07:28'),
(42, 16, 125, 1, 1999.99, '2026-05-12 04:07:28', '2026-05-12 04:07:28'),
(43, 16, 244, 2, 199.99, '2026-05-12 04:07:28', '2026-05-12 04:07:28'),
(44, 17, 189, 2, 24.99, '2026-05-03 22:07:28', '2026-05-03 22:07:28'),
(45, 18, 95, 2, 279.99, '2026-05-16 12:07:28', '2026-05-16 12:07:28'),
(46, 18, 124, 2, 2499.99, '2026-05-16 12:07:28', '2026-05-16 12:07:28'),
(47, 18, 212, 3, 149.99, '2026-05-16 12:07:28', '2026-05-16 12:07:28'),
(48, 19, 45, 3, 299.99, '2026-04-24 20:07:28', '2026-04-24 20:07:28'),
(49, 19, 80, 1, 89.99, '2026-04-24 20:07:28', '2026-04-24 20:07:28'),
(50, 19, 214, 1, 399.99, '2026-04-24 20:07:28', '2026-04-24 20:07:28'),
(51, 20, 107, 3, 999.99, '2026-04-24 14:07:28', '2026-04-24 14:07:28'),
(52, 20, 134, 1, 129.99, '2026-04-24 14:07:28', '2026-04-24 14:07:28'),
(53, 21, 141, 1, 279.99, '2026-04-30 13:07:28', '2026-04-30 13:07:28'),
(54, 21, 169, 1, 2799.99, '2026-04-30 13:07:28', '2026-04-30 13:07:28'),
(55, 21, 234, 2, 34.99, '2026-04-30 13:07:28', '2026-04-30 13:07:28'),
(56, 22, 20, 1, 34.99, '2026-05-12 00:07:28', '2026-05-12 00:07:28'),
(57, 22, 82, 1, 199.99, '2026-05-12 00:07:28', '2026-05-12 00:07:28'),
(58, 22, 105, 2, 49.99, '2026-05-12 00:07:28', '2026-05-12 00:07:28'),
(59, 23, 18, 3, 39.99, '2026-04-27 13:07:28', '2026-04-27 13:07:28'),
(60, 23, 28, 1, 999.99, '2026-04-27 13:07:28', '2026-04-27 13:07:28'),
(61, 24, 36, 3, 1399.99, '2026-05-02 20:07:28', '2026-05-02 20:07:28'),
(62, 24, 155, 2, 599.99, '2026-05-02 20:07:28', '2026-05-02 20:07:28'),
(63, 25, 228, 1, 79.99, '2026-05-02 07:07:28', '2026-05-02 07:07:28'),
(64, 26, 87, 1, 79.99, '2026-04-20 20:07:28', '2026-04-20 20:07:28'),
(65, 26, 165, 2, 799.99, '2026-04-20 20:07:28', '2026-04-20 20:07:28'),
(66, 26, 212, 3, 149.99, '2026-04-20 20:07:28', '2026-04-20 20:07:28'),
(67, 27, 22, 1, 319.99, '2026-04-27 12:07:28', '2026-04-27 12:07:28'),
(68, 28, 143, 3, 79.99, '2026-04-29 23:07:28', '2026-04-29 23:07:28'),
(69, 28, 207, 3, 249.99, '2026-04-29 23:07:28', '2026-04-29 23:07:28'),
(70, 29, 226, 1, 229.99, '2026-05-01 10:07:28', '2026-05-01 10:07:28'),
(71, 30, 26, 3, 3599.99, '2026-05-17 05:07:28', '2026-05-17 05:07:28'),
(72, 30, 38, 3, 1199.99, '2026-05-17 05:07:28', '2026-05-17 05:07:28'),
(73, 30, 58, 1, 5199.99, '2026-05-17 05:07:28', '2026-05-17 05:07:28'),
(74, 31, 4, 1, 44.99, '2026-05-18 02:18:12', '2026-05-18 02:18:12'),
(75, 31, 5, 1, 34.99, '2026-05-18 02:18:12', '2026-05-18 02:18:12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `direcciones`
--

CREATE TABLE `direcciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nombre_direccion` varchar(255) NOT NULL,
  `direccion` varchar(255) NOT NULL,
  `distrito` varchar(255) DEFAULT NULL,
  `ciudad` varchar(255) DEFAULT NULL,
  `codigo_postal` varchar(20) DEFAULT NULL,
  `referencia` varchar(255) DEFAULT NULL,
  `principal` tinyint(1) NOT NULL DEFAULT 0,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `direcciones`
--

INSERT INTO `direcciones` (`id`, `user_id`, `nombre_direccion`, `direccion`, `distrito`, `ciudad`, `codigo_postal`, `referencia`, `principal`, `activo`, `created_at`, `updated_at`) VALUES
(1, 8, 'Casa', 'TACURI GRANDE', '', 'CASA GRANDE', '123425', NULL, 1, 1, '2026-05-18 02:17:54', '2026-05-18 02:17:54');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_11_000000_create_roles_table', 1),
(2, '2014_10_12_000000_create_users_table', 1),
(3, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2026_05_03_011500_create_categorias_table', 1),
(7, '2026_05_03_011539_create_productos_table', 1),
(8, '2026_05_03_013739_create_ventas_table', 1),
(9, '2026_05_03_013748_create_detalle_ventas_table', 1),
(10, '2026_05_03_233107_add_google_id_to_users_table', 1),
(11, '2026_05_09_000000_add_extra_fields_to_users_table', 1),
(12, '2026_05_09_000001_create_direcciones_table', 1),
(13, '2026_05_13_000001_add_slug_to_categorias_table', 1),
(14, '2026_05_13_000002_add_slug_sku_to_productos_table', 1),
(15, '2026_05_13_000003_add_codigo_postal_to_direcciones_table', 1),
(16, '2026_05_13_000004_update_ventas_estado_add_envio', 1),
(17, '2026_05_13_000005_create_carritos_table', 1),
(18, '2026_05_13_214811_add_activo_to_direcciones_table', 1),
(19, '2026_05_14_193907_add_avatar_to_users_table', 1),
(20, '2026_05_14_212906_add_google_fields_to_users_table', 1),
(21, '2026_05_16_023210_add_facebook_id_to_users_table', 1),
(22, '2026_05_17_170249_create_newsletter_subscribers_table', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `newsletter_subscribers`
--

CREATE TABLE `newsletter_subscribers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `newsletter_subscribers`
--

INSERT INTO `newsletter_subscribers` (`id`, `email`, `created_at`, `updated_at`) VALUES
(1, 'juniorgamer524@gmail.com', '2026-05-18 02:09:26', '2026-05-18 02:09:26'),
(2, 'juniornov963@gmail.com', '2026-05-18 02:11:31', '2026-05-18 02:11:31');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `slug` varchar(180) DEFAULT NULL,
  `sku` varchar(60) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `imagen` varchar(255) DEFAULT NULL,
  `marca` varchar(255) DEFAULT NULL,
  `modelo` varchar(255) DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `rating` decimal(3,2) NOT NULL DEFAULT 0.00,
  `categoria_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `slug`, `sku`, `descripcion`, `precio`, `stock`, `imagen`, `marca`, `modelo`, `estado`, `rating`, `categoria_id`, `created_at`, `updated_at`) VALUES
(1, 'Nike Sportswear Club T-Shirt', 'nike-sportswear-club-t-shirt', 'PRD-0001', 'Cómoda camiseta de algodón con diseño clásico.', 29.99, 50, 'nike-polo-club.png', NULL, NULL, 1, 4.80, 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(2, 'Adidas Essentials Hoodie', 'adidas-essentials-hoodie', 'PRD-0002', 'Sudadera con capucha y logo clásico bordado.', 54.99, 50, 'adidas-hoodie-essentials.png', NULL, NULL, 1, 4.90, 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(3, 'Levis 501 Original Jeans', 'levis-501-original-jeans', 'PRD-0003', 'Pantalones de mezclilla icónicos de corte recto.', 79.99, 50, 'levis-501-jeans.png', NULL, NULL, 1, 4.70, 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(4, 'Puma Training Pants', 'puma-training-pants', 'PRD-0004', 'Pantalones deportivos ligeros para entrenamiento.', 44.99, 50, 'puma-training-pants.png', NULL, NULL, 1, 4.60, 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(5, 'Under Armour Sportstyle T-Shirt', 'under-armour-sportstyle-t-shirt', 'PRD-0005', 'Camiseta técnica con secado rápido.', 34.99, 50, 'underarmour-sportstyle.png', NULL, NULL, 1, 4.70, 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(6, 'Samsung Smart TV 55\" Crystal UHD', 'samsung-smart-tv-55-crystal-uhd', 'PRD-0006', 'Televisor 4K Crystal UHD con HDR.', 499.99, 50, 'samsung-tv-55-crystal.png', NULL, NULL, 1, 4.80, 2, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(7, 'Xiaomi Mi Smart Band 8', 'xiaomi-mi-smart-band-8', 'PRD-0007', 'Monitor de actividad física con pantalla AMOLED.', 39.99, 50, 'xiaomi-band-8.png', NULL, NULL, 1, 4.50, 2, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(8, 'Apple Watch Series 9', 'apple-watch-series-9', 'PRD-0008', 'Smartwatch avanzado con monitoreo de salud.', 399.99, 50, 'apple-watch-series9.png', NULL, NULL, 1, 4.90, 2, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(9, 'GoPro Hero 12 Black', 'gopro-hero-12-black', 'PRD-0009', 'Cámara de acción 5.3K resistente al agua.', 599.99, 50, 'gopro-hero12.png', NULL, NULL, 1, 4.80, 2, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(10, 'Epson PowerLite Projector', 'epson-powerlite-projector', 'PRD-0010', 'Proyector 3LCD con brillo de 3300 lúmenes.', 799.99, 50, 'epson-projector.png', NULL, NULL, 1, 4.70, 2, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(11, 'HP Pavilion 15 Laptop', 'hp-pavilion-15-laptop', 'PRD-0011', 'Laptop potente con procesador Ryzen 7.', 549.99, 50, 'hp-pavilion-15.png', NULL, NULL, 1, 4.60, 3, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(12, 'Lenovo IdeaPad 3', 'lenovo-ideapad-3', 'PRD-0012', 'Laptop ideal para estudiantes y oficina.', 449.99, 50, 'lenovo-ideapad-3.png', NULL, NULL, 1, 4.50, 3, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(13, 'Dell Inspiron 15 3000', 'dell-inspiron-15-3000', 'PRD-0013', 'Laptop confiable con procesador Intel Core i5.', 399.99, 50, 'dell-inspiron-15.png', NULL, NULL, 1, 4.60, 3, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(14, 'Apple MacBook Air M1', 'apple-macbook-air-m1', 'PRD-0014', 'Chip M1 con rendimiento revolucionario.', 999.99, 50, 'macbook-air-m1.png', NULL, NULL, 1, 4.90, 3, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(15, 'ASUS ROG Strix G15', 'asus-rog-strix-g15', 'PRD-0015', 'Laptop gamer de alto rendimiento.', 1499.99, 50, 'asus-rog-g15.png', NULL, NULL, 1, 4.80, 3, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(16, 'Targus Laptop Backpack', 'targus-laptop-backpack', 'PRD-0016', 'Mochila resistente para laptops de hasta 15.6\".', 59.99, 50, 'targus-backpack.png', NULL, NULL, 1, 4.70, 4, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(17, 'Cooler Master Laptop Cooling Pad', 'cooler-master-laptop-cooling-pad', 'PRD-0017', 'Base enfriadora silenciosa con ventilador grande.', 49.99, 50, 'coolermaster-coolingpad.png', NULL, NULL, 1, 4.50, 4, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(18, 'Anker USB-C Hub 7 in 1', 'anker-usb-c-hub-7-in-1', 'PRD-0018', 'Hub con HDMI, USB-A y lector de tarjetas.', 39.99, 50, 'anker-usb-c-hub.png', NULL, NULL, 1, 4.60, 4, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(19, 'Logitech Laptop Stand', 'logitech-laptop-stand', 'PRD-0019', 'Soporte ergonómico ajustable de aluminio.', 29.99, 50, 'logitech-stand.png', NULL, NULL, 1, 4.70, 4, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(20, 'HP Laptop Charger 65W', 'hp-laptop-charger-65w', 'PRD-0020', 'Cargador original compatible con HP.', 34.99, 50, 'hp-charger-65w.png', NULL, NULL, 1, 4.60, 4, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(21, 'Logitech MX Master 3 Mouse', 'logitech-mx-master-3-mouse', 'PRD-0021', 'Ratón ergonómico avanzado para productividad.', 399.99, 50, 'logitech-mx-master3.png', NULL, NULL, 1, 4.80, 5, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(22, 'Redragon K552 Mechanical Keyboard', 'redragon-k552-mechanical-keyboard', 'PRD-0022', 'Teclado mecánico RGB compacto.', 319.99, 50, 'redragon-k552.png', NULL, NULL, 1, 4.70, 5, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(23, 'HP 24mh Monitor', 'hp-24mh-monitor', 'PRD-0023', 'Monitor FHD de 24 pulgadas con altavoces.', 719.99, 50, 'hp-monitor-24mh.png', NULL, NULL, 1, 4.80, 5, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(24, 'Canon PIXMA G3110 Printer', 'canon-pixma-g3110-printer', 'PRD-0024', 'Impresora con sistema de tanque de tinta.', 999.99, 50, 'canon-g3110.png', NULL, NULL, 1, 4.60, 5, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(25, 'Logitech C920 Webcam', 'logitech-c920-webcam', 'PRD-0025', 'Cámara web HD 1080p para streaming.', 319.99, 50, 'logitech-c920.png', NULL, NULL, 1, 4.80, 5, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(26, 'Samsung Galaxy S23', 'samsung-galaxy-s23', 'PRD-0026', 'Smartphone con cámara de 50MP y procesador SD 8 Gen 2.', 3599.99, 50, 'samsung-s23.png', NULL, NULL, 1, 4.80, 6, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(27, 'iPhone 13', 'iphone-13', 'PRD-0027', 'Smartphone Apple con chip A15 Bionic.', 3199.99, 50, 'iphone-13.png', NULL, NULL, 1, 4.90, 6, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(28, 'Xiaomi Redmi Note 12', 'xiaomi-redmi-note-12', 'PRD-0028', 'Smartphone con excelente relación calidad-precio.', 999.99, 50, 'redmi-note-12.png', NULL, NULL, 1, 4.50, 6, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(29, 'Anker PowerCore 10000 Power Bank', 'anker-powercore-10000-power-bank', 'PRD-0029', 'Batería externa compacta de alta velocidad.', 99.99, 50, 'anker-powerbank.png', NULL, NULL, 1, 4.70, 6, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(30, 'JBL Tune 510BT Headphones', 'jbl-tune-510bt-headphones', 'PRD-0030', 'Auriculares inalámbricos con sonido Pure Bass.', 399.99, 50, 'jbl-510bt.png', NULL, NULL, 1, 4.60, 6, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(31, 'IKEA Linnmon Desk', 'ikea-linnmon-desk', 'PRD-0031', 'Escritorio simple y funcional.', 599.99, 50, 'ikea-linnmon-desk.png', NULL, NULL, 1, 4.70, 7, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(32, 'IKEA Markus Office Chair', 'ikea-markus-office-chair', 'PRD-0032', 'Silla ergonómica aprobada para oficina.', 399.99, 50, 'ikea-markus-chair.png', NULL, NULL, 1, 4.80, 7, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(33, 'Philips LED Desk Lamp', 'philips-led-desk-lamp', 'PRD-0033', 'Lámpara de escritorio con luz ajustable.', 179.99, 50, 'philips-lamp.png', NULL, NULL, 1, 4.50, 7, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(34, 'Amazon Basics File Organizer', 'amazon-basics-file-organizer', 'PRD-0034', 'Organizador de escritorio de metal.', 79.99, 50, 'file-organizer.png', NULL, NULL, 1, 4.60, 7, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(35, 'Fellowes Paper Shredder', 'fellowes-paper-shredder', 'PRD-0035', 'Destructora de papel de corte cruzado.', 359.99, 50, 'paper-shredder.png', NULL, NULL, 1, 4.70, 7, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(36, 'Sony WH-1000XM5 Headphones', 'sony-wh-1000xm5-headphones', 'PRD-0036', 'Auriculares con cancelación de ruido líder.', 1399.99, 50, 'sony-xm5.png', NULL, NULL, 1, 4.90, 8, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(37, 'JBL Flip 6 Speaker', 'jbl-flip-6-speaker', 'PRD-0037', 'Altavoz portátil resistente al agua IPX7.', 519.99, 50, 'jbl-flip6.png', NULL, NULL, 1, 4.70, 8, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(38, 'Bose SoundLink Revolve', 'bose-soundlink-revolve', 'PRD-0038', 'Altavoz Bluetooth con sonido de 360 grados.', 1199.99, 50, 'bose-revolve.png', NULL, NULL, 1, 4.90, 8, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(39, 'Audio-Technica AT2020 Microphone', 'audio-technica-at2020-microphone', 'PRD-0039', 'Micrófono condenser para grabación.', 399.99, 50, 'at2020-mic.png', NULL, NULL, 1, 4.80, 8, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(40, 'Focusrite Scarlett 2i2', 'focusrite-scarlett-2i2', 'PRD-0040', 'Interfaz de audio USB de alta fidelidad.', 679.99, 50, 'focusrite-2i2.png', NULL, NULL, 1, 4.70, 8, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(41, 'Razer DeathAdder V2', 'razer-deathadder-v2', 'PRD-0041', 'Ratón ergonómico para gaming con agarre cómodo.', 279.99, 50, 'razer-deathadder-v2.png', NULL, NULL, 1, 4.80, 9, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(42, 'HyperX Alloy FPS Pro Keyboard', 'hyperx-alloy-fps-pro-keyboard', 'PRD-0042', 'Teclado mecánico Tenkeyless con iluminación RGB.', 399.99, 50, 'hyperx-fps-pro.png', NULL, NULL, 1, 4.80, 9, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(43, 'Secretlab Titan Gaming Chair', 'secretlab-titan-gaming-chair', 'PRD-0043', 'Silla gamer premium ajustable con soporte lumbar.', 1599.99, 50, 'secretlab-titan.png', NULL, NULL, 1, 4.70, 9, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(44, 'ASUS TUF Gaming Monitor', 'asus-tuf-gaming-monitor', 'PRD-0044', 'Monitor gaming 144Hz 1ms con colores vibrantes.', 1399.99, 50, 'asus-tuf-monitor.png', NULL, NULL, 1, 4.90, 9, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(45, 'Sony DualSense Controller', 'sony-dualsense-controller', 'PRD-0045', 'Control para PS5 con retroalimentación háptica.', 299.99, 50, 'dualsense-controller.png', NULL, NULL, 1, 4.80, 9, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(46, 'Ray-Ban Aviator Classic', 'ray-ban-aviator-classic', 'PRD-0046', 'Gafas de sol icónicas de estilo aviador.', 639.99, 50, 'rayban-aviator.png', NULL, NULL, 1, 4.90, 10, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(47, 'Casio G-Shock GA-2100', 'casio-g-shock-ga-2100', 'PRD-0047', 'Reloj resistente con diseño \"Oak\", para uso diario.', 399.99, 50, 'casio-gshock.png', NULL, NULL, 1, 4.80, 10, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(48, 'Herschel Classic Backpack', 'herschel-classic-backpack', 'PRD-0048', 'Mochila atemporal, resistente y espaciosa para uso diario.', 49.99, 50, 'herschel-classic-backpack.png', NULL, NULL, 1, 4.70, 10, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(49, 'Fossil Leather Wallet', 'fossil-leather-wallet', 'PRD-0049', 'Cartera de cuero genuino con compartimentos.', 39.99, 50, 'fossil-wallet.png', NULL, NULL, 1, 4.60, 10, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(50, 'New Era Cap 59FIFTY', 'new-era-cap-59fifty', 'PRD-0050', 'Gorra oficial de béisbol con diseño clásico.', 34.99, 50, 'newera-cap.png', NULL, NULL, 1, 4.70, 10, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(51, 'Logitech K800', 'logitech-k800', 'PRD-0051', 'Teclado inalámbrico retroiluminado.', 319.99, 50, '1778021734_logitech-k800.png', NULL, NULL, 1, 4.50, 5, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(52, 'Razer Basilisk V3 Pro', 'razer-basilisk-v3-pro', 'PRD-0052', 'Ratón gaming inalámbrico con sensor Focus Pro 30K.', 599.99, 50, 'razer-basilisk-v3-pro.png', NULL, NULL, 1, 4.90, 5, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(53, 'Dell UltraSharp U2723QE', 'dell-ultrasharp-u2723qe', 'PRD-0053', 'Monitor 4K de 27 pulgadas con panel IPS.', 2399.99, 50, 'dell-ultrasharp-u2723qe.png', NULL, NULL, 1, 4.80, 5, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(54, 'Epson EcoTank ET-2850', 'epson-ecotank-et-2850', 'PRD-0054', 'Impresora multifunción con tanque de tinta recargable.', 4399.99, 50, 'epson-ecotank-et2850.png', NULL, NULL, 1, 4.70, 5, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(55, 'Microsoft LifeCam HD-3000', 'microsoft-lifecam-hd-3000', 'PRD-0055', 'Cámara web HD para videollamadas y streaming.', 359.99, 50, 'microsoft-lifeCam-hd3000.png', NULL, NULL, 1, 4.60, 5, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(56, 'Logitech G Pro X Superlight', 'logitech-g-pro-x-superlight', 'PRD-0056', 'Ratón gaming inalámbrico ultraligero.', 599.99, 50, 'logitech-g-pro-x-superlight.png', NULL, NULL, 1, 4.90, 5, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(57, 'Corsair K95 RGB Platinum XT', 'corsair-k95-rgb-platinum-xt', 'PRD-0057', 'Teclado mecánico para gaming con iluminación RGB.', 799.99, 50, 'corsair-k95-xt.png', NULL, NULL, 1, 4.80, 5, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(58, 'LG UltraFine 5K Monitor', 'lg-ultrafine-5k-monitor', 'PRD-0058', 'Monitor para profesionales creativos.', 5199.99, 50, 'lg-ultrafine-5k.png', NULL, NULL, 1, 4.90, 5, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(59, 'Brother HL-L2350DW Printer', 'brother-hl-l2350dw-printer', 'PRD-0059', 'Impresora láser monocromo inalámbrica.', 479.99, 50, 'brother-hl-l2350dw.png', NULL, NULL, 1, 4.70, 5, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(60, 'Razer Kiyo Pro Webcam', 'razer-kiyo-pro-webcam', 'PRD-0060', 'Cámara web con sensor de luz para streaming.', 799.99, 50, 'razer-kiyo-pro.png', NULL, NULL, 1, 4.80, 5, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(61, 'Logitech G915 TKL', 'logitech-g915-tkl', 'PRD-0061', 'Teclado mecánico inalámbrico Tenkeyless', 999.99, 50, 'logitech-g915-tkl.png', NULL, NULL, 1, 4.90, 5, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(62, 'ASUS ProArt Display PA278CV', 'asus-proart-display-pa278cv', 'PRD-0062', 'Monitor de 27 pulgadas con calibración de color.', 1999.99, 50, 'asus-proart-pa278cv.png', NULL, NULL, 1, 4.80, 5, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(63, 'HP Envy Inspire 7955e Printer', 'hp-envy-inspire-7955e-printer', 'PRD-0063', 'Impresora multifunción con tanque de tinta y Wi-Fi.', 599.99, 50, 'hp-envy-inspire-7955e.png', NULL, NULL, 1, 4.70, 5, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(64, 'Logitech StreamCam', 'logitech-streamcam', 'PRD-0064', 'Cámara web con grabación en HD.', 639.99, 50, 'logitech-streamcam.png', NULL, NULL, 1, 4.80, 5, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(65, 'Razer Huntsman V2 Analog', 'razer-huntsman-v2-analog', 'PRD-0065', 'Teclado gaming con switches analógicos', 919.99, 50, 'razer-huntsman-v2-analog.png', NULL, NULL, 1, 4.90, 5, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(66, 'Dell S2721DGF Monitor', 'dell-s2721dgf-monitor', 'PRD-0066', 'Monitor gaming QHD de 27 pulgadas.', 1599.99, 50, 'dell-s2721dgf.png', NULL, NULL, 1, 4.80, 5, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(67, 'Epson Expression Premium XP-7100', 'epson-expression-premium-xp-7100', 'PRD-0067', 'Impresora multifunción con tanque de tinta y Wi-Fi.', 799.99, 50, 'epson-xp7100.png', NULL, NULL, 1, 4.70, 5, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(68, 'Logitech C922 Pro Stream Webcam', 'logitech-c922-pro-stream-webcam', 'PRD-0068', 'Cámara web para streaming con grabación en HD.', 399.99, 50, 'logitech-c922.png', NULL, NULL, 1, 4.60, 5, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(69, 'Corsair K70 RGB MK.2', 'corsair-k70-rgb-mk2', 'PRD-0069', 'Teclado mecánico para gaming con iluminación RGB.', 639.99, 50, 'corsair-k70-mk2.png', NULL, NULL, 1, 4.80, 5, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(70, 'ASUS ROG Swift PG259QN', 'asus-rog-swift-pg259qn', 'PRD-0070', 'Monitor gaming de 24.5 pulgadas de 360Hz.', 2799.99, 50, 'asus-pg259qn.png', NULL, NULL, 1, 4.90, 5, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(71, 'Farrah Mid-Rise Flared Jeans', 'farrah-mid-rise-flared-jeans', 'PRD-0071', 'Jeans acampanados de tiro medio con lavado vintage.', 89.99, 50, 'farrah-flared-jeans.png', NULL, NULL, 1, 4.80, 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(72, 'Champion Reverse Weave Hoodie', 'champion-reverse-weave-hoodie', 'PRD-0072', 'Sudadera con capucha y logo bordado en el pecho.', 59.99, 50, 'champion-reverse-hoodie.png', NULL, NULL, 1, 4.90, 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(73, 'Vans Classic Slip-On Shoes', 'vans-classic-slip-on-shoes', 'PRD-0073', 'Zapatillas sin cordones con diseño icónico de cuadros.', 49.99, 50, 'vans-slip-on.png', NULL, NULL, 1, 4.70, 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(74, 'Columbia Silver Ridge', 'columbia-silver-ridge', 'PRD-0074', 'Pantalones convertibles para actividades al aire libre.', 69.99, 50, 'columbia-convertible-pants.png', NULL, NULL, 1, 4.60, 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(75, 'North Face Glacier Full Zip Fleece', 'north-face-glacier-full-zip-fleece', 'PRD-0075', 'Chaqueta polar con cremallera completa para clima frío.', 89.99, 50, 'tnf-glacier-fleece.png', NULL, NULL, 1, 4.80, 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(76, 'Patagonia P-6 Logo Responsibili-Tee', 'patagonia-p-6-logo-responsibili-tee', 'PRD-0076', 'Camiseta de algodón orgánico con logo clásico.', 39.99, 50, 'patagonia-responsibili-tee.png', NULL, NULL, 1, 4.90, 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(77, 'Adidas Originals Trefoil Hoodie', 'adidas-originals-trefoil-hoodie', 'PRD-0077', 'Sudadera con capucha y logo de trébol bordado.', 64.99, 50, 'adidas-trefoil-hoodie.png', NULL, NULL, 1, 4.80, 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(78, 'Nike Air Max 270 React', 'nike-air-max-270-react', 'PRD-0078', 'Zapatillas deportivas con amortiguación Air Max.', 149.99, 50, 'nike-airmax-270.png', NULL, NULL, 1, 4.90, 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(79, 'Levis Trucker Jacket', 'levis-trucker-jacket', 'PRD-0079', 'Chaqueta de mezclilla clásica con botones metálicos.', 119.99, 50, 'levis-trucker-jacket.png', NULL, NULL, 1, 4.70, 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(80, 'Puma Future Rider Sneakers', 'puma-future-rider-sneakers', 'PRD-0080', 'Zapatillas retro con diseño colorido y suela gruesa.', 89.99, 50, 'puma-future-rider.png', NULL, NULL, 1, 4.80, 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(81, 'Columbia Watertight', 'columbia-watertight', 'PRD-0081', 'Chaqueta impermeable para actividades al aire libre.', 59.99, 50, 'columbia-watertight.png', NULL, NULL, 1, 4.60, 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(82, 'North Face Denali 2 Jacket', 'north-face-denali-2-jacket', 'PRD-0082', 'Chaqueta polar con refuerzos para clima frío.', 199.99, 50, 'tnf-denali-jacket.png', NULL, NULL, 1, 4.90, 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(83, 'Patagonia Better Sweater', 'patagonia-better-sweater', 'PRD-0083', 'Chaqueta de punto con cremallera completa y forro polar.', 139.99, 50, 'patagonia-better-sweater.png', NULL, NULL, 1, 4.80, 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(84, 'Adidas Ultraboost Shoes', 'adidas-ultraboost-shoes', 'PRD-0084', 'Zapatillas de running con amortiguación Boost.', 179.99, 50, 'adidas-ultraboost.png', NULL, NULL, 1, 4.90, 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(85, 'Nike Dri-FIT Legend T-Shirt', 'nike-dri-fit-legend-t-shirt', 'PRD-0085', 'Camiseta técnica con tecnología Dri-FIT', 49.99, 50, 'nike-dri-fit-legend.png', NULL, NULL, 1, 4.70, 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(86, 'Levis 721 High Rise Skinny Jeans', 'levis-721-high-rise-skinny-jeans', 'PRD-0086', 'Jeans de tiro alto con ajuste ceñido.', 89.99, 50, 'levis-721-skinny.png', NULL, NULL, 1, 4.80, 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(87, 'Puma Cali Sport Sneakers', 'puma-cali-sport-sneakers', 'PRD-0087', 'Zapatillas deportivas con diseño inspirado en California.', 79.99, 50, 'puma-cali-sport.png', NULL, NULL, 1, 4.70, 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(88, 'Columbia Silver Ridge Lite Shirt', 'columbia-silver-ridge-lite-shirt', 'PRD-0088', 'Camiseta ligera para actividades al aire libre.', 69.99, 50, 'columbia-silver-ridge-lite.png', NULL, NULL, 1, 4.60, 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(89, 'North Face Apex Bionic Jacket', 'north-face-apex-bionic-jacket', 'PRD-0089', 'Chaqueta softshell para clima frío.', 149.99, 50, 'tnf-apex-bionic.png', NULL, NULL, 1, 4.80, 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(90, 'Patagonia R1 Fleece Pullover', 'patagonia-r1-fleece-pullover', 'PRD-0090', 'Sudadera polar ligera y transpirable', 129.99, 50, 'patagonia-r1-pullover.png', NULL, NULL, 1, 4.90, 1, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(91, 'Sony Bravia XR A80K OLED TV', 'sony-bravia-xr-a80k-oled-tv', 'PRD-0091', 'Televisor OLED 4K con procesador cognitivo XR.', 1499.99, 50, 'sony-bravia-a80k.png', NULL, NULL, 1, 4.90, 2, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(92, 'Xiaomi Mi Electric Scooter Pro 2', 'xiaomi-mi-electric-scooter-pro-2', 'PRD-0092', 'Patinete eléctrico con autonomía de hasta 45 km.', 499.99, 50, 'xiaomi-scooter-pro2.png', NULL, NULL, 1, 4.70, 2, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(93, 'Apple AirPods Pro (2nd Gen)', 'apple-airpods-pro-2nd-gen', 'PRD-0093', 'Auriculares inalámbricos con cancelación de ruido.', 249.99, 50, 'airpods-pro-2nd-gen.png', NULL, NULL, 1, 4.80, 2, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(94, 'GoPro Max 360 Camera', 'gopro-max-360-camera', 'PRD-0094', 'Cámara de acción con grabación en 360 grados.', 699.99, 50, 'gopro-max.png', NULL, NULL, 1, 4.80, 2, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(95, 'SmartWatch Samsung Galaxy Watch 5', 'smartwatch-samsung-galaxy-watch-5', 'PRD-0095', 'Reloj inteligente con monitoreo de salud y fitness.', 279.99, 50, 'samsung-watch5.png', NULL, NULL, 1, 4.70, 2, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(96, 'Sony WH-1000XM4 Headphones', 'sony-wh-1000xm4-headphones', 'PRD-0096', 'Auriculares con cancelación de ruido líder.', 349.99, 50, 'sony-xm4.png', NULL, NULL, 1, 4.90, 2, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(97, 'JBL Charge 5 Speaker', 'jbl-charge-5-speaker', 'PRD-0097', 'Altavoz portátil resistente al agua IP67.', 149.99, 50, 'jbl-charge5.png', NULL, NULL, 1, 4.70, 2, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(98, 'Bose SoundLink Color II', 'bose-soundlink-color-ii', 'PRD-0098', 'Altavoz Bluetooth compacto de alta calidad.', 129.99, 50, 'bose-color-ii.png', NULL, NULL, 1, 4.80, 2, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(99, 'Audio-Technica ATH-M50x Headphones', 'audio-technica-ath-m50x-headphones', 'PRD-0099', 'Auriculares profesionales para monitoreo de audio.', 149.99, 50, 'ath-m50x.png', NULL, NULL, 1, 4.80, 2, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(100, 'Focusrite Scarlett Solo', 'focusrite-scarlett-solo', 'PRD-0100', 'Interfaz de audio USB de alta fidelidad.', 109.99, 50, 'focusrite-solo.png', NULL, NULL, 1, 4.70, 2, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(101, 'Sony Alpha a6400 Mirrorless Camera', 'sony-alpha-a6400-mirrorless-camera', 'PRD-0101', 'Cámara sin espejo con enfoque automático rápido.', 899.99, 50, 'sony-alpha-a6400.png', NULL, NULL, 1, 4.90, 2, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(102, 'Xiaomi Mi Air Purifier 3H', 'xiaomi-mi-air-purifier-3h', 'PRD-0102', 'Purificador de aire inteligente con control por app.', 199.99, 50, 'xiaomi-air-purifier.png', NULL, NULL, 1, 4.70, 2, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(103, 'Apple iPad Air (5th Gen)', 'apple-ipad-air-5th-gen', 'PRD-0103', 'Tablet con chip M1 y pantalla Liquid Retina.', 599.99, 50, 'ipad-air-5th-gen.png', NULL, NULL, 1, 4.80, 2, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(104, 'GoPro Hero9 Black', 'gopro-hero9-black', 'PRD-0104', 'Cámara de acción 5K y estabilización HyperSmooth.', 399.99, 50, 'gopro-hero9.png', NULL, NULL, 1, 4.80, 2, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(105, 'Xiaomi Mi Smart Home Security Camera', 'xiaomi-mi-smart-home-security-camera', 'PRD-0105', 'Cámara de seguridad inteligente con visión nocturna.', 49.99, 50, 'xiaomi-security-camera.png', NULL, NULL, 1, 4.60, 2, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(106, 'Sony SRS-XB43 Speaker', 'sony-srs-xb43-speaker', 'PRD-0106', 'Altavoz Bluetooth con sonido EXTRA BASS.', 199.99, 50, 'sony-srs-xb43.png', NULL, NULL, 1, 4.70, 2, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(107, 'JBL PartyBox 1000 Speaker', 'jbl-partybox-1000-speaker', 'PRD-0107', 'Altavoz para fiestas con iluminación de 1100W.', 999.99, 50, 'jbl-partybox-1000.png', NULL, NULL, 1, 4.80, 2, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(108, 'Bose QuietComfort Earbuds', 'bose-quietcomfort-earbuds', 'PRD-0108', 'Auriculares inalámbricos con cancelación de ruido.', 279.99, 50, 'bose-qc-earbuds.png', NULL, NULL, 1, 4.80, 2, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(109, 'Audio-Technica AT2035 Microphone', 'audio-technica-at2035-microphone', 'PRD-0109', 'Micrófono condenser para grabación de estudio.', 149.99, 50, 'at2035-mic.png', NULL, NULL, 1, 4.70, 2, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(110, 'LG OLED55C1PUB TV', 'lg-oled55c1pub-tv', 'PRD-0110', 'Televisor OLED 4K con procesador 9 Gen 4 AI.', 1299.99, 50, 'lg-oled55c1.png', NULL, NULL, 1, 4.90, 2, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(111, 'HP Spectre x360 14', 'hp-spectre-x360-14', 'PRD-0111', 'Laptop convertible con pantalla táctil OLED.', 1299.99, 50, 'hp-spectre-x360.png', NULL, NULL, 1, 4.80, 3, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(112, 'Lenovo ThinkPad X1 Carbon Gen 9', 'lenovo-thinkpad-x1-carbon-gen-9', 'PRD-0112', 'Laptop empresarial ultraligera y resistente.', 1599.99, 50, 'lenovo-x1-carbon.png', NULL, NULL, 1, 4.90, 3, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(113, 'Dell XPS 13', 'dell-xps-13', 'PRD-0113', 'Laptop premium con pantalla InfinityEdge.', 1199.99, 50, 'dell-xps-13.png', NULL, NULL, 1, 4.80, 3, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(114, 'Apple MacBook Pro M1 Pro', 'apple-macbook-pro-m1-pro', 'PRD-0114', 'Laptop profesional con chip M1 Pro y pantalla Liquid.', 1999.99, 50, 'macbook-pro-m1-pro.png', NULL, NULL, 1, 4.90, 3, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(115, 'ASUS ZenBook Duo 14', 'asus-zenbook-duo-14', 'PRD-0115', 'Laptop con pantalla secundaria ScreenPad Plus.', 1499.99, 50, 'asus-zenbook-duo.png', NULL, NULL, 1, 4.70, 3, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(116, 'HP Omen 15', 'hp-omen-15', 'PRD-0116', 'Laptop gamer con pantalla de 144Hz y procesador Ryzen 7.', 1399.99, 50, 'hp-omen-15.png', NULL, NULL, 1, 4.80, 3, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(117, 'Lenovo Legion 5', 'lenovo-legion-5', 'PRD-0117', 'Laptop gaming con tarjeta gráfica NVIDIA GeForce RTX.', 1599.99, 50, 'lenovo-legion-5.png', NULL, NULL, 1, 4.80, 3, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(118, 'Dell G5 15 SE', 'dell-g5-15-se', 'PRD-0118', 'Laptop gamer con procesador AMD Ryzen y gráficos Radeon.', 1299.99, 50, 'dell-g5-15-se.png', NULL, NULL, 1, 4.70, 3, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(119, 'Apple MacBook Air M2', 'apple-macbook-air-m2', 'PRD-0119', 'Nueva generación del MacBook Air con chip M2.', 1199.99, 50, 'macbook-air-m2.png', NULL, NULL, 1, 4.90, 3, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(120, 'ASUS ROG Zephyrus G14', 'asus-rog-zephyrus-g14', 'PRD-0120', 'Laptop gamer ultraligera con pantalla de 120Hz.', 1499.99, 50, 'asus-zephyrus-g14.png', NULL, NULL, 1, 4.80, 3, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(121, 'HP Elite Dragonfly', 'hp-elite-dragonfly', 'PRD-0121', 'Laptop empresarial convertible con diseño premium.', 1799.99, 50, 'hp-elite-dragonfly.png', NULL, NULL, 1, 4.80, 3, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(122, 'Lenovo Yoga 9i', 'lenovo-yoga-9i', 'PRD-0122', 'Laptop convertible con pantalla táctil.', 1599.99, 50, 'lenovo-yoga-9i.png', NULL, NULL, 1, 4.70, 3, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(123, 'Dell Latitude 7420', 'dell-latitude-7420', 'PRD-0123', 'Laptop empresarial con diseño duradero.', 1499.99, 50, 'dell-latitude-7420.png', NULL, NULL, 1, 4.80, 3, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(124, 'Apple MacBook Pro M1 Max', 'apple-macbook-pro-m1-max', 'PRD-0124', 'Laptop profesional con chip M1 Max y rendimiento extremo.', 2499.99, 50, 'macbook-pro-m1-max.png', NULL, NULL, 1, 4.90, 3, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(125, 'ASUS ProArt StudioBook Pro 16', 'asus-proart-studiobook-pro-16', 'PRD-0125', 'Laptop para profesionales con pantalla de 16 pulgadas.', 1999.99, 50, 'asus-studiobook-pro.png', NULL, NULL, 1, 4.80, 3, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(126, 'HP ZBook Create G7', 'hp-zbook-create-g7', 'PRD-0126', 'Laptop para streamers con gráficos NVIDIA Quadro.', 2199.99, 50, 'hp-zbook-create.png', NULL, NULL, 1, 4.80, 3, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(127, 'Lenovo ThinkPad P15 Gen 2', 'lenovo-thinkpad-p15-gen-2', 'PRD-0127', 'Laptop workstation con potencia de nivel profesional.', 2499.99, 50, 'lenovo-p15-gen2.png', NULL, NULL, 1, 4.90, 3, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(128, 'Dell Precision 7550', 'dell-precision-7550', 'PRD-0128', 'Laptop workstation con opciones de gráficos NVIDIA RTX.', 2699.99, 50, 'dell-precision-7550.png', NULL, NULL, 1, 4.80, 3, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(129, 'Apple Mac Pro (2023)', 'apple-mac-pro-2023', 'PRD-0129', 'Estación de trabajo de escritorio.', 5999.99, 50, 'mac-pro-2023.png', NULL, NULL, 1, 4.90, 3, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(130, 'ASUS ROG Strix Scar 17', 'asus-rog-strix-scar-17', 'PRD-0130', 'Laptop gamer con pantalla de 17 pulgadas.', 2499.99, 50, 'asus-scar-17.png', NULL, NULL, 1, 4.80, 3, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(131, 'Targus CityLite Pro Backpack', 'targus-citylite-pro-backpack', 'PRD-0131', 'Mochila urbana con compartimento para laptop.', 79.99, 50, 'targus-citylite.png', NULL, NULL, 1, 4.80, 4, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(132, 'Cooler Master NotePal X3', 'cooler-master-notepal-x3', 'PRD-0132', 'Base enfriadora con ventilador RGB y diseño ergonómico.', 69.99, 50, 'coolermaster-x3.png', NULL, NULL, 1, 4.70, 4, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(133, 'Anker PowerExpand Elite', 'anker-powerexpand-elite', 'PRD-0133', 'Docking station con múltiples puertos y carga rápida.', 299.99, 50, 'anker-thunderbolt-dock.png', NULL, NULL, 1, 4.80, 4, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(134, 'Logitech Ergo K860 Keyboard', 'logitech-ergo-k860-keyboard', 'PRD-0134', 'Teclado ergonómico dividido para mayor comodidad.', 129.99, 50, 'logitech-ergo-k860.png', NULL, NULL, 1, 4.90, 4, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(135, 'HP USB-C Universal Dock G5', 'hp-usb-c-universal-dock-g5', 'PRD-0135', 'Docking station universal para múltiples monitores.', 199.99, 50, 'hp-universal-dock.png', NULL, NULL, 1, 4.70, 4, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(136, 'Targus Drifter II Backpack', 'targus-drifter-ii-backpack', 'PRD-0136', 'Mochila con compartimento para laptop de hasta 17\".', 89.99, 50, 'targus-drifter.png', NULL, NULL, 1, 4.80, 4, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(137, 'Cooler Master MasterAccessory', 'cooler-master-masteraccessory', 'PRD-0137', 'Base enfriadora con ventiladores duales y diseño ajustable.', 59.99, 50, 'coolermaster-masteraccessory.png', NULL, NULL, 1, 4.70, 4, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(138, 'Anker PowerPort Atom III', 'anker-powerport-atom-iii', 'PRD-0138', 'Cargador compacto con tecnología PowerIQ para carga rápida.', 49.99, 50, 'anker-atom-iii.png', NULL, NULL, 1, 4.60, 4, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(139, 'Logitech MX Keys Keyboard', 'logitech-mx-keys-keyboard', 'PRD-0139', 'Teclado inalámbrico avanzado con retroiluminación.', 99.99, 50, 'logitech-mx-keys.png', NULL, NULL, 1, 4.80, 4, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(140, 'HP Thunderbolt Dock 120W G2', 'hp-thunderbolt-dock-120w-g2', 'PRD-0140', 'Docking station para múltiples monitores.', 1199.99, 50, 'hp-thunderbolt-dock.png', NULL, NULL, 1, 4.80, 4, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(141, 'Targus Cypress EcoSmart Backpack', 'targus-cypress-ecosmart-backpack', 'PRD-0141', 'Mochila ecológica con compartimento para laptop\".', 279.99, 50, 'targus-cypress.png', NULL, NULL, 1, 4.70, 4, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(142, 'Cooler Master NotePal U3 Plus', 'cooler-master-notepal-u3-plus', 'PRD-0142', 'Base enfriadora con ventilador y diseño ergonómico.', 151.99, 50, 'coolermaster-u3plus.png', NULL, NULL, 1, 4.60, 4, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(143, 'Anker PowerPort III Nano Charger', 'anker-powerport-iii-nano-charger', 'PRD-0143', 'Cargador ultra compacto con tecnología PowerIQ.', 79.99, 50, 'anker-nano-iii.png', NULL, NULL, 1, 4.60, 4, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(144, 'Logitech MX Anywhere 3 Mouse', 'logitech-mx-anywhere-3-mouse', 'PRD-0144', 'Ratón inalámbrico compacto para productividad.', 319.99, 50, 'logitech-mx-anywhere3.png', NULL, NULL, 1, 4.80, 4, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(145, 'Puma Laptop Sleeve', 'puma-laptop-sleeve', 'PRD-0145', 'Funda protectora para laptop con diseño elegante.', 119.99, 50, 'puma-laptop-sleeve.png', NULL, NULL, 1, 4.70, 4, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(146, 'Targus Newport Backpack', 'targus-newport-backpack', 'PRD-0146', 'Mochila resistente con compartimento para laptop\".', 319.99, 50, 'targus-newport.png', NULL, NULL, 1, 4.80, 4, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(147, 'Ultron Laptop Cooling Stand', 'ultron-laptop-cooling-stand', 'PRD-0147', 'Base enfriadora con ventiladores duales y diseño ajustable.', 239.99, 50, 'ultron-cooling-stand.png', NULL, NULL, 1, 4.70, 4, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(148, 'Anker PowerPort III Duo Charger', 'anker-powerport-iii-duo-charger', 'PRD-0148', 'Cargador compacto con dos puertos USB-C y PowerIQ.', 239.99, 50, 'anker-duo-iii.png', NULL, NULL, 1, 4.70, 4, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(149, 'Logitech MX Master 3S Mouse', 'logitech-mx-master-3s-mouse', 'PRD-0149', 'Ratón inalámbrico avanzado para productividad.', 439.99, 50, 'logitech-mx-master3s.png', NULL, NULL, 1, 4.90, 4, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(150, 'Dell WD19TB Thunderbolt Dock', 'dell-wd19tb-thunderbolt-dock', 'PRD-0150', 'Docking station para múltiples monitores.', 1199.99, 50, 'dell-wd19tb.png', NULL, NULL, 1, 4.80, 4, '2026-05-18 02:07:25', '2026-05-18 02:07:25'),
(151, 'Samsung Galaxy S23 Ultra', 'samsung-galaxy-s23-ultra', 'PRD-0151', 'Smartphone con cámara de 200MP y pantalla Dynamic AMOLED.', 4799.99, 50, 'samsung-s23-ultra.png', NULL, NULL, 1, 4.90, 6, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(152, 'iPhone 13 Pro Max', 'iphone-13-pro-max', 'PRD-0152', 'Smartphone Apple con chip A15 Bionic y pantalla ProMotion.', 4399.99, 50, 'iphone-13-pro-max.png', NULL, NULL, 1, 4.90, 6, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(153, 'Xiaomi Mi 11 Lite', 'xiaomi-mi-11-lite', 'PRD-0153', 'Smartphone delgado con pantalla AMOLED.', 1199.99, 50, 'mi-11-lite.png', NULL, NULL, 1, 4.60, 6, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(154, 'Anker PowerCore 20000 Power Bank', 'anker-powercore-20000-power-bank', 'PRD-0154', 'Batería externa de alta capacidad con carga rápida.', 199.99, 50, 'anker-powercore-20000.png', NULL, NULL, 1, 4.80, 6, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(155, 'JBL Live 650BTNC Headphones', 'jbl-live-650btnc-headphones', 'PRD-0155', 'Auriculares inalámbricos con cancelación de ruido activa.', 599.99, 50, 'jbl-live-650btnc.png', NULL, NULL, 1, 4.70, 6, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(156, 'Samsung Galaxy Z Flip3', 'samsung-galaxy-z-flip3', 'PRD-0156', 'Smartphone plegable con diseño compacto.', 3999.99, 50, 'samsung-z-flip3.png', NULL, NULL, 1, 4.80, 6, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(157, 'iPhone SE 2022', 'iphone-se-2022', 'PRD-0157', 'Smartphone Apple compacto con chip A15 Bionic.', 1719.99, 50, 'iphone-se-2022.png', NULL, NULL, 1, 4.70, 6, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(158, 'Xiaomi Poco X3 Pro', 'xiaomi-poco-x3-pro', 'PRD-0158', 'Smartphone gaming con procesador Snapdragon 860.', 1199.99, 50, 'poco-x3-pro.png', NULL, NULL, 1, 4.50, 6, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(159, 'Xiaomi Mi 11T Pro', 'xiaomi-mi-11t-pro', 'PRD-0159', 'Smartphone con cámara de 108MP y carga rápida de 120W.', 1999.99, 50, 'mi-11t-pro.png', NULL, NULL, 1, 4.70, 6, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(160, 'Motorola Moto G Power 2022', 'motorola-moto-g-power-2022', 'PRD-0160', 'Smartphone con batería de larga duración y pantalla de 6.5\".', 999.99, 50, 'moto-g-power-2022.png', NULL, NULL, 1, 4.60, 6, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(161, 'Samsung Galaxy A52s', 'samsung-galaxy-a52s', 'PRD-0161', 'Smartphone con pantalla Super AMOLED y cámara de 64MP.', 1599.99, 50, 'samsung-a52s.png', NULL, NULL, 1, 4.60, 6, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(162, 'iPhone 14 Pro Max', 'iphone-14-pro-max', 'PRD-0162', 'Smartphone Apple con chip A16 Bionic y pantalla ProMotion.', 4399.99, 50, 'iphone-14-pro-max.png', NULL, NULL, 1, 4.90, 6, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(163, 'Xiaomi Redmi Note 11 Pro', 'xiaomi-redmi-note-11-pro', 'PRD-0163', 'Smartphone con cámara de 108MP y carga rápida de 67W.', 1399.99, 50, 'redmi-note-11-pro.png', NULL, NULL, 1, 4.70, 6, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(164, 'Anker PowerCore III Elite', 'anker-powercore-iii-elite', 'PRD-0164', 'Batería externa de alta capacidad con carga rápida de 60W.', 399.99, 50, 'anker-powercore-iii-elite.png', NULL, NULL, 1, 4.80, 6, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(165, 'JBL Club Pro+ TWS Earbuds', 'jbl-club-pro-tws-earbuds', 'PRD-0165', 'Auriculares inalámbricos profesional y cancelación de ruido.', 799.99, 50, 'jbl-club-pro-plus.png', NULL, NULL, 1, 4.80, 6, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(166, 'Samsung Galaxy S21 FE', 'samsung-galaxy-s21-fe', 'PRD-0166', 'Smartphone con cámara de alta calidad y pantalla AMOLED.', 2799.99, 50, 'samsung-s21-fe.png', NULL, NULL, 1, 4.70, 6, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(167, 'iPhone XR', 'iphone-xr', 'PRD-0167', 'Smartphone Apple con chip A12 Bionic y pantalla Liquid.', 1999.99, 50, 'iphone-xr.png', NULL, NULL, 1, 4.70, 6, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(168, 'Xiaomi Mi Mix Fold', 'xiaomi-mi-mix-fold', 'PRD-0168', 'Smartphone plegable con pantalla AMOLED de gran tamaño.', 7199.99, 50, 'mi-mix-fold.png', NULL, NULL, 1, 4.80, 6, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(169, 'Motorola Edge 30 Pro', 'motorola-edge-30-pro', 'PRD-0169', 'Smartphone con cámara de 50MP y carga rápida de 68W.', 2799.99, 50, 'motorola-edge-30-pro.png', NULL, NULL, 1, 4.70, 6, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(170, 'iPhone 15 Pro Black Titanium', 'iphone-15-pro-black-titanium', 'PRD-0170', 'Smartphone Apple con chip A17 Pro y diseño de titanio.', 3199.99, 50, 'iphone-15-pro.png', NULL, NULL, 1, 4.90, 6, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(171, 'Levoit Core 300 Air Purifier', 'levoit-core-300-air-purifier', 'PRD-0171', 'Purificador de aire compacto y silencioso.', 129.99, 50, 'levoit-core-300.png', NULL, NULL, 1, 4.70, 7, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(172, 'Eero 6 Mesh WiFi Router', 'eero-6-mesh-wifi-router', 'PRD-0172', 'Sistema WiFi en malla.', 199.99, 50, 'eero-6-router.png', NULL, NULL, 1, 4.60, 7, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(173, 'Dyson V8 Cordless Vacuum', 'dyson-v8-cordless-vacuum', 'PRD-0173', 'Aspiradora inalámbrica con batería duradera.', 299.99, 50, 'dyson-v8.png', NULL, NULL, 1, 4.80, 7, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(174, 'Philips Hue White and Color', 'philips-hue-white-and-color', 'PRD-0174', 'Kit inicial de luces inteligentes con control por app.', 179.99, 50, 'philips-hue-starter.png', NULL, NULL, 1, 4.80, 7, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(175, 'Seville Classics 3-Tier', 'seville-classics-3-tier', 'PRD-0175', 'Carrito multiusos con ruedas, ideal para oficina y cocina.', 89.99, 50, 'seville-utility-cart.png', NULL, NULL, 1, 4.50, 7, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(176, 'Furinno Simple Compact Desk', 'furinno-simple-compact-desk', 'PRD-0176', 'Escritorio compacto ideal para espacios pequeños.', 69.99, 50, 'furinno-compact-desk.png', NULL, NULL, 1, 4.40, 7, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(177, 'Bamboo Monitor Stand with Drawer', 'bamboo-monitor-stand-with-drawer', 'PRD-0177', 'Elevador para monitor con cajón organizador de bambú.', 39.99, 50, 'bamboo-monitor-stand.png', NULL, NULL, 1, 4.60, 7, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(178, 'Mr. Coffee 12-Cup Coffee Maker', 'mr-coffee-12-cup-coffee-maker', 'PRD-0178', 'Cafetera de goteo con jarra térmica.', 49.99, 50, 'mrcoffee-12cup.png', NULL, NULL, 1, 4.50, 7, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(179, 'Post-it Super Sticky Notes', 'post-it-super-sticky-notes', 'PRD-0179', 'Notas adhesivas extra fuertes para tableros y paredes.', 12.99, 50, 'postit-super-sticky.png', NULL, NULL, 1, 4.60, 7, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(180, 'Anker PowerPort Strip 6', 'anker-powerport-strip-6', 'PRD-0180', 'Regleta con protección contra sobretensiones y 6 salidas.', 29.99, 50, 'anker-powerport-strip6.png', NULL, NULL, 1, 4.70, 7, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(181, 'HON 2-Drawer File Cabinet', 'hon-2-drawer-file-cabinet', 'PRD-0181', 'Archivador metálico de 2 cajones con llaves de seguridad.', 149.99, 50, 'hon-file-cabinet-2.png', NULL, NULL, 1, 4.60, 7, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(182, 'Kasa Smart Plug by TP-Link', 'kasa-smart-plug-by-tp-link', 'PRD-0182', 'Enchufe inteligente con control por app y programaciones.', 24.99, 50, 'tp-link-kasa-plug.png', NULL, NULL, 1, 4.70, 7, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(183, 'IKEA LACK Side Table', 'ikea-lack-side-table', 'PRD-0183', 'Mesa auxiliar minimalista y ligera para sala u oficina.', 29.99, 50, 'ikea-lack-side-table.png', NULL, NULL, 1, 4.50, 7, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(184, 'Gaiam Balance Ball Chair', 'gaiam-balance-ball-chair', 'PRD-0184', 'Silla bola para postura activa y comodidad.', 119.99, 50, 'gaiam-balance-ball-chair.png', NULL, NULL, 1, 4.40, 7, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(185, 'Leather Desk Pad', 'leather-desk-pad', 'PRD-0185', 'Protector de escritorio en cuero sintético.', 34.99, 50, 'leather-desk-pad.png', NULL, NULL, 1, 4.60, 7, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(186, 'Nanoleaf Canvas Smarter Kit', 'nanoleaf-canvas-smarter-kit', 'PRD-0186', 'Paneles de luz táctiles y personalizables para ambiente.', 199.99, 50, 'nanoleaf-canvas.png', NULL, NULL, 1, 4.80, 7, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(187, 'Bamboo Desk Organizer', 'bamboo-desk-organizer', 'PRD-0187', 'Organizador de escritorio con compartimentos.', 19.99, 50, 'bamboo-desk-organizer.png', NULL, NULL, 1, 4.50, 7, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(188, 'Herman Miller Aeron Chair', 'herman-miller-aeron-chair', 'PRD-0188', 'Silla ergonómica de alto rendimiento.', 999.99, 50, 'hermanmiller-aeron.png', NULL, NULL, 1, 4.90, 7, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(189, 'Edison Bulb String Lights', 'edison-bulb-string-lights', 'PRD-0189', 'Luces tipo Edison para ambientación interior y exterior.', 24.99, 50, 'edison-string-lights.png', NULL, NULL, 1, 4.60, 7, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(190, 'Seagate Portable 2TB External HDD', 'seagate-portable-2tb-external-hdd', 'PRD-0190', 'Disco duro externo portátil.', 79.99, 50, 'seagate-2tb-portable.png', NULL, NULL, 1, 4.70, 7, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(191, 'Sonos Arc', 'sonos-arc', 'PRD-0191', 'Barra de sonido premium con formato Dolby Atmos.', 899.99, 50, 'sonos-arc.png', NULL, NULL, 1, 4.90, 8, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(192, 'Bose Smart Soundbar 700', 'bose-smart-soundbar-700', 'PRD-0192', 'Barra de sonido con asistente integrado y diálogo claro.', 699.99, 50, 'bose-soundbar-700.png', NULL, NULL, 1, 4.80, 8, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(193, 'Yamaha RX-V6A Receiver', 'yamaha-rx-v6a-receiver', 'PRD-0193', 'Receptor AV 7.2 con soporte 4K y múltiples entradas HDMI.', 799.99, 50, 'yamaha-rx-v6a.png', NULL, NULL, 1, 4.70, 8, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(194, 'JBL PartyBox 310', 'jbl-partybox-310', 'PRD-0194', 'Altavoz portátil de alto rendimiento para fiestas.', 449.99, 50, 'jbl-partybox-310.png', NULL, NULL, 1, 4.60, 8, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(195, 'Shure SM7B', 'shure-sm7b', 'PRD-0195', 'Micrófono dinámico profesional para voz y podcasting.', 399.99, 50, 'shure-sm7b.png', NULL, NULL, 1, 4.90, 8, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(196, 'Audio-Technica AT-LP120X', 'audio-technica-at-lp120x', 'PRD-0196', 'Tocadiscos de tracción directa con preamplificador.', 249.99, 50, 'at-lp120x.png', NULL, NULL, 1, 4.60, 8, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(197, 'Pro-Ject Debut Carbon', 'pro-ject-debut-carbon', 'PRD-0197', 'Tocadiscos de alta fidelidad con brazo de carbono.', 399.99, 50, 'project-debut-carbon.png', NULL, NULL, 1, 4.80, 8, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(198, 'iFi Zen DAC', 'ifi-zen-dac', 'PRD-0198', 'DAC y amplificador portátil para audio de alta resolución.', 129.99, 50, 'ifi-zen-dac.png', NULL, NULL, 1, 4.70, 8, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(199, 'KRK Rokit 5 G4', 'krk-rokit-5-g4', 'PRD-0199', 'Monitor de estudio activo de 5\" con respuesta precisa.', 179.99, 50, 'krk-rokit-5-g4.png', NULL, NULL, 1, 4.70, 8, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(200, 'JBL 10\" Subwoofer', 'jbl-10-subwoofer', 'PRD-0200', 'Subwoofer para sistema doméstico con graves potentes.', 299.99, 50, 'jbl-10-subwoofer.png', NULL, NULL, 1, 4.60, 8, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(201, 'Klipsch Reference Bookshelf', 'klipsch-reference-bookshelf', 'PRD-0201', 'Altavoces de estantería con sonido dinámico y detallado.', 249.99, 50, 'klipsch-bookshelf.png', NULL, NULL, 1, 4.80, 8, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(202, 'Marantz PM6007', 'marantz-pm6007', 'PRD-0202', 'Amplificador integrado para audiófilos con entrada phono.', 699.99, 50, 'marantz-pm6007.png', NULL, NULL, 1, 4.80, 8, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(203, 'Pioneer DJ 2-Channel Mixer', 'pioneer-dj-2-channel-mixer', 'PRD-0203', 'Mixer compacto para DJs con control intuitivo.', 499.99, 50, 'pioneer-dj-mixer.png', NULL, NULL, 1, 4.60, 8, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(204, 'Karaoke HOME System', 'karaoke-home-system', 'PRD-0204', 'Sistema de karaoke con micrófonos inalámbricos incluidos.', 179.99, 50, 'karaoke-home-system.png', NULL, NULL, 1, 4.50, 8, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(205, 'Sound Absorbing Panels (6-pack)', 'sound-absorbing-panels-6-pack', 'PRD-0205', 'Paneles acústicos para mejorar la sala de grabación.', 89.99, 50, 'acoustic-panels-6pack.png', NULL, NULL, 1, 4.40, 8, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(206, 'Vinyl Record Cleaning Kit', 'vinyl-record-cleaning-kit', 'PRD-0206', 'Kit de limpieza para vinilos, incluye cepillo y líquido.', 29.99, 50, 'vinyl-cleaning-kit.png', NULL, NULL, 1, 4.60, 8, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(207, 'Denon DHT-S216 Soundbar', 'denon-dht-s216-soundbar', 'PRD-0207', 'Soundbar con subwoofer integrado y Bluetooth.', 249.99, 50, 'denon-dht-s216.png', NULL, NULL, 1, 4.50, 8, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(208, 'Sony STR-DH790 Receiver', 'sony-str-dh790-receiver', 'PRD-0208', 'Receptor AV 7.2 con soporte HDCP 2.2 y sonido envolvente.', 399.99, 50, 'sony-str-dh790.png', NULL, NULL, 1, 4.60, 8, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(209, 'Anker Soundcore Motion+', 'anker-soundcore-motion', 'PRD-0209', 'Altavoz Bluetooth con sonido Hi-Res y buena autonomía.', 129.99, 50, 'anker-soundcore-motionplus.png', NULL, NULL, 1, 4.70, 8, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(210, 'Beyerdynamic DT 770 Pro', 'beyerdynamic-dt-770-pro', 'PRD-0210', 'Auriculares cerrados de estudio.', 149.99, 50, 'beyerdynamic-dt770-pro.png', NULL, NULL, 1, 4.80, 8, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(211, 'SteelSeries Apex Pro TKL', 'steelseries-apex-pro-tkl', 'PRD-0211', 'Teclado mecánico con switches ajustables para gaming.', 229.99, 50, 'steelseries-apex-pro-tkl.png', NULL, NULL, 1, 4.80, 9, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(212, 'Glorious Model O Wireless', 'glorious-model-o-wireless', 'PRD-0212', 'Ratón ultraligero inalámbrico con sensor.', 149.99, 50, 'glorious-model-o-wireless.png', NULL, NULL, 1, 4.80, 9, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(213, 'Razer BlackWidow V4 Pro', 'razer-blackwidow-v4-pro', 'PRD-0213', 'Teclado mecánico para gaming con switches ópticos.', 249.99, 50, 'razer-blackwidow-v4-pro.png', NULL, NULL, 1, 4.80, 9, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(214, 'SteelSeries Arctis Nova Pro', 'steelseries-arctis-nova-pro', 'PRD-0214', 'Auriculares gaming con cancelación de ruido.', 399.99, 50, 'steelseries-arctis-nova-pro.png', NULL, NULL, 1, 4.80, 9, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(215, 'Elgato Stream Deck XL', 'elgato-stream-deck-xl', 'PRD-0215', 'Controlador con teclas programables para streamers.', 249.99, 50, 'elgato-stream-deck-xl.png', NULL, NULL, 1, 4.70, 9, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(216, 'Xbox Series X Controller', 'xbox-series-x-controller', 'PRD-0216', 'Mando inalámbrico para Xbox con respuesta precisa.', 149.99, 50, 'xbox-series-x-controller.png', NULL, NULL, 1, 4.80, 9, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(217, 'PlayStation DualSense Edge', 'playstation-dualsense-edge', 'PRD-0217', 'Control premium con botones personalizables para PS5.', 239.99, 50, 'dualsense-edge.png', NULL, NULL, 1, 4.90, 9, '2026-05-18 02:07:26', '2026-05-18 02:07:26');
INSERT INTO `productos` (`id`, `nombre`, `slug`, `sku`, `descripcion`, `precio`, `stock`, `imagen`, `marca`, `modelo`, `estado`, `rating`, `categoria_id`, `created_at`, `updated_at`) VALUES
(218, 'BenQ Zowie XL2546K Monitor', 'benq-zowie-xl2546k-monitor', 'PRD-0218', 'Monitor gaming profesional 240Hz con DyAc+.', 499.99, 50, 'benq-zowie-xl2546k.png', NULL, NULL, 1, 4.70, 9, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(219, 'AOC Agon 27G2E', 'aoc-agon-27g2e', 'PRD-0219', 'Monitor gaming IPS de 27\" con frecuencia de 165Hz.', 269.99, 50, 'aoc-agon-27g2e.png', NULL, NULL, 1, 4.60, 9, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(220, 'Razer Viper Ultimate', 'razer-viper-ultimate', 'PRD-0220', 'Ratón gaming inalámbrico con sensor de alta precisión.', 129.99, 50, 'razer-viper-ultimate.png', NULL, NULL, 1, 4.90, 9, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(221, 'HyperX Cloud II Wireless', 'hyperx-cloud-ii-wireless', 'PRD-0221', 'Auriculares inalámbricos con sonido envolvente 7.1.', 199.99, 50, 'hyperx-cloud-ii-wireless.png', NULL, NULL, 1, 4.70, 9, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(222, 'Corsair MM300 Extended Mouse Pad', 'corsair-mm300-extended-mouse-pad', 'PRD-0222', 'Alfombrilla gigante para teclado y ratón con base.', 59.99, 50, 'corsair-mm300-extended.png', NULL, NULL, 1, 4.60, 9, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(223, 'Razer Huntsman Mini', 'razer-huntsman-mini', 'PRD-0223', 'Teclado mecánico compacto 60% con switches ópticos.', 129.99, 50, 'razer-huntsman-mini.png', NULL, NULL, 1, 4.80, 9, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(224, 'ASUS ROG Strix Scope RX', 'asus-rog-strix-scope-rx', 'PRD-0224', 'Teclado mecánico RGB con diseño ancho para gaming.', 219.99, 50, 'asus-rog-strix-scope-rx.png', NULL, NULL, 1, 4.70, 9, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(225, 'MSI Clutch GM41 Lightweight', 'msi-clutch-gm41-lightweight', 'PRD-0225', 'Ratón gaming ultraligero para sesiones extensas.', 89.99, 50, 'msi-clutch-gm41.png', NULL, NULL, 1, 4.50, 9, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(226, 'Philips Hue Play HDMI Sync Box', 'philips-hue-play-hdmi-sync-box', 'PRD-0226', 'Sincroniza la iluminación con el contenido del televisor.', 229.99, 50, 'philips-hue-play-sync-box.png', NULL, NULL, 1, 4.40, 9, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(227, 'Acer Nitro 5 Gaming Laptop', 'acer-nitro-5-gaming-laptop', 'PRD-0227', 'Laptop gamer con tarjeta RTX y refrigeración avanzada.', 1099.99, 50, 'acer-nitro-5.png', NULL, NULL, 1, 4.70, 9, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(228, 'NZXT H510 Gaming Case', 'nzxt-h510-gaming-case', 'PRD-0228', 'Torre para PC con flujo de aire optimizado y diseño limpio.', 79.99, 50, 'nzxt-h510.png', NULL, NULL, 1, 4.60, 9, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(229, 'Logitech G502 X Plus', 'logitech-g502-x-plus', 'PRD-0229', 'Ratón gaming con pesas ajustables y botones.', 149.99, 50, 'logitech-g502-x-plus.png', NULL, NULL, 1, 4.80, 9, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(230, 'Razer Naga X', 'razer-naga-x', 'PRD-0230', 'Ratón MMO con 12 botones laterales configurables.', 129.99, 50, 'razer-naga-x.png', NULL, NULL, 1, 4.70, 9, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(231, 'Kate Spade Smart Phone Wallet', 'kate-spade-smart-phone-wallet', 'PRD-0231', 'Billetera de cuero con soporte para teléfono y ranuras.', 79.99, 50, 'kate-spade-wallet.png', NULL, NULL, 1, 4.60, 10, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(232, 'Moleskine Classic Notebook', 'moleskine-classic-notebook', 'PRD-0232', 'Cuaderno de tapa dura para notas y bocetos.', 24.99, 50, 'moleskine-notebook.png', NULL, NULL, 1, 4.70, 10, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(233, 'Fjallraven Kanken Mini', 'fjallraven-kanken-mini', 'PRD-0233', 'Mochila compacta y resistente para uso diario.', 69.99, 50, 'fjallraven-kanken-mini.png', NULL, NULL, 1, 4.80, 10, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(234, 'Saddleback Leather Card Holder', 'saddleback-leather-card-holder', 'PRD-0234', 'Porta tarjetas de cuero con diseño minimalista.', 34.99, 50, 'saddleback-card-holder.png', NULL, NULL, 1, 4.50, 10, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(235, 'Beats Flex Wireless Earbuds', 'beats-flex-wireless-earbuds', 'PRD-0235', 'Auriculares inalámbricos cómodos con ajuste seguro.', 59.99, 50, 'beats-flex-earbuds.png', NULL, NULL, 1, 4.60, 10, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(236, 'Parker Jotter Ballpoint Pen', 'parker-jotter-ballpoint-pen', 'PRD-0236', 'Bolígrafo elegante con clic clásico y tinta suave.', 19.99, 50, 'parker-jotter-pen.png', NULL, NULL, 1, 4.70, 10, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(237, 'Tile Mate Tracker', 'tile-mate-tracker', 'PRD-0237', 'Localizador Bluetooth para llaves y objetos personales.', 29.99, 50, 'tile-mate-tracker.png', NULL, NULL, 1, 4.50, 10, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(238, 'Herschel Supply Tumbler', 'herschel-supply-tumbler', 'PRD-0238', 'Vaso térmico reutilizable para bebidas calientes y frías.', 24.99, 50, 'herschel-tumbler.png', NULL, NULL, 1, 4.60, 10, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(239, 'Oakley Holbrook Sunglasses', 'oakley-holbrook-sunglasses', 'PRD-0239', 'Gafas de sol deportivas con montura ligera.', 129.99, 50, 'oakley-holbrook.png', NULL, NULL, 1, 4.80, 10, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(240, 'North Face Beanie', 'north-face-beanie', 'PRD-0240', 'Gorro cálido y suave para clima frío.', 29.99, 50, 'north-face-beanie.png', NULL, NULL, 1, 4.70, 10, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(241, 'Mujjo Leather Gloves', 'mujjo-leather-gloves', 'PRD-0241', 'Guantes táctiles de cuero premium para pantalla táctil.', 49.99, 50, 'mujjo-leather-gloves.png', NULL, NULL, 1, 4.60, 10, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(242, 'Anker PowerCore Slim 10000', 'anker-powercore-slim-10000', 'PRD-0242', 'Batería portátil delgada de alta capacidad para smartphone.', 39.99, 50, 'anker-powercore-slim.png', NULL, NULL, 1, 4.80, 10, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(243, 'Sony WF-C500 Truly Wireless', 'sony-wf-c500-truly-wireless', 'PRD-0243', 'Auriculares inalámbricos con sonido claro y autonomía.', 99.99, 50, 'sony-wf-c500.png', NULL, NULL, 1, 4.70, 10, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(244, 'Fossil Smartwatch Gen 6', 'fossil-smartwatch-gen-6', 'PRD-0244', 'Smartwatch elegante con seguimiento de actividad.', 199.99, 50, 'fossil-gen6-smartwatch.png', NULL, NULL, 1, 4.60, 10, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(245, 'Ray-Ban Wayfarer Folding', 'ray-ban-wayfarer-folding', 'PRD-0245', 'Gafas de sol plegables fáciles de guardar.', 179.99, 50, 'rayban-wayfarer-folding.png', NULL, NULL, 1, 4.80, 10, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(246, 'Herschel Supply Travel Kit', 'herschel-supply-travel-kit', 'PRD-0246', 'Neceser de viaje con compartimentos.', 29.99, 50, 'herschel-travel-kit.png', NULL, NULL, 1, 4.50, 10, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(247, 'Jack Black Double-Duty Lip Balm', 'jack-black-double-duty-lip-balm', 'PRD-0247', 'Bálsamo labial hidratante con protector solar.', 12.99, 50, 'jackblack-lip-balm.png', NULL, NULL, 1, 4.70, 10, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(248, 'Tumi Alpha Key Case', 'tumi-alpha-key-case', 'PRD-0248', 'Llavero de piel con compartimento para tarjetas y llaves.', 64.99, 50, 'tumi-alpha-key-case.png', NULL, NULL, 1, 4.60, 10, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(249, 'Costa Del Mar Sunglasses', 'costa-del-mar-sunglasses', 'PRD-0249', 'Gafas de sol polarizadas para protección y estilo.', 159.99, 50, 'costa-del-mar-sunglasses.png', NULL, NULL, 1, 4.80, 10, '2026-05-18 02:07:26', '2026-05-18 02:07:26'),
(250, 'Lululemon Everywhere Belt Bag', 'lululemon-everywhere-belt-bag', 'PRD-0250', 'Riñonera deportiva con múltiples bolsillos.', 49.99, 50, 'lululemon-belt-bag.png', NULL, NULL, 1, 4.70, 10, '2026-05-18 02:07:26', '2026-05-18 02:07:26');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre_rol` varchar(255) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `nombre_rol`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'Administrador del sistema', '2026-05-18 02:07:24', '2026-05-18 02:07:24'),
(2, 'Cliente', 'Usuario final', '2026-05-18 02:07:24', '2026-05-18 02:07:24');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `dni` varchar(20) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `sexo` varchar(20) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `rol_id` bigint(20) UNSIGNED NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `facebook_id` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `dni`, `telefono`, `fecha_nacimiento`, `sexo`, `email_verified_at`, `password`, `rol_id`, `remember_token`, `created_at`, `updated_at`, `google_id`, `facebook_id`, `avatar`) VALUES
(1, 'Admin Truxup', 'admin@truxup.com', '00000000', '999888777', NULL, NULL, NULL, '$2y$12$o5PKDvB.WO3WJ2jVX1m3S.JAZEE.ulibkjRfXHxPSLagmdltin99i', 1, NULL, '2026-05-18 02:07:24', '2026-05-18 02:13:53', NULL, NULL, 'avatars/1779052433_6a0a2f91d8d76.png'),
(2, 'Juan Perez', 'cliente@truxup.com', '12345678', '945123456', '1990-05-15', 'masculino', NULL, '$2y$12$lKnWVxb.3dIUnM5J5kD0heOCsSDobM6hsdoZ2xEDXpJK7skl5y/8S', 2, NULL, '2026-05-18 02:07:25', '2026-05-18 02:07:25', NULL, NULL, NULL),
(3, 'Maria Garcia', 'maria.garcia@example.com', '10445554', '976314530', NULL, NULL, NULL, '$2y$12$ne/xbdCLovPZCjJB967aPePTgxXCcjW2ThLyqpvct8J0P9mkZThBO', 2, NULL, '2026-05-18 02:07:27', '2026-05-18 02:07:27', NULL, NULL, NULL),
(4, 'Carlos Rodriguez', 'carlos.rodriguez@example.com', '96681870', '997515284', NULL, NULL, NULL, '$2y$12$TvqYicKf4QZ999eeGH3...Mai1psXbRmgm9vPlElJglfhqi4lkk3G', 2, NULL, '2026-05-18 02:07:27', '2026-05-18 02:07:27', NULL, NULL, NULL),
(5, 'Ana Martinez', 'ana.martinez@example.com', '35756032', '918953874', NULL, NULL, NULL, '$2y$12$ei9wFOVBBFL3wbDsufFGrOeaHIUcmmET3R6PfJNBnbj/Xww3/GIOm', 2, NULL, '2026-05-18 02:07:27', '2026-05-18 02:07:27', NULL, NULL, NULL),
(6, 'Luis Hernandez', 'luis.hernandez@example.com', '54311794', '960735811', NULL, NULL, NULL, '$2y$12$ZqVXPssKV76Kj6veapB3DOoCv/Dms8EyqQnZHg7vCv8Jk2YqjIDpW', 2, NULL, '2026-05-18 02:07:27', '2026-05-18 02:07:27', NULL, NULL, NULL),
(7, 'Sofia Lopez', 'sofia.lopez@example.com', '32687620', '920657906', NULL, NULL, NULL, '$2y$12$d8ZhbVGwftR/vFdeQydAnua0U9W/TXGUPqtkC6QvdXIL/l6WwucFe', 2, NULL, '2026-05-18 02:07:28', '2026-05-18 02:07:28', NULL, NULL, NULL),
(8, 'LA_BANCA (Junior Ray)', 'juniorgamer524@gmail.com', NULL, NULL, NULL, NULL, NULL, '$2y$12$V7HycQM/BpS8WBLOLquH3O53UDiuCEbXdX.Qzd0zNjKBVlTuEIdLK', 2, NULL, '2026-05-18 02:15:21', '2026-05-18 02:16:16', '103868521749750392439', NULL, 'https://lh3.googleusercontent.com/a/ACg8ocKY4ADKx_qH69mkEggOd5Vl20OyO6MgwjzExSp8Jp3foS7hEBaQ=s96-c');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `fecha_venta` timestamp NOT NULL DEFAULT current_timestamp(),
  `total` decimal(10,2) NOT NULL,
  `estado` enum('pendiente','pagado','enviado','completado','cancelado') NOT NULL DEFAULT 'pendiente',
  `metodo_pago` varchar(255) NOT NULL DEFAULT 'Efectivo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `direccion_id` bigint(20) UNSIGNED DEFAULT NULL,
  `costo_envio` decimal(8,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id`, `user_id`, `fecha_venta`, `total`, `estado`, `metodo_pago`, `created_at`, `updated_at`, `direccion_id`, `costo_envio`) VALUES
(1, 7, '2026-04-18 06:07:28', 259.97, 'cancelado', 'Tarjeta', '2026-04-18 06:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(2, 3, '2026-05-14 21:07:28', 1199.99, 'completado', 'Tarjeta', '2026-05-14 21:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(3, 4, '2026-04-22 12:07:28', 1149.91, 'pagado', 'PayPal', '2026-04-22 12:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(4, 2, '2026-04-30 11:07:28', 799.98, 'completado', 'PayPal', '2026-04-30 11:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(5, 2, '2026-05-14 14:07:28', 3419.92, 'completado', 'Tarjeta', '2026-05-14 14:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(6, 5, '2026-05-06 18:07:28', 11699.94, 'enviado', 'Tarjeta', '2026-05-06 18:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(7, 2, '2026-04-28 10:07:28', 3379.93, 'completado', 'Tarjeta', '2026-04-28 10:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(8, 7, '2026-04-20 15:07:28', 10549.94, 'cancelado', 'Tarjeta', '2026-04-20 15:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(9, 4, '2026-04-18 16:07:28', 2669.97, 'completado', 'PayPal', '2026-04-18 16:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(10, 2, '2026-05-12 07:07:28', 9049.97, 'enviado', 'Tarjeta', '2026-05-12 07:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(11, 6, '2026-05-17 03:07:28', 599.91, 'enviado', 'Tarjeta', '2026-05-17 03:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(12, 5, '2026-05-08 10:07:28', 5279.92, 'completado', 'Tarjeta', '2026-05-08 10:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(13, 7, '2026-05-10 09:07:28', 119.98, 'cancelado', 'PayPal', '2026-05-10 09:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(14, 5, '2026-05-08 13:07:28', 254.96, 'cancelado', 'PayPal', '2026-05-08 13:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(15, 5, '2026-04-18 18:07:28', 8699.94, 'completado', 'PayPal', '2026-04-18 18:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(16, 6, '2026-05-12 04:07:28', 4479.92, 'pendiente', 'PayPal', '2026-05-12 04:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(17, 6, '2026-05-03 22:07:28', 49.98, 'cancelado', 'PayPal', '2026-05-03 22:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(18, 7, '2026-05-16 12:07:28', 6009.93, 'cancelado', 'PayPal', '2026-05-16 12:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(19, 6, '2026-04-24 20:07:28', 1389.95, 'enviado', 'Tarjeta', '2026-04-24 20:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(20, 4, '2026-04-24 14:07:28', 3129.96, 'pagado', 'PayPal', '2026-04-24 14:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(21, 3, '2026-04-30 13:07:28', 3149.96, 'pendiente', 'Tarjeta', '2026-04-30 13:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(22, 5, '2026-05-12 00:07:28', 334.96, 'pendiente', 'PayPal', '2026-05-12 00:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(23, 4, '2026-04-27 13:07:28', 1119.96, 'completado', 'PayPal', '2026-04-27 13:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(24, 4, '2026-05-02 20:07:28', 5399.95, 'cancelado', 'PayPal', '2026-05-02 20:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(25, 3, '2026-05-02 07:07:28', 79.99, 'enviado', 'PayPal', '2026-05-02 07:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(26, 5, '2026-04-20 20:07:28', 2129.94, 'cancelado', 'Tarjeta', '2026-04-20 20:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(27, 5, '2026-04-27 12:07:28', 319.99, 'enviado', 'PayPal', '2026-04-27 12:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(28, 4, '2026-04-29 23:07:28', 989.94, 'enviado', 'Tarjeta', '2026-04-29 23:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(29, 2, '2026-05-01 10:07:28', 229.99, 'completado', 'PayPal', '2026-05-01 10:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(30, 2, '2026-05-17 05:07:28', 19599.93, 'pagado', 'Tarjeta', '2026-05-17 05:07:28', '2026-05-18 02:07:28', NULL, 0.00),
(31, 8, '2026-05-18 02:18:12', 79.98, 'cancelado', 'Tarjeta', '2026-05-18 02:18:12', '2026-05-18 02:19:02', 1, 0.00);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `carritos`
--
ALTER TABLE `carritos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `carritos_user_id_producto_id_unique` (`user_id`,`producto_id`),
  ADD KEY `carritos_producto_id_foreign` (`producto_id`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categorias_slug_unique` (`slug`);

--
-- Indices de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detalle_ventas_venta_id_foreign` (`venta_id`),
  ADD KEY `detalle_ventas_producto_id_foreign` (`producto_id`);

--
-- Indices de la tabla `direcciones`
--
ALTER TABLE `direcciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `direcciones_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `newsletter_subscribers_email_unique` (`email`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `productos_slug_unique` (`slug`),
  ADD UNIQUE KEY `productos_sku_unique` (`sku`),
  ADD KEY `productos_categoria_id_foreign` (`categoria_id`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_rol_id_foreign` (`rol_id`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ventas_user_id_foreign` (`user_id`),
  ADD KEY `ventas_direccion_id_foreign` (`direccion_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `carritos`
--
ALTER TABLE `carritos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT de la tabla `direcciones`
--
ALTER TABLE `direcciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de la tabla `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=251;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `carritos`
--
ALTER TABLE `carritos`
  ADD CONSTRAINT `carritos_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `carritos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD CONSTRAINT `detalle_ventas_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`),
  ADD CONSTRAINT `detalle_ventas_venta_id_foreign` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `direcciones`
--
ALTER TABLE `direcciones`
  ADD CONSTRAINT `direcciones_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_categoria_id_foreign` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_rol_id_foreign` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`);

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_direccion_id_foreign` FOREIGN KEY (`direccion_id`) REFERENCES `direcciones` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ventas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
