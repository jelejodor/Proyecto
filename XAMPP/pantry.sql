-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 04-11-2026 a las 00:05:47
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `pantry`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial`
--

CREATE TABLE `historial` (
  `id` int(10) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `nombre_producto` varchar(150) NOT NULL,
  `categoria` enum('alimentos','limpieza','higiene') NOT NULL,
  `motivo` enum('agotado') NOT NULL DEFAULT 'agotado',
  `fecha_agotado` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `historial`
--

INSERT INTO `historial` (`id`, `usuario_id`, `nombre_producto`, `categoria`, `motivo`, `fecha_agotado`) VALUES
(1, 5, 'leche 1l', 'alimentos', 'agotado', '2026-09-07'),
(2, 5, 'leche 2l', 'alimentos', 'agotado', '2026-09-07'),
(5, 5, 'arroz 1 kg', 'alimentos', 'agotado', '2026-09-08'),
(6, 8, 'Detergente', 'limpieza', 'agotado', '2026-09-08'),
(15, 10, 'Desodorante de ambiente', 'limpieza', 'agotado', '2026-10-06');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notas`
--

CREATE TABLE `notas` (
  `id` int(10) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `contenido` text NOT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `notas`
--

INSERT INTO `notas` (`id`, `usuario_id`, `titulo`, `contenido`, `fecha_creacion`, `fecha_actualizacion`) VALUES
(11, 5, 'nada sobre jele', 'jijiji', '2026-09-11 10:25:56', '2026-09-11 10:25:56'),
(12, 10, 'Comprar frutas', 'Manzana\r\nNaranja \r\nPera', '2026-09-13 21:53:05', '2026-09-13 21:53:05'),
(17, 11, 'Compra de Carnes', 'xdxd', '2026-09-14 15:25:44', '2026-09-14 15:25:44'),
(19, 11, 'Compra de Carnes', 'xdxd', '2026-09-14 15:25:48', '2026-09-14 15:25:48'),
(20, 11, 'Compra de Carnes', 'xdxd', '2026-09-14 15:25:50', '2026-09-14 15:25:50'),
(21, 11, 'Compra de Carnes', 'xdxd', '2026-09-14 15:25:52', '2026-09-14 15:25:52'),
(23, 10, 'Compras del dia', 'Detergente\r\nJabon', '2026-09-24 17:23:11', '2026-09-24 17:23:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(10) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `categoria` enum('alimentos','limpieza','higiene') NOT NULL,
  `cantidad` int(10) UNSIGNED DEFAULT NULL,
  `fecha_adquisicion` date NOT NULL,
  `fecha_vencimiento` date DEFAULT NULL,
  `notas` text DEFAULT NULL,
  `es_sensor` tinyint(1) NOT NULL DEFAULT 0,
  `sensor_id` int(10) UNSIGNED DEFAULT NULL,
  `peso_actual` decimal(10,2) DEFAULT NULL,
  `peso_minimo` decimal(10,2) DEFAULT NULL,
  `tara` decimal(10,2) DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `usuario_id`, `nombre`, `categoria`, `cantidad`, `fecha_adquisicion`, `fecha_vencimiento`, `notas`, `es_sensor`, `sensor_id`, `peso_actual`, `peso_minimo`, `tara`, `fecha_creacion`, `fecha_actualizacion`) VALUES
(1, 5, 'arroz 1 kg', 'alimentos', 4, '2026-09-07', '2026-09-12', 'prueba', 0, NULL, NULL, NULL, NULL, '2026-09-07 15:07:30', '2026-09-07 15:07:30'),
(6, 5, 'leche 3 l', 'alimentos', 1, '2026-09-07', '2026-09-08', 'prueba', 0, NULL, NULL, NULL, NULL, '2026-09-07 18:03:44', '2026-09-07 18:03:44'),
(16, 8, 'harina', 'alimentos', 1, '2026-09-08', '2026-09-18', 'lirio trabesty', 0, NULL, NULL, NULL, NULL, '2026-09-08 14:26:24', '2026-09-08 14:27:28'),
(18, 8, 'FIDEO', 'alimentos', 1, '2026-09-25', NULL, '', 0, NULL, NULL, NULL, NULL, '2026-09-08 14:31:14', '2026-09-08 14:31:56'),
(28, 10, 'Detergente', 'limpieza', 1, '2026-09-01', '2026-09-13', 'Prueba', 0, NULL, NULL, NULL, NULL, '2026-09-13 21:49:31', '2026-09-13 21:49:31'),
(32, 10, 'Azucar', 'alimentos', 1, '2026-09-13', '2026-11-19', 'Prueba', 0, NULL, NULL, NULL, NULL, '2026-09-13 22:36:20', '2026-09-24 17:26:10'),
(34, 10, 'Arroz', 'alimentos', 12, '2026-09-14', '2026-09-16', '', 0, NULL, NULL, NULL, NULL, '2026-09-14 13:39:07', '2026-10-06 16:28:57'),
(37, 11, 'Pasta de dientes', 'higiene', 3, '2026-09-12', '2026-09-16', 'xdxdxdxdxdxdxdxdxdxdxdxdx67676767767676776', 0, NULL, NULL, NULL, NULL, '2026-09-14 15:20:03', '2026-09-14 15:20:03'),
(38, 11, 'Cafe 500 g', 'alimentos', 3, '2026-09-01', '2026-09-23', '', 0, NULL, NULL, NULL, NULL, '2026-09-14 15:31:13', '2026-09-14 15:31:13'),
(41, 10, 'Jabón', 'higiene', 997, '2026-09-14', NULL, '', 0, NULL, NULL, NULL, NULL, '2026-09-14 16:53:25', '2026-10-06 16:27:29'),
(43, 10, 'Café 200 g', 'alimentos', 1, '2026-09-26', '2026-11-21', '', 0, NULL, NULL, NULL, NULL, '2026-09-22 17:25:28', '2026-10-06 14:30:04'),
(47, 12, 'Banana', 'alimentos', 67, '2026-09-29', '2026-10-06', '', 0, NULL, NULL, NULL, NULL, '2026-09-29 14:22:27', '2026-09-29 14:22:27'),
(49, 12, 'Jele', 'limpieza', 50, '2026-09-29', '2026-10-07', 'le compre a jele', 0, NULL, NULL, NULL, NULL, '2026-09-29 14:23:48', '2026-09-29 14:23:48'),
(50, 12, 'Lirio', 'alimentos', 1000, '2026-09-29', '2027-02-15', 'le compre a lirio', 0, NULL, NULL, NULL, NULL, '2026-09-29 14:25:06', '2026-09-29 14:25:06'),
(51, 12, 'Jessy', 'higiene', 100, '2026-09-29', '2026-10-09', 'le compre a jele', 0, NULL, NULL, NULL, NULL, '2026-09-29 14:26:21', '2026-09-29 14:26:21'),
(52, 12, 'Vanni', 'alimentos', 90, '2026-09-29', '2026-10-11', '', 0, NULL, NULL, NULL, NULL, '2026-09-29 14:27:34', '2026-09-29 14:27:34'),
(54, 12, 'Yani', 'limpieza', 6767, '2026-09-29', '2026-10-06', '', 0, NULL, NULL, NULL, NULL, '2026-09-29 14:33:26', '2026-09-29 14:33:26'),
(58, 12, 'x', 'alimentos', 67676767, '2026-09-29', '2026-10-15', '', 0, NULL, NULL, NULL, NULL, '2026-09-29 14:43:44', '2026-09-29 14:43:44'),
(59, 12, 'Escurra', 'limpieza', 2, '2026-09-29', '2026-09-30', 'le compre a escurra', 0, NULL, NULL, NULL, NULL, '2026-09-29 15:30:13', '2026-09-29 15:30:13'),
(60, 12, 'Mirna', 'alimentos', 15, '2026-09-29', '2026-09-22', '', 0, NULL, NULL, NULL, NULL, '2026-09-29 15:32:40', '2026-09-29 15:32:40'),
(61, 12, 'ESP32', 'alimentos', 160, '2026-09-29', NULL, '', 0, NULL, NULL, NULL, NULL, '2026-09-29 15:33:45', '2026-09-29 15:33:45'),
(63, 10, 'Harina', 'alimentos', NULL, '2026-10-04', NULL, '', 1, 1, 0.00, 5.00, 9.00, '2026-10-04 20:28:56', '2026-10-27 18:15:04'),
(74, 10, 'Fideos cabello de angel', 'alimentos', 67, '2026-10-06', '2026-10-07', '', 0, NULL, NULL, NULL, NULL, '2026-10-06 16:36:38', '2026-10-06 16:44:31'),
(75, 10, 'Pasta dental', 'higiene', 10, '2026-10-06', '2026-12-31', '', 0, NULL, NULL, NULL, NULL, '2026-10-06 16:37:31', '2026-10-06 16:44:20'),
(76, 10, 'Sal gruesa', 'alimentos', 20, '2026-10-06', '2026-08-10', '', 0, NULL, NULL, NULL, NULL, '2026-10-06 16:38:49', '2026-10-06 16:44:08'),
(77, 10, 'Maiz', 'alimentos', 24, '2026-10-06', '2026-10-14', '', 0, NULL, NULL, NULL, NULL, '2026-10-06 16:40:15', '2026-10-06 16:43:57'),
(78, 10, 'Aceite', 'alimentos', 15, '2026-10-06', '2026-10-10', '', 0, NULL, NULL, NULL, NULL, '2026-10-06 16:43:16', '2026-10-06 16:43:34'),
(79, 10, 'Shampoo', 'higiene', 3, '2026-10-06', '2027-10-06', '', 0, NULL, NULL, NULL, NULL, '2026-10-06 16:47:15', '2026-10-06 16:47:15'),
(80, 10, 'Acondicionador', 'higiene', 1, '2026-10-06', '2026-10-06', '', 0, NULL, NULL, NULL, NULL, '2026-10-06 16:50:31', '2026-10-06 16:54:04'),
(81, 10, 'Pasta dental', 'alimentos', 2, '2026-10-06', '2026-10-31', 'prueba', 0, NULL, NULL, NULL, NULL, '2026-10-06 16:53:22', '2026-10-06 17:02:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sensores`
--

CREATE TABLE `sensores` (
  `id` int(10) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `identificador` varchar(100) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `estado` enum('conectado','desconectado') NOT NULL DEFAULT 'desconectado',
  `ultima_medicion` decimal(10,2) DEFAULT NULL,
  `fecha_ultima_medicion` datetime DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `unidad_peso` enum('g','kg') NOT NULL DEFAULT 'g'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `sensores`
--

INSERT INTO `sensores` (`id`, `usuario_id`, `identificador`, `nombre`, `estado`, `ultima_medicion`, `fecha_ultima_medicion`, `fecha_registro`, `unidad_peso`) VALUES
(1, 10, 'SHELV_SENSOR_01', 'Sensor 1', 'conectado', 0.00, '2026-10-27 15:15:34', '2026-10-06 13:07:21', 'g');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `tema` varchar(20) NOT NULL DEFAULT 'claro',
  `paleta` varchar(20) NOT NULL DEFAULT 'verde',
  `notificar_stock_bajo` tinyint(1) NOT NULL DEFAULT 1,
  `notificar_vencimiento` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password`, `fecha_registro`, `tema`, `paleta`, `notificar_stock_bajo`, `notificar_vencimiento`) VALUES
(5, 'Lirio', 'lirio@gmail.com', '$2y$10$.qCU0Oz5/FNJ30/Y7rinlui2q/629JOY0P.QpmbWVLCBGnUnWgaq2', '2026-09-07 15:02:19', 'claro', 'verde', 1, 1),
(8, 'jele', 'jele2@gmail.com', '$2y$10$poyUjD5puf3wPHsX2yCi1.97WN6uLN2uew/QOn.HAIgLc8y1pkHRS', '2026-09-08 14:22:40', 'claro', 'verde', 1, 1),
(9, 'jele', 'jele3@gmail.com', '$2y$10$TyB1.1k3aOP49SoGfo6lx.BaYg9NHqutNtjfWfopwCXxR.fV9OkgS', '2026-09-08 14:23:17', 'claro', 'verde', 1, 1),
(10, 'Vanni', 'vanninaanahirivas@gmail.com', '$2y$10$2zekUciYBIU1/XuyhrOlKOCs1w7S6YpBk.795fE7FTpCnxGpxZ9jG', '2026-09-08 14:42:20', 'oscuro', 'verde', 1, 1),
(11, 'Samuel', 'Samuel@gmail.com', '$2y$10$l.JMpe1A11hEY7QR1oKkJeg5aRGkQhWD8WaRE2VbVS32vseJbSolC', '2026-09-14 15:15:04', 'claro', 'verde', 1, 1),
(12, 'duendeinfo67', 'duende@gmail.com', '$2y$10$nKL4UVwUw4e.UB94ZG/HuekSpsMRK865xCj9kFWnLUATp08.srCPi', '2026-09-29 14:13:27', 'claro', 'verde', 1, 1),
(13, 'condimento69', 'condimento@gmail.com', '$2y$10$87No/UtZW3yOv3ftMadP8uOZVjx.mAkzlyis6hb1bV8iUcfYCUHhy', '2026-09-29 14:19:07', 'claro', 'verde', 1, 1),
(19, 'condimento69', 'condimento67@gmail.com', '$2y$10$LgGhWPXut24bdbyVRjDrXulZ2ynEe9k8ZKT79apSEKE02l2uJ8xNC', '2026-09-29 14:20:15', 'claro', 'verde', 1, 1),
(21, 'Jelena', 'jelena@gmail.com', '$2y$10$xQPcRRIUIN01jkNkw19jEev52blKTMznf1d71yusBgxCMF/rsA2Y.', '2026-10-04 22:52:52', 'claro', 'verde', 1, 1),
(22, 'Prueba', 'prueba@gmail.com', '$2y$10$12RhM9thNXFGOwzsYQ6iDOQqfPxQHyw3aai8/khCX63uQOHVr275G', '2026-10-04 22:59:25', 'claro', 'verde', 1, 1),
(23, 'Jessi', 'jessi@gmail.com', '$2y$10$87vOeLodeH.ywLtvclDQ..ZLikkGTuvp4vfaSi027/IQY17CB8Y/a', '2026-10-05 12:14:03', 'claro', 'verde', 1, 1),
(24, 'Jelena', 'jele@gmail.com', '$2y$10$nam9/8Q7xxl8vbtwq80PaeBqtBClE5blJdmIKyq0Yt1KqHU.dhxsq', '2026-10-06 00:37:35', 'claro', 'verde', 1, 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `historial`
--
ALTER TABLE `historial`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_historial_usuario` (`usuario_id`);

--
-- Indices de la tabla `notas`
--
ALTER TABLE `notas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_notas_usuario` (`usuario_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_productos_usuario` (`usuario_id`),
  ADD KEY `fk_productos_sensor` (`sensor_id`);

--
-- Indices de la tabla `sensores`
--
ALTER TABLE `sensores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_sensor_usuario_identificador` (`usuario_id`,`identificador`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `historial`
--
ALTER TABLE `historial`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `notas`
--
ALTER TABLE `notas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT de la tabla `sensores`
--
ALTER TABLE `sensores`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `historial`
--
ALTER TABLE `historial`
  ADD CONSTRAINT `fk_historial_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `notas`
--
ALTER TABLE `notas`
  ADD CONSTRAINT `fk_notas_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `fk_productos_sensor` FOREIGN KEY (`sensor_id`) REFERENCES `sensores` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_productos_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `sensores`
--
ALTER TABLE `sensores`
  ADD CONSTRAINT `fk_sensores_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
