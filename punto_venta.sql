-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3309
-- Tiempo de generación: 19-03-2026 a las 15:50:49
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `punto_venta`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalleventa`
--

CREATE TABLE `detalleventa` (
  `IdDetalleVenta` int(11) NOT NULL,
  `IdVenta` int(11) DEFAULT NULL,
  `IdProducto` int(11) DEFAULT NULL,
  `Cantidad` int(11) DEFAULT NULL,
  `Precio` decimal(10,2) DEFAULT NULL,
  `Subtotal` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalleventa`
--

INSERT INTO `detalleventa` (`IdDetalleVenta`, `IdVenta`, `IdProducto`, `Cantidad`, `Precio`, `Subtotal`) VALUES
(2, 1, NULL, 1, 10.00, 10.00),
(3, 2, NULL, 1, 233.00, 233.00),
(4, 3, NULL, 1, 233.00, 233.00),
(5, 4, NULL, 1, 233.00, 233.00),
(6, 5, NULL, 1, 233.00, 233.00),
(7, 6, NULL, 1, 233.00, 233.00),
(8, 9, NULL, 1, 233.00, 233.00),
(9, 10, NULL, 1, 23.00, 23.00),
(10, 12, NULL, 1, 233.00, 233.00),
(11, 13, NULL, 1, 233.00, 233.00),
(12, 16, NULL, 1, 23.00, 23.00),
(13, 18, NULL, 1, 23.00, 23.00),
(14, 19, NULL, 1, 23.00, 23.00),
(15, 21, NULL, 1, 233.00, 233.00),
(16, 23, NULL, 1, 233.00, 233.00),
(17, 25, NULL, 1, 233.00, 233.00),
(18, 27, NULL, 1, 233.00, 233.00),
(19, 28, NULL, 1, 233.00, 233.00),
(20, 29, NULL, 1, 233.00, 233.00),
(21, 30, NULL, 1, 23.00, 23.00),
(22, 30, NULL, 1, 10.00, 10.00),
(23, 31, NULL, 1, 233.00, 233.00),
(24, 32, NULL, 1, 233.00, 233.00),
(25, 34, NULL, 12, 23.00, 276.00),
(26, 34, NULL, 1, 233.00, 233.00),
(27, 36, NULL, 1, 23.00, 23.00),
(28, 37, NULL, 1, 233.00, 233.00),
(29, 37, NULL, 1, 23.00, 23.00),
(30, 38, NULL, 1, 23.00, 23.00),
(31, 39, NULL, 1, 23.00, 23.00),
(32, 39, NULL, 1, 233.00, 233.00),
(33, 39, NULL, 1, 23.00, 23.00),
(34, 40, NULL, 1, 233.00, 233.00),
(41, 47, 30, 1, 23.00, 23.00),
(42, 48, 30, 1, 23.00, 23.00),
(43, 49, 30, 1, 23.00, 23.00),
(44, 50, 30, 1, 23.00, 23.00),
(45, 51, 28, 9, 10.00, 90.00),
(46, 52, 20, 20, 223.00, 4460.00),
(47, 53, 29, 2, 233.00, 466.00),
(48, 54, 27, 200, 233.00, 46600.00),
(49, 55, 20, 5, 223.00, 1115.00),
(50, 55, 24, 7, 23.00, 161.00),
(51, 55, 30, 14, 23.00, 322.00),
(52, 56, 30, 600, 23.00, 13800.00),
(53, 57, 28, 1, 10.00, 10.00),
(54, 58, 27, 800, 233.00, 186400.00),
(55, 59, 30, 1, 23.00, 23.00),
(56, 60, 26, 1, 23.00, 23.00),
(57, 61, 24, 1, 23.00, 23.00),
(58, 62, 24, 10, 23.00, 230.00),
(59, 62, 20, 1, 223.00, 223.00),
(60, 62, 29, 1, 233.00, 233.00),
(61, 63, 24, 1, 23.00, 23.00),
(62, 64, 20, 1, 223.00, 223.00),
(63, 64, 26, 1, 23.00, 23.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `IdProducto` int(11) NOT NULL,
  `Nombre` varchar(100) NOT NULL,
  `Descripcion` text DEFAULT NULL,
  `Precio` decimal(10,2) NOT NULL,
  `Stock` int(11) NOT NULL DEFAULT 0,
  `Categoria` varchar(50) DEFAULT NULL,
  `Imagen` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`IdProducto`, `Nombre`, `Descripcion`, `Precio`, `Stock`, `Categoria`, `Imagen`) VALUES
(20, 'SoniNew23', 'aassaas', 223.00, 0, 'EscuelaaA', '1746866697_Captura_de_pantalla_2024-10-06_022619.png'),
(24, 'rr', 'xcxcc', 23.00, 58, '12', '1746863094_Captura_de_pantalla_2024-09-09_081342.png'),
(26, 'saasAAAAA', 'as', 23.00, 0, '43', '1747855313_Captura_de_pantalla_2024-09-27_003514.png'),
(27, 'RaulitoSSJ', 'ssasa', 233.00, 0, 'Escuelaa', '1746866097_Captura_de_pantalla_2024-09-05_202115.png'),
(28, 'ssassa', 'sdsds', 10.00, 0, 'Escuela', '1746866732_Captura_de_pantalla_2024-09-24_202513.png'),
(29, 'RaulitoSSJsd', 'sdsa', 233.00, 1, '121', '1746867118_Captura_de_pantalla_2024-10-08_101012.png'),
(30, 'NUEVOSONIA', 'assasa', 23.00, 999, 'Escuela', '1747557339_Captura_de_pantalla_2024-09-06_135518.png'),
(31, 'jehiel', 'hpt', 100.00, 100, 'jorny', '1749664910_a.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `ID_Usuario` int(11) NOT NULL,
  `Nombre` varchar(100) DEFAULT NULL,
  `Apellidos` varchar(100) DEFAULT NULL,
  `Correo_Electronico` varchar(100) DEFAULT NULL,
  `Telefono` varchar(20) DEFAULT NULL,
  `Contraseña` varchar(255) DEFAULT NULL,
  `Rol` enum('Admin','Empleado') DEFAULT NULL,
  `PreguntaSecreta` varchar(255) DEFAULT NULL,
  `RespuestaSecreta` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`ID_Usuario`, `Nombre`, `Apellidos`, `Correo_Electronico`, `Telefono`, `Contraseña`, `Rol`, `PreguntaSecreta`, `RespuestaSecreta`) VALUES
(1, 'Raúl', 'Ciriaco Castillo', 'admin@ejemplo.com', '5528502040', '$2y$10$oT4uo9R4M20N/2lK.HeEruqSUq0abyVVmZb15DOU2dooPNILHSeIa', 'Admin', NULL, NULL),
(2, 'Raúl', 'Empleado', 'raul@ejemplo.com', '5528502040', '$2y$10$PfvzIrx6sSkeY48PbaAPsOzlXYu6qXj6j.6qqNy72fkFpWp74dpIu', 'Empleado', NULL, NULL),
(3, 'Raúl', 'Ciriaco Castillo', 'admin1@ejemplo.com', '5528502040', '$2y$10$OCV6t5FDSSjv0lcyLbahHe8N.lY5zBWWBUfyIrJKlBEw/kxfLwYx.', 'Empleado', NULL, NULL),
(4, 'RaulEmpleado', 'CICA', 'empleado@gmail.com', '1234567890', '$2y$10$4dxu4nhawIG51W9Ejc8cJeLCmgetd2b3/PoXno0GwIrvT26CxD5t6', 'Empleado', NULL, NULL),
(5, 'Raul', 'Ciriaco Castillo', 'adminP@gmail.com', '5535950799', '$2y$10$5icBC77VwPWX0ICIFxYCMuRyAc34p2QJy11HpqY5OZlWvh/Q9irfC', 'Admin', NULL, NULL),
(6, 'NEW', 'Empleado', 'empleado123@gmail.com', '1234567891', '$2y$10$u0/1EVAfERIVflHBYCI5JOxTYENCXZ4lVifwOX.irOFTF7avRfsDm', 'Empleado', 'Nombre mamá', 'a33d016c98c22bf5fce2fbf6e9bc1b69d75b15ac9473206677685770ffc6d73c'),
(7, 'Empleado2', 'Cics', 'emplea2@gmail.com', '2134567891', '$2y$10$dAiJB6ewCZi8.uzj0dlIj.m0iatW98IMeqS0/TEpC7fAsDHOkBsQS', 'Empleado', 'mascota', '6f9b1c08b4f29854427b76a0b68c7ebd4519dbf41ca03c13a1be7fda66cf8692'),
(8, 'Sonia', 'Cuevas Garcia', 'sonycuev16@gmail.com', '5522603587', '$2y$10$l2DOwLkyi2zHFsUmvsHUjeLEn6HE439/8vqS5tuqjPDdIpvpAEqy2', 'Empleado', 'cantante fav', '2b9475cd1cda0f7e785b8da1a0decf12da24d68e7c934f428dbf2600636cd1a0'),
(9, 'Brandon BB', 'de raulto', 'brandonDraulito@gmail.com', '1234567890', '$2y$10$FRf6Gd.7nLm9du0Cti.pG.S73a3MQuGSnpecyTU2nrCnL1Jqd13T.', 'Admin', 'bb', '70d05687489786736ffe1bc3a555204a018228d57fd0a68d4f6f933c68f8e5fa'),
(10, 'Jehiel', 'Amdri', 'jehiel_hot@hotmail.com', '5523145678', '$2y$10$6TrcUe9p1JFgD1KTyX5.Meft89VhJN4AOH65BlEZgaTymgy1BjesG', 'Empleado', 'amor de mi vida', '70d05687489786736ffe1bc3a555204a018228d57fd0a68d4f6f933c68f8e5fa'),
(11, 'Raul', 'Ciriaco Castillo', 'ciriacoral1567@gmail.com', '1234567891', '$2y$10$LmdXjqbOZB0Z6eQmkSGPxe/s715qxnCq6HI/JJBbK509RFmOAwv6i', 'Empleado', 'bb', '55a9f4f8994b1bbf2058ea38c8efb6c459000814d5f39c087002571639e6230e');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `IdVenta` int(11) NOT NULL,
  `IdUsuario` int(11) DEFAULT NULL,
  `Fecha` date DEFAULT NULL,
  `Total` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`IdVenta`, `IdUsuario`, `Fecha`, `Total`) VALUES
(1, NULL, '2025-05-11', 33.00),
(2, NULL, '2025-05-11', 233.00),
(3, NULL, '2025-05-11', 233.00),
(4, NULL, '2025-05-11', 233.00),
(5, NULL, '2025-05-11', 233.00),
(6, NULL, '2025-05-11', 233.00),
(7, 1, '2025-05-11', 0.00),
(8, 1, '2025-05-11', 0.00),
(9, 1, '2025-05-11', 233.00),
(10, 1, '2025-05-11', 23.00),
(11, 1, '2025-05-11', 0.00),
(12, 1, '2025-05-11', 233.00),
(13, 1, '2025-05-11', 233.00),
(14, 1, '2025-05-11', 0.00),
(15, 1, '2025-05-11', 0.00),
(16, 1, '2025-05-11', 23.00),
(17, 1, '2025-05-11', 0.00),
(18, 1, '2025-05-11', 23.00),
(19, 1, '2025-05-11', 23.00),
(20, 1, '2025-05-11', 0.00),
(21, 1, '2025-05-11', 233.00),
(22, 1, '2025-05-11', 0.00),
(23, 1, '2025-05-11', 233.00),
(24, 1, '2025-05-11', 0.00),
(25, 1, '2025-05-11', 233.00),
(26, 1, '2025-05-11', 0.00),
(27, 1, '2025-05-11', 233.00),
(28, 1, '2025-05-11', 233.00),
(29, 1, '2025-05-11', 233.00),
(30, 1, '2025-05-11', 33.00),
(31, 1, '2025-05-11', 233.00),
(32, 1, '2025-05-11', 233.00),
(33, 1, '2025-05-11', 0.00),
(34, 1, '2025-05-11', 509.00),
(35, 1, '2025-05-13', 0.00),
(36, 1, '2025-05-18', 23.00),
(37, 1, '2025-05-18', 256.00),
(38, 1, '2025-05-18', 23.00),
(39, 1, '2025-05-18', 279.00),
(40, 1, '2025-05-18', 233.00),
(47, 1, '2025-05-18', 23.00),
(48, 1, '2025-05-18', 23.00),
(49, 1, '2025-05-18', 23.00),
(50, 4, '2025-05-18', 23.00),
(51, 4, '2025-05-18', 90.00),
(52, 4, '2025-05-18', 4460.00),
(53, 4, '2025-05-18', 466.00),
(54, 4, '2025-05-18', 46600.00),
(55, 8, '2025-05-21', 1598.00),
(56, 9, '2025-05-21', 13800.00),
(57, 1, '2025-05-29', 10.00),
(58, 1, '2025-06-02', 186400.00),
(59, 4, '2025-06-02', 23.00),
(60, 4, '2025-06-02', 23.00),
(61, 4, '2025-06-02', 23.00),
(62, 10, '2025-06-11', 686.00),
(63, 10, '2025-06-12', 23.00),
(64, 11, '2026-03-10', 246.00);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `detalleventa`
--
ALTER TABLE `detalleventa`
  ADD PRIMARY KEY (`IdDetalleVenta`),
  ADD KEY `IdVenta` (`IdVenta`),
  ADD KEY `IdProducto` (`IdProducto`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`IdProducto`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`ID_Usuario`),
  ADD UNIQUE KEY `Correo_Electronico` (`Correo_Electronico`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`IdVenta`),
  ADD KEY `IdUsuario` (`IdUsuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `detalleventa`
--
ALTER TABLE `detalleventa`
  MODIFY `IdDetalleVenta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `IdProducto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `ID_Usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `IdVenta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalleventa`
--
ALTER TABLE `detalleventa`
  ADD CONSTRAINT `detalleventa_ibfk_1` FOREIGN KEY (`IdVenta`) REFERENCES `ventas` (`IdVenta`),
  ADD CONSTRAINT `detalleventa_ibfk_2` FOREIGN KEY (`IdProducto`) REFERENCES `productos` (`IdProducto`);

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`IdUsuario`) REFERENCES `usuarios` (`ID_Usuario`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
