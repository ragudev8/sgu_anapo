-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 19-09-2025 a las 00:50:15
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
-- Base de datos: `sauanapo`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nuevoregistroentrada`
--

CREATE TABLE `nuevoregistroentrada` (
  `IdReporte` int(11) NOT NULL,
  `Nuevo_Kilometraje` int(11) DEFAULT NULL,
  `HoraFecha` datetime DEFAULT NULL,
  `observacion` varchar(200) DEFAULT NULL,
  `Placa` varchar(10) DEFAULT NULL,
  `IdCadete` varchar(20) NOT NULL,
  `IdDepartamento` int(11) DEFAULT NULL,
  `IdEstado` int(11) DEFAULT NULL,
  `Conductor` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `nuevoregistroentrada`
--

INSERT INTO `nuevoregistroentrada` (`IdReporte`, `Nuevo_Kilometraje`, `HoraFecha`, `observacion`, `Placa`, `IdCadete`, `IdDepartamento`, `IdEstado`, `Conductor`) VALUES
(80, 200, '2025-03-04 17:38:11', '1', 'EP04-008', '0318-2006-00440', 1, 1, 'Raul'),
(81, 200, '2025-03-04 17:38:35', '1', 'EP04-004', '0318-2006-00440', 14, 1, 'Raul'),
(82, 122313, '2025-03-04 17:57:03', '', 'S/P2', '0318-2006-00440', 1, 1, 'Raul'),
(83, 200000, '2025-03-04 18:08:35', 'jkasd', 'EP04-017', '0318-2006-00440', 1, 6, 'Raul'),
(84, 23543, '2025-03-04 18:10:10', '', 'EP04-001', '0318-2006-00440', 1, 1, 'Raul'),
(85, 1212, '2025-03-04 18:10:57', '', 'EP04-004', '0318-2006-00440', 1, 2, 'Raul');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `nuevoregistroentrada`
--
ALTER TABLE `nuevoregistroentrada`
  ADD PRIMARY KEY (`IdReporte`),
  ADD KEY `Placa` (`Placa`),
  ADD KEY `IdCadete` (`IdCadete`),
  ADD KEY `IdDepartamento` (`IdDepartamento`),
  ADD KEY `IdEstado` (`IdEstado`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `nuevoregistroentrada`
--
ALTER TABLE `nuevoregistroentrada`
  MODIFY `IdReporte` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
